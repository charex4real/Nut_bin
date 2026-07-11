@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-id-card me-2" style="color:#198754"></i>KYC Verification</h1>
        <p class="nutry-page-subtitle">Submit your identity documents to verify your account</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="nutry-alert nutry-alert--info">
            <i class="las la-info-circle"></i>
            <div>Complete your KYC verification to unlock full account features and higher withdrawal limits.</div>
        </div>
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon"><i class="las la-file-alt"></i></div>
                    <div>
                        <p class="nutry-card-title">Identity Verification Form</p>
                        <p class="nutry-card-subtitle">Fill all required fields accurately</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                <form action="{{ route('user.kyc.submit') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <x-viser-form identifier="act" identifierValue="kyc" />
                    <button type="submit" class="nutry-btn nutry-btn--primary w-100 mt-3" style="justify-content:center;padding:13px">
                        <i class="las la-paper-plane"></i> Submit KYC
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
