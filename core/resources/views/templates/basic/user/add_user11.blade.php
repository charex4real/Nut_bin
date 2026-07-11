@extends($activeTemplate . 'layouts.master')
@section('content')
 @include($activeTemplate.'layouts.breadcrumb')
    <div class="card custom--card">
        <div class="card-body">
            <form class="register" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form--group">
                            <label class="form--label">@lang('Projects')</label>
                            <select class="projects form--control form-select" id="plan_id" name="plan_id" required>
                                @foreach ($plans as $data)
                                <option value="{{ $data->id }}">
                                    {{ __(strtoupper($data->name)) }} -- {{ showAmount($data->price) }}
                                </option>
                                 @endforeach
                                              
                            </select>
                            <small class="text--primary ">Note: This money will bededucted from your wallet</small><br>
                                            
                        </div>
                    </div>
                    <div class="col-md-6">
                         <div class="form--group">
                            <label class="form--label">@lang(' Sponsor ')</label>
                            <input type="text" class="sponsorer form-control form--control" id="sponsorer" name="sponsor" value="{{ old('parent') }}" >  
                            <small class="text--primary ">Don't ignore this section</small><br>
                            <small class="text--danger" id="sponsorMsg"></small>
                        </div>
                    </div>
                    @if($placement)
                    <div class="col-md-6">
                         <div class="form--group">
                            <label class="form--label">@lang(' Placement ')</label>
                            <input type="text" class="referral form-control form--control" id="sponsorBy" name="parent" value="{{  $placement }}" >
                            <small class="text--success ">Username found</small><br>
                            
                        </div>
                    </div>
                    @else
                    <div class="col-md-6">
                         <div class="form--group">
                            <label class="form--label">@lang(' Placement ')</label>
                            <input type="text" class="referral form-control form--control" id="sponsorBy" name="parent" value="{{ old('parent') }}" >
                            <small class="text--primary ">Don't ignore this section</small><br>
                            <small class="text--danger" id="parentMsg"></small>
                        </div>
                    </div>
                    @endif
                    @if($pos)
                    <div class="col-md-6">
                        <div class="form--group">
                            <label class="form--label">@lang('Position')</label>
                            <select class="position form--control form-select" id="position" name="position" required>
                                <option value="0" selected hidden>@lang(' position')</option>
                                <option value="{{ $vvlue }}" selected >{{ $pos }}</option>
                                
                            </select>        
                        </div>
                    </div>
                    @else
                    <div class="col-md-6">
                        <div class="form--group">
                            <label class="form--label">@lang('Position')</label>
                            <select class="position form--control form-select" id="position" name="position" required>
                                <option value="0" selected hidden>@lang('Select position')</option>
                                <option value="1">@lang('Left')</option>
                                <option value="2">@lang('Right')</option>
                            </select>        
                        </div>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <div class="form--group">
                            <label class="form--label">@lang('Username')</label>
                            <input type="text" class="form-control form--control checkUser" name="username" value="{{ old('username') }}" required>
                            <small class="text--danger usernameExist"></small>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form--group">
                            <label class="form--label">@lang('First Name')</label>
                             <input class="form-control form--control" name="firstname" type="text" value="{{ old('firstname') }}" required
                                        placeholder="Enter Your First Name">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form--group">
                            <label class="form--label">@lang('Last Name')</label>
                                <input class="form-control form--control" name="lastname" type="text" value="{{ old('lastname') }}" required placeholder="Enter Your Last Name">
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form--group">
                            <label class="form--label">@lang('Email')</label>
                            <input class="form-control form--control checkUserEmail" name="email" type="email" required
                                        placeholder="Enter Your Email">
                        </div>
                    </div>
                
                    <div class="col-lg-6">
                        <div class="form--group hover-input-popup">
                            <label class="form--label">@lang('Password')</label>
                            <input class="form-control form--control @if (gs('secure_password')) secure-password @endif" name="password"
                                        type="password" required placeholder="Enter Password">

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form--group">
                            <label class="form--label">@lang('Re-Password')</label>
                            <input class="form-control form--control" name="password_confirmation" type="password" required
                                        placeholder="Confirm Password">
                        </div> 
                    </div> 
                    <div class="col-md-6">
                                <div class="form--group">
                                    <label class="form--label">@lang('Country')</label>
                                    <select name="country" class="form-control form--control select2" required>
                                        @foreach ($countries as $key => $country)
                                            <option data-mobile_code="{{ $country->dial_code }}" value="{{ $country->country }}" data-code="{{ $key }}">{{ __($country->country) }}
                                                </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                                <div class="col-md-6">
                                    <div class="form--group">
                                        <label class="form--label">@lang('Mobile')</label>
                                        <div class="input-group ">
                                            <span class="input-group-text mobile-code">

                                            </span>
                                            <input type="hidden" name="mobile_code">
                                            <input type="hidden" name="country_code">
                                            <input type="number" name="mobile" value="{{ old('mobile') }}" class="form-control form--control checkUser"
                                                required>
                                        </div>
                                        <small class="text--danger mobileExist"></small>
                                    </div>
                                </div>
                                
                                <div class="form--group col-sm-6">
                                    <label class="form--label">@lang('State')</label>
                                    <input type="text" class="form-control form--control" name="state" value="{{ old('state') }}" required>
                                </div>
                                
                                <div class="form--group col-sm-6">
                                    <label class="form--label">@lang('City')</label>
                                    <input type="text" class="form-control form--control" name="city" value="{{ old('city') }}" required>
                                </div>
                                <div class="form--group col-lg-6 col-md-5 col-sm-12">
                                    <label class="form--label">@lang('Address')</label>
                                    <textarea type="text" class="form-control " name="address" required rows="1" >{{ old('address') }}</textarea>
                    </div>
                </div>
                @php
                            $custom = true;
                        @endphp
                        <x-captcha :custom="$custom" />



                        <div class="form--group button-wrapper">
                         
                                <button class="account--btn" type="submit">@lang('Sign up')</button>
                           
                            
                            
                            
                        </div>


               

            </form>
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
    <script>
        'use strict';
        @if($mobileCode)
                $(`option[data-code={{ $mobileCode }}]`).attr('selected','');
        @endif

            $('.select2').select2();

            $('select[name=country]').on('change',function() {
                $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
                $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
                $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));
                var value = $('[name=mobile]').val();
                var name = 'mobile';
                checkUser(value,name);
            });

            $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
            $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
            $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));


        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src)
            }
        };
        $('#sponsorBy').on('blur', function() {
                //alert($(this).val());
                var username = $(this).val();
                var token = "{{ csrf_token() }}";
                //alert(token);
                $.ajax({
                    type: "POST",
                    url: "{{ route('user.check.placements') }}", 
                    data: {
                        'username': username,
                        '_token': token
                    },
                    success: function(data) {
                        if (data.success) {
                            $('select[name=position]').attr('disabled', false);                 
                        } else {
                            $('select[name=position]').attr('disabled', true);     
                        }
                        $("#parentMsg").html(data.msg);
                    }
                });
        });

        $('#sponsorer').on('blur', function() {
                //alert($(this).val());
            var username = $(this).val();
            var token = "{{ csrf_token() }}";
                //alert(token);
            $.ajax({
                type: "POST",
                url: "{{ route('user.check.sponsor') }}", 
                data: {
                        'username': username,
                        '_token': token
                    },
                    success: function(data) {
                        if (data.success) {
                            $('select[name=position]').attr('disabled', false);                 
                        } else {
                            $('select[name=position]').attr('disabled', true);     
                        }
                        $("#sponsorMsg").html(data.msg);
                    }
                });
        });


        @if (old('position'))
                $(`select[name=position]`).val('{{ old('position') }}');
            @endif

        $('.checkUserEmail').on('focusout', function(e) {
                var url = '{{ route('user.checkUser') }}';
                var value = $(this).val();
                var token = '{{ csrf_token() }}';
                var data = {
                    email: value,
                    _token: token
                }
                $.post(url, data, function(response) {
                    if (response.data != false) {
                        $('#existModalCenter').modal('show');
                    }
                });
            });


        $('.checkUser').on('focusout', function(e) {
                var value = $(this).val();
                var name = $(this).attr('name')
                checkUser(value,name);
            });

            function checkUser(value,name){
                var url = '{{ route('user.checkUser') }}';
                var token = '{{ csrf_token() }}';

                
                if (name == 'username') {
                    var data = {
                        username: value,
                        _token: token
                    }
                }

                if (name == 'mobile') {
                    var mobile = `${value}`;
                    var data = {
                        mobile: mobile,
                        mobile_code:$('.mobile-code').text().substr(1),
                        _token: token
                    }
                }
                
                $.post(url, data, function(response) {
                     if (response.data != false) {
                        $(`.${response.type}Exist`).text(`${response.field} already exist`);
                    } else {
                        $(`.${response.type}Exist`).text('');
                    }
                });
            }

            ///////


            // Validate on password field change (for better UX)
            $('.confirmPassword').on('focusout', function() {
                if ($('.password').val() && $('.confirmPassword').val()) {
                    if (passwordsMatch()) {

                        $("#passwordMatchMessage").html('Passwords match!');
                       
                    } else {
                        $("#passwordMatchMessage").html('Passwords do not match');
                        
                    }
                } else {
                    $('#passwordMatchMessage').text('');
                }
            });

            function passwordsMatch() {
                const password = $('.password').val();
                const confirmPassword = $('.confirmPassword').val();
                return password === confirmPassword;
            }


    </script>
@endpush

@push('style')
    <style>
        .profile-image {
            flex-shrink: 0;
        }

        .profile-image img {
            height: 100px;
            width: 100px;
            border-radius: 50%;
            border: 6px solid #00000010;
        }
    </style>
@endpush
