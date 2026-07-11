<?php

namespace App\Console\Commands;

use App\Models\InvoiceRedemption;
use App\Models\RoyaltyMember;
use App\Services\RoyaltyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Scheduled 4× per day (every 6 hours) and also callable via HTTP cron route.
 *
 * Processing model: iterates every active RoyaltyMember, BFS-walks their
 * downline, and credits them for any redemption not yet in royalty_transactions.
 * Multiple royalty members can benefit from the same redemption (each is
 * processed independently). Double-credit is prevented by the DB unique
 * constraint on (user_id, invoice_redemption_id, product_id).
 * No date restriction: new members enrolled today will be credited for all
 * past qualifying redemptions on the next run.
 */
class ProcessRoyalties extends Command
{
    protected $signature   = 'royalties:process {--dry-run : Scan and report without writing any credits}';
    protected $description = 'Process pending royalty credits for all active royalty members';

    public function handle(RoyaltyService $service): int
    {
        $isDryRun = $this->option('dry-run');

        $this->info($isDryRun
            ? '[DRY RUN] Scanning royalty members — no credits will be written.'
            : 'Processing royalty credits...'
        );

        if ($isDryRun) {
            $this->runDryRun($service);
            return Command::SUCCESS;
        }

        try {
            $credited = $service->processAllRoyalties();
            $this->info("Done. {$credited} product-line credit(s) written.");
            Log::info("ProcessRoyalties: {$credited} credit(s) written.", ['at' => now()]);
        } catch (\Throwable $e) {
            $this->error('Royalty processing failed: ' . $e->getMessage());
            Log::error('ProcessRoyalties failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * Read-only scan: shows what would be credited per royalty member.
     */
    protected function runDryRun(RoyaltyService $service): void
    {
        $members = RoyaltyMember::active()->with('user')->get();

        if ($members->isEmpty()) {
            $this->warn('No active royalty members configured.');
            return;
        }

        $this->line("Active royalty members: {$members->count()}");

        foreach ($members as $royaltyMember) {
            $recipient = $royaltyMember->user;
            if (!$recipient) {
                continue;
            }

            $downlinerIds = $service->getDownlinerIds($recipient->id);

            if (empty($downlinerIds)) {
                $this->line("  [{$recipient->username}] — no downliners, skipping.");
                continue;
            }

            // Count today's uncredited redemptions for this member
            $pending = InvoiceRedemption::whereIn('user_id', $downlinerIds)
                ->whereDate('redeemed_at', today())
                ->whereNotIn('id', function ($q) use ($recipient) {
                    $q->select('invoice_redemption_id')
                      ->from('royalty_transactions')
                      ->where('user_id', $recipient->id);
                })
                ->count();

            $this->line(sprintf(
                '  [%s] %s%% | downliners: %d | redemptions to process: ~%d',
                $recipient->username,
                $royaltyMember->percentage,
                count($downlinerIds),
                $pending
            ));
        }
    }
}
