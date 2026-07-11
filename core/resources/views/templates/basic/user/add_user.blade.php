@extends($activeTemplate . 'layouts.master')
@push('style')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #12715d;
            --primary-dark: #4fa362;
            --primary-light: #7dc98d;
            --secondary-color: #198754;
            --primary-dark: #12715d;
            --success-color: #12715d;
            --accent-color: #f093fb;
            --warning-color: #ffc107;
            --text-dark: #2d3748;
            --text-light: #718096;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --light-color: #f8f9fc;
            --dark-color: #5a5c69;
        }
        .card-header {
            background: linear-gradient(to right, var(--primary-color), var(--primary-dark));
            color: var(--white);
            text-align: center;
            padding: 15px 20px;
            border-bottom: none;
        }
        .brand-logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .brand-logo i {
            font-size: 2.5rem;
            color: var(--white);
        }

        .registration-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .registration-header {
            background: linear-gradient(to right, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 0px 0px 15px 0px;
            text-align: center;
        }
        
        .registration-header h2 {
            margin: 0;
            font-weight: 600;
        }
        
        .registration-body {
            padding: 30px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background-color: #e9ecef;
            z-index: 1;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        
        .step-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            color: var(--secondary-color);
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .step.active .step-icon {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 0 0 5px rgba(99, 187, 116, 0.2);
        }
        
        .step.completed .step-icon {
            background-color: var(--success-color);
            color: white;
        }
        
        .step-label {
            font-size: 14px;
            color: var(--secondary-color);
            font-weight: 500;
        }
        
        .step.active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .form-step {
            display: none;
        }
        
        .form-step.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark-color);
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #d1d3e2;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(99, 187, 116, 0.25);
        }
        
        .input-group-text {
            background-color: #f8f9fc;
            border: 1px solid #d1d3e2;
            border-radius: 8px;
        }
        
        .btn {
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-light {
            background-color: #f8f9fc;
            border-color: #d1d3e2;
            color: var(--dark-color);
        }
        
        .btn-light:hover {
            background-color: #e2e6ea;
            border-color: #d1d3e2;
        }
        
        .toggle-section {
            margin-bottom: 20px;
        }
        
        .toggle-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            background-color: #f8f9fc;
            border: 1px solid #d1d3e2;
            border-radius: 8px;
            padding: 12px 15px;
            font-weight: 500;
            color: var(--dark-color);
            transition: all 0.3s;
        }
        
        .toggle-btn:hover {
            background-color: #e9ecef;
        }
        
        .toggle-btn i {
            transition: transform 0.3s;
        }
        
        .toggle-btn.collapsed i {
            transform: rotate(0deg);
        }
        
        .toggle-btn:not(.collapsed) i {
            transform: rotate(180deg);
        }
        
        .password-toggle {
            cursor: pointer;
            color: var(--primary-color);
            font-size: 14px;
            margin-top: 5px;
            display: inline-flex;
            align-items: center;
        }
        
        .password-toggle i {
            margin-right: 5px;
        }
        
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .form-check-label {
            color: var(--dark-color);
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .summary-item:last-child {
            border-bottom: none;
        }
        
        .summary-label {
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .summary-value {
            color: var(--secondary-color);
        }
        
        .alert {
            border-radius: 8px;
            padding: 12px 15px;
        }
        
        .success-checkmark {
            display: flex;
            justify-content: center;
            margin: 30px 0;
        }
        
        .success-checkmark .check-icon {
            width: 80px;
            height: 80px;
            position: relative;
            border-radius: 50%;
            box-sizing: content-box;
            border: 4px solid var(--success-color);
        }
        
        .success-checkmark .check-icon::before {
            top: 3px;
            left: -2px;
            width: 30px;
            transform-origin: 100% 50%;
            border-radius: 100px 0 0 100px;
        }
        
        .success-checkmark .check-icon::after {
            top: 0;
            left: 30px;
            width: 60px;
            transform-origin: 0 50%;
            border-radius: 0 100px 100px 0;
            animation: rotate-circle 4.25s ease-in;
        }
        
        .success-checkmark .check-icon .icon-line {
            height: 5px;
            background-color: var(--success-color);
            display: block;
            border-radius: 2px;
            position: absolute;
            z-index: 10;
        }
        
        .success-checkmark .check-icon .icon-line.line-tip {
            top: 46px;
            left: 14px;
            width: 25px;
            transform: rotate(45deg);
            animation: icon-line-tip 0.75s;
        }
        
        .success-checkmark .check-icon .icon-line.line-long {
            top: 38px;
            right: 8px;
            width: 47px;
            transform: rotate(-45deg);
            animation: icon-line-long 0.75s;
        }
        
        @keyframes rotate-circle {
            0% { transform: rotate(-45deg); }
            5% { transform: rotate(-45deg); }
            12% { transform: rotate(-405deg); }
            100% { transform: rotate(-405deg); }
        }
        
        @keyframes icon-line-tip {
            0% { width: 0; left: 1px; top: 19px; }
            54% { width: 0; left: 1px; top: 19px; }
            70% { width: 50px; left: -8px; top: 37px; }
            84% { width: 17px; left: 21px; top: 48px; }
            100% { width: 25px; left: 14px; top: 45px; }
        }
        
        @keyframes icon-line-long {
            0% { width: 0; right: 46px; top: 54px; }
            65% { width: 0; right: 46px; top: 54px; }
            84% { width: 55px; right: 0px; top: 35px; }
            100% { width: 47px; right: 8px; top: 38px; }
        }
        
        .validation-feedback {
            display: none;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .is-valid + .validation-feedback.valid-feedback,
        .is-invalid + .validation-feedback.invalid-feedback {
            display: block;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 5px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .form-control.loading {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24'%3E%3Cpath fill='%2363bb74' d='M12,4a8,8,0,0,1,7.89,6.7A1.53,1.53,0,0,0,21.38,12h0a1.5,1.5,0,0,0,1.48-1.75,11,11,0,0,0-21.72,0A1.5,1.5,0,0,0,2.62,12h0a1.53,1.53,0,0,0,1.49-1.3A8,8,0,0,1,12,4Z'%3E%3CanimateTransform attributeName='transform' type='rotate' dur='0.75s' values='0 12 12;360 12 12' repeatCount='indefinite'/%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 20px;
        }
        
        .referral-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 10px 15px;
            margin-top: 10px;
            border-left: 4px solid var(--primary-color);
            animation: fadeIn 0.3s ease;
        }
        
        .referral-name {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .error-message {
            color: var(--danger-color);
            font-size: 14px;
            margin-top: 5px;
        }
        
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }
        
        .loading-overlay .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
    </style>
@endpush

@section('content')
@include($activeTemplate.'layouts.breadcrumb')
    <div class="container">
        <div class="registration-container">
         
            <div class="registration-body">
                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step active" id="step1">
                        <div class="step-icon">1</div>
                        <div class="step-label">Referral & Placement</div>
                    </div>
                    <div class="step" id="step2">
                        <div class="step-icon">2</div>
                        <div class="step-label">Account Details</div>
                    </div>
                    <div class="step" id="step3">
                        <div class="step-icon">3</div>
                        <div class="step-label">Personal Info</div>
                    </div>
                    <div class="step" id="step4">
                        <div class="step-icon">4</div>
                        <div class="step-label">Review & Submit</div>
                    </div>
                </div>
                
                <!-- Step 1: Referral & Placement -->
                <div class="form-step active" id="step1-form">
                    <h4 class="mb-4">Referral & Placement Information</h4>
                    
                    <div class="form-group">

                        <label for="referralUsername" class="form-label">Sponsor Username</label>
                        <input type="text" class="form-control" id="referralUsername" placeholder="Enter referral username" >

                        <div class="validation-feedback valid-feedback referralUsernameTrue">
                            <i class="fas fa-check-circle text-success me-1"></i> <span id="referral-valid-message"></span>
                        </div>

                        <div class="validation-feedback invalid-feedback referralUsernameFalse">
                            <i class="fas fa-exclamation-circle text-danger me-1"></i> <span id="referral-invalid-message"></span>
                        </div>

                        <div id="referralInfo" class="referral-info" style="display: none;">
                            Sponsored by: <span class="referral-name" id="referralFullName"></span>
                        </div>
                    </div>
                    
                    <div class="toggle-section">
                        <button class="toggle-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#parentPlacementSection">
                            <span> Placement (Parent)</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        
                        <div class="collapse mt-3" id="parentPlacementSection">
                            <div class="form-group">
                                <label for="parentUsername" class="form-label">@lang(' Placement Username')</label>

                                @if($placement)
                                    <input type="text" class="form-control" id="parentUsername" value="{{ $placement }}" placeholder="Enter placement username">
                                    <div class="validation-feedback valid-feedback">
                                        <i class="fas fa-check-circle text-success me-1"></i> Placement username is valid
                                    </div>
                                @else
                                    <input type="text" class="form-control" id="parentUsername" placeholder="Enter Placement username">
                                    <div class="validation-feedback valid-feedback">
                                        <i class="fas fa-check-circle text-success me-1"></i> Placement username is valid
                                    </div>
                                    <div class="validation-feedback invalid-feedback">
                                        <i class="fas fa-exclamation-circle text-danger me-1"></i> Placement username does not exist
                                    </div>
                                @endif
                            </div>
                            
                            <div class="form-group">
                                <label for="placementPosition" class="form-label">Placement Position</label>

                                <select class="form-select" id="placementPosition">
                                    <option value="" selected disabled>Select placement position</option>
                                    @if($pos)
                                    <option value="{{ $vvlue }}" selected >{{ $pos }}</option>
                                    @else
                                    <option value="1">Left</option>
                                    <option value="2">Right</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-light" disabled>Previous</button>
                        <button type="button" class="btn btn-primary" id="nextToStep2">Next</button>
                    </div>
                </div>
                
                <!-- Step 2: Account Details -->
                <div class="form-step" id="step2-form">
                    <h4 class="mb-4">Account Details</h4>
                    
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control"  id="username" placeholder="Choose a username">
                        <div class="validation-feedback valid-feedback">
                            <i class="fas fa-check-circle text-success me-1"></i> Username is available
                        </div>
                        <div class="validation-feedback invalid-feedback">
                            <i class="fas fa-exclamation-circle text-danger me-1"></i> Username is already taken
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" placeholder="Enter your email">
                        
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" placeholder="Create a password">
                        <div class="validation-feedback invalid-feedback">
                            <i class="fas fa-exclamation-circle text-danger me-1"></i> Password must be at least 6 characters
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm your password">
                        
                        <div class="validation-feedback invalid-feedback">
                            <i class="fas fa-exclamation-circle text-danger me-1"></i> Passwords do not match
                        </div>
                    </div>
                    
                    <div class="password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i> Show Passwords
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-light" id="backToStep1">Previous</button>
                        <button type="button" class="btn btn-primary" id="nextToStep3">Next</button>
                    </div>
                </div>
                
                <!-- Step 3: Personal Information -->
                <div class="form-step" id="step3-form">
                    <h4 class="mb-4">Personal Information</h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="firstName" placeholder="Enter your first name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="lastName" placeholder="Enter your last name">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country" class="form-label">Country</label>
                                <select name="country"  id="country" class="form-select" required>
                                    @foreach ($countries as $key => $country)
                                    <option value="" selected disabled>Select your country</option>
                                        <option data-mobile_code="{{ $country->dial_code }}" value="{{ $country->country }}" data-code="{{ $key }}">{{ __($country->country) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Gender</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                                        <label class="form-check-label" for="male">
                                            Male
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                        <label class="form-check-label" for="female">
                                            Female
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="mobile" class="form-label">Mobile Number</label>
                        <div class="input-group">
                            <span class="input-group-text" id="countryCode">+1</span>
                            <input type="tel" class="form-control" id="mobile" placeholder="Enter your mobile number">
                        </div>
                    </div>
                    
                    <div class="row">

                       <div class="col-md-6"> 
                        <div class="form-group">
                                    <label class="form--label">@lang('Address')</label>
                                    <textarea type="text" class="form-control" id="address"  rows="1" >{{ old('address') }}</textarea>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" placeholder="Enter your city">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="state" class="form-label">State/Province</label>
                                <input type="text" class="form-control" id="state" placeholder="Enter your state">
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-light" id="backToStep2">Previous</button>
                        <button type="button" class="btn btn-primary" id="nextToStep4">Next</button>
                    </div>
                </div>
                
                <!-- Step 4: Review & Submit -->
                <div class="form-step" id="step4-form">
                    <h4 class="mb-4">Review Your Information</h4>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> Please review all your information before submitting.
                    </div>
                    
                    <div class="summary-section mb-4">
                        <h5 class="mb-3">Referral & Placement</h5>
                        <div class="summary-item">
                            <span class="summary-label">Referral Username:</span>
                            <span class="summary-value" id="summary-referral">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Placement Username:</span>
                            <span class="summary-value" id="summary-parent">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Placement Position:</span>
                            <span class="summary-value" id="summary-placement">-</span>
                        </div>
                    </div>
                    
                    <div class="summary-section mb-4">
                        <h5 class="mb-3">Account Details</h5>
                        <div class="summary-item">
                            <span class="summary-label">Username:</span>
                            <span class="summary-value" id="summary-username">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Email:</span>
                            <span class="summary-value" id="summary-email">-</span>
                        </div>
                    </div>
                    
                    <div class="summary-section mb-4">
                        <h5 class="mb-3">Personal Information</h5>
                        <div class="summary-item">
                            <span class="summary-label">Full Name:</span>
                            <span class="summary-value" id="summary-fullname">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Country:</span>
                            <span class="summary-value" id="summary-country">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Gender:</span>
                            <span class="summary-value" id="summary-gender">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Mobile:</span>
                            <span class="summary-value" id="summary-mobile">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">City & State:</span>
                            <span class="summary-value" id="summary-location">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Address:</span>
                            <span class="summary-value" id="summary-address">-</span>
                        </div>
                    </div>
                    
                        <div class="col-md-12">
                            <div class="form--group">
                                <label class="form--label">@lang('Projects')</label>
                                <select class="planId form-control form-select" id="planId" name="planId">
                                    @foreach ($plans as $data)
                                    <option value="{{ $data->id }}">
                                        {{ __(strtoupper($data->name)) }} -- {{ showAmount($data->price) }}
                                    </option>
                                     @endforeach
                                                  
                                </select>
                                <small class="text--primary ">Note: This money will bededucted from your wallet</small><br>
                                                
                            </div>
                        </div>
                    

                    
                    
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="agreeTerms">
                        <label class="form-check-label" for="agreeTerms">
                            I agree to the <a href="#" class="text-primary">Terms of Use</a> and <a href="#" class="text-primary">Member Investment Policy</a>
                        </label>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-light" id="backToStep3">Previous</button>
                        <button type="button" class="btn btn-success" id="submitForm" disabled>
                            <span class="submit-text">Submit Registration</span>
                            <span class="loading-spinner" style="display: none;"></span>
                        </button>
                    </div>


                </div>
                
                <!-- Success Message (hidden by default) -->
                <div class="form-step text-center" id="success-message">
                    <div class="success-checkmark ">
                        <div class="check-icon">
                            <span class="icon-line line-tip"></span>
                            <span class="icon-line line-long"></span>
                            <div class="icon-circle"></div>
                            <div class="icon-fix"></div>
                        </div>
                    </div>
                    <h3 class="text-success mb-3">CONGRATULATION!!!</h3>
                    <h3 class="text-success mb-3">Registration Successful!</h3>
                    
                </div>


            </div>
        </div>
    </div>

@endsection

@push('modal')  
    <div class="modal fade" id="existModalCenter" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="existModalLongTitle">@lang('You are with us')</h5>
                    <span class="close" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </span>
                </div>
                <div class="modal-body">
                    <h6 class="text-center">@lang('This account already Exist ')</h6>
                </div>
                <div class="modal-footer">
                    <button class="btn--sm btn btn-dark" data-bs-dismiss="modal" type="button">@lang('Close')</button>
                    
                </div>
            </div>
        </div>
    </div>
@endpush

@push('script')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
        $(document).ready(function() {
            // CSRF Token Setup for AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Step navigation
            const step1Form = $('#step1-form');
            const step2Form = $('#step2-form');
            const step3Form = $('#step3-form');
            const step4Form = $('#step4-form');
            const successMessage = $('#success-message');
            
            const step1 = $('#step1');
            const step2 = $('#step2');
            const step3 = $('#step3');
            const step4 = $('#step4');
            
            // Navigation buttons
            $('#nextToStep2').on('click', function() {
                if (validateStep1()) {
                    showStep(2);
                }
            });
            
            $('#backToStep1').on('click', function() {
                showStep(1);
            });
            
            $('#nextToStep3').on('click', function() {
                if (validateStep2()) {
                    showStep(3);
                }
            });
            
            $('#backToStep2').on('click', function() {
                showStep(2);
            });
            
            $('#nextToStep4').on('click', function() {
                if (validateStep3()) {
                    updateSummary();
                    showStep(4);
                }
            });
            
            $('#backToStep3').on('click', function() {
                showStep(3);
            });
            
            // Show/hide password functionality
            $('#togglePassword').on('click', function() {
                const password = $('#password');
                const confirmPassword = $('#confirmPassword'); 
                const icon = $(this).find('i');
                
                if (password.attr('type') == 'password') {
                    password.attr('type', 'text');
                    confirmPassword.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                    $(this).html('<i class="fas fa-eye-slash"></i> Hide Passwords');
                } else {
                    password.attr('type', 'password');
                    confirmPassword.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                    $(this).html('<i class="fas fa-eye"></i> Show Passwords');
                }
            });
            
            // Enable submit button when terms are agreed
            $('#agreeTerms').on('change', function() {
                $('#submitForm').prop('disabled', !$(this).is(':checked'));
            });
            
            // Form submission
            $('#submitForm').on('click', function() {
                submitRegistration();
            });
            
            // Go to login button
            $('#goToLogin').on('click', function() {
                alert('In a real application, this would redirect to the login page.');
                // window.location.href = '/login';
            });
            
            
            // Update country code based on selected country
            $('#country').on('change', function() {
                const countryCodeMap = {
                    'ng': '+234',
                    'us': '+1',
                    'uk': '+44',
                    'ca': '+1',
                    'au': '+61',
                    
                    'za': '+27',
                    'gh': '+233'
                };
                
                const countryCode = countryCodeMap[$(this).val()] || '+234';
                $('#countryCode').text(countryCode);
            });
            
            // Username availability check with AJAX
            $('#username').on('blur', function() {
                const username = $(this).val();
                if (username.length < 3) {
                    setValidationState($(this), false, 'Username must be at least 3 characters');
                    return;
                }
                
                // Show loading state
                $(this).addClass('loading');
                
                // AJAX request to check username availability
                checkUsernameAvailability(username)
                    .then(response => {
                        $(this).removeClass('loading');
                        if (response.available) {
                            setValidationState($(this), true, 'Username is available');
                        } else {
                            setValidationState($(this), false, response.message || 'Username is already taken');
                        }
                    })
                    .catch(error => {
                        $(this).removeClass('loading');
                        console.error('Error checking username:', error);
                        setValidationState($(this), false, 'Error checking username availability');
                    });
            });
            
            // Referral username check with AJAX using jQuery
            $('#referralUsername').on('keyup', function() {
                const referral = $(this).val();

                if (referral.length < 4) {
                   // alert(referral);


                    setValidationState($(this), false, 'Referral username must be at least 4 characters');
                    $('.referralUsernameFalse').hide();

                    //hideReferralInfo();
                    return;
                } else {
                   // alert(' good');
                
                // Show loading state
                $(this).addClass('loading');


                // AJAX request using jQuery to check referral username
                checkReferralUsername(referral)
                    .then(response => {
                        $(this).removeClass('loading');
                        //alert(response.message);
                        if (response.exists) {
                            setValidationState($(this), true, 'Referral username is valid s');
                            showReferralInfo(response.fullname);
                        } else {
                            setValidationState($(this), false, response.message || 'Referral username does not exist');
                            hideReferralInfo();
                        }
                    })
                    .catch(error => {
                        $(this).removeClass('loading');
                        console.error('Error checking referral:', error);
                        setValidationState($(this), false, 'Error checking referral username');
                        hideReferralInfo();
                    });

                }
            });
            
            // Parent username check with AJAX
            $('#parentUsername').on('keyup', function() {
                const parent = $(this).val();
                if (parent.length < 4) {
                    setValidationState($(this), false, 'Parent username must be at least 4 characters');
                    return;
                }
                
                // Show loading state
                $(this).addClass('loading');
                
                // AJAX request to check parent username
                checkParentUsername(parent)
                    .then(response => {
                        $(this).removeClass('loading');
                        if (response.exists) {
                            setValidationState($(this), true, 'Placement username is valid');
                        } else {
                            setValidationState($(this), false, response.message || 'Parent username does not exist');
                        }
                    })
                    .catch(error => {
                        $(this).removeClass('loading');
                        console.error('Error checking parent:', error);
                        setValidationState($(this), false, 'Error checking parent username');
                    });
            });
            
            // Email validation and availability check with AJAX
            $('#email').on('blur', function() {
                const email = $(this).val();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (!emailRegex.test(email)) {
                    setValidationState($(this), false, 'Please enter a valid email address');
                    return;
                }
                
                // Show loading state
                $(this).addClass('loading');
                
                // AJAX request to check email availability
                /*checkEmailAvailability(email)
                    .then(response => {
                        $(this).removeClass('loading');
                        if (response.available) {
                            setValidationState($(this), true, 'Email is available');
                        } else {
                            //setValidationState($(this), false, response.message || 'Email is already registered');
                        }
                    })
                    .catch(error => {
                        $(this).removeClass('loading');
                        console.error('Error checking email:', error);
                        setValidationState($(this), false, 'Error checking email availability');
                    });
                    */

            });
            
            // Password validation
            $('#password').on('keyup', function() {
                const password = $(this).val();
                //alert(password.length);
                if (password.length > 5) {
                    //setValidationState($(this), true, '');
                    //setValidationState($(this), false, 'Password must be at least 4 characters');

                // Also validate confirm password if it has a value
                    if ($('#confirmPassword').val()) {
                        validatePasswordMatch();
                    }
                } 
            });
            
            // Confirm password validation
            $('#confirmPassword').on('keyup', function(){
                const confirmPassword = $(this).val();
                
                if (confirmPassword.length > 5) {
                   // setValidationState($(this), true, '');
                    validatePasswordMatch();
                }
            });
            // validate password

            function validatePasswordMatch() {
                const password = $('#password').val();
                const confirmPassword = $('#confirmPassword').val();

                
                if (password == confirmPassword) {
                     //alert('Matches');
                     //setValidationState($('#confirmPassword'), true, '');
                    
                } else  {
                    //alert('do not Matches');
                   // setValidationState($('#confirmPassword'), false, 'Passwords do not matches');
                   
                }

            }

            
            // AJAX functions using jQuery
            function checkUsernameAvailability(username) {
                return new Promise((resolve, reject) => {
                    $.ajax({
                        url: '{{ route("user.check.username") }}',
                        method: 'POST',
                        data: { username: username },
                        success: function(response) {
                            resolve(response);
                        },
                        error: function(xhr, status, error) {
                            reject(error);
                        }
                    });
                });
            }
            
            function checkReferralUsername(referral) {
                return new Promise((resolve, reject) => {
                    //alert(referral);
                    var token = '{{ csrf_token() }}';
                    $.ajax({
                        url: '{{ route("user.check.referral.username") }}',
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json' // Crucial: prevents 302 redirect on validation fail
                        },
                        data: { 
                            username: referral, 
                            _token: token 
                        }
                    })
                    .done(function(response) {
                        // Replaces .success()
                        //alert(response.message);
                        resolve(response);
                    })
                    .fail(function(xhr, status, error) {
                        // Replaces .error()
                        // Returning xhr.responseJSON allows you to see Laravel validation errors
                        reject(xhr.responseJSON || error);
                    });
                   
                    /*$.ajax({
                        url: '{{ route("user.check.referral.username") }}',
                        method: 'POST',
                        data: { username: referral, _token: token},
                        success: function(response) {
                            alert(response);
                            resolve(response);
                        },
                        error: function(xhr, status, error) {
                            reject(error);
                        } 
                    });*/
                });
            }
            
            function checkParentUsername(parent) {
                return new Promise((resolve, reject) => {
                    var token = '{{ csrf_token() }}';
                    $.ajax({
                        url: '{{ route("user.check.referral.username") }}',
                        method: 'POST',
                    
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            'Accept': 'application/json' // Add this line
                         },
                        data: { 
                            username: parent, 
                            _token: token 
                        }
                    })
                    .done(function(response) {
                        // Replaces .success()
                        //alert(response.message);
                        resolve(response);
                    })
                    .fail(function(xhr, status, error) {
                        // Replaces .error()
                        // Returning xhr.responseJSON allows you to see Laravel validation errors
                        reject(xhr.responseJSON || error);
                    });
                });
            }
            
           
            function submitRegistration() {
                const submitBtn = $('#submitForm');
                const submitText = submitBtn.find('.submit-text');
                const spinner = submitBtn.find('.loading-spinner');
                const token = '{{ csrf_token() }}';
                
                // Show loading state
                submitText.text('Processing...');
                spinner.show();
                submitBtn.prop('disabled', true);
                
                // Show loading overlay
                $('#loadingOverlay').show();
                
                // Collect form data
               

                var plan_id = $('#planId').val();
                var sponsor = $('#referralUsername').val();
                var parent = $('#parentUsername').val();
                var position = $('#placementPosition').val();
                var username = $('#username').val();
                var email = $('#email').val();
                var password = $('#password').val();
                var confirmPassword = $('#confirmPassword').val();
                
                var firstname = $('#firstName').val();
                var lastname = $('#lastName').val();
                var country = $('#country').val();
                var sex = $('input[name="gender"]:checked').val();
                var mobile = $('#mobile').val();
                var city = $('#city').val();
                var address = $('#address').val();
                
                var state = $('#state').val();
                var agree_terms = $('#agreeTerms').is(':checked') ? 1 : 0;

                // AJAX registration request using jQuery
                $.ajax({
                    url: '{{ route("user.submitUserForm") }}',
                    method: 'POST',
                    data: {plan_id, sponsor, parent, position, username, firstname, lastname, mobile, email, city, country, address, state, sex, password, confirmPassword, agree_terms,  _token: token }
                    })
                .done(function(response) {
                    submitText.text('Submit Registration');
                    spinner.hide();
                    $('#loadingOverlay').hide();
                    if (response.success) {
                            showStep(5); // Show success message
                    } else {
                        // Show validation errors
                        if (response.errors) {
                            let errorMessages = [];
                            $.each(response.errors, function(field, messages) {
                                    errorMessages = errorMessages.concat(messages);
                            });
                            alert('Registration failed:\n' + errorMessages.join('\n'));
                        } else {
                            alert('Registration failed: ' + response.message);
                        }
                        submitBtn.prop('disabled', false);
                    }
                })
                .fail(function(xhr, status, error) {
                    submitText.text('Submit Registration');
                    spinner.hide();
                    $('#loadingOverlay').hide();
                    submitBtn.prop('disabled', false);
                
                        
                    console.error('Registration error:', error);
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let errorMessages = [];
                        $.each(xhr.responseJSON.errors, function(field, messages) {
                            errorMessages = errorMessages.concat(messages);
                        });
                        alert('Validation errors:\n' + errorMessages.join('\n'));
                    } else {
                        alert('An error occurred during registration. Please try again.');
                    }
                });
            }
            
            
            
            // Function to show a specific step
            function showStep(stepNumber) {
                // Hide all steps
                $('.form-step').removeClass('active');
                
                // Remove active class from all step indicators
                $('.step').removeClass('active completed');
                
                // Show the selected step
                if (stepNumber === 1) {
                    step1Form.addClass('active');
                    step1.addClass('active');
                } else if (stepNumber === 2) {
                    step2Form.addClass('active');
                    step2.addClass('active');
                    step1.addClass('completed');
                } else if (stepNumber === 3) {
                    step3Form.addClass('active');
                    step3.addClass('active');
                    step1.addClass('completed');
                    step2.addClass('completed');
                } else if (stepNumber === 4) {
                    step4Form.addClass('active');
                    step4.addClass('active');
                    step1.addClass('completed');
                    step2.addClass('completed');
                    step3.addClass('completed');
                } else if (stepNumber === 5) {
                    successMessage.addClass('active');
                    step1.addClass('completed');
                    step2.addClass('completed');
                    step3.addClass('completed');
                    step4.addClass('completed');
                }
            }
            
            // Function to set validation state for form fields
            function setValidationState(field, isValid, message) {
                field.removeClass('is-valid is-invalid');
                
                if (isValid) {
                    //alert('true');
                    field.addClass('is-valid');
                } else {

                    //alert('false');
                    field.addClass('is-invalid');
                }
                // Find the appropriate feedback element
                const feedback = field.next('.validation-feedback');
                
                if (feedback.length) {
                   // alert(message);
                    if (!isValid) {
                        //alert(message);
                        feedback.find('span').text(message);
                        feedback.removeClass('valid-feedback').addClass('invalid-feedback');
                    } else {
                        feedback.find('span').text(message);
                        feedback.removeClass('invalid-feedback').addClass('valid-feedback');
                    }
                }
            }
            
            // Function to show referral information
            function showReferralInfo(fullname) {
                $('#referralFullName').text(fullname);
                $('#referral-valid-message').text(`Referral username is valid - ${fullname}`);
                $('#referralInfo').show();
            }
            
            // Function to hide referral information
            function hideReferralInfo() {
                $('#referral-valid-message').text('Referral username is valid');
                $('#referralInfo').hide();
            }
             

            // Step validation functions
            function validateStep1() {
                const referralUsername = $('#referralUsername');
                if (!referralUsername.val()) {
                    setValidationState(referralUsername, false, 'Referral username is required');
                    return false;
                }
                

                // Check if referral username is valid
                if (!referralUsername.hasClass('is-valid')) {
                    setValidationState(referralUsername, false, 'Please verify the referral username');
                    return false;
                }
                 return true;
            }
            
            function validateStep2() {
                const username = $('#username');
                const email = $('#email');
                const password = $('#password');
                const confirmPassword = $('#confirmPassword');
                
                let isValid = true;
                
                if (!username.val()) {
                    setValidationState(username, false, 'Username is required');
                    isValid = false;
                } else if (!username.hasClass('is-valid')) {
                    setValidationState(username, false, 'Please verify the username availability');
                    isValid = false;
                }
                
                if (!email.val()) {
                    setValidationState(email, false, 'Email is required');
                    isValid = false;
                } 
                
                if (!password.val()) {
                    setValidationState(password, false, 'Password is required');
                    isValid = false;
                } else if (password.val().length < 5) {
                    setValidationState(password, false, 'Password must be at least 5 characters');
                    isValid = false;
                }
                
                if (!confirmPassword.val()) {
                    setValidationState(confirmPassword, false, 'Please confirm your password');
                    isValid = false;
                } else if (password.val() !== confirmPassword.val()) {
                    setValidationState(confirmPassword, false, 'Passwords do not match');
                    isValid = false;
                }
                
                return isValid;
            }
            
            function validateStep3() {
                const firstName = $('#firstName');
                const lastName = $('#lastName');
                const country = $('#country');
                const gender = $('input[name="gender"]:checked');
                const mobile = $('#mobile');
                const city = $('#city');
                const address = $('#address');
                
                const state = $('#state');
                
                let isValid = true;
                
                if (!firstName.val()) {
                    setValidationState(firstName, false, 'First name is required');
                    isValid = false;
                } else {
                    setValidationState(firstName, true, '');
                }
                
                if (!lastName.val()) {
                    setValidationState(lastName, false, 'Last name is required');
                    isValid = false;
                } else {
                    setValidationState(lastName, true, '');
                }
                
                if (!country.val()) {
                    setValidationState(country, false, 'Country is required');
                    isValid = false;
                } else {
                    setValidationState(country, true, '');
                }
                
                if (!gender.length) {
                    alert('Please select your gender');
                    isValid = false;
                }
                
                if (!mobile.val()) {
                    setValidationState(mobile, false, 'Mobile number is required');
                    isValid = false;
                } else {
                    setValidationState(mobile, true, '');
                }
                
                if (!city.val()) {
                    setValidationState(city, false, 'City is required');
                    isValid = false;
                } else {
                    setValidationState(city, true, '');
                }
                if (!address.val()) {
                    setValidationState(address, false, 'Address is required');
                    isValid = false;
                } else {
                    setValidationState(address, true, '');
                }
                
                if (!state.val()) {
                    setValidationState(state, false, 'State is required');
                    isValid = false;
                } else {
                    setValidationState(state, true, '');
                }
                
                return isValid;
            }
            
            // Function to update the summary section
            function updateSummary() {
                $('#summary-referral').text($('#referralUsername').val() || '-');

                $('#summary-parent').text($('#parentUsername').val() || '-');
                const vvv =  $('#placementPosition').val();
                if (vvv) { 
                    var ttx = 'left';
                } else {
                    var ttx = 'right';
                }

                $('#summary-placement').text(ttx || '-');

                $('#summary-username').text($('#username').val() || '-');
                $('#summary-email').text($('#email').val() || '-');
                $('#summary-fullname').text(
                    ($('#firstName').val() || '') + ' ' + ($('#lastName').val() || '')
                );
                $('#summary-address').text($('#address').val() || '-');
                
                
                
                $('#summary-country').text(
                    $('#country option:selected').text() || '-'
                );
                
                const gender = $('input[name="gender"]:checked').val();
                $('#summary-gender').text(gender || '-');
                
                $('#summary-mobile').text($('#mobile').val() || '-');
                $('#summary-location').text(
                    ($('#city').val() || '') + ', ' + ($('#state').val() || '')
                );

                $('#invest_amount').attr('value', $('#referralUsername').val());

            }
        });
</script>
@endpush


