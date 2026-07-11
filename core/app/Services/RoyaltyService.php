<?php

namespace App\Services;

use App\Models\InvoiceRedemption;
use App\Models\RoyaltyMember;
use App\Models\RoyaltyTransaction;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Royalty processing service.
 *
 * Processing model (per-member, not per-redemption):
 *   For every active RoyaltyMember:
 *     1. BFS downward via users.pos_id to collect all downliner IDs.
 *     2. Query InvoiceRedemption for those downliners (today only).
 *     3. For each redemption, sum uncredited product lines and write one
 *        royalty_transactions row per product line + one Transaction log row
 *        per redemption (not per product line).
 *
 * Double-credit guard: DB unique constraint on
 * (user_id, invoice_redemption_id, product_id) in royalty_transactions.
 * A UniqueConstraintViolationException is caught and silently skipped so
 * concurrent cron runs cannot crash each other.
 */
class RoyaltyService
{
    /**
     * Main entry point called by ProcessRoyalties command and HTTP cron route.
     * Returns the total number of product-line credits written.
     */
    public function processAllRoyalties(): int
    {
        $totalCredited = 0;

        RoyaltyMember::active()
            ->with('user')
            ->chunk(50, function ($members) use (&$totalCredited) {
                foreach ($members as $royaltyMember) {
                    $totalCredited += $this->processMember($royaltyMember);
                }
            });

        return $totalCredited;
    }

    /**
     * Process all of today's qualifying redemptions for one royalty member.
     * Returns the number of product-line credits written for this member.
     */
    public function processMember(RoyaltyMember $royaltyMember): int
    {
        $recipient = $royaltyMember->user;

        if (!$recipient) {
            return 0;
        }

        $downlinerIds = $this->getDownlinerIds($recipient->id);

        if (empty($downlinerIds)) {
            return 0;
        }

        $credited = 0;

        // Only process today's redemptions — royalty is a same-day credit.
        InvoiceRedemption::whereIn('user_id', $downlinerIds)
            ->whereDate('redeemed_at', today())
            ->with(['invoice', 'user'])
            ->chunkById(200, function ($redemptions) use ($royaltyMember, $recipient, &$credited) {
                foreach ($redemptions as $redemption) {
                    $credited += $this->creditMemberForRedemption(
                        $royaltyMember, $recipient, $redemption
                    );
                }
            });

        return $credited;
    }

    /**
     * Credit one royalty member for all uncredited product lines in a redemption.
     *
     * Fix #2 — post_balance was stale because increment() doesn't update the
     *           in-memory object. We now manually sync $recipient->royalty_wallet
     *           after incrementing so the single log entry carries the correct
     *           post-credit balance.
     *
     * Fix #3 — UniqueConstraintViolationException is caught per-product-line and
     *           silently skipped. Concurrent cron runs or double HTTP triggers
     *           can no longer abort an entire redemption batch.
     *
     * Fix #8 — one Transaction log row per redemption (total amount), not one
     *           per product line. Keeps the user's transaction history readable.
     *
     * Returns the number of product lines credited (0 if all already done).
     */
    protected function creditMemberForRedemption(
        RoyaltyMember $royaltyMember,
        User $recipient,
        InvoiceRedemption $redemption
    ): int {
        $buyer         = $redemption->user;
        $redeemedItems = $redemption->redeemed_items ?? [];
        // Fix #1 — order_id is now nullable in royalty_transactions, so NULL is
        // safe when the invoice or its order has been deleted.
        $orderId = optional($redemption->invoice)->order_id;

        if (!$buyer || empty($redeemedItems)) {
            return 0;
        }

        $credited    = 0;
        $totalAmount = 0.0;

        DB::transaction(function () use (
            $redemption, $royaltyMember, $recipient, $buyer,
            $redeemedItems, $orderId, &$credited, &$totalAmount
        ) {
            foreach ($redeemedItems as $item) {
                $productId = $item['product_id'] ?? null;
                $costPrice = (float) ($item['price'] ?? 0);   // price = cost_price (set by StockistController)
                $quantity  = (int)   ($item['quantity'] ?? 1);

                if (!$productId || $costPrice <= 0) {
                    continue;
                }

                $amount = round($costPrice * $quantity * ($royaltyMember->percentage / 100), 2);

                if ($amount <= 0) {
                    continue;
                }

                try {
                    RoyaltyTransaction::create([
                        'user_id'               => $recipient->id,
                        'downline_user_id'      => $buyer->id,
                        'order_id'              => $orderId,
                        'invoice_redemption_id' => $redemption->id,
                        'product_id'            => $productId,
                        'cost_price'            => $costPrice,
                        'percentage'            => $royaltyMember->percentage,
                        'amount'                => $amount,
                        'status'                => 1,
                        'processed_at'          => now(),
                    ]);
                } catch (UniqueConstraintViolationException $e) {
                    // Already credited by a concurrent run — skip silently.
                    continue;
                }

                $totalAmount += $amount;
                $credited++;
            }

            if ($totalAmount > 0) {
                // Atomic DB increment + keep in-memory value in sync so
                // post_balance logged below reflects the true new balance.
                $recipient->increment('royalty_wallet', $totalAmount);
                $recipient->royalty_wallet += $totalAmount;

                // Fix #8 — one log entry per redemption, not per product line.
                $this->logTransaction($recipient, $totalAmount, $redemption->id, $buyer->username);
            }
        });

        return $credited;
    }

    /**
     * BFS downward from $userId via users.pos_id.
     * Returns all descendant user IDs (excludes the root user itself).
     * One DB query per tree level — efficient for typical binary trees.
     */
    public function getDownlinerIds(int $userId): array
    {
        $all   = [];
        $queue = [$userId];

        while (!empty($queue)) {
            $children = User::whereIn('pos_id', $queue)
                ->pluck('id')
                ->toArray();

            if (empty($children)) {
                break;
            }

            $all   = array_merge($all, $children);
            $queue = $children;
        }

        return $all;
    }

    /**
     * Check whether a royalty credit already exists for this exact
     * (user, redemption, product) triple.
     */
    public function alreadyProcessed(int $userId, int $redemptionId, int $productId): bool
    {
        return RoyaltyTransaction::where('user_id', $userId)
            ->where('invoice_redemption_id', $redemptionId)
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Write one Transaction row per redemption so the credit appears in the
     * user's standard transaction history alongside other bonus types.
     *
     * $recipient->royalty_wallet must already reflect the post-credit balance
     * before this method is called (synced manually after increment()).
     */
    protected function logTransaction(
        User $recipient,
        float $amount,
        int $redemptionId,
        string $buyerUsername
    ): void {
        $transaction               = new Transaction();
        $transaction->user_id      = $recipient->id;
        $transaction->amount       = $amount;
        $transaction->charge       = 0;
        $transaction->trx_type     = '+';
        $transaction->details      = "Royalty bonus from {$buyerUsername} — redemption #{$redemptionId}";
        $transaction->remark       = 'royalty_bonus';
        $transaction->trx          = getTrx();
        $transaction->post_balance = $recipient->royalty_wallet; // now correct post-increment
        $transaction->save();
    }
}
