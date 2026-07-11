@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-arrow-up me-2" style="color:#dc2626"></i>Withdrawal History</h1>
        <p class="nutry-page-subtitle">All your withdrawal requests</p>
    </div>
    <div class="nutry-page-actions">
        <div class="nutry-input-group" style="width:230px">
            <form class="d-flex w-100" style="border:none;background:transparent">
                <input class="nutry-form-control" name="search" type="search"
                    value="{{ request()->search }}" placeholder="Search transactions…" style="border:none;background:transparent">
                <button type="submit" class="nutry-input-group-btn" style="background:transparent;border:none;border-left:1.5px solid #e2e8f0;padding:0 14px;color:#64748b">
                    <i class="las la-search"></i>
                </button>
            </form>
        </div>
        <a class="nutry-btn nutry-btn--primary" href="{{ route('user.withdraw.index') }}">
            <i class="las la-minus-circle"></i> Withdraw Now
        </a>
    </div>
</div>

<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon" style="background:rgba(220,38,38,.1);color:#dc2626"><i class="las la-arrow-up"></i></div>
            <div>
                <p class="nutry-card-title">Withdrawals</p>
                <p class="nutry-card-subtitle">Gateway • Status • Conversion</p>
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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($withdraws as $withdraw)
                        @php
                            $details = [];
                            foreach ($withdraw->withdraw_information as $key => $info) {
                                $details[] = $info;
                                if ($info->type == 'file' && @$info->value) {
                                    $details[$key]->value = route('user.download.attachment', encrypt(getFilePath('verify') . '/' . $info->value));
                                }
                            }
                        @endphp
                        <tr>
                            <td>
                                <span class="ntbl-primary">{{ __(@$withdraw->method->name) }}</span>
                                <div class="ntbl-mono">{{ $withdraw->trx }}</div>
                            </td>
                            <td>
                                {{ showDateTime($withdraw->created_at) }}
                                <div class="ntbl-meta">{{ diffForHumans($withdraw->created_at) }}</div>
                            </td>
                            <td>
                                <span class="ntbl-minus">{{ showAmount($withdraw->amount) }}</span>
                                @if($withdraw->charge > 0)
                                    <div class="ntbl-warn">− {{ showAmount($withdraw->charge) }} charge</div>
                                @endif
                                <div class="ntbl-primary" style="margin-top:2px">{{ showAmount($withdraw->amount - $withdraw->charge) }}</div>
                            </td>
                            <td>
                                <span class="ntbl-meta">1 = {{ showAmount($withdraw->rate, currencyFormat: false) }} {{ __($withdraw->currency) }}</span>
                                <div class="ntbl-primary">{{ showAmount($withdraw->final_amount, currencyFormat: false) }} {{ __($withdraw->currency) }}</div>
                            </td>
                            <td>@php echo $withdraw->statusBadge @endphp</td>
                            <td>
                                <button class="nutry-btn nutry-btn--secondary nutry-btn--sm detailBtn"
                                    data-user_data="{{ json_encode($details) }}"
                                    @if($withdraw->status == Status::PAYMENT_REJECT) data-admin_feedback="{{ $withdraw->admin_feedback }}" @endif>
                                    <i class="las la-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%">
                                <div class="nutry-empty">
                                    <div class="nutry-empty-icon"><i class="las la-arrow-up"></i></div>
                                    <p class="nutry-empty-title">No Withdrawals Found</p>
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

@if($withdraws->hasPages())
    <div class="mt-3">{{ paginateLinks($withdraws) }}</div>
@endif

@endsection

@push('modal')
<div class="modal fade" id="detailModal" role="dialog" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius:14px;border:none;box-shadow:0 8px 40px rgba(0,0,0,.15)">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9;padding:16px 24px">
                <h5 class="modal-title" style="font-weight:700;color:#0f172a">Withdrawal Details</h5>
                <span class="close" data-bs-dismiss="modal" type="button" style="cursor:pointer;font-size:20px;color:#94a3b8"><i class="las la-times"></i></span>
            </div>
            <div class="modal-body" style="padding:20px 24px">
                <ul class="nutry-kyc-list userData"></ul>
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
        var userData = $(this).data('user_data');
        var html = '';
        userData.forEach(element => {
            if (element.type != 'file') {
                html += `<li class="nutry-kyc-item"><span class="nutry-kyc-key">${element.name}</span><span class="nutry-kyc-val">${element.value}</span></li>`;
            } else {
                html += `<li class="nutry-kyc-item"><span class="nutry-kyc-key">${element.name}</span><span class="nutry-kyc-val"><a href="${element.value}" class="nutry-chat-attach-link"><i class="fa-regular fa-file"></i> Attachment</a></span></li>`;
            }
        });
        modal.find('.userData').html(html);
        var adminFeedback = '';
        if ($(this).data('admin_feedback') != undefined) {
            adminFeedback = `<div class="nutry-alert nutry-alert--warning mt-3"><i class="las la-comment-alt"></i><div><strong>Admin Feedback</strong><p class="mb-0 mt-1">${$(this).data('admin_feedback')}</p></div></div>`;
        }
        modal.find('.feedback').html(adminFeedback);
        modal.modal('show');
    });
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function(el){ return new bootstrap.Tooltip(el) });
})(jQuery);
</script>
@endpush
