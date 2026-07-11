@extends('admin.layouts.master')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/verification_code.css') }}">
    <style>
    /* ── Admin Password Reset — Code Verify ── */
    body { margin: 0; padding: 0; }
    .adm-verify-page {
        min-height: 100vh;
        background: linear-gradient(145deg, #0f172a 0%, #1e293b 55%, #0d5c36 100%);
        display: flex; align-items: center; justify-content: center;
        padding: 40px 20px; position: relative; overflow: hidden; font-family: 'Poppins', sans-serif;
    }
    .adm-verify-page::before {
        content: '';
        position: absolute; inset: 0;
        background-image:
            radial-gradient(circle at 15% 25%, rgba(25,135,84,.18) 0%, transparent 45%),
            radial-gradient(circle at 85% 75%, rgba(184,239,196,.08) 0%, transparent 45%);
        pointer-events: none;
    }
    .adm-deco-ring-tl {
        position: absolute; width: 450px; height: 450px; border-radius: 50%;
        border: 1px solid rgba(25,135,84,.12); top: -140px; left: -100px; pointer-events: none;
    }
    .adm-deco-ring-br {
        position: absolute; width: 320px; height: 320px; border-radius: 50%;
        border: 1px solid rgba(184,239,196,.1); bottom: -100px; right: -80px; pointer-events: none;
    }
    .adm-verify-card {
        position: relative; z-index: 1;
        background: #fff; border-radius: 20px;
        box-shadow: 0 24px 64px rgba(0,0,0,.3);
        padding: 48px 40px; width: 100%; max-width: 480px;
        text-align: center;
    }
    .adm-verify-icon {
        width: 72px; height: 72px; border-radius: 50%;
        background: rgba(25,135,84,.1); border: 2px solid rgba(25,135,84,.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 30px; color: #198754; margin: 0 auto 20px;
    }
    .adm-verify-title { font-size: 22px; font-weight: 800; color: #0f172a; margin: 0 0 8px; }
    .adm-verify-sub { font-size: 13.5px; color: #64748b; margin: 0 0 32px; line-height: 1.6; }
    /* Override verification_code.css card background to match white card */
    .adm-verify-card .login-area {
        width: 100% !important;
        background-color: #fff !important;
        border-radius: 0 !important;
        padding: 0 !important;
    }
    .adm-verify-card .verification-code::after {
        background-color: #fff !important;
    }
    .adm-verify-card .verification-code span {
        border: 2px solid #e2e8f0 !important;
        border-radius: 8px !important;
        background: #f8fafc !important;
        color: #0f172a !important;
        font-weight: 700;
    }
    .adm-verify-card .verification-code input {
        color: #0f172a !important;
    }
    .adm-verify-label {
        font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .5px; color: #475569; margin-bottom: 12px;
        display: block; text-align: left;
    }
    .adm-submit-btn {
        width: 100%; padding: 13px; border-radius: 10px;
        background: linear-gradient(135deg, #198754, #157347); color: #fff;
        font-size: 14px; font-weight: 700; letter-spacing: .3px; border: none;
        cursor: pointer; box-shadow: 0 4px 16px rgba(25,135,84,.35);
        transition: transform .18s, box-shadow .18s; margin-top: 24px;
        font-family: 'Poppins', sans-serif;
    }
    .adm-submit-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(25,135,84,.45); }
    .adm-submit-btn.disabled, .adm-submit-btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }
    .adm-verify-links {
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 8px; margin-top: 20px;
    }
    .adm-verify-link {
        font-size: 13px; font-weight: 600; text-decoration: none;
        display: inline-flex; align-items: center; gap: 5px; transition: color .18s;
    }
    .adm-verify-link--green { color: #198754; }
    .adm-verify-link--green:hover { color: #157347; }
    .adm-verify-link--gray { color: #64748b; }
    .adm-verify-link--gray:hover { color: #0f172a; }
    @media (max-width: 540px) {
        .adm-verify-card { padding: 36px 24px; }
    }
    </style>
@endpush

@section('content')
<div class="adm-verify-page">
    <div class="adm-deco-ring-tl"></div>
    <div class="adm-deco-ring-br"></div>

    <div class="adm-verify-card">
        <div class="adm-verify-icon"><i class="las la-shield-alt"></i></div>
        <h2 class="adm-verify-title">Check Your Email</h2>
        <p class="adm-verify-sub">We've sent a 6-digit verification code to your email address. Enter it below to continue.</p>

        <form action="{{ route('admin.password.verify.code') }}" method="POST" class="login-form">
            @csrf
            <label class="adm-verify-label">Verification Code</label>
            <div class="code-box-wrapper d-flex w-100">
                <div class="form-group mb-0 flex-fill">
                    <div class="verification-code login-area">
                        <input type="text" name="code" class="overflow-hidden" autocomplete="off">
                        <div class="boxes">
                            <span>-</span>
                            <span>-</span>
                            <span>-</span>
                            <span>-</span>
                            <span>-</span>
                            <span>-</span>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="adm-submit-btn disabled" id="verifySubmitBtn">
                <i class="las la-check-circle me-2"></i>Verify Code
            </button>
        </form>

        <div class="adm-verify-links">
            <a href="{{ route('admin.password.reset') }}" class="adm-verify-link adm-verify-link--green">
                <i class="las la-redo-alt"></i> Resend Code
            </a>
            <a href="{{ route('admin.login') }}" class="adm-verify-link adm-verify-link--gray">
                <i class="las la-arrow-left"></i> Back to Login
            </a>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
(function($) {
    'use strict';
    $('[name=code]').on('input', function() {
        $(this).val(function(i, val) {
            if (val.length == 6) {
                var $btn = $('#verifySubmitBtn');
                $btn.html('<i class="las la-spinner la-spin me-2"></i>Verifying…');
                $btn.removeClass('disabled');
                $('form')[0].submit();
            } else {
                $('#verifySubmitBtn').addClass('disabled');
            }
            if (val.length > 6) return val.substring(0, val.length - 1);
            return val;
        });
        for (let index = $(this).val().length; index >= 0; index--) {
            $($('.boxes span')[index]).html('');
        }
    });
})(jQuery);
</script>
@endpush
