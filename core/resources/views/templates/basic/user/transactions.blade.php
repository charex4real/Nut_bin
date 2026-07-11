@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Page Header --}}
<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-exchange-alt me-2" style="color:#198754"></i>Transaction History</h1>
        <p class="nutry-page-subtitle">All wallet credits and debits on your account</p>
    </div>
    <div class="nutry-page-actions">
        <button class="nutry-btn nutry-btn--secondary" id="toggleFilter">
            <i class="las la-filter"></i> Filter
        </button>
    </div>
</div>

{{-- Filter Bar --}}
<div class="nutry-filter-bar" id="filterBar" style="display:none">
    <form>
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="nutry-form-label">Transaction Number</label>
                <input class="nutry-form-control" name="search" type="search" value="{{ request()->search }}" placeholder="Search by trx…">
            </div>
            <div class="col-md-3">
                <label class="nutry-form-label">Type</label>
                <select class="nutry-form-control select2" name="trx_type" data-minimum-results-for-search="-1">
                    <option value="">All</option>
                    <option value="+" @selected(request()->trx_type == '+')>Credit (+)</option>
                    <option value="-" @selected(request()->trx_type == '-')>Debit (−)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="nutry-form-label">Remark</label>
                <select class="nutry-form-control select2" name="remark" data-minimum-results-for-search="-1">
                    <option value="">All Remarks</option>
                    @foreach ($remarks as $remark)
                        <option value="{{ $remark->remark }}" @selected(request()->remark == $remark->remark)>{{ __(keyToTitle($remark->remark)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="nutry-btn nutry-btn--primary w-100" type="submit">
                    <i class="las la-search"></i> Search
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Table Card --}}
<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-list"></i></div>
            <div>
                <p class="nutry-card-title">Transactions</p>
                <p class="nutry-card-subtitle">Showing all wallet movements</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body--p0">
        <div class="nutry-table-wrap">
            <table class="nutry-table">
                <thead>
                    <tr>
                        <th>Transaction #</th>
                        <th>Date</th>
                        <th>Amount / Charge</th>
                        <th>Post Balance</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                        <tr>
                            <td><span class="ntbl-mono">{{ $trx->trx }}</span></td>
                            <td>
                                <span class="ntbl-primary">{{ showDateTime($trx->created_at) }}</span>
                                <div class="ntbl-meta">{{ diffForHumans($trx->created_at) }}</div>
                            </td>
                            <td>
                                <span class="fw-bold @if($trx->trx_type == '+') ntbl-plus @else ntbl-minus @endif">
                                    {{ $trx->trx_type }}{{ showAmount($trx->amount) }}
                                </span>
                                @if($trx->charge > 0)
                                    <div class="ntbl-warn">Charge: {{ showAmount($trx->charge) }}</div>
                                @endif
                            </td>
                            <td><span class="ntbl-primary">{{ showAmount($trx->post_balance) }}</span></td>
                            <td><span class="ntbl-meta" style="font-size:13px">{{ __($trx->details) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%">
                                <div class="nutry-empty">
                                    <div class="nutry-empty-icon"><i class="las la-exchange-alt"></i></div>
                                    <p class="nutry-empty-title">No Transactions Yet</p>
                                    <p class="nutry-empty-sub">{{ __($emptyMessage) }}</p>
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

@push('script')
<script>
(function($){
    "use strict";
    $('#toggleFilter').on('click', function() { $('#filterBar').slideToggle(); });
    if ({{ request()->has('search') || request()->has('trx_type') || request()->has('remark') ? 'true' : 'false' }}) {
        $('#filterBar').show();
    }
})(jQuery);
</script>
@endpush
