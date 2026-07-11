@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-layer-group me-2" style="color:#198754"></i>Investment Plans</h1>
        <p class="nutry-page-subtitle">Upgrade your plan to unlock higher earning potential</p>
    </div>
</div>

<div class="row g-4">
    @foreach ($plans as $data)
        <div class="col-xl-4 col-md-6">
            <div class="nutry-plan-card {{ auth()->user()->plan_id == $data->id ? 'nutry-plan-card--active' : '' }}">
                <div class="nutry-plan-card-head {{ auth()->user()->plan_id == $data->id ? 'nutry-plan-card-head--active' : '' }}">
                    @if(auth()->user()->plan_id == $data->id)
                        <div class="nutry-plan-badge">Current Plan</div>
                    @endif
                    <p class="nutry-plan-name">{{ __(strtoupper($data->name)) }}</p>
                    <p class="nutry-plan-price">{{ showAmount($data->price) }}</p>
                </div>
                <div class="nutry-plan-card-body">
                    <div class="nutry-plan-feature">
                        <i class="las la-chart-bar"></i>
                        <span class="nutry-plan-feature-label">Point Value (PV)</span>
                        <span class="nutry-plan-feature-val">{{ getAmount($data->pv) }}</span>
                    </div>
                    <div class="nutry-plan-feature">
                        <i class="las la-user-check"></i>
                        <span class="nutry-plan-feature-label">Direct Referral</span>
                        <span class="nutry-plan-feature-val">{{ showAmount($data->ref_com) }}</span>
                    </div>
                    <div class="nutry-plan-feature">
                        <i class="las la-users"></i>
                        <span class="nutry-plan-feature-label">Indirect Referral</span>
                        <span class="nutry-plan-feature-val">{{ showAmount($data->indirect) }}</span>
                    </div>
                    <div class="nutry-plan-feature">
                        <i class="las la-handshake"></i>
                        <span class="nutry-plan-feature-label">Daily Pairing</span>
                        <span class="nutry-plan-feature-val">{{ $data->pairing_per_day }}</span>
                    </div>
                    <div class="nutry-plan-feature" style="border-top:2px solid #f1f5f9;margin-top:4px;padding-top:14px">
                        <i class="las la-wallet"></i>
                        <span class="nutry-plan-feature-label"><strong>Upgrade Cost</strong></span>
                        <span class="nutry-plan-feature-val" style="color:#198754;font-size:15px">
                            {{ showAmount($data->price - auth()->user()->plan->price) }}
                        </span>
                    </div>
                </div>
                <div class="nutry-plan-card-foot">
                    @if(auth()->user()->plan_id != $data->id)
                        <button class="nutry-btn nutry-btn--primary w-100 __subscribe"
                            data-id="{{ $data->id }}"
                            data-payables="{{ showAmount($data->price - auth()->user()->plan->price) }}"
                            style="justify-content:center;padding:12px">
                            <i class="las la-arrow-circle-up"></i> Upgrade to This Plan
                        </button>
                    @else
                        <div class="nutry-btn nutry-btn--secondary w-100" style="justify-content:center;padding:12px;cursor:default">
                            <i class="las la-check-circle"></i> Your Current Plan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection

@push('modal')
<div class="modal fade" id="subscribe_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 12px 48px rgba(0,0,0,.18)">
            <div class="modal-body" style="padding:32px">
                <div class="text-center mb-4">
                    <div style="width:56px;height:56px;border-radius:50%;background:rgba(25,135,84,.1);color:#198754;font-size:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                        <i class="las la-arrow-circle-up"></i>
                    </div>
                    <h4 style="font-weight:800;color:#0f172a;margin:0 0 8px">Confirm Upgrade</h4>
                    <p style="color:#64748b;font-size:13.5px;margin:0">
                        <strong id="payables"></strong> will be deducted from your wallet.
                    </p>
                </div>
                <form method="post" action="{{ route('user.plan.purchase') }}">
                    @csrf
                    <input type="hidden" id="plan_id" name="plan_id">
                    <div class="d-flex gap-3">
                        <button class="nutry-btn nutry-btn--secondary w-100" data-bs-dismiss="modal" type="button" style="justify-content:center">
                            Cancel
                        </button>
                        <button class="nutry-btn nutry-btn--primary w-100" type="submit" style="justify-content:center">
                            <i class="las la-check"></i> Proceed
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endpush

@push('script')
<script>
'use strict';
(function($) {
    $('.__subscribe').on('click', function(e) {
        let id = $(this).attr('data-id');
        let payable = $(this).attr('data-payables');
        $('#plan_id').val(id);
        $('#payables').text(payable);
        $("#subscribe_modal").modal('show');
    });
})(jQuery)
</script>
@endpush
