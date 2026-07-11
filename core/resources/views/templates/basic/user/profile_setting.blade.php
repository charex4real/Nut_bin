@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-user-circle me-2" style="color:#198754"></i>Profile Settings</h1>
        <p class="nutry-page-subtitle">Update your personal information and bank details</p>
    </div>
</div>

<div class="nutry-card">
    {{-- Profile Photo Header --}}
    <div class="nutry-profile-header">
        <div style="position:relative">
            <img id="output" src="{{ getImage('assets/images/user/profile/' . $user->image, '80x80') }}"
                 alt="{{ $user->fullname }}" class="nutry-profile-avatar">
        </div>
        <div>
            <p class="nutry-profile-name">{{ $user->fullname }}</p>
            <p class="nutry-profile-meta">{{ $user->email }}</p>
            @if($user->plan)
                <span class="nutry-badge nutry-badge--primary mt-1">{{ $user->plan->name }}</span>
            @endif
        </div>
    </div>

    <div class="nutry-card-body">
        <form class="register" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">

                {{-- Photo upload --}}
                <div class="col-12">
                    <div class="nutry-form-group mb-0">
                        <label class="nutry-form-label">Profile Photo</label>
                        <input class="nutry-form-control" name="image" type="file"
                            accept=".png, .jpg, .jpeg" onchange="loadFile(event)"
                            style="padding:8px 14px">
                        <p class="nutry-form-hint">Supported: .png, .jpg, .jpeg — resized to 350×300px</p>
                    </div>
                </div>

                <div class="col-12"><div class="nutry-divider"><span>Bank Details</span></div></div>

                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Bank Name</label>
                        <input class="nutry-form-control" name="bname" type="text"
                            value="{{ $user->bname }}" placeholder="e.g. First Bank plc" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Account Name</label>
                        <input class="nutry-form-control" name="aname" type="text"
                            value="{{ $user->aname }}" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Account Number</label>
                        <input class="nutry-form-control" name="ano" type="text"
                            value="{{ $user->ano }}" required>
                    </div>
                </div>

                <div class="col-12"><div class="nutry-divider"><span>Personal Information</span></div></div>

                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">First Name</label>
                        <input class="nutry-form-control" name="firstname" type="text"
                            value="{{ $user->firstname }}" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Last Name</label>
                        <input class="nutry-form-control" name="lastname" type="text"
                            value="{{ $user->lastname }}" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Email Address</label>
                        <input class="nutry-form-control" name="email" type="email"
                            value="{{ $user->email }}" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Mobile Number</label>
                        <input class="nutry-form-control" name="mobile" type="text"
                            value="{{ $user->mobile }}" required>
                    </div>
                </div>

                <div class="col-12"><div class="nutry-divider"><span>Address</span></div></div>

                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Street Address</label>
                        <input class="nutry-form-control" name="address" type="text"
                            value="{{ @$user->address }}">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">State</label>
                        <input class="nutry-form-control" name="state" type="text"
                            value="{{ @$user->state }}">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Zip Code</label>
                        <input class="nutry-form-control" name="zip" type="text"
                            value="{{ @$user->zip }}">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">City</label>
                        <input class="nutry-form-control" name="city" type="text"
                            value="{{ @$user->city }}">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Country</label>
                        <input class="nutry-form-control" value="{{ @$user->country_name }}" disabled>
                    </div>
                </div>

                <div class="col-12 mt-2">
                    <button class="nutry-btn nutry-btn--primary" type="submit" style="padding:12px 32px">
                        <i class="las la-save"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('script')
<script>
'use strict';
var loadFile = function(event) {
    var output = document.getElementById('output');
    output.src = URL.createObjectURL(event.target.files[0]);
    output.onload = function() { URL.revokeObjectURL(output.src) }
};
</script>
@endpush
