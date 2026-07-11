@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-chart-bar me-2" style="color:#198754"></i>PV Log</h1>
        <p class="nutry-page-subtitle">Point Value history for binary ranking</p>
    </div>
</div>

<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-sitemap"></i></div>
            <div>
                <p class="nutry-card-title">Point Value Transactions</p>
                <p class="nutry-card-subtitle">All PV credits and debits across your legs</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body--p0">
        <div class="nutry-table-wrap">
            <table class="nutry-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>PV Amount</th>
                        <th>Leg</th>
                        <th>Detail</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $key => $data)
                        <tr>
                            <td><span class="ntbl-meta">{{ $logs->firstItem() + $key }}</span></td>
                            <td>
                                <strong class="{{ $data->trx_type == '+' ? 'ntbl-plus' : 'ntbl-minus' }}">
                                    {{ $data->trx_type == '+' ? '+' : '−' }}{{ getAmount($data->amount) }}
                                </strong>
                            </td>
                            <td>
                                @if($data->position == 1)
                                    <span class="nutry-badge nutry-badge--primary"><i class="las la-arrow-left"></i> Left</span>
                                @else
                                    <span class="nutry-badge nutry-badge--info"><i class="las la-arrow-right"></i> Right</span>
                                @endif
                            </td>
                            <td><span class="ntbl-meta" style="font-size:13px">{{ $data->details }}</span></td>
                            <td>{{ $data->created_at != '' ? date('d/m/y g:i A', strtotime($data->created_at)) : __('Not Assigned') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%">
                                <div class="nutry-empty">
                                    <div class="nutry-empty-icon"><i class="las la-chart-bar"></i></div>
                                    <p class="nutry-empty-title">No PV Entries</p>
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

@if($logs->hasPages())
    <div class="mt-3">{{ paginateLinks($logs) }}</div>
@endif

@endsection
