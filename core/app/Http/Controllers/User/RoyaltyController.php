<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\RoyaltyTransaction;
use Illuminate\Http\Request;

/**
 * User-facing royalty wallet view.
 * Read-only — users can see their balance and transaction history.
 */
class RoyaltyController extends Controller
{
    public function wallet(Request $request)
    {
        $pageTitle = 'Royalty Wallet';
        $user      = auth()->user();

        // Fix #5 — any authenticated user who knows the URL could reach this
        // page. Guard it so only enrolled, active royalty members can access it.
        abort_unless($user->isRoyaltyMember(), 403);

        $transactions = RoyaltyTransaction::where('user_id', $user->id)
            ->with(['downline', 'product'])
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        $totalEarned = RoyaltyTransaction::where('user_id', $user->id)
            ->where('status', 1)
            ->sum('amount');

        return view(
            activeTemplate() . 'user.royalty.wallet',
            compact('pageTitle', 'user', 'transactions', 'totalEarned')
        );
    }
}
