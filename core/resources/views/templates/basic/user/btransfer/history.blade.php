@extends($activeTemplate . 'layouts.master')
@section('title', 'Transfer History')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-history me-2" style="color:#198754"></i>Transfer History</h1>
        <p class="nutry-page-subtitle">All your sent and received visa wallet transfers</p>
    </div>
    <div class="nutry-page-actions">
        <a href="{{ route('user.btransfer.index') }}" class="nutry-btn nutry-btn--primary">
            <i class="las la-plus-circle"></i> New Transfer
        </a>
    </div>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card stat-card--primary">
            <div class="stat-card-icon"><i class="las la-arrow-up"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Total Sent</span>
                <span class="stat-value">₦{{ number_format($totalSent, 2) }}</span>
            </div>
            <span class="stat-card-action" style="color:#94a3b8">{{ number_format($sentCount) }} transfers</span>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card stat-card--teal">
            <div class="stat-card-icon"><i class="las la-arrow-down"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Total Received</span>
                <span class="stat-value">₦{{ number_format($totalReceived, 2) }}</span>
            </div>
            <span class="stat-card-action" style="color:#94a3b8">{{ number_format($receivedCount) }} transfers</span>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card stat-card--amber">
            <div class="stat-card-icon"><i class="las la-exchange-alt"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Total Transactions</span>
                <span class="stat-value">{{ number_format($totalCount) }}</span>
            </div>
            <span class="stat-card-action" style="color:#94a3b8">All time</span>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-exchange-alt"></i></div>
            <div>
                <p class="nutry-card-title">Transactions</p>
                <p class="nutry-card-subtitle">Sent and received visa wallet transfers</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body--p0">
        <div class="nutry-table-wrap">
            <table class="nutry-table">
                <thead>
                    <tr>
                        <th>Type / Party</th>
                        <th>Transaction #</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if($transfers->count() > 0)
                        @foreach($transfers as $transfer)
                            <tr>
                                <td>
                                    @if($transfer->sender_id == auth()->id())
                                        <span class="nutry-badge nutry-badge--danger mb-1"><i class="las la-arrow-up"></i> Sent</span>
                                        <div class="ntbl-meta">To: {{ $transfer->receiver->name ?? '—' }}</div>
                                    @else
                                        <span class="nutry-badge nutry-badge--success mb-1"><i class="las la-arrow-down"></i> Received</span>
                                        <div class="ntbl-meta">From: {{ $transfer->sender->name ?? '—' }}</div>
                                    @endif
                                    @if($transfer->notes)
                                        <div class="ntbl-meta mt-1"><i class="las la-sticky-note"></i> {{ Str::limit($transfer->notes, 40) }}</div>
                                    @endif
                                </td>
                                <td><span class="ntbl-mono">{{ $transfer->trx }}</span></td>
                                <td>
                                    <span class="{{ $transfer->sender_id == auth()->id() ? 'ntbl-minus' : 'ntbl-plus' }} fw-bold">
                                        {{ $transfer->sender_id == auth()->id() ? '−' : '+' }}₦{{ number_format($transfer->amount, 2) }}
                                    </span>
                                </td>
                                <td>
                                    {{ $transfer->created_at->format('M d, Y') }}
                                    <div class="ntbl-meta">{{ $transfer->created_at->format('h:i A') }}</div>
                                </td>
                                <td>
                                    <span class="nutry-badge nutry-badge--success">
                                        <i class="las la-check-circle"></i> {{ ucfirst($transfer->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="100%">
                                <div class="nutry-empty">
                                    <div class="nutry-empty-icon"><i class="las la-exchange-alt"></i></div>
                                    <p class="nutry-empty-title">No Transfers Found</p>
                                    <p class="nutry-empty-sub">You haven't made any transfers yet.</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($transfers->hasPages())
    <div class="mt-3">{{ paginateLinks($transfers) }}</div>
@endif

@endsection
