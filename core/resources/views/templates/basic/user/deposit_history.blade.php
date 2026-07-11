@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-arrow-down me-2" style="color:#198754"></i>Deposit History</h1>
        <p class="nutry-page-subtitle">All your deposit transactions</p>
    </div>
    <div class="nutry-page-actions">
        <div class="nutry-input-group" style="width:240px">
            <form class="d-flex w-100" style="border:none;background:transparent">
                <input class="nutry-form-control" name="search" type="search"
                    value="{{ request()->search }}" placeholder="Search by transaction…" style="border:none;background:transparent">
                <button type="submit" class="nutry-input-group-btn" style="background:transparent;border:none;border-left:1.5px solid #e2e8f0;padding:0 14px;color:#64748b">
                    <i class="las la-search"></i>
                </button>
            </form>
        </div>
        <a class="nutry-btn nutry-btn--primary" href="{{ route('user.deposit.index') }}">
            <i class="las la-plus-circle"></i> Deposit Now
        </a>
    </div>
</div>

<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-file-invoice-dollar"></i></div>
            <div>
                <p class="nutry-card-title">Deposits</p>
                <p class="nutry-card-subtitle">Gateway • Transaction • Status</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body--p0">
        <div class="nutry-table-wrap">
            <table class="nutry-table">
                <thead>
                    <tr>
                        <th>Gateway / Transaction</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Conversion</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deposits as $deposit)
                        <tr>
                            <td>
                                <span class="ntbl-primary">
                                    @if($deposit->method_code < 5000)
                                        {{ __(@$deposit->gateway->name) }}
                                    @else
                                        Google Pay
                                    @endif
                                </span>
                                <div class="ntbl-mono">{{ $deposit->trx }}</div>
                            </td>
                            <td>
                                {{ showDateTime($deposit->created_at) }}
                                <div class="ntbl-meta">{{ diffForHumans($deposit->created_at) }}</div>
                            </td>
                            <td>
                                <span class="ntbl-plus">{{ showAmount($deposit->amount) }}</span>
                                @if($deposit->charge > 0)
                                    <div class="ntbl-warn">+ {{ showAmount($deposit->charge) }} charge</div>
                                @endif
                                <div class="ntbl-primary" style="margin-top:2px">{{ showAmount($deposit->amount + $deposit->charge) }}</div>
                            </td>
                            <td>
                                <span class="ntbl-meta">1 = {{ showAmount($deposit->rate, currencyFormat: false) }} {{ __($deposit->method_currency) }}</span>
                                <div class="ntbl-primary">{{ showAmount($deposit->final_amount, currencyFormat: false) }} {{ __($deposit->method_currency) }}</div>
                            </td>
                            <td>@php echo $deposit->statusBadge @endphp</td>
                            @php
                                $details = [];
                                if ($deposit->method_code >= 1000 && $deposit->method_code <= 5000) {
                                    foreach (@$deposit->detail ?? [] as $key => $info) {
                                        $details[] = $info;
                                        if (@$info->type == 'file' && @$info->value) {
                                            @$details[$key]->value = route('user.download.attachment', encrypt(getFilePath('verify') . '/' . @$info->value));
                                        }
                                    }
                                }
                            @endphp
                            <td>
                                @if($deposit->method_code >= 1000 && $deposit->method_code <= 5000)
                                    <button class="nutry-btn nutry-btn--secondary nutry-btn--sm detailBtn"
                                        data-info="{{ json_encode($details) }}"
                                        @if($deposit->status == Status::PAYMENT_REJECT) data-admin_feedback="{{ $deposit->admin_feedback }}" @endif>
                                        <i class="las la-eye"></i>
                                    </button>
                                @else
                                    <span class="nutry-badge nutry-badge--success"><i class="las la-check"></i> Auto</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%">
                                <div class="nutry-empty">
                                    <div class="nutry-empty-icon"><i class="las la-arrow-down"></i></div>
                                    <p class="nutry-empty-title">No Deposits Found</p>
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

@if($deposits->hasPages())
    <div class="mt-3">{{ paginateLinks($deposits) }}</div>
@endif

@endsection

@push('modal')
<div class="modal fade" id="detailModal" role="dialog" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius:14px;border:none;box-shadow:0 8px 40px rgba(0,0,0,.15)">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9;padding:16px 24px">
                <h5 class="modal-title" style="font-weight:700;color:#0f172a">Deposit Details</h5>
                <span class="close" data-bs-dismiss="modal" type="button" style="cursor:pointer;font-size:20px;color:#94a3b8"><i class="las la-times"></i></span>
            </div>
            <div class="modal-body" style="padding:20px 24px">
                <ul class="nutry-kyc-list userData mb-2"></ul>
                <div class="feedback"></div>
            </div>
        </div>
    </div>
</div>
@endpush

@push('script')
<script>
(function($){
    "use strict";
    $('.detailBtn').on('click', function() {
        var modal = $('#detailModal');
        var userData = $(this).data('info');
        var html = '';
        if (userData) {
            userData.forEach(element => {
                if (element.type != 'file') {
                    html += `<li class="nutry-kyc-item"><span class="nutry-kyc-key">${element.name}</span><span class="nutry-kyc-val">${element.value}</span></li>`;
                } else {
                    html += `<li class="nutry-kyc-item"><span class="nutry-kyc-key">${element.name}</span><span class="nutry-kyc-val"><a href="${element.value}" class="nutry-chat-attach-link"><i class="fa-regular fa-file"></i> Attachment</a></span></li>`;
                }
            });
        }
        modal.find('.userData').html(html);
        var adminFeedback = '';
        if ($(this).data('admin_feedback') != undefined) {
            adminFeedback = `<div class="nutry-alert nutry-alert--warning mt-3"><i class="las la-comment-alt"></i><div><strong>Admin Feedback</strong><p class="mb-0 mt-1">${$(this).data('admin_feedback')}</p></div></div>`;
        }
        modal.find('.feedback').html(adminFeedback);
        modal.modal('show');
    });
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title],[data-title],[data-bs-title]'))
    tooltipTriggerList.map(function(el){ return new bootstrap.Tooltip(el) });
})(jQuery);
</script>
@endpush
