@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-minus-circle me-2" style="color:#dc2626"></i>Withdraw Funds</h1>
        <p class="nutry-page-subtitle">Select a method and enter your withdrawal amount</p>
    </div>
    <div class="nutry-page-actions">
        <a class="nutry-btn nutry-btn--secondary" href="{{ route('user.withdraw.history') }}">
            <i class="las la-history"></i> Withdraw History
        </a>
    </div>
</div>

<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon" style="background:rgba(220,38,38,.1);color:#dc2626"><i class="las la-university"></i></div>
            <div>
                <p class="nutry-card-title">Withdrawal Request</p>
                <p class="nutry-card-subtitle">Safely withdraw your funds via your preferred method</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body">
        <form action="{{ route('user.withdraw.money') }}" method="post" class="withdraw-form">
            @csrf
            <div class="row gy-4">
                <div class="col-lg-6">
                    <div class="payment-system-list is-scrollable gateway-option-list">
                        @foreach ($withdrawMethod as $data)
                            <label for="{{ titleToKey($data->name) }}"
                                class="payment-item @if($loop->index > 4) d-none @endif gateway-option">
                                <div class="payment-item__info">
                                    <span class="payment-item__check"></span>
                                    <span class="payment-item__name">{{ __($data->name) }}</span>
                                </div>
                                <div class="payment-item__thumb">
                                    <img class="payment-item__thumb-img"
                                        src="{{ getImage(getFilePath('withdrawMethod') . '/' . $data->image) }}"
                                        alt="{{ $data->name }}">
                                </div>
                                <input class="payment-item__radio gateway-input" id="{{ titleToKey($data->name) }}" hidden
                                    data-gateway='@json($data)' type="radio" name="method_code" value="{{ $data->id }}"
                                    @if(old('method_code')) @checked(old('method_code') == $data->id) @else @checked($loop->first) @endif
                                    data-min-amount="{{ showAmount($data->min_limit) }}"
                                    data-max-amount="{{ showAmount($data->max_limit) }}">
                            </label>
                        @endforeach
                        @if($withdrawMethod->count() > 4)
                            <button type="button" class="payment-item__btn more-gateway-option">
                                <p class="payment-item__btn-text">@lang('Show All Options')</p>
                                <span class="payment-item__btn__icon"><i class="fas fa-chevron-down"></i></span>
                            </button>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="nutry-card" style="box-shadow:none;border:1.5px solid #f1f5f9;margin-bottom:0">
                        <div class="nutry-card-body">
                            {{-- Amount input --}}
                            <div class="nutry-form-group">
                                <label class="nutry-form-label">Amount</label>
                                <div class="nutry-input-group">
                                    <span class="nutry-input-group-text">{{ gs('cur_sym') }}</span>
                                    <input type="text" class="nutry-form-control amount" name="amount"
                                        placeholder="0.00" value="{{ old('amount') }}" autocomplete="off">
                                </div>
                            </div>

                            <div class="nutry-divider"><span>Summary</span></div>

                            <ul class="nutry-info-list">
                                <li class="nutry-info-row">
                                    <span class="nutry-info-key">Limit</span>
                                    <span class="nutry-info-val gateway-limit">—</span>
                                </li>
                                <li class="nutry-info-row">
                                    <span class="nutry-info-key">
                                        Processing Charge
                                        <span data-bs-toggle="tooltip" title="@lang('Processing charge for withdraw method')" class="proccessing-fee-info ms-1" style="color:#94a3b8"><i class="las la-info-circle"></i></span>
                                    </span>
                                    <span class="nutry-info-val ntbl-warn">{{ gs('cur_sym') }}<span class="processing-fee">0.00</span> {{ __(gs('cur_text')) }}</span>
                                </li>
                                <li class="nutry-info-row gateway-conversion d-none">
                                    <span class="nutry-info-key">Conversion</span>
                                    <span class="nutry-info-val"></span>
                                </li>
                                <li class="nutry-info-row conversion-currency d-none">
                                    <span class="nutry-info-key">In <span class="gateway-currency"></span></span>
                                    <span class="nutry-info-val in-currency"></span>
                                </li>
                                <li class="nutry-info-row nutry-info-row--total">
                                    <span class="nutry-info-key">Receivable</span>
                                    <span class="nutry-info-val ntbl-plus">{{ gs('cur_sym') }}<span class="final-amount">0.00</span> {{ __(gs('cur_text')) }}</span>
                                </li>
                            </ul>

                            <button type="submit" class="nutry-btn nutry-btn--primary w-100 mt-4" disabled style="justify-content:center;padding:13px">
                                <i class="las la-paper-plane"></i> Confirm Withdrawal
                            </button>
                            <p class="nutry-form-hint text-center mt-2">Funds are processed securely via your selected method.</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('script')
<script>
"use strict";
(function($) {
    var amount = parseFloat($('.amount').val() || 0);
    var gateway, minAmount, maxAmount;

    $('.amount').on('input', function(e) {
        amount = parseFloat($(this).val());
        if (!amount) amount = 0;
        calculation();
    });

    $('.gateway-input').on('change', function(e) { gatewayChange(); });

    function gatewayChange() {
        let gatewayElement = $('.gateway-input:checked');
        gateway = gatewayElement.data('gateway');
        minAmount = gatewayElement.data('min-amount');
        maxAmount = gatewayElement.data('max-amount');
        let processingFeeInfo = `${parseFloat(gateway.percent_charge).toFixed(2)}% with ${parseFloat(gateway.fixed_charge).toFixed(2)} {{ __(gs('cur_text')) }} charge for processing fees`
        $(".proccessing-fee-info").attr("data-bs-original-title", processingFeeInfo);
        calculation();
    }

    gatewayChange();

    $(".more-gateway-option").on("click", function(e) {
        let paymentList = $(".gateway-option-list");
        paymentList.find(".gateway-option").removeClass("d-none");
        $(this).addClass('d-none');
        paymentList.animate({ scrollTop: (paymentList.height() - 60) }, 'slow');
    });

    function calculation() {
        if (!gateway) return;
        $(".gateway-limit").text(minAmount + " - " + maxAmount);
        let percentCharge = 0, fixedCharge = 0, totalPercentCharge = 0;
        if (amount) {
            percentCharge = parseFloat(gateway.percent_charge);
            fixedCharge = parseFloat(gateway.fixed_charge);
            totalPercentCharge = parseFloat(amount / 100 * percentCharge);
        }
        let totalCharge = parseFloat(totalPercentCharge + fixedCharge);
        let totalAmount = parseFloat((amount || 0) - totalPercentCharge - fixedCharge);
        $(".final-amount").text(totalAmount.toFixed(2));
        $(".processing-fee").text(totalCharge.toFixed(2));
        $("input[name=currency]").val(gateway.currency);
        $(".gateway-currency").text(gateway.currency);
        if (amount < Number(gateway.min_limit) || amount > Number(gateway.max_limit)) {
            $(".withdraw-form button[type=submit]").attr('disabled', true);
        } else {
            $(".withdraw-form button[type=submit]").removeAttr('disabled');
        }
        if (gateway.currency != "{{ gs('cur_text') }}") {
            $('.withdraw-form').addClass('adjust-height');
            $(".gateway-conversion, .conversion-currency").removeClass('d-none');
            $(".gateway-conversion").find('.nutry-info-val').html(
                `1 {{ __(gs('cur_text')) }} = <span class="rate">${parseFloat(gateway.rate).toFixed(2)}</span> <span class="method_currency">${gateway.currency}</span>`
            );
            $('.in-currency').text(parseFloat(totalAmount * gateway.rate).toFixed(2));
        } else {
            $(".gateway-conversion, .conversion-currency").addClass('d-none');
            $('.withdraw-form').removeClass('adjust-height');
        }
    }

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function(el) { return new bootstrap.Tooltip(el) });
    $('.gateway-input').change();
})(jQuery);
</script>
@endpush
