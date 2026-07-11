@extends($activeTemplate.'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-sitemap me-2" style="color:#198754"></i>Binary Summary</h1>
        <p class="nutry-page-subtitle">Overview of your binary network volumes</p>
    </div>
</div>

<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-chart-pie"></i></div>
            <div>
                <p class="nutry-card-title">Network Volumes</p>
                <p class="nutry-card-subtitle">Paid, Free and BV breakdown for both legs</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body">
        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="nutry-binary-stat">
                    <div class="nutry-binary-stat-label"><i class="las la-arrow-left me-1"></i> Paid Left</div>
                    <div class="nutry-binary-stat-val">{{ $logs->paid_left }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="nutry-binary-stat">
                    <div class="nutry-binary-stat-label"><i class="las la-arrow-right me-1"></i> Paid Right</div>
                    <div class="nutry-binary-stat-val">{{ $logs->paid_right }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="nutry-binary-stat" style="border-color:#dcfce7">
                    <div class="nutry-binary-stat-label"><i class="las la-arrow-left me-1"></i> Free Left</div>
                    <div class="nutry-binary-stat-val" style="color:#15803d">{{ $logs->free_left }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="nutry-binary-stat" style="border-color:#dcfce7">
                    <div class="nutry-binary-stat-label"><i class="las la-arrow-right me-1"></i> Free Right</div>
                    <div class="nutry-binary-stat-val" style="color:#15803d">{{ $logs->free_right }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="nutry-binary-stat" style="border-color:#dbeafe">
                    <div class="nutry-binary-stat-label"><i class="las la-arrow-left me-1"></i> BV Left</div>
                    <div class="nutry-binary-stat-val" style="color:#1d4ed8">{{ getAmount($logs->bv_left) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="nutry-binary-stat" style="border-color:#dbeafe">
                    <div class="nutry-binary-stat-label"><i class="las la-arrow-right me-1"></i> BV Right</div>
                    <div class="nutry-binary-stat-val" style="color:#1d4ed8">{{ getAmount($logs->bv_right) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
