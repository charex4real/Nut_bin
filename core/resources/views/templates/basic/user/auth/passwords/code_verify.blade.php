@extends($activeTemplate.'layouts.app1')

@push('style')
<style>
/* ── Code Verification Page ── */
*, *::before, *::after { box-sizing: border-box; }

body { margin: 0; padding: 0; }

.code-verify-wrap {
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    font-family: 'Inter', sans-serif;
}

/* Left panel — brand */
.code-verify-left {
    flex: 1;
    background: linear-gradient(135deg, #198754 0%, #12715d 50%, #0d5c36 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 48px;
    position: relative;
    overflow: hidden;
}

.code-verify-left::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        radial-gradient(circle at 20% 20%, rgba(255,255,255,.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(13,92,54,.25) 0%, transparent 50%);
    pointer-events: none;
}

.code-verify-left::after {
    content: '';
    position: absolute;
    width: 420px; height: 420px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.1);
    top: -80px; right: -120px;
    pointer-events: none;
}

.code-verify-deco-ring {
    position: absolute;
    width: 280px; height: 280px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.08);
    bottom: -60px; left: -80px;
    pointer-events: none;
}

.code-verify-logo {
    max-height: 72px;
    width: auto;
    object-fit: contain;
    margin-bottom: 40px;
    position: relative;
}

.code-verify-headline {
    font-size: 36px;
    font-weight: 800;
    color: #ffffff;
    text-align: center;
    margin: 0 0 16px;
    line-height: 1.2;
    position: relative;
}

.code-verify-headline span { 
    color: #b8efb4;
    display: block;
}

.code-verify-sub {
    font-size: 15px;
    color: rgba(255,255,255,.8);
    text-align: center;
    margin: 0 0 48px;
    position: relative;
    max-width: 280px;
}

.code-verify-features {
    display: flex;
    flex-direction: column;
    gap: 16px;
    position: relative;
}

.code-verify-feature {
    display: flex;
    align-items: center;
    gap: 12px;
}

.code-verify-feature i {
    width: 36px;
    height: 36px;
    background: rgba(255,255,255,.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #b8efb4;
    font-size: 16px;
}

.code-verify-feature-text {
    font-size: 13px;
    color: rgba(255,255,255,.85);
    font-weight: 500;
}

/* Right panel — form */
.code-verify-right {
    flex: 1;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 48px;
}

.code-form-card {
    width: 100%;
    max-width: 380px;
}

.code-form-title {
    font-size: 28px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 8px;
}

.code-form-sub {
    font-size: 14px;
    color: #64748b;
    margin: 0 0 12px;
    line-height: 1.5;
}

.code-email-display {
    font-size: 13px;
    color: #198754;
    font-weight: 600;
    margin-bottom: 24px;
    background: rgba(25,135,84,.08);
    padding: 12px 16px;
    border-radius: 8px;
    border-left: 3px solid #198754;
}

.code-form-group { margin-bottom: 24px; }

.code-form-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: #475569;
    margin-bottom: 8px;
}

.verification-code-wrapper {
    width: 100%;
}

.verification-code-inputs {
    display: flex;
    gap: 8px;
    justify-content: center;
    margin-bottom: 24px;
}

.verification-code-inputs input {
    width: 50px;
    height: 50px;
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    background: #fff;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}

.verification-code-inputs input:focus {
    border-color: #198754;
    box-shadow: 0 0 0 3px rgba(25,135,84,.12);
}

.verification-code-inputs input::placeholder {
    color: #cbd5e1;
}

.code-submit-btn {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    background: linear-gradient(135deg, #198754, #157347);
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .4px;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(25,135,84,.3);
    transition: transform .18s, box-shadow .18s;
    font-family: 'Inter', sans-serif;
}

.code-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(25,135,84,.4);
}

.code-submit-btn:active { 
    transform: translateY(0); 
}

.code-resend-link {
    display: block;
    text-align: center;
    color: #198754;
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    margin-top: 20px;
    transition: color .2s;
}

.code-resend-link:hover {
    color: #157347;
    text-decoration: underline;
}

.code-help-text {
    text-align: center;
    font-size: 12px;
    color: #64748b;
    margin-top: 16px;
    line-height: 1.5;
}

.code-alert {
    border-radius: 10px;
    border: none;
    padding: 14px 16px;
    margin-bottom: 24px;
    font-size: 13px;
}

.code-alert-danger {
    background: rgba(220,38,38,.08);
    color: #dc2626;
    border-left: 3px solid #dc2626;
}

.code-alert-info {
    background: rgba(59,130,246,.08);
    color: #2563eb;
    border-left: 3px solid #2563eb;
}

/* Loading animation */
.code-btn-loading {
    position: relative;
    color: transparent !important;
}

.code-btn-loading::after {
    content: '';
    position: absolute;
    width: 18px;
    height: 18px;
    top: 50%;
    left: 50%;
    margin: -9px 0 0 -9px;
    border: 2px solid transparent;
    border-top: 2px solid #ffffff;
    border-radius: 50%;
    animation: code-spin .8s linear infinite;
}

@keyframes code-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 900px) {
    .code-verify-left { display: none; }
    .code-verify-right {
        width: 100%;
        padding: 48px 24px;
        background: linear-gradient(135deg, #198754 0%, #12715d 40%, #0d5c36 100%);
    }
    .code-form-card { max-width: 420px; }
    .code-form-title, .code-form-sub { color: #f1f5f9; }
    .code-form-sub { color: rgba(255,255,255,.75); }
    .code-form-label { color: rgba(255,255,255,.7); }
    .verification-code-inputs input { background: rgba(255,255,255,.95); }
    .code-resend-link { color: #b8efb4; }
    .code-help-text { color: rgba(255,255,255,.7); }
    .code-email-display { background: rgba(255,255,255,.1); color: #b8efb4; border-left-color: #b8efb4; }
}

@media (max-width: 480px) {
    .code-verify-right { padding: 36px 20px; }
    .code-verify-left { padding: 40px 24px; }
    .code-verify-headline { font-size: 28px; }
    .verification-code-inputs {
        gap: 6px;
    }
    .verification-code-inputs input {
        width: 45px;
        height: 45px;
        font-size: 20px;
    }
}
</style>
@endpush

@section('panel')
<div class="code-verify-wrap">

    {{-- Left: Brand panel --}}
    <div class="code-verify-left">
        <div class="code-verify-deco-ring"></div>
        <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="code-verify-logo">
        <h1 class="code-verify-headline">
            Verify Your<br><span>Email</span>
        </h1>
        <p class="code-verify-sub">Check your inbox for a verification code</p>
        <div class="code-verify-features">
            <div class="code-verify-feature">
                <i class="las la-envelope"></i>
                <span class="code-verify-feature-text">Code Sent to Email</span>
            </div>
            <div class="code-verify-feature">
                <i class="las la-clock"></i>
                <span class="code-verify-feature-text">Valid for 30 Minutes</span>
            </div>
            <div class="code-verify-feature">
                <i class="las la-lock"></i>
                <span class="code-verify-feature-text">Secure Verification</span>
            </div>
        </div>
    </div>

    {{-- Right: Form panel --}}
    <div class="code-verify-right">
        <div class="code-form-card">
            <h2 class="code-form-title">Enter Verification Code</h2>
            <p class="code-form-sub">A 6-digit code has been sent to your email</p>
            
            <div class="code-email-display">
                <i class="las la-envelope me-1"></i> {{ showEmailAddress($email) }}
            </div>

            @if ($errors->any())
                <div class="code-alert code-alert-danger">
                    <i class="las la-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('user.password.verify.code') }}" method="POST" id="codeForm" class="submit-form">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="code-form-group">
                    <label class="code-form-label">Verification Code</label>
                    @include($activeTemplate.'partials.verification_code')
                </div>

                <button type="submit" class="code-submit-btn" id="submitBtn">
                    <i class="las la-check-circle me-2"></i>VERIFY CODE
                </button>
            </form>

            <div class="code-help-text">
                <p style="margin: 0 0 8px;">Didn't receive a code?</p>
                <a href="{{ route('user.password.request') }}" class="code-resend-link">
                    <i class="las la-redo-alt me-1"></i>Send Code Again
                </a>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const codeForm = document.getElementById('codeForm');
    const submitBtn = document.getElementById('submitBtn');

    // Auto-focus on first input
    const firstInput = document.querySelector('.verification-code-inputs input:first-child');
    if (firstInput) {
        firstInput.focus();
    }

    if (codeForm) {
        codeForm.addEventListener('submit', function() {
            submitBtn.classList.add('code-btn-loading');
            submitBtn.disabled = true;
        });
    }
});
</script>
@endsection
