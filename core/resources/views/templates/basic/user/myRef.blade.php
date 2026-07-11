@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-user-plus me-2" style="color:#198754"></i>My Referrals</h1>
        <p class="nutry-page-subtitle">Share your referral links to grow your network</p>
    </div>
</div>

{{-- Referral Links --}}
<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-link"></i></div>
            <div>
                <p class="nutry-card-title">Your Referral Links</p>
                <p class="nutry-card-subtitle">Copy and share to invite new members</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <span class="nutry-ref-label"><i class="las la-arrow-left me-1"></i> Join Left Leg</span>
                <div class="nutry-ref-box">
                    <input id="refLeft" type="url" readonly
                        value="{{ route('user.register') }}/?ref={{ auth()->user()->username }}&position=left">
                    <button type="button" onclick="copyRef('refLeft', this)">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <span class="nutry-ref-label"><i class="las la-arrow-right me-1"></i> Join Right Leg</span>
                <div class="nutry-ref-box">
                    <input id="refRight" type="url" readonly
                        value="{{ route('user.register') }}?ref={{ auth()->user()->username }}&position=right">
                    <button type="button" onclick="copyRef('refRight', this)">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Referred Users Table --}}
<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-users"></i></div>
            <div>
                <p class="nutry-card-title">Direct Referrals</p>
                <p class="nutry-card-subtitle">People who joined via your referral link</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body--p0">
        <div class="nutry-table-wrap">
            <table class="nutry-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Join Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $data)
                        <tr>
                            <td><span class="nutry-badge nutry-badge--primary">{{ $data->username }}</span></td>
                            <td><span class="ntbl-primary">{{ $data->fullname }}</span></td>
                            <td><span class="ntbl-meta" style="font-size:13px">{{ $data->email }}</span></td>
                            <td>{{ showDateTime($data->created_at) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%">
                                <div class="nutry-empty">
                                    <div class="nutry-empty-icon"><i class="las la-users"></i></div>
                                    <p class="nutry-empty-title">No Referrals Yet</p>
                                    <p class="nutry-empty-sub">{{ __($emptyMessage) }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($logs->hasPages())
    <div class="mt-3">{{ paginateLinks($logs) }}</div>
@endif

@endsection

@push('script')
<script>
'use strict';
function copyRef(id, btn) {
    var input = document.getElementById(id);
    input.select();
    input.setSelectionRange(0, 99999);
    document.execCommand("copy");
    var orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
    btn.style.background = '#157347';
    setTimeout(function() { btn.innerHTML = orig; btn.style.background = ''; }, 2000);
    notify('success', 'Referral link copied!');
}
</script>
@endpush
