<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoyaltyMember;
use App\Models\RoyaltyTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Admin interface for the royalty program.
 *
 * Responsibilities:
 *  - List enrolled royalty members
 *  - Add a user to the royalty program with a percentage
 *  - Edit percentage or deactivate a member
 *  - View the full royalty transaction log
 */
class AdminRoyaltyController extends Controller
{
    // ── Members ────────────────────────────────────────────────────

    public function members(Request $request)
    {
        $pageTitle = 'Royalty Members';

        $members = RoyaltyMember::with('user', 'addedBy')
            ->when($request->search, fn ($q) => $q->whereHas('user', fn ($u) =>
                $u->where('username', 'like', "%{$request->search}%")
                  ->orWhere('email',    'like', "%{$request->search}%")
            ))
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        return view('admin.royalty.members', compact('pageTitle', 'members'));
    }

    public function createMember()
    {
        $pageTitle = 'Add Royalty Member';
        return view('admin.royalty.create', compact('pageTitle'));
    }

    public function storeMember(Request $request)
    {
        $request->validate([
            'username'   => 'required|string|exists:users,username',
            'percentage' => 'required|numeric|min:0.01|max:100',
            'notes'      => 'nullable|string|max:500',
        ]);

        $user = User::where('username', $request->username)->firstOrFail();

        // Prevent duplicate enrolment
        if (RoyaltyMember::where('user_id', $user->id)->exists()) {
            $notify[] = ['error', 'This user is already enrolled in the royalty program.'];
            return back()->withNotify($notify);
        }

        RoyaltyMember::create([
            'user_id'    => $user->id,
            'percentage' => $request->percentage,
            'is_active'  => true,
            'added_by'   => Auth::guard('admin')->id(),
            'notes'      => $request->notes,
        ]);

        $notify[] = ['success', "{$user->username} added to the royalty program at {$request->percentage}%."];
        return redirect()->route('admin.royalty.members')->withNotify($notify);
    }

    public function editMember(RoyaltyMember $member)
    {
        $pageTitle = 'Edit Royalty Member';
        $member->load('user');
        return view('admin.royalty.edit', compact('pageTitle', 'member'));
    }

    public function updateMember(Request $request, RoyaltyMember $member)
    {
        $request->validate([
            'percentage' => 'required|numeric|min:0.01|max:100',
            'is_active'  => 'required|boolean',
            'notes'      => 'nullable|string|max:500',
        ]);

        $member->update([
            'percentage' => $request->percentage,
            'is_active'  => $request->is_active,
            'notes'      => $request->notes,
        ]);

        $notify[] = ['success', 'Royalty member updated successfully.'];
        return redirect()->route('admin.royalty.members')->withNotify($notify);
    }

    public function destroyMember(RoyaltyMember $member)
    {
        // Soft-deactivate rather than delete — preserves the audit trail.
        $member->update(['is_active' => false]);

        $notify[] = ['success', 'Royalty member deactivated.'];
        return back()->withNotify($notify);
    }

    // ── Transaction log ────────────────────────────────────────────

    public function transactions(Request $request)
    {
        $pageTitle = 'Royalty Transactions';

        $transactions = RoyaltyTransaction::with(['recipient', 'downline', 'product', 'invoiceRedemption'])
            ->when($request->username, fn ($q) => $q->whereHas('recipient', fn ($u) =>
                $u->where('username', 'like', "%{$request->username}%")
            ))
            ->when($request->status !== null && $request->status !== '', fn ($q) =>
                $q->where('status', $request->status)
            )
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        return view('admin.royalty.transactions', compact('pageTitle', 'transactions'));
    }
}
