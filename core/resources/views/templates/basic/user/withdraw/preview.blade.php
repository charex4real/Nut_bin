@extends($activeTemplate.'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-arrow-up me-2" style="color:#dc2626"></i>Confirm Withdrawal</h1>
        <p class="nutry-page-subtitle">Review and submit your withdrawal via {{ $withdraw->method->name }}</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="nutry-alert nutry-alert--info">
            <i class="las la-info-circle"></i>
            <div>
                You are requesting <strong>{{ showAmount($withdraw->amount) }}</strong> for withdrawal.
                The admin will send you <strong style="color:#15803d">{{ showAmount($withdraw->final_amount, currencyFormat: false) }} {{ $withdraw->currency }}</strong> to your account.
            </div>
        </div>

        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon" style="background:rgba(220,38,38,.1);color:#dc2626"><i class="las la-university"></i></div>
                    <div>
                        <p class="nutry-card-title">{{ $withdraw->method->name }}</p>
                        <p class="nutry-card-subtitle">Withdrawal Details Form</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                <form action="{{ route('user.withdraw.submit') }}" class="disableSubmission" method="post" enctype="multipart/form-data">
                    @csrf
                    @if($withdraw->method->description)
                        <div class="nutry-alert nutry-alert--warning mb-4">
                            <i class="las la-exclamation-circle"></i>
                            <div>{!! $withdraw->method->description !!}</div>
                        </div>
                    @endif

                    <x-viser-form identifier="id" identifierValue="{{ $withdraw->method->form_id }}" />

                    @if(auth()->user()->ts)
                        <div class="nutry-form-group">
                            <label class="nutry-form-label">Google Authenticator Code</label>
                            <input type="text" name="authenticator_code" class="nutry-form-control" required>
                        </div>
                    @endif

                    <button type="submit" class="nutry-btn nutry-btn--primary w-100 mt-2" style="justify-content:center;padding:13px">
                        <i class="las la-paper-plane"></i> Submit Withdrawal
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
