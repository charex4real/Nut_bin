@extends('admin.layouts.master')

@push('style')
<style>
/* ── Admin Password Reset — New Password Step ── */
.adm-login-wrap {
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    font-family: 'Poppins', sans-serif;
}
.adm-login-left {
    flex: 1;
    background: linear-gradient(145deg, #0f172a 0%, #1e293b 50%, #0d5c36 100%);
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 60px 48px;
    position: relative; overflow: hidden;
}
.adm-login-left::before {
    content: ''; position: absolute; inset: 0;
    background-image:
        radial-gradient(circle at 20% 20%, rgba(25,135,84,.18) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(184,239,196,.08) 0%, transparent 50%);
    pointer-events: none;
}
.adm-login-left::after {
    content: ''; position: absolute;
    width: 420px; height: 420px; border-radius: 50%;
    border: 1px solid rgba(25,135,84,.15);
    top: -80px; right: -120px; pointer-events: none;
}
.adm-deco-ring {
    position: absolute; width: 280px; height: 280px; border-radius: 50%;
    border: 1px solid rgba(184,239,196,.1);
    bottom: -60px; left: -80px; pointer-events: none;
}
.adm-login-logo { max-height: 64px; width: auto; object-fit: contain; margin-bottom: 32px; position: relative; }
.adm-login-headline { font-size: 32px; font-weight: 800; color: #f1f5f9; text-align: center; margin: 0 0 12px; line-height: 1.2; position: relative; }
.adm-login-headline span { color: #B8EFC4; }
.adm-login-sub { font-size: 14px; color: #94a3b8; text-align: center; margin: 0 0 32px; position: relative; max-width: 340px; }
.adm-recover-icon {
    width: 72px; height: 72px; border-radius: 50%;
    background: rgba(25,135,84,.2); border: 1px solid rgba(25,135,84,.3);
    display: flex; align-items: center; justify-content: center;
    font-size: 32px; color: #B8EFC4; margin: 0 auto 28px; position: relative;
}
.adm-password-tips { width: 100%; max-width: 320px; position: relative; }
.adm-password-tip {
    display: flex; align-items: center; gap: 8px;
    font-size: 12.5px; color: #94a3b8; margin-bottom: 8px;
}
.adm-password-tip i { color: #198754; font-size: 14px; }
.adm-login-right {
    width: 460px; flex-shrink: 0; background: #f8fafc;
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 60px 48px;
}
.adm-form-card { width: 100%; max-width: 380px; }
.adm-form-title { font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px; }
.adm-form-sub { font-size: 13px; color: #94a3b8; margin: 0 0 32px; }
.adm-form-group { margin-bottom: 20px; }
.adm-form-label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #475569; margin-bottom: 7px; }
.adm-form-control {
    width: 100%; padding: 12px 16px; border-radius: 10px;
    border: 1.5px solid #e2e8f0; background: #fff;
    font-size: 14px; color: #0f172a; font-family: 'Poppins', sans-serif;
    outline: none; transition: border-color .18s, box-shadow .18s;
}
.adm-form-control:focus { border-color: #198754; box-shadow: 0 0 0 3px rgba(25,135,84,.12); }
.adm-form-control::placeholder { color: #cbd5e1; }
.adm-input-icon-wrap { position: relative; }
.adm-input-icon-wrap .adm-form-control { padding-left: 44px; padding-right: 44px; }
.adm-input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-size: 18px; color: #94a3b8; pointer-events: none; }
.adm-pw-toggle {
    position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
    font-size: 18px; color: #94a3b8; cursor: pointer; background: none; border: none; padding: 0;
    transition: color .18s;
}
.adm-pw-toggle:hover { color: #198754; }
.adm-submit-btn {
    width: 100%; padding: 13px; border-radius: 10px;
    background: linear-gradient(135deg, #198754, #157347); color: #fff;
    font-size: 14px; font-weight: 700; letter-spacing: .3px; border: none;
    cursor: pointer; box-shadow: 0 4px 16px rgba(25,135,84,.35);
    transition: transform .18s, box-shadow .18s; margin-top: 8px;
    font-family: 'Poppins', sans-serif;
}
.adm-submit-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(25,135,84,.45); }
.adm-submit-btn:active { transform: translateY(0); }
.adm-back-link {
    display: flex; align-items: center; gap: 6px; justify-content: center;
    margin-top: 20px; font-size: 13px; font-weight: 600; color: #64748b;
    text-decoration: none; transition: color .18s;
}
.adm-back-link:hover { color: #198754; }
@media (max-width: 900px) {
    .adm-login-left { display: none; }
    .adm-login-right {
        width: 100%; padding: 48px 24px;
        background: linear-gradient(145deg, #0f172a 0%, #1e293b 40%, #0d5c36 100%);
    }
    .adm-form-title { color: #f1f5f9; }
    .adm-form-sub { color: #94a3b8; }
    .adm-form-label { color: #94a3b8; }
    .adm-back-link { color: #94a3b8; }
}
@media (max-width: 480px) { .adm-login-right { padding: 36px 20px; } }
</style>
@endpush

@section('content')
<div class="adm-login-wrap">

    {{-- Left: Brand panel --}}
    <div class="adm-login-left">
        <div class="adm-deco-ring"></div>
        <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="adm-login-logo">
        <div class="adm-recover-icon"><i class="las la-key"></i></div>
        <h1 class="adm-login-headline">Set a New<br><span>Secure Password</span></h1>
        <p class="adm-login-sub">Choose a strong password to protect your admin account.</p>
        <div class="adm-password-tips">
            <div class="adm-password-tip"><i class="las la-check-circle"></i> At least 8 characters long</div>
            <div class="adm-password-tip"><i class="las la-check-circle"></i> Mix of letters and numbers</div>
            <div class="adm-password-tip"><i class="las la-check-circle"></i> Include a special character</div>
            <div class="adm-password-tip"><i class="las la-check-circle"></i> Avoid common words</div>
        </div>
    </div>

    {{-- Right: Form panel --}}
    <div class="adm-login-right">
        <div class="adm-form-card">
            <h2 class="adm-form-title">New Password</h2>
            <p class="adm-form-sub">Enter and confirm your new admin password</p>

            <form action="{{ route('admin.password.change') }}" method="POST" class="login-form">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="adm-form-group">
                    <label class="adm-form-label">New Password</label>
                    <div class="adm-input-icon-wrap">
                        <i class="las la-lock adm-input-icon"></i>
                        <input type="password" name="password" id="password"
                            class="adm-form-control" placeholder="Enter new password" required>
                        <button type="button" class="adm-pw-toggle" onclick="togglePw('password', this)">
                            <i class="las la-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="adm-form-group">
                    <label class="adm-form-label">Confirm New Password</label>
                    <div class="adm-input-icon-wrap">
                        <i class="las la-lock adm-input-icon"></i>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="adm-form-control" placeholder="Re-type new password" required>
                        <button type="button" class="adm-pw-toggle" onclick="togglePw('password_confirmation', this)">
                            <i class="las la-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="adm-submit-btn">
                    <i class="las la-shield-alt me-2"></i>Reset Password
                </button>
            </form>

            <a href="{{ route('admin.login') }}" class="adm-back-link">
                <i class="las la-arrow-left"></i> Back to Login
            </a>
        </div>
    </div>

</div>
@endsection

@push('script')
<script>
function togglePw(id, btn) {
    var input = document.getElementById(id);
    var icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'las la-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'las la-eye';
    }
}
</script>
@endpush
