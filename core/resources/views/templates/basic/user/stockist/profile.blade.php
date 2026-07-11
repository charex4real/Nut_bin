@extends($activeTemplate . 'layouts.master_stockist')
@section('title', 'Stockist Profile')
@section('content')
@include($activeTemplate.'layouts.breadcrumb')

<div class="row">
    {{-- Left Sidebar --}}
    <div class="col-lg-3 mb-4">
        <div class="nutry-card" style="position:sticky;top:100px">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-store"></i></div>
                <div><div class="aw-head-title">Profile Sections</div></div>
            </div>
            <div style="padding:12px">
                <a class="sk-nav-item active" href="#basic-info" data-tab="#basic-info">
                    <i class="fas fa-building"></i> Basic Info
                </a>
                <a class="sk-nav-item" href="#location" data-tab="#location">
                    <i class="fas fa-map-marker-alt"></i> Location
                </a>
                <a class="sk-nav-item" href="#services" data-tab="#services">
                    <i class="fas fa-concierge-bell"></i> Services
                </a>
                <a class="sk-nav-item" href="#preview" data-tab="#preview">
                    <i class="fas fa-eye"></i> Preview
                </a>
            </div>
        </div>

        {{-- Status Card --}}
        <div class="nutry-card mt-3">
            <div class="nutry-card-body text-center">
                @if($stockist->is_verified)
                    <div style="width:56px;height:56px;background:rgba(22,163,74,.1);border:2px solid rgba(22,163,74,.3);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                        <i class="fas fa-check" style="color:#16a34a;font-size:22px"></i>
                    </div>
                    <span class="sk-status-verified"><i class="fas fa-shield-alt"></i> Verified Stockist</span>
                    <p class="mt-2 mb-0" style="font-size:12px;color:#64748b">Your account is verified and active</p>
                @else
                    <div style="width:56px;height:56px;background:rgba(245,158,11,.1);border:2px solid rgba(245,158,11,.3);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                        <i class="fas fa-clock" style="color:#d97706;font-size:22px"></i>
                    </div>
                    <span class="sk-status-pending"><i class="fas fa-hourglass-half"></i> Pending Verification</span>
                    <p class="mt-2 mb-0" style="font-size:12px;color:#64748b">Your account is pending admin verification</p>
                @endif
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('user.stockist.dashboard') }}" class="sk-btn-outline w-100 text-center d-block">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    {{-- Right Content --}}
    <div class="col-lg-9">
        <div class="tab-content">

            {{-- Basic Info Tab --}}
            <div class="tab-pane fade show active" id="basic-info">
                <div class="nutry-card">
                    <div class="aw-head">
                        <div class="aw-head-icon"><i class="fas fa-building"></i></div>
                        <div>
                            <div class="aw-head-title">Basic Business Information</div>
                            <div class="aw-head-sub">Core details about your business</div>
                        </div>
                    </div>
                    <div class="nutry-card-body">
                        <form id="basicInfoForm">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="sk-qty-label">Business Name <span class="text-danger">*</span></label>
                                    <input type="text" class="sk-input" name="business_name"
                                           value="{{ $stockist->business_name }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="sk-qty-label">Registration Number</label>
                                    <input type="text" class="sk-input" name="business_registration_number"
                                           value="{{ $stockist->business_registration_number }}"
                                           placeholder="Optional">
                                </div>
                                <div class="col-md-6">
                                    <label class="sk-qty-label">Business Email <span class="text-danger">*</span></label>
                                    <input type="email" class="sk-input" name="business_email"
                                           value="{{ $stockist->business_email }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="sk-qty-label">Business Phone <span class="text-danger">*</span></label>
                                    <input type="text" class="sk-input" name="business_phone"
                                           value="{{ $stockist->business_phone }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="sk-qty-label">Website</label>
                                    <input type="url" class="sk-input" name="website"
                                           value="{{ $stockist->website }}" placeholder="https://example.com">
                                </div>
                                <div class="col-12">
                                    <label class="sk-qty-label">Business Description</label>
                                    <textarea class="sk-input sk-textarea" name="business_description" rows="4"
                                              placeholder="Describe your business...">{{ $stockist->business_description }}</textarea>
                                    <small style="color:#94a3b8;font-size:12px">Tell customers about your business (max 1000 characters)</small>
                                </div>
                            </div>
                            <div class="text-end mt-4">
                                <button type="submit" class="sk-btn-green px-4">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Location Tab --}}
            <div class="tab-pane fade" id="location">
                <div class="nutry-card">
                    <div class="aw-head">
                        <div class="aw-head-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <div class="aw-head-title">Business Location</div>
                            <div class="aw-head-sub">Where your customers can find you</div>
                        </div>
                    </div>
                    <div class="nutry-card-body">
                        <form id="locationForm">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="sk-qty-label">Address Line 1 <span class="text-danger">*</span></label>
                                    <input type="text" class="sk-input" name="address_line_1"
                                           value="{{ $stockist->primaryLocation->address_line_1 ?? '' }}"
                                           placeholder="Street address, P.O. box" required>
                                </div>
                                <div class="col-12">
                                    <label class="sk-qty-label">Address Line 2</label>
                                    <input type="text" class="sk-input" name="address_line_2"
                                           value="{{ $stockist->primaryLocation->address_line_2 ?? '' }}"
                                           placeholder="Apartment, suite, unit, etc.">
                                </div>
                                <div class="col-md-4">
                                    <label class="sk-qty-label">City <span class="text-danger">*</span></label>
                                    <input type="text" class="sk-input" name="city"
                                           value="{{ $stockist->primaryLocation->city ?? '' }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="sk-qty-label">State <span class="text-danger">*</span></label>
                                    <input type="text" class="sk-input" name="state"
                                           value="{{ $stockist->primaryLocation->state ?? '' }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="sk-qty-label">Postal Code</label>
                                    <input type="text" class="sk-input" name="postal_code"
                                           value="{{ $stockist->primaryLocation->postal_code ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="sk-qty-label">Country <span class="text-danger">*</span></label>
                                    <select class="sk-input" name="country" required>
                                        @foreach(['Nigeria','Ghana','Kenya','South Africa'] as $country)
                                        <option value="{{ $country }}"
                                            {{ ($stockist->primaryLocation->country ?? 'Nigeria') == $country ? 'selected' : '' }}>
                                            {{ $country }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="sk-qty-label">Location Phone</label>
                                    <input type="text" class="sk-input" name="phone"
                                           value="{{ $stockist->primaryLocation->phone ?? '' }}">
                                </div>
                                <div class="col-12">
                                    <label class="sk-qty-label">Location Email</label>
                                    <input type="email" class="sk-input" name="email"
                                           value="{{ $stockist->primaryLocation->email ?? '' }}">
                                </div>
                            </div>
                            <div class="text-end mt-4">
                                <button type="submit" class="sk-btn-green px-4">
                                    <i class="fas fa-save me-2"></i>Save Location
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Services Tab --}}
            <div class="tab-pane fade" id="services">
                <div class="nutry-card">
                    <div class="aw-head">
                        <div class="aw-head-icon"><i class="fas fa-concierge-bell"></i></div>
                        <div>
                            <div class="aw-head-title">Services Offered</div>
                            <div class="aw-head-sub">What you provide to customers</div>
                        </div>
                    </div>
                    <div class="nutry-card-body">
                        <form id="servicesForm">
                            @csrf
                            <div id="servicesContainer"></div>
                            <div class="d-grid mt-3">
                                <button type="button" class="sk-btn-outline" id="addServiceBtn">
                                    <i class="fas fa-plus me-2"></i>Add Another Service
                                </button>
                            </div>
                            <div class="text-end mt-4">
                                <button type="submit" class="sk-btn-green px-4">
                                    <i class="fas fa-save me-2"></i>Save Services
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Preview Tab --}}
            <div class="tab-pane fade" id="preview">
                <div class="nutry-card">
                    <div class="aw-head">
                        <div class="aw-head-icon"><i class="fas fa-eye"></i></div>
                        <div>
                            <div class="aw-head-title">Profile Preview</div>
                            <div class="aw-head-sub">How your profile appears to customers</div>
                        </div>
                    </div>
                    <div class="nutry-card-body">
                        <div id="profilePreview">
                            <div class="text-center py-4" style="color:#94a3b8">
                                <i class="fas fa-eye fa-2x mb-2 d-block" style="color:#cbd5e1"></i>
                                Loading preview...
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@push('modal')
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="text-success mb-3"><i class="fas fa-check-circle fa-4x"></i></div>
                <h4 class="text-dark mb-3" id="successTitle">Success!</h4>
                <p class="text-muted mb-4" id="successMessage">Your changes have been saved successfully.</p>
                <button type="button" class="btn btn-success rounded-pill px-4" data-bs-dismiss="modal">Continue</button>
            </div>
        </div>
    </div>
</div>
@endpush

@push('script')
<script>
$(document).ready(function() {
    loadServices();

    // Manual tab switching (avoids Bootstrap's _getChildren Illegal invocation error)
    $('a[data-tab]').on('click', function(e) {
        e.preventDefault();
        var target = $(this).data('tab');

        $('a[data-tab]').removeClass('active');
        $(this).addClass('active');

        $('.tab-pane').removeClass('show active');
        $(target).addClass('show active');

        if (target === '#preview') loadProfilePreview();
    });

    $('#basicInfoForm').on('submit', function(e) {
        e.preventDefault();
        submitForm('{{ route("user.stockist.profile.basic-info") }}', $(this).serialize());
    });
    $('#locationForm').on('submit', function(e) {
        e.preventDefault();
        submitForm('{{ route("user.stockist.profile.location") }}', $(this).serialize());
    });
    $('#servicesForm').on('submit', function(e) {
        e.preventDefault();
        submitForm('{{ route("user.stockist.profile.services") }}', $(this).serialize());
    });
    $('#addServiceBtn').on('click', function() { addServiceField('', ''); });

    function submitForm(url, data) {
        $.ajax({
            url: url, method: 'POST', data: data,
            success: function(response) {
                if (response.success) {
                    $('#successTitle').text('Saved!');
                    $('#successMessage').text(response.message);
                    $('#successModal').modal('show');
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() { alert('An error occurred. Please try again.'); }
        });
    }

    function loadServices() {
        $.get('{{ route("user.stockist.profile.data") }}', function(response) {
            if (response.success) {
                $('#servicesContainer').empty();
                const services = response.services.length > 0 ? response.services : [
                    { service_name: 'Product Redemption', description: 'Redeem customer products using invoice codes' },
                    { service_name: 'Customer Support',   description: 'Provide support and assistance to customers' }
                ];
                services.forEach(s => addServiceField(s.service_name, s.description));
            }
        });
    }

    function addServiceField(name, desc) {
        const id = Date.now();
        $('#servicesContainer').append(`
            <div class="service-item mb-3 p-3" style="border:1px solid #e2e8f0;border-radius:12px;background:#f8fafc" data-id="${id}">
                <div class="row g-2">
                    <div class="col-md-5">
                        <label class="sk-qty-label">Service Name</label>
                        <input type="text" class="sk-input service-name" name="serviceName[]"
                               value="${name}" placeholder="e.g., Product Redemption">
                    </div>
                    <div class="col-md-6">
                        <label class="sk-qty-label">Description</label>
                        <textarea class="sk-input service-description" name="description[]" rows="2">${desc}</textarea>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="sk-btn-outline btn-sm w-100"
                                onclick="$(this).closest('.service-item').remove()" style="color:#dc2626;border-color:rgba(220,38,38,.3)">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `);
    }

    function loadProfilePreview() {
        $.get('{{ route("user.stockist.profile.data") }}', function(response) {
            if (!response.success) return;
            const s = response.stockist;
            const l = response.primary_location;
            const svcs = response.services;
            let html = `<div class="row g-3">
                <div class="col-md-6">
                    <h6 style="color:#16a34a;font-weight:700;margin-bottom:12px">Business Information</h6>
                    <div style="font-size:13px;line-height:1.9;color:#475569">
                        <strong>Name:</strong> ${s.business_name}<br>
                        <strong>Email:</strong> ${s.business_email}<br>
                        <strong>Phone:</strong> ${s.business_phone}<br>
                        ${s.website ? `<strong>Website:</strong> <a href="${s.website}" target="_blank">${s.website}</a><br>` : ''}
                        ${s.business_registration_number ? `<strong>Reg No:</strong> ${s.business_registration_number}<br>` : ''}
                    </div>
                    ${s.business_description ? `<p style="font-size:13px;color:#64748b;margin-top:8px">${s.business_description}</p>` : ''}
                </div>
                <div class="col-md-6">
                    <h6 style="color:#16a34a;font-weight:700;margin-bottom:12px">Location</h6>`;
            if (l) {
                html += `<div style="font-size:13px;line-height:1.9;color:#475569">
                    ${l.address_line_1}<br>
                    ${l.address_line_2 ? l.address_line_2 + '<br>' : ''}
                    ${l.city}, ${l.state}<br>
                    ${l.country}${l.postal_code ? ' — ' + l.postal_code : ''}
                </div>`;
            } else {
                html += `<p style="color:#94a3b8;font-size:13px">No location information yet.</p>`;
            }
            html += `</div></div>`;
            if (svcs.length > 0) {
                html += `<div class="mt-3"><h6 style="color:#16a34a;font-weight:700;margin-bottom:10px">Services</h6>
                    <div class="d-flex flex-wrap gap-2">`;
                svcs.forEach(s => { html += `<span class="sk-status-verified" style="font-size:12px">${s.service_name}</span>`; });
                html += `</div></div>`;
            }
            $('#profilePreview').html(html);
        });
    }
});
</script>
@endpush
