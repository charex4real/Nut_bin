@extends($activeTemplate . 'layouts.app1')

@php $loginContent = getContent('login.content', true); @endphp

@push('style')
<style>
/* ── Override layout body ── */
html, body {
    background: #020510;
    min-height: 100vh;
    display: block;
    padding: 0;
}

/* ════════════════════════════════════════
   SCENE
════════════════════════════════════════ */
.ul-scene {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px 16px;
    position: relative;
    overflow: hidden;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

/* Dot-grid texture */
.ul-scene::before {
    content: '';
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,.045) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
    z-index: 0;
}

/* ── Animated blobs ── */
.ul-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(90px);
    pointer-events: none;
    will-change: transform;
}
.ul-blob-1 {
    width: 750px; height: 750px;
    background: radial-gradient(circle, rgba(22,163,74,.38) 0%, transparent 65%);
    top: -260px; right: -180px;
    animation: ul-float1 22s ease-in-out infinite alternate;
}
.ul-blob-2 {
    width: 520px; height: 520px;
    background: radial-gradient(circle, rgba(6,95,70,.45) 0%, transparent 65%);
    bottom: -160px; left: -120px;
    animation: ul-float2 18s ease-in-out infinite alternate;
}
.ul-blob-3 {
    width: 360px; height: 360px;
    background: radial-gradient(circle, rgba(5,46,22,.7) 0%, transparent 65%);
    top: 38%; left: 18%;
    animation: ul-float3 26s ease-in-out infinite alternate;
}
@keyframes ul-float1 {
    0%   { transform: translate(0,0) scale(1); }
    50%  { transform: translate(-40px, 50px) scale(1.06); }
    100% { transform: translate(30px,-20px) scale(.97); }
}
@keyframes ul-float2 {
    0%   { transform: translate(0,0) scale(1); }
    50%  { transform: translate(50px,-40px) scale(.94); }
    100% { transform: translate(-20px, 30px) scale(1.04); }
}
@keyframes ul-float3 {
    0%   { transform: translate(0,0) scale(1); }
    50%  { transform: translate(30px, 20px) scale(1.08); }
    100% { transform: translate(-30px,-10px) scale(.95); }
}

/* ════════════════════════════════════════
   CARD
════════════════════════════════════════ */
.ul-card {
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
    /* Cancel the layout's JS animation — we run our own */
    opacity: 1 !important;
    transform: none !important;
    transition: none !important;
    animation: ul-rise .65s cubic-bezier(.16,1,.3,1) both;
}
/* Top glow line */
.ul-card::before {
    content: '';
    position: absolute;
    top: -1px; left: 15%; right: 15%;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(34,197,94,.55), transparent);
    border-radius: 50%;
}
/* Inner shine */
.ul-card::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 24px;
    background: linear-gradient(135deg, rgba(255,255,255,.03) 0%, transparent 60%);
    pointer-events: none;
}
@keyframes ul-rise {
    from { opacity: 0; transform: translateY(28px) scale(.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* ── Brand ── */
.ul-brand {
    text-align: center;
    margin-bottom: 40px;
}
.ul-logo {
    max-height: 52px;
    width: auto;
    object-fit: contain;
    display: block;
    margin: 0 auto 16px;
}
.ul-badge {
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

/* ── Headings ── */
.ul-title {
    font-size: 27px;
    font-weight: 700;
    color: #f8fafc;
    letter-spacing: -.4px;
    line-height: 1.2;
    margin-bottom: 6px;
}
.ul-subtitle {
    font-size: 14px;
    color: #475569;
    margin-bottom: 34px;
}

/* ── Alerts ── */
.ul-alert {
    border-radius: 10px;
    padding: 12px 16px;
    margin-bottom: 22px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 8px;
    border: none;
}
.ul-alert-danger  { background: rgba(220,38,38,.08); color: #f87171; border-left: 3px solid #ef4444; }
.ul-alert-success { background: rgba(34,197,94,.08); color: #4ade80; border-left: 3px solid #22c55e; }

/* ── Fields ── */
.ul-field { margin-bottom: 22px; }
.ul-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .9px;
    color: #475569;
    margin-bottom: 8px;
}
.ul-wrap { position: relative; }
.ul-input {
    width: 100%;
    padding: 13px 16px 13px 44px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,.08);
    background: rgba(255,255,255,.05);
    font-size: 14px;
    color: #f1f5f9;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
    box-sizing: border-box;
    height: auto;
}
.ul-input::placeholder { color: rgba(255,255,255,.18); }
.ul-input:focus {
    border-color: rgba(34,197,94,.5);
    box-shadow: 0 0 0 3px rgba(34,197,94,.1), 0 0 24px rgba(34,197,94,.06);
    background: rgba(255,255,255,.07);
}
.ul-input.has-toggle { padding-right: 44px; }
.ul-icon {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    color: rgba(255,255,255,.22);
    pointer-events: none;
    transition: color .2s;
}
.ul-wrap:focus-within .ul-icon { color: #4ade80; }

/* Password toggle — reuse layout's .password-toggle but restyle */
.ul-wrap .password-toggle {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: rgba(255,255,255,.22);
    cursor: pointer;
    padding: 4px;
    font-size: 14px;
    line-height: 1;
    z-index: 10;
    transition: color .2s;
}
.ul-wrap .password-toggle:hover { color: #4ade80; }

/* ── Row (remember + forgot) ── */
.ul-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}
.ul-remember {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}
.ul-remember input[type="checkbox"] { display: none; }
.ul-checkbox {
    width: 17px; height: 17px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 4px;
    position: relative;
    flex-shrink: 0;
    transition: all .2s;
    background: rgba(255,255,255,.04);
}
.ul-remember input:checked + .ul-checkbox {
    background: #16a34a;
    border-color: #16a34a;
}
.ul-remember input:checked + .ul-checkbox::after {
    content: '';
    position: absolute;
    left: 4px; top: 1px;
    width: 5px; height: 9px;
    border: 2px solid #fff;
    border-top: none;
    border-left: none;
    transform: rotate(45deg);
}
.ul-remember-text { font-size: 13px; color: #475569; }
.ul-forgot {
    font-size: 12px;
    font-weight: 600;
    color: #4ade80;
    text-decoration: none;
    opacity: .85;
    transition: opacity .2s;
}
.ul-forgot:hover { opacity: 1; color: #4ade80; }

/* ── Button ── */
.ul-btn {
    width: 100%;
    padding: 14px 20px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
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
    height: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.ul-btn::after {
    content: '';
    position: absolute;
    top: 0; left: -110%;
    width: 55%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
    transform: skewX(-18deg);
    transition: left .55s ease;
}
.ul-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 36px rgba(22,163,74,.48), inset 0 1px 0 rgba(255,255,255,.14);
    color: #fff;
}
.ul-btn:hover::after { left: 160%; }
.ul-btn:active { transform: translateY(0); }

/* Override layout's btn-loading to work with our button */
.ul-btn.btn-loading { color: transparent !important; }
.ul-btn.btn-loading::before {
    content: '';
    position: absolute;
    width: 18px; height: 18px;
    top: 50%; left: 50%;
    margin: -9px 0 0 -9px;
    border: 2px solid transparent;
    border-top-color: #fff;
    border-radius: 50%;
    animation: ul-spin .75s linear infinite;
    z-index: 1;
}
@keyframes ul-spin { to { transform: rotate(360deg); } }

/* ── Footer ── */
.ul-footer {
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
.ul-footer i { color: #4ade80; font-size: 12px; }

/* ── Responsive ── */
@media (max-width: 480px) {
    .ul-card { padding: 36px 24px 32px; border-radius: 20px; }
    .ul-title { font-size: 23px; }
}
</style>
@endpush

@section('panel')
<div class="ul-scene">

    {{-- Blobs --}}
    <div class="ul-blob ul-blob-1"></div>
    <div class="ul-blob ul-blob-2"></div>
    <div class="ul-blob ul-blob-3"></div>

    {{-- login-card class keeps the layout's JS happy --}}
    <div class="ul-card login-card">

        {{-- Brand --}}
        <div class="ul-brand">
            <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="ul-logo">
            <span class="ul-badge">
                <i class="fas fa-leaf"></i> {{ __(gs('site_name')) }}
            </span>
        </div>

        <h2 class="ul-title">Welcome back</h2>
        <p class="ul-subtitle">Sign in to your account to continue</p>

        @if ($errors->any())
            <div class="ul-alert ul-alert-danger">
                <i class="fas fa-circle-exclamation"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="ul-alert ul-alert-success">
                <i class="fas fa-circle-check"></i>
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('user.login') }}" method="POST" id="loginForm" class="verify-gcaptcha">
            @csrf

            <div class="ul-field">
                <label class="ul-label">Username</label>
                <div class="ul-wrap">
                    <input type="text"
                        class="ul-input @error('username') is-invalid @enderror"
                        id="username" name="username" value="{{ old('username') }}"
                        placeholder="Enter your username"
                        required autocomplete="username" autofocus>
                    <i class="fas fa-user ul-icon"></i>
                </div>
                @error('username')
                    <div style="font-size:12px;color:#f87171;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="ul-field">
                <label class="ul-label">Password</label>
                <div class="ul-wrap">
                    <input type="password"
                        class="ul-input has-toggle @error('password') is-invalid @enderror"
                        id="password" name="password"
                        placeholder="Enter your password"
                        required autocomplete="current-password">
                    <i class="fas fa-lock ul-icon"></i>
                    {{-- Use layout's expected ID so its built-in toggle script fires --}}
                    <button type="button" class="password-toggle" id="passwordToggle" tabindex="-1">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <div style="font-size:12px;color:#f87171;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="ul-row">
                <label class="ul-remember">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="ul-checkbox"></span>
                    <span class="ul-remember-text">Remember me</span>
                </label>
                @if (Route::has('user.password.request'))
                    <a href="{{ route('user.password.request') }}" class="ul-forgot">Forgot password?</a>
                @endif
            </div>

            <x-captcha />

            <button type="submit" class="ul-btn" id="loginButton">
                <i class="fas fa-right-to-bracket"></i>
                Sign In
            </button>
        </form>

        <div class="ul-footer">
            <i class="fas fa-lock"></i>
            <span>Secured Login</span>
        </div>

    </div>
</div>
@endsection
