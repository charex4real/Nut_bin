@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Page Header --}}
<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title">
            <i class="las la-gem me-2" style="color:#6f42c1"></i>Royalty Wallet
        </h1>
        <p class="nutry-page-subtitle">Your royalty earnings from downline redemptions</p>
    </div>
</div>

{{-- Balance summary cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="nutry-card text-center py-4">
            <p class="nutry-card-subtitle mb-1">Current Royalty Balance</p>
            <h2 class="fw-bold" style="color:#6f42c1">{{ showAmount($user->royalty_wallet ?? 0) }}</h2>
        </div>
    </div>
    <div class="col-md-6">
        <div class="nutry-card text-center py-4">
            <p class="nutry-card-subtitle mb-1">Total Earned (All Time)</p>
            <h2 class="fw-bold text-success">{{ showAmount($totalEarned) }}</h2>
        </div>
    </div>
</div>

{{-- Transaction history --}}
<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-history"></i></div>
            <div>
                <p class="nutry-card-title">Royalty History</p>
                <p class="nutry-card-subtitle">Credits from your downlines' product redemptions</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body--p0">
        <div class="nutry-table-wrap">
            <table class="nutry-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Downline</th>
                        <th>Product</th>
                        <th>Cost Price</th>
                        <th>%</th>
                        <th>Royalty Earned</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                    <tr>
                        <td>
                            <span class="ntbl-primary">{{ showDateTime($tx->created_at) }}</span>
                            <div class="ntbl-meta">{{ diffForHumans($tx->created_at) }}</div>
                        </td>
                        <td>
                            <span class="ntbl-primary">{{ $tx->downline->username ?? '—' }}</span>
                        </td>
                        <td>{{ $tx->product->name ?? '—' }}</td>
                        <td>{{ showAmount($tx->cost_price) }}</td>
                        <td>{{ $tx->percentage }}%</td>
                        <td>
                            <span class="fw-bold ntbl-plus">+{{ showAmount($tx->amount) }}</span>
                        </td>
                        <td>
                            @if($tx->status == 1)
                                <span class="badge badge--success">Credited</span>
                            @else
                                <span class="badge badge--warning">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="100%">
                            <div class="nutry-empty">
                                <div class="nutry-empty-icon"><i class="las la-gem"></i></div>
                                <p class="nutry-empty-title">No Royalty Earnings Yet</p>
                                <p class="nutry-empty-sub">
                                    Royalties are credited up to 4 times per day once your
                                    downlines redeem products with a stockist.
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($transactions->hasPages())
    <div class="mt-3">{{ paginateLinks($transactions) }}</div>
@endif

@endsection
