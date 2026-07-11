@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-shield-alt me-2" style="color:#198754"></i>Two-Factor Authentication</h1>
        <p class="nutry-page-subtitle">Secure your account with Google Authenticator</p>
    </div>
</div>

<div class="row justify-content-center gy-4">
    @if(!auth()->user()->ts)
        {{-- Setup Card --}}
        <div class="col-md-6">
            <div class="nutry-card">
                <div class="nutry-card-header">
                    <div class="nutry-card-header-left">
                        <div class="nutry-card-header-icon"><i class="las la-qrcode"></i></div>
                        <div>
                            <p class="nutry-card-title">Add Your Account</p>
                            <p class="nutry-card-subtitle">Scan QR or enter setup key in the app</p>
                        </div>
                    </div>
                </div>
                <div class="nutry-card-body">
                    <div class="nutry-qr-center">
                        <img src="{{ $qrCodeUrl }}" alt="2FA QR Code">
                    </div>
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Setup Key</label>
                        <div class="nutry-ref-box">
                            <input type="text" class="referralURL" value="{{ $secret }}" readonly>
                            <button type="button" id="copyBoard"><i class="fas fa-copy"></i> Copy</button>
                        </div>
                    </div>
                    <div class="nutry-alert nutry-alert--info">
                        <i class="las la-info-circle"></i>
                        <div>
                            <strong>How to set up:</strong>
                            <p class="mb-0 mt-1" style="font-size:13px">Google Authenticator is a multifactor app for mobile devices.
                            Install it on your phone, scan the QR code or enter the setup key, then verify below.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Enable / Disable Card --}}
    <div class="col-md-6">
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon" style="{{ auth()->user()->ts ? 'background:rgba(220,38,38,.1);color:#dc2626' : '' }}">
                        <i class="las la-{{ auth()->user()->ts ? 'unlock' : 'lock' }}"></i>
                    </div>
                    <div>
                        <p class="nutry-card-title">{{ auth()->user()->ts ? 'Disable 2FA Security' : 'Enable 2FA Security' }}</p>
                        <p class="nutry-card-subtitle">Enter the 6-digit OTP from your authenticator app</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                @if(auth()->user()->ts)
                    <form action="{{ route('user.twofactor.disable') }}" method="POST">
                        @csrf
                        <input type="hidden" name="key" value="{{ $secret }}">
                        <div class="nutry-form-group">
                            <label class="nutry-form-label">Google Authenticator OTP</label>
                            <input type="text" class="nutry-form-control" name="code" required
                                placeholder="Enter 6-digit code" autocomplete="one-time-code">
                        </div>
                        <button type="submit" class="nutry-btn nutry-btn--danger w-100" style="justify-content:center;padding:13px">
                            <i class="las la-unlock"></i> Disable 2FA
                        </button>
                    </form>
                @else
                    <form action="{{ route('user.twofactor.enable') }}" method="POST">
                        @csrf
                        <input type="hidden" name="key" value="{{ $secret }}">
                        <div class="nutry-form-group">
                            <label class="nutry-form-label">Google Authenticator OTP</label>
                            <input type="text" class="nutry-form-control" name="code" required
                                placeholder="Enter 6-digit code" autocomplete="one-time-code">
                        </div>
                        <button type="submit" class="nutry-btn nutry-btn--primary w-100" style="justify-content:center;padding:13px">
                            <i class="las la-shield-alt"></i> Enable 2FA
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
(function($){
    "use strict";
    $('#copyBoard').on('click', function() {
        var copyText = document.querySelector(".referralURL");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
        copyText.blur();
        var btn = this;
        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        setTimeout(() => btn.innerHTML = orig, 1500);
    });
})(jQuery);
</script>
@endpush
