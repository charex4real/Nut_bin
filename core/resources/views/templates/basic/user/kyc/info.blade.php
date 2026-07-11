@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-id-card me-2" style="color:#198754"></i>KYC Information</h1>
        <p class="nutry-page-subtitle">Your submitted verification details</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon"><i class="las la-clipboard-check"></i></div>
                    <div>
                        <p class="nutry-card-title">Submitted KYC Data</p>
                        <p class="nutry-card-subtitle">Review your verification submission</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                @if($user->kyc_data)
                    <ul class="nutry-kyc-list">
                        @foreach($user->kyc_data as $val)
                            @continue(!$val->value)
                            <li class="nutry-kyc-item">
                                <span class="nutry-kyc-key">{{ __($val->name) }}</span>
                                <span class="nutry-kyc-val">
                                    @if($val->type == 'checkbox')
                                        {{ implode(', ', $val->value) }}
                                    @elseif($val->type == 'file')
                                        <a href="{{ route('user.download.attachment', encrypt(getFilePath('verify') . '/' . $val->value)) }}"
                                            class="nutry-chat-attach-link">
                                            <i class="fa-regular fa-file"></i> View Attachment
                                        </a>
                                    @else
                                        {{ __($val->value) }}
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="nutry-empty">
                        <div class="nutry-empty-icon"><i class="las la-id-card"></i></div>
                        <p class="nutry-empty-title">No KYC Data Found</p>
                        <p class="nutry-empty-sub">You haven't submitted KYC documents yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
