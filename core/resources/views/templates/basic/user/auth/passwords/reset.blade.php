@extends($activeTemplate.'layouts.app1')

@push('style')
<style>
/* ── Password Reset Form Page ── */
*, *::before, *::after { box-sizing: border-box; }

body { margin: 0; padding: 0; }

.pwd-set-wrap {
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    font-family: 'Inter', sans-serif;
}

/* Left panel — brand */
.pwd-set-left {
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

.pwd-set-left::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        radial-gradient(circle at 20% 20%, rgba(255,255,255,.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(13,92,54,.25) 0%, transparent 50%);
    pointer-events: none;
}

.pwd-set-left::after {
    content: '';
    position: absolute;
    width: 420px; height: 420px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.1);
    top: -80px; right: -120px;
    pointer-events: none;
}

.pwd-set-deco-ring {
    position: absolute;
    width: 280px; height: 280px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.08);
    bottom: -60px; left: -80px;
    pointer-events: none;
}

.pwd-set-logo {
    max-height: 72px;
    width: auto;
    object-fit: contain;
    margin-bottom: 40px;
    position: relative;
}

.pwd-set-headline {
    font-size: 36px;
    font-weight: 800;
    color: #ffffff;
    text-align: center;
    margin: 0 0 16px;
    line-height: 1.2;
    position: relative;
}

.pwd-set-headline span { 
    color: #b8efb4;
    display: block;
}

.pwd-set-sub {
    font-size: 15px;
    color: rgba(255,255,255,.8);
    text-align: center;
    margin: 0 0 48px;
    position: relative;
    max-width: 280px;
}

.pwd-set-features {
    display: flex;
    flex-direction: column;
    gap: 16px;
    position: relative;
}

.pwd-set-feature {
    display: flex;
    align-items: center;
    gap: 12px;
}

.pwd-set-feature i {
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

.pwd-set-feature-text {
    font-size: 13px;
    color: rgba(255,255,255,.85);
    font-weight: 500;
}

/* Right panel — form */
.pwd-set-right {
    flex: 1;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 48px;
}

.pwd-set-form-card {
    width: 100%;
    max-width: 380px;
}

.pwd-set-form-title {
    font-size: 28px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 8px;
}

.pwd-set-form-sub {
    font-size: 14px;
    color: #64748b;
    margin: 0 0 24px;
    line-height: 1.5;
}

.pwd-set-form-group { margin-bottom: 22px; }

.pwd-set-form-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: #475569;
    margin-bottom: 8px;
}

.pwd-set-form-control {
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

.pwd-set-form-control:focus {
    border-color: #198754;
    box-shadow: 0 0 0 3px rgba(25,135,84,.12);
    background: #fff;
}

.pwd-set-form-control::placeholder { color: #cbd5e1; }

.pwd-set-input-icon-wrap { 
    position: relative; 
}

.pwd-set-input-icon-wrap .pwd-set-form-control { 
    padding-left: 44px;
    padding-right: 44px;
}

.pwd-set-input-icon {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    color: #94a3b8;
    pointer-events: none;
}

.pwd-set-toggle {
    position: absolute;
    right: 14px; top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 5px;
    transition: color .2s;
    z-index: 10;
}

.pwd-set-toggle:hover {
    color: #198754;
}

.pwd-set-strength {
    height: 4px;
    background: #e2e8f0;
    border-radius: 2px;
    margin-top: 6px;
    overflow: hidden;
}

.pwd-set-strength-bar {
    height: 100%;
    width: 0%;
    transition: width .3s, background .3s;
    border-radius: 2px;
}

.pwd-set-strength-weak { background: #dc2626; }
.pwd-set-strength-fair { background: #f59e0b; }
.pwd-set-strength-good { background: #3b82f6; }
.pwd-set-strength-strong { background: #10b981; }

.pwd-set-submit-btn {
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

.pwd-set-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(25,135,84,.4);
}

.pwd-set-submit-btn:active { 
    transform: translateY(0); 
}

.pwd-set-back-link {
    display: block;
    text-align: center;
    color: #198754;
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    margin-top: 20px;
    transition: color .2s;
}

.pwd-set-back-link:hover {
    color: #157347;
    text-decoration: underline;
}

.pwd-set-alert {
    border-radius: 10px;
    border: none;
    padding: 14px 16px;
    margin-bottom: 24px;
    font-size: 13px;
}

.pwd-set-alert-danger {
    background: rgba(220,38,38,.08);
    color: #dc2626;
    border-left: 3px solid #dc2626;
}

.pwd-set-alert-info {
    background: rgba(59,130,246,.08);
    color: #2563eb;
    border-left: 3px solid #2563eb;
}

/* Loading animation */
.pwd-set-btn-loading {
    position: relative;
    color: transparent !important;
}

.pwd-set-btn-loading::after {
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
    animation: pwd-set-spin .8s linear infinite;
}

@keyframes pwd-set-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 900px) {
    .pwd-set-left { display: none; }
    .pwd-set-right {
        width: 100%;
        padding: 48px 24px;
        background: linear-gradient(135deg, #198754 0%, #12715d 40%, #0d5c36 100%);
    }
    .pwd-set-form-card { max-width: 420px; }
    .pwd-set-form-title, .pwd-set-form-sub { color: #f1f5f9; }
    .pwd-set-form-sub { color: rgba(255,255,255,.75); }
    .pwd-set-form-label { color: rgba(255,255,255,.7); }
    .pwd-set-form-control { background: rgba(255,255,255,.95); }
    .pwd-set-back-link { color: #b8efb4; }
}

@media (max-width: 480px) {
    .pwd-set-right { padding: 36px 20px; }
    .pwd-set-left { padding: 40px 24px; }
    .pwd-set-headline { font-size: 28px; }
}
</style>
@endpush

@section('panel')
<div class="pwd-set-wrap">

    {{-- Left: Brand panel --}}
    <div class="pwd-set-left">
        <div class="pwd-set-deco-ring"></div>
        <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="pwd-set-logo">
        <h1 class="pwd-set-headline">
            Create a<br><span>New Password</span>
        </h1>
        <p class="pwd-set-sub">Choose a strong password to secure your account</p>
        <div class="pwd-set-features">
            <div class="pwd-set-feature">
                <i class="las la-key"></i>
                <span class="pwd-set-feature-text">Strong Encryption</span>
            </div>
            <div class="pwd-set-feature">
                <i class="las la-shield-alt"></i>
                <span class="pwd-set-feature-text">Account Security</span>
            </div>
            <div class="pwd-set-feature">
                <i class="las la-check-circle"></i>
                <span class="pwd-set-feature-text">Password Verified</span>
            </div>
        </div>
    </div>

    {{-- Right: Form panel --}}
    <div class="pwd-set-right">
        <div class="pwd-set-form-card">
            <h2 class="pwd-set-form-title">Set New Password</h2>
            <p class="pwd-set-form-sub">Create a strong password and confirm it below.</p>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="pwd-set-alert pwd-set-alert-danger">
                    <i class="las la-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if(gs('secure_password'))
                <div class="pwd-set-alert pwd-set-alert-info">
                    <i class="las la-info-circle me-2"></i>
                    <strong>Strong Password Requirements:</strong> Min 8 characters, uppercase, lowercase, number & special character
                </div>
            @endif

            <form method="POST" action="{{ route('user.password.update') }}" id="resetForm">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="pwd-set-form-group">
                    <label class="pwd-set-form-label">New Password</label>
                    <div class="pwd-set-input-icon-wrap">
                        <i class="las la-lock pwd-set-input-icon"></i>
                        <input type="password" 
                            class="pwd-set-form-control @if(gs('secure_password')) secure-password @endif @error('password') is-invalid @enderror" 
                            id="password" name="password" 
                            placeholder="Enter new password" 
                            required 
                            autocomplete="new-password">
                        <button type="button" class="pwd-set-toggle" id="passwordToggle">
                            <i class="las la-eye"></i>
                        </button>
                    </div>
                    <div class="pwd-set-strength">
                        <div class="pwd-set-strength-bar" id="strengthBar"></div>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block" style="font-size: 12px; color: #dc2626; margin-top: 6px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="pwd-set-form-group">
                    <label class="pwd-set-form-label">Confirm Password</label>
                    <div class="pwd-set-input-icon-wrap">
                        <i class="las la-lock pwd-set-input-icon"></i>
                        <input type="password" 
                            class="pwd-set-form-control @error('password_confirmation') is-invalid @enderror" 
                            id="passwordConfirm" name="password_confirmation" 
                            placeholder="Confirm your password" 
                            required 
                            autocomplete="new-password">
                        <button type="button" class="pwd-set-toggle" id="confirmToggle">
                            <i class="las la-eye"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <div class="invalid-feedback d-block" style="font-size: 12px; color: #dc2626; margin-top: 6px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="pwd-set-submit-btn" id="submitBtn">
                    <i class="las la-check-circle me-2"></i>UPDATE PASSWORD
                </button>
            </form>

            <a href="{{ route('user.login') }}" class="pwd-set-back-link">
                <i class="las la-arrow-left me-1"></i>Back to Login
            </a>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordToggle = document.getElementById('passwordToggle');
    const confirmToggle = document.getElementById('confirmToggle');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('passwordConfirm');
    const resetForm = document.getElementById('resetForm');
    const submitBtn = document.getElementById('submitBtn');
    const strengthBar = document.getElementById('strengthBar');

    // Password visibility toggles
    if (passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    }

    if (confirmToggle) {
        confirmToggle.addEventListener('click', function() {
            const type = confirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    }

    // Password strength indicator
    if (passwordInput && strengthBar) {
        passwordInput.addEventListener('input', function() {
            const strength = calculatePasswordStrength(this.value);
            updateStrengthBar(strength);
        });
    }

    function calculatePasswordStrength(password) {
        let strength = 0;
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;
        return strength;
    }

    function updateStrengthBar(strength) {
        const widths = [0, 20, 40, 60, 80, 100];
        const colors = ['', 'pwd-set-strength-weak', 'pwd-set-strength-fair', 'pwd-set-strength-good', 'pwd-set-strength-strong', 'pwd-set-strength-strong'];
        
        strengthBar.style.width = widths[strength] + '%';
        strengthBar.className = 'pwd-set-strength-bar ' + colors[strength];
    }

    // Form submission
    resetForm.addEventListener('submit', function() {
        submitBtn.classList.add('pwd-set-btn-loading');
        submitBtn.disabled = true;
    });
});
</script>

@if(gs('secure_password'))
    @push('script-lib')
        <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
    @endpush
@endif
@endsection
