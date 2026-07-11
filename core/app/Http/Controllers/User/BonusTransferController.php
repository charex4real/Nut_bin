<?php
// app/Http/Controllers/BonusTransferController.php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\BonusTransfer;

class BonusTransferController extends Controller
{
    public function showTransferForm()
    {
        $pageTitle = "Order Details";
        $user = auth()->user(); 
        $purchaseStatus = $user->getCurrentMonthPurchaseStatus();
        $transfers = BonusTransfer::where('user_id', $user->id)
            ->latest()
            ->paginate(10); 
        
        return view('Template::user.bonus.transfer', compact('user', 'purchaseStatus','pageTitle', 'transfers'));
    }

    public function transferBonus(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        // Check if user can transfer
        if (!$user->canTransferFromUnilevelBonus()) {
            return response()->json([
                'success' => false,
                'message' => $this->getTransferErrorMessage($user)
            ]);
        }

        // Check if user has sufficient unilevel bonus
        if ($user->unilevel_bonus < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient unilevel bonus balance.'
            ]);
        }

        DB::beginTransaction();
        try {
            // Deduct from unilevel bonus and add to balance
            $user->unilevel_bonus -= $amount;
            $user->balance += $amount;
            $user->save();

            // Record the transfer
            BonusTransfer::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'from_wallet' => 'unilevel_bonus',
                'to_wallet' => 'balance',
                'status' => 2
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Bonus transferred successfully!',
                'new_unilevel_bonus' => $user->unilevel_bonus,
                'new_balance' => $user->balance,
                'amount' => $amount
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Transfer failed: ' . $e->getMessage()
            ]);
        }
    }

    private function getTransferErrorMessage($user)
    {
        $purchaseStatus = $user->getCurrentMonthPurchaseStatus();
        
        if (!$purchaseStatus['has_purchase']) {
            return 'You must make a product purchase for this month (' . now()->format('F Y') . ') before transferring bonus.';
        }

        if ($purchaseStatus['skipped_count'] > 0) {
            $skippedMonths = collect($purchaseStatus['skipped_months'])
                ->map(function ($month) {
                    return \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y');
                })
                ->implode(', ');

            return 'You have skipped purchases in the following months: ' . $skippedMonths . '. Please make purchases for these months before transferring bonus.';
        }

        return 'You are not eligible to transfer bonus at this time.';
    }

    public function getPurchaseStatus()
    {
        $user = auth()->user();
        $purchaseStatus = $user->getCurrentMonthPurchaseStatus();
        
        return response()->json([
            'success' => true,
            'purchase_status' => $purchaseStatus
        ]);
    }
}