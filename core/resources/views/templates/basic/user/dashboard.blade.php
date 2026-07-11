@extends($activeTemplate . 'layouts.master')

@section('content')

@php $user = auth()->user(); @endphp

{{-- ── Welcome banner ── --}}
<div class="dash-welcome-banner mb-4">
    <div class="dash-welcome-text">
        <h2>Welcome back, {{ $user->firstname }} 👋</h2>
        <p>Here's what's happening with your account today.</p>
    </div>
    <div class="dash-welcome-meta">
        <span class="dash-date-chip"><i class="las la-calendar-alt me-1"></i>{{ now()->format('D, M d Y') }}</span>
        @if($user->plan)
            <span class="dash-plan-chip"><i class="las la-layer-group me-1"></i>{{ $user->plan->name }}</span>
        @endif
    </div>
</div>

{{-- ── Row 1: Primary wallets ── --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card--primary">
            <div class="stat-card-icon"><i class="las la-wallet"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Main Wallet</span>
                <span class="stat-value">{{ showAmount($user->balance) }}</span>
            </div>
            <a href="{{ route('user.deposit.index') }}" class="stat-card-action">Deposit <i class="las la-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card--violet">
            <div class="stat-card-icon"><i class="las la-credit-card"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Visa Wallet</span>
                <span class="stat-value">{{ showAmount($user->visa) }}</span>
            </div>
            <a href="{{ route('user.withdraw.index') }}" class="stat-card-action">Withdraw <i class="las la-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card--teal">
            <div class="stat-card-icon"><i class="las la-shopping-bag"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Product Wallet</span>
                <span class="stat-value">{{ showAmount($user->product_wallet) }}</span>
            </div>
            <a href="{{ route('user.orders.index') }}" class="stat-card-action">Orders <i class="las la-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card--amber">
            <div class="stat-card-icon"><i class="las la-layer-group"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Total Invested</span>
                <span class="stat-value">{{ $user->plan ? showAmount($user->plan->price) : '₦0.00' }}</span>
            </div>
            <a href="{{ route('user.plan.index') }}" class="stat-card-action">Plans <i class="las la-arrow-right"></i></a>
        </div>
    </div>
</div>

{{-- ── Row 2: Bonuses ── --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bonus-card">
            <div class="bonus-card-icon bonus-icon--green"><i class="las la-user-check"></i></div>
            <span class="bonus-card-label">Direct Referral</span>
            <span class="bonus-card-value">{{ showAmount($user->direct) }}</span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bonus-card">
            <div class="bonus-card-icon bonus-icon--blue"><i class="las la-users"></i></div>
            <span class="bonus-card-label">Indirect Referral</span>
            <span class="bonus-card-value">{{ showAmount($user->indirect) }}</span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bonus-card">
            <div class="bonus-card-icon bonus-icon--purple"><i class="las la-handshake"></i></div>
            <span class="bonus-card-label">Pairing Bonus</span>
            <span class="bonus-card-value">{{ showAmount($user->pairing_bonus) }}</span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bonus-card">
            <div class="bonus-card-icon bonus-icon--cyan"><i class="las la-level-up-alt"></i></div>
            <span class="bonus-card-label">Unilevel Bonus</span>
            <span class="bonus-card-value">{{ showAmount($user->unilevel_bonus) }}</span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bonus-card">
            <div class="bonus-card-icon bonus-icon--orange"><i class="las la-angle-double-up"></i></div>
            <span class="bonus-card-label">Upgrade Bonus</span>
            <span class="bonus-card-value">{{ showAmount($user->upgrade_bonus) }}</span>
        </div>
    </div>
    @if($user->isRoyaltyMember())
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bonus-card">
            <div class="bonus-card-icon" style="background:linear-gradient(135deg,#6f42c1,#a374db)"><i class="las la-gem"></i></div>
            <span class="bonus-card-label">Royalty Bonus</span>
            <span class="bonus-card-value">{{ showAmount($user->royalty_wallet) }}</span>
            <a href="{{ route('user.royalty.wallet') }}" style="font-size:11px;color:#6f42c1;text-decoration:none;margin-top:4px;">View history →</a>
        </div>
    </div>
    @endif
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bonus-card bonus-card--total">
            <div class="bonus-card-icon bonus-icon--rose"><i class="las la-coins"></i></div>
            <span class="bonus-card-label">Total Bonuses</span>
            @php
                $totalBonuses = $user->direct + $user->indirect + $user->pairing_bonus + $user->unilevel_bonus + $user->upgrade_bonus;
                if ($user->isRoyaltyMember()) $totalBonuses += $user->royalty_wallet;
            @endphp
            <span class="bonus-card-value">{{ showAmount($totalBonuses) }}</span>
        </div>
    </div>
</div>

{{-- ── Row 3: Binary PV + Transactions ── --}}
<div class="row g-3 mb-3">

    {{-- Binary PV panel --}}
    <div class="col-12 col-lg-6">
        <div class="dash-panel">
            <div class="dash-panel-header">
                <span><i class="las la-sitemap me-2"></i>Binary PV</span>
                <a href="{{ route('user.my.tree') }}" class="dash-panel-action">View Tree</a>
            </div>
            <div class="dash-panel-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="pv-card pv-card--left">
                            <span class="pv-direction">Left Leg</span>
                            <div class="pv-row">
                                <div class="pv-item">
                                    <span class="pv-item-label">Ranking PV</span>
                                    <span class="pv-item-value">{{ $matrix->pv_left }}</span>
                                </div>
                                <div class="pv-item">
                                    <span class="pv-item-label">Pairing PV</span>
                                    <span class="pv-item-value">{{ $matrix->pv_left_pairing }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="pv-card pv-card--right">
                            <span class="pv-direction">Right Leg</span>
                            <div class="pv-row">
                                <div class="pv-item">
                                    <span class="pv-item-label">Ranking PV</span>
                                    <span class="pv-item-value">{{ $matrix->pv_right }}</span>
                                </div>
                                <div class="pv-item">
                                    <span class="pv-item-label">Pairing PV</span>
                                    <span class="pv-item-value">{{ $matrix->pv_right_pairing }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- PV balance bar --}}
                @php
                    $totalPV = $matrix->pv_left + $matrix->pv_right;
                    $leftPct = $totalPV > 0 ? round(($matrix->pv_left / $totalPV) * 100) : 50;
                    $rightPct = 100 - $leftPct;
                @endphp
                <div class="pv-balance-bar mt-3">
                    <div class="pv-bar-label"><span>Left {{ $leftPct }}%</span><span>Right {{ $rightPct }}%</span></div>
                    <div class="pv-bar-track">
                        <div class="pv-bar-fill-left" style="width:{{ $leftPct }}%"></div>
                        <div class="pv-bar-fill-right" style="width:{{ $rightPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Transaction summary --}}
    <div class="col-12 col-lg-6">
        <div class="dash-panel">
            <div class="dash-panel-header">
                <span><i class="las la-exchange-alt me-2"></i>Transaction Summary</span>
                <a href="{{ route('user.transactions') }}" class="dash-panel-action">All Transactions</a>
            </div>
            <div class="dash-panel-body">
                <div class="txn-summary">
                    <div class="txn-row">
                        <div class="txn-icon txn-icon--in"><i class="las la-arrow-down"></i></div>
                        <div class="txn-info">
                            <span class="txn-label">Total Deposit</span>
                            <span class="txn-sub">All time deposits</span>
                        </div>
                        <span class="txn-amount txn-amount--in">{{ showAmount($totalDeposit) }}</span>
                    </div>
                    <div class="txn-row">
                        <div class="txn-icon txn-icon--out"><i class="las la-arrow-up"></i></div>
                        <div class="txn-info">
                            <span class="txn-label">Total Withdrawn</span>
                            <span class="txn-sub">All time withdrawals</span>
                        </div>
                        <span class="txn-amount txn-amount--out">{{ showAmount($totalWithdraw) }}</span>
                    </div>
                    <div class="txn-row">
                        <div class="txn-icon txn-icon--done"><i class="las la-check-circle"></i></div>
                        <div class="txn-info">
                            <span class="txn-label">Completed Withdrawals</span>
                            <span class="txn-sub">Processed &amp; settled</span>
                        </div>
                        <span class="txn-amount txn-amount--done">{{ showAmount($completeWithdraw) }}</span>
                    </div>
                    <div class="txn-row">
                        <div class="txn-icon txn-icon--pending"><i class="las la-clock"></i></div>
                        <div class="txn-info">
                            <span class="txn-label">Pending Withdrawals</span>
                            <span class="txn-sub">Awaiting processing</span>
                        </div>
                        <span class="txn-amount txn-amount--pending">{{ showAmount($pendingWithdraw) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Row 4: Quick Actions ── --}}
<div class="row g-3 mb-2">
    <div class="col-12">
        <div class="dash-panel">
            <div class="dash-panel-header">
                <span><i class="las la-bolt me-2"></i>Quick Actions</span>
            </div>
            <div class="dash-panel-body">
                <div class="quick-actions">
                    <a href="{{ route('user.deposit.index') }}" class="qa-btn qa-btn--green">
                        <i class="las la-plus-circle"></i>
                        <span>Deposit</span>
                    </a>
                    <a href="{{ route('user.withdraw.index') }}" class="qa-btn qa-btn--red">
                        <i class="las la-minus-circle"></i>
                        <span>Withdraw</span>
                    </a>
                    <a href="{{ route('user.transfer.index') }}" class="qa-btn qa-btn--blue">
                        <i class="las la-exchange-alt"></i>
                        <span>Transfer</span>
                    </a>
                    <a href="{{ route('user.plan.index') }}" class="qa-btn qa-btn--purple">
                        <i class="las la-layer-group"></i>
                        <span>Projects</span>
                    </a>
                    <a href="{{ route('user.my.ref') }}" class="qa-btn qa-btn--teal">
                        <i class="las la-user-plus"></i>
                        <span>Referrals</span>
                    </a>
                    <a href="{{ route('user.my.tree') }}" class="qa-btn qa-btn--amber">
                        <i class="las la-sitemap"></i>
                        <span>Binary Tree</span>
                    </a>
                    <a href="{{ route('user.products') }}" class="qa-btn qa-btn--rose">
                        <i class="las la-box-open"></i>
                        <span>Products</span>
                    </a>
                    <a href="{{ route('ticket.index') }}" class="qa-btn qa-btn--slate">
                        <i class="las la-headset"></i>
                        <span>Support</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
