@extends('admin.layouts.master')

@push('style')
<style>
/* ── Reset ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body { height: 100%; }
body { background: #020510; }

/* ════════════════════════════════════════
   SCENE — full-viewport dark canvas
════════════════════════════════════════ */
.al-scene {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px 16px;
    position: relative;
    overflow: hidden;
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
}

/* Dot-grid texture (Vercel / Linear aesthetic) */
.al-scene::before {
    content: '';
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,.045) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
    z-index: 0;
}

/* ── Animated gradient blobs ── */
.al-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(90px);
    pointer-events: none;
    will-change: transform;
}
.al-blob-1 {
    width: 750px; height: 750px;
    background: radial-gradient(circle, rgba(22,163,74,.38) 0%, transparent 65%);
    top: -260px; right: -180px;
    animation: al-float1 22s ease-in-out infinite alternate;
}
.al-blob-2 {
    width: 520px; height: 520px;
    background: radial-gradient(circle, rgba(6,95,70,.45) 0%, transparent 65%);
    bottom: -160px; left: -120px;
    animation: al-float2 18s ease-in-out infinite alternate;
}
.al-blob-3 {
    width: 360px; height: 360px;
    background: radial-gradient(circle, rgba(5,46,22,.7) 0%, transparent 65%);
    top: 38%; left: 18%;
    animation: al-float3 26s ease-in-out infinite alternate;
}
@keyframes al-float1 {
    0%   { transform: translate(0,0) scale(1); }
    50%  { transform: translate(-40px, 50px) scale(1.06); }
    100% { transform: translate(30px,-20px) scale(.97); }
}
@keyframes al-float2 {
    0%   { transform: translate(0,0) scale(1); }
    50%  { transform: translate(50px,-40px) scale(.94); }
    100% { transform: translate(-20px, 30px) scale(1.04); }
}
@keyframes al-float3 {
    0%   { transform: translate(0,0) scale(1); }
    50%  { transform: translate(30px, 20px) scale(1.08); }
    100% { transform: translate(-30px,-10px) scale(.95); }
}

/* ════════════════════════════════════════
   CARD — glass morphism
════════════════════════════════════════ */
.al-card {
    width: 100%;
    max-width: 440px;
    background: rgba(255,255,255,.035);
    backdrop-filter: blur(28px);
    -webkit-backdrop-filter: blur(28px);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 24px;
    padding: 48px 44px 44px;
    position: relative;
    z-index: 10;
    animation: al-rise .65s cubic-bezier(.16,1,.3,1) both;
}

/* Top glow line */
.al-card::before {
    content: '';
    position: absolute;
    top: -1px; left: 15%; right: 15%;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(34,197,94,.55), transparent);
    border-radius: 50%;
}

/* Subtle inner card shine */
.al-card::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 24px;
    background: linear-gradient(135deg, rgba(255,255,255,.03) 0%, transparent 60%);
    pointer-events: none;
}

@keyframes al-rise {
    from { opacity: 0; transform: translateY(28px) scale(.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* ── Brand area ── */
.al-brand {
    text-align: center;
    margin-bottom: 40px;
}
.al-logo {
    max-height: 52px;
    width: auto;
    object-fit: contain;
    display: block;
    margin: 0 auto 16px;
}
.al-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 14px;
    border-radius: 20px;
    background: rgba(34,197,94,.1);
    border: 1px solid rgba(34,197,94,.2);
    color: #4ade80;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.8px;
    text-transform: uppercase;
}
.al-badge i { font-size: 11px; }

/* ── Headings ── */
.al-title {
    font-size: 27px;
    font-weight: 700;
    color: #f8fafc;
    letter-spacing: -.4px;
    line-height: 1.2;
    margin-bottom: 6px;
}
.al-subtitle {
    font-size: 14px;
    color: #475569;
    margin-bottom: 34px;
}

/* ── Fields ── */
.al-field { margin-bottom: 22px; }
.al-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .9px;
    color: #475569;
    margin-bottom: 8px;
}
.al-wrap { position: relative; }
.al-input {
    width: 100%;
    padding: 13px 16px 13px 44px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,.08);
    background: rgba(255,255,255,.05);
    font-size: 14px;
    color: #f1f5f9;
    font-family: 'Poppins', sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
    box-sizing: border-box;
}
.al-input::placeholder { color: rgba(255,255,255,.18); }
.al-input:focus {
    border-color: rgba(34,197,94,.5);
    box-shadow: 0 0 0 3px rgba(34,197,94,.1), 0 0 24px rgba(34,197,94,.06);
    background: rgba(255,255,255,.07);
}
.al-input.has-toggle { padding-right: 44px; }

.al-icon {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    color: rgba(255,255,255,.22);
    pointer-events: none;
    transition: color .2s;
}
.al-wrap:focus-within .al-icon { color: #4ade80; }

.al-pw-btn {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: rgba(255,255,255,.22);
    cursor: pointer;
    padding: 4px;
    font-size: 15px;
    line-height: 1;
    transition: color .2s;
}
.al-pw-btn:hover { color: #4ade80; }

.al-forgot {
    display: block;
    text-align: right;
    margin-top: 8px;
    font-size: 12px;
    font-weight: 600;
    color: #4ade80;
    text-decoration: none;
    opacity: .85;
    transition: opacity .2s;
}
.al-forgot:hover { opacity: 1; color: #4ade80; }

/* ── Submit ── */
.al-btn {
    width: 100%;
    padding: 14px 20px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .4px;
    color: #fff;
    background: linear-gradient(135deg, #16a34a 0%, #15803d 60%, #166534 100%);
    box-shadow: 0 4px 28px rgba(22,163,74,.38), inset 0 1px 0 rgba(255,255,255,.14);
    position: relative;
    overflow: hidden;
    transition: transform .2s, box-shadow .2s;
    margin-top: 10px;
}
/* Shimmer sweep on hover */
.al-btn::after {
    content: '';
    position: absolute;
    top: 0; left: -110%;
    width: 55%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
    transform: skewX(-18deg);
    transition: left .55s ease;
}
.al-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 36px rgba(22,163,74,.48), inset 0 1px 0 rgba(255,255,255,.14);
}
.al-btn:hover::after { left: 160%; }
.al-btn:active { transform: translateY(0); }

/* Loading state */
.al-btn-loading { color: transparent !important; }
.al-btn-loading::before {
    content: '';
    position: absolute;
    width: 18px; height: 18px;
    top: 50%; left: 50%;
    margin: -9px 0 0 -9px;
    border: 2px solid transparent;
    border-top-color: #fff;
    border-radius: 50%;
    animation: al-spin .75s linear infinite;
    z-index: 1;
}
@keyframes al-spin { to { transform: rotate(360deg); } }

/* ── Footer row ── */
.al-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 28px;
    padding-top: 22px;
    border-top: 1px solid rgba(255,255,255,.05);
    font-size: 11px;
    color: #334155;
}
.al-footer i { color: #4ade80; font-size: 13px; }

/* ── Responsive ── */
@media (max-width: 480px) {
    .al-card { padding: 36px 24px 32px; border-radius: 20px; }
    .al-title { font-size: 23px; }
}
</style>
@endpush

@section('content')
<div class="al-scene">

    {{-- Animated blobs --}}
    <div class="al-blob al-blob-1"></div>
    <div class="al-blob al-blob-2"></div>
    <div class="al-blob al-blob-3"></div>

    <div class="al-card">

        {{-- Brand --}}
        <div class="al-brand">
            <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="al-logo">
            <span class="al-badge">
                <i class="las la-shield-alt"></i> Admin Portal
            </span>
        </div>

        <h1 class="al-title">Welcome back</h1>
        <p class="al-subtitle">Sign in to access the admin dashboard</p>

        <form action="{{ route('admin.login') }}" method="POST" class="verify-gcaptcha login-form" id="alForm">
            @csrf

            <div class="al-field">
                <label class="al-label">Username</label>
                <div class="al-wrap">
                    <input type="text" class="al-input" name="username"
                        value="{{ old('username') }}" placeholder="Enter your username"
                        required autocomplete="username" autofocus>
                    <!-- <i class="las la-user al-icon"></i> -->
                </div>
            </div>

            <div class="al-field">
                <label class="al-label">Password</label>
                <div class="al-wrap">
                    <input type="password" class="al-input has-toggle" id="alPassword"
                        name="password" placeholder="Enter your password"
                        required autocomplete="current-password">
                    <!-- <i class="las la-lock al-icon"></i> -->
                    <button type="button" class="al-pw-btn" id="alPwToggle" tabindex="-1">
                        <i class="las la-eye"></i>
                    </button>
                </div>
                <a href="{{ route('admin.password.reset') }}" class="al-forgot">Forgot password?</a>
            </div>

            <x-captcha />

            <button type="submit" class="al-btn" id="alSubmit">
                <i class="las la-sign-in-alt me-2"></i>Sign In
            </button>
        </form>

        <div class="al-footer">
            <i class="las la-lock"></i>
            <span>Secured Login</span>
        </div>

    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('alPwToggle');
    var pw     = document.getElementById('alPassword');
    if (toggle && pw) {
        toggle.addEventListener('click', function () {
            var show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            this.querySelector('i').className = show ? 'las la-eye-slash' : 'las la-eye';
        });
    }

    var form = document.getElementById('alForm');
    var btn  = document.getElementById('alSubmit');
    if (form && btn) {
        form.addEventListener('submit', function () {
            btn.classList.add('al-btn-loading');
            btn.disabled = true;
        });
    }
});
</script>
@endpush
