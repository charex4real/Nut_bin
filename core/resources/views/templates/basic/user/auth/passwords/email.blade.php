@extends($activeTemplate . 'layouts.app1')

@push('style')
<style>
/* ── Password Reset Email Page ── */
*, *::before, *::after { box-sizing: border-box; }

body { margin: 0; padding: 0; }

.pwd-reset-wrap {
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    font-family: 'Inter', sans-serif;
}

/* Left panel — brand */
.pwd-reset-left {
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

.pwd-reset-left::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        radial-gradient(circle at 20% 20%, rgba(255,255,255,.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(13,92,54,.25) 0%, transparent 50%);
    pointer-events: none;
}

.pwd-reset-left::after {
    content: '';
    position: absolute;
    width: 420px; height: 420px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.1);
    top: -80px; right: -120px;
    pointer-events: none;
}

.pwd-deco-ring {
    position: absolute;
    width: 280px; height: 280px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.08);
    bottom: -60px; left: -80px;
    pointer-events: none;
}

.pwd-reset-logo {
    max-height: 72px;
    width: auto;
    object-fit: contain;
    margin-bottom: 40px;
    position: relative;
}

.pwd-reset-headline {
    font-size: 36px;
    font-weight: 800;
    color: #ffffff;
    text-align: center;
    margin: 0 0 16px;
    line-height: 1.2;
    position: relative;
}

.pwd-reset-headline span { 
    color: #b8efb4;
    display: block;
}

.pwd-reset-sub {
    font-size: 15px;
    color: rgba(255,255,255,.8);
    text-align: center;
    margin: 0 0 48px;
    position: relative;
    max-width: 280px;
}

.pwd-reset-features {
    display: flex;
    flex-direction: column;
    gap: 16px;
    position: relative;
}

.pwd-reset-feature {
    display: flex;
    align-items: center;
    gap: 12px;
}

.pwd-reset-feature i {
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

.pwd-reset-feature-text {
    font-size: 13px;
    color: rgba(255,255,255,.85);
    font-weight: 500;
}

/* Right panel — form */
.pwd-reset-right {
    flex: 1;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 48px;
}

.pwd-form-card {
    width: 100%;
    max-width: 380px;
}

.pwd-form-title {
    font-size: 28px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 8px;
}

.pwd-form-sub {
    font-size: 14px;
    color: #64748b;
    margin: 0 0 24px;
    line-height: 1.5;
}

.pwd-form-group { margin-bottom: 22px; }

.pwd-form-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: #475569;
    margin-bottom: 8px;
}

.pwd-form-control {
    width: 100%;
    padding: 13px 16px;
    border-radius: 10px;
    border: 1.5px solid #e2e8f0;
    background: #fff;
    font-size: 14px;
    color: #0f172a;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}

.pwd-form-control:focus {
    border-color: #198754;
    box-shadow: 0 0 0 3px rgba(25,135,84,.12);
    background: #fff;
}

.pwd-form-control::placeholder { color: #cbd5e1; }

.pwd-input-icon-wrap { 
    position: relative; 
}

.pwd-input-icon-wrap .pwd-form-control { 
    padding-left: 44px; 
}

.pwd-input-icon {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    color: #94a3b8;
    pointer-events: none;
}

.pwd-submit-btn {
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

.pwd-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(25,135,84,.4);
}

.pwd-submit-btn:active { 
    transform: translateY(0); 
}

.pwd-back-link {
    display: block;
    text-align: center;
    color: #198754;
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    margin-top: 20px;
    transition: color .2s;
}

.pwd-back-link:hover {
    color: #157347;
    text-decoration: underline;
}

.pwd-alert {
    border-radius: 10px;
    border: none;
    padding: 14px 16px;
    margin-bottom: 24px;
    font-size: 13px;
}

.pwd-alert-danger {
    background: rgba(220,38,38,.08);
    color: #dc2626;
    border-left: 3px solid #dc2626;
}

.pwd-alert-success {
    background: rgba(34,197,94,.08);
    color: #22c55e;
    border-left: 3px solid #22c55e;
}

.pwd-alert-info {
    background: rgba(59,130,246,.08);
    color: #2563eb;
    border-left: 3px solid #2563eb;
}

/* Loading animation */
.pwd-btn-loading {
    position: relative;
    color: transparent !important;
}

.pwd-btn-loading::after {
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
    animation: pwd-spin .8s linear infinite;
}

@keyframes pwd-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 900px) {
    .pwd-reset-left { display: none; }
    .pwd-reset-right {
        width: 100%;
        padding: 48px 24px;
        background: linear-gradient(135deg, #198754 0%, #12715d 40%, #0d5c36 100%);
    }
    .pwd-form-card { max-width: 420px; }
    .pwd-form-title, .pwd-form-sub { color: #f1f5f9; }
    .pwd-form-sub { color: rgba(255,255,255,.75); }
    .pwd-form-label { color: rgba(255,255,255,.7); }
    .pwd-form-control { background: rgba(255,255,255,.95); }
    .pwd-back-link { color: #b8efb4; }
}

@media (max-width: 480px) {
    .pwd-reset-right { padding: 36px 20px; }
    .pwd-reset-left { padding: 40px 24px; }
    .pwd-reset-headline { font-size: 28px; }
}
</style>
@endpush

@section('panel')
<div class="pwd-reset-wrap">

    {{-- Left: Brand panel --}}
    <div class="pwd-reset-left">
        <div class="pwd-deco-ring"></div>
        <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="pwd-reset-logo">
        <h1 class="pwd-reset-headline">
            Reset Your<br><span>Password</span>
        </h1>
        <p class="pwd-reset-sub">Recover access to your account securely</p>
        <div class="pwd-reset-features">
            <div class="pwd-reset-feature">
                <i class="las la-lock"></i>
                <span class="pwd-reset-feature-text">Secure Process</span>
            </div>
            <div class="pwd-reset-feature">
                <i class="las la-envelope"></i>
                <span class="pwd-reset-feature-text">Email Verification</span>
            </div>
            <div class="pwd-reset-feature">
                <i class="las la-shield-alt"></i>
                <span class="pwd-reset-feature-text">Account Protection</span>
            </div>
        </div>
    </div>

    {{-- Right: Form panel --}}
    <div class="pwd-reset-right">
        <div class="pwd-form-card">
            <h2 class="pwd-form-title">Forgot Password?</h2>
            <p class="pwd-form-sub">Enter your email or username and we'll send you a link to reset your password.</p>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="pwd-alert pwd-alert-danger">
                    <i class="las la-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Success --}}
            @if (session('status'))
                <div class="pwd-alert pwd-alert-success">
                    <i class="las la-check-circle me-2"></i>
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('user.password.email') }}" method="POST" id="resetForm" class="verify-gcaptcha">
                @csrf

                <div class="pwd-form-group">
                    <label class="pwd-form-label">Email or Username</label>
                    <div class="pwd-input-icon-wrap">
                        <i class="las la-envelope pwd-input-icon"></i>
                        <input type="text" class="pwd-form-control @error('value') is-invalid @enderror" 
                            name="value" value="{{ old('value') }}" 
                            placeholder="Enter your email or username" required autofocus>
                    </div>
                    @error('value')
                        <div class="invalid-feedback d-block" style="font-size: 12px; color: #dc2626; margin-top: 4px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <x-captcha />

                <button type="submit" class="pwd-submit-btn" id="submitBtn">
                    <i class="las la-paper-plane me-2"></i>SEND RESET LINK
                </button>
            </form>

            <a href="{{ route('user.login') }}" class="pwd-back-link">
                <i class="las la-arrow-left me-1"></i>Back to Login
            </a>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const resetForm = document.getElementById('resetForm');
    const submitBtn = document.getElementById('submitBtn');

    resetForm.addEventListener('submit', function() {
        submitBtn.classList.add('pwd-btn-loading');
        submitBtn.disabled = true;
    });
});
</script>
@endsection
