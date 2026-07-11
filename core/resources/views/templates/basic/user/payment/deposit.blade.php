@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-plus-circle me-2" style="color:#198754"></i>Deposit Funds</h1>
        <p class="nutry-page-subtitle">Choose a payment method and add money to your wallet</p>
    </div>
    <div class="nutry-page-actions">
        <a class="nutry-btn nutry-btn--secondary" href="{{ route('user.deposit.history') }}">
            <i class="las la-history"></i> Deposit History
        </a>
    </div>
</div>

<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-credit-card"></i></div>
            <div>
                <p class="nutry-card-title">Deposit Request</p>
                <p class="nutry-card-subtitle">Funds grow safely through our secure deposit process</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body">
        <form action="{{ route('user.deposit.insert') }}" method="post" class="deposit-form">
            @csrf
            <input type="hidden" name="currency">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <div class="payment-system-list is-scrollable gateway-option-list">
                        @foreach ($gatewayCurrency as $data)
                            <label for="{{ titleToKey($data->name) }}"
                                class="payment-item @if($loop->index > 4) d-none @endif gateway-option">
                                <div class="payment-item__info">
                                    <span class="payment-item__check"></span>
                                    <span class="payment-item__name">{{ __($data->name) }}</span>
                                </div>
                                <div class="payment-item__thumb">
                                    <img class="payment-item__thumb-img"
                                        src="{{ getImage(getFilePath('gateway') . '/' . $data->method->image) }}"
                                        alt="{{ $data->name }}">
                                </div>
                                <input class="payment-item__radio gateway-input" id="{{ titleToKey($data->name) }}" hidden
                                    data-gateway='@json($data)' type="radio" name="gateway" value="{{ $data->method_code }}"
                                    @if(old('gateway')) @checked(old('gateway') == $data->method_code) @else @checked($loop->first) @endif
                                    data-min-amount="{{ showAmount($data->min_amount) }}"
                                    data-max-amount="{{ showAmount($data->max_amount) }}">
                            </label>
                        @endforeach
                        @if($gatewayCurrency->count() > 4)
                            <button type="button" class="payment-item__btn more-gateway-option mt-3">
                                <p class="payment-item__btn-text">@lang('Show All Payment Options')</p>
                                <span class="payment-item__btn__icon"><i class="fas fa-chevron-down"></i></span>
                            </button>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="nutry-card" style="box-shadow:none;border:1.5px solid #f1f5f9;margin-bottom:0">
                        <div class="nutry-card-body">
                            <div class="nutry-form-group">
                                <label class="nutry-form-label">Deposit Amount</label>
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
                                        <span data-bs-toggle="tooltip" title="@lang('Processing charge for payment gateways')" class="proccessing-fee-info ms-1" style="color:#94a3b8"><i class="las la-info-circle"></i></span>
                                    </span>
                                    <span class="nutry-info-val ntbl-warn"><span class="processing-fee">0.00</span> {{ __(gs('cur_text')) }}</span>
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
                                    <span class="nutry-info-key">Total Payable</span>
                                    <span class="nutry-info-val ntbl-plus"><span class="final-amount">0.00</span> {{ __(gs('cur_text')) }}</span>
                                </li>
                            </ul>

                            <div class="crypto-message d-none nutry-alert nutry-alert--info mt-3" style="font-size:12px;padding:10px 14px">
                                <i class="las la-info-circle"></i>
                                Conversion with <span class="gateway-currency"></span> — final value shown on next step.
                            </div>

                            <button type="submit" class="nutry-btn nutry-btn--primary w-100 mt-4" disabled style="justify-content:center;padding:13px">
                                <i class="las la-lock"></i> Confirm Deposit
                            </button>
                            <p class="nutry-form-hint text-center mt-2">Ensuring your funds grow safely through our secure deposit process.</p>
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
        let processingFeeInfo = `${parseFloat(gateway.percent_charge).toFixed(2)}% with ${parseFloat(gateway.fixed_charge).toFixed(2)} {{ __(gs('cur_text')) }} charge for payment gateway processing fees`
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
        let totalAmount = parseFloat((amount || 0) + totalPercentCharge + fixedCharge);
        $(".final-amount").text(totalAmount.toFixed(2));
        $(".processing-fee").text(totalCharge.toFixed(2));
        $("input[name=currency]").val(gateway.currency);
        $(".gateway-currency").text(gateway.currency);
        if (amount < Number(gateway.min_amount) || amount > Number(gateway.max_amount)) {
            $(".deposit-form button[type=submit]").attr('disabled', true);
        } else {
            $(".deposit-form button[type=submit]").removeAttr('disabled');
        }
        if (gateway.currency != "{{ gs('cur_text') }}" && gateway.method.crypto != 1) {
            $('.deposit-form').addClass('adjust-height');
            $(".gateway-conversion, .conversion-currency").removeClass('d-none');
            $(".gateway-conversion").find('.nutry-info-val').html(
                `1 {{ __(gs('cur_text')) }} = <span class="rate">${parseFloat(gateway.rate).toFixed(2)}</span> <span class="method_currency">${gateway.currency}</span>`
            );
            $('.in-currency').text(parseFloat(totalAmount * gateway.rate).toFixed(gateway.method.crypto == 1 ? 8 : 2));
        } else {
            $(".gateway-conversion, .conversion-currency").addClass('d-none');
            $('.deposit-form').removeClass('adjust-height');
        }
        if (gateway.method.crypto == 1) {
            $('.crypto-message').removeClass('d-none');
        } else {
            $('.crypto-message').addClass('d-none');
        }
    }

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function(el) { return new bootstrap.Tooltip(el) });
    $('.gateway-input').change();
})(jQuery);
</script>
@endpush
