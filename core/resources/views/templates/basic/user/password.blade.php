@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-lock me-2" style="color:#198754"></i>Change Password</h1>
        <p class="nutry-page-subtitle">Keep your account secure with a strong password</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon"><i class="las la-shield-alt"></i></div>
                    <div>
                        <p class="nutry-card-title">Update Password</p>
                        <p class="nutry-card-subtitle">Use at least 8 characters with a mix of letters and numbers</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                <form method="post">
                    @csrf
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Current Password</label>
                        <input class="nutry-form-control" name="current_password" type="password" required autocomplete="current-password">
                    </div>
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">New Password</label>
                        <input class="nutry-form-control @if(gs('secure_password')) secure-password @endif"
                            name="password" type="password" required autocomplete="new-password">
                    </div>
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Confirm New Password</label>
                        <input class="nutry-form-control" name="password_confirmation" type="password" required autocomplete="new-password">
                    </div>
                    <button class="nutry-btn nutry-btn--primary w-100 mt-1" type="submit" style="justify-content:center;padding:13px">
                        <i class="las la-lock"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@if(gs('secure_password'))
    @push('script-lib')
        <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
    @endpush
@endif
