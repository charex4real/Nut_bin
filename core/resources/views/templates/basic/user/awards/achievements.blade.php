@extends($activeTemplate . 'layouts.master')
@section('title', 'My Achievements')

@section('content')
@include($activeTemplate.'layouts.breadcrumb')

<div class="nutry-card">
    <div class="aw-head">
        <div class="aw-head-icon"><i class="fas fa-trophy"></i></div>
        <div>
            <div class="aw-head-title">My Achievements</div>
            <div class="aw-head-sub">Awards you have earned</div>
        </div>
    </div>
    <div class="nutry-card-body">
        @if($achievedAwards->count() > 0)
        <div class="row">
            @foreach($achievedAwards as $award)
            @php
                $lvl = $award->level ?? 0;
                $lvlLabel = match((int)$lvl) {
                    1 => 'Bronze', 2 => 'Silver', 3 => 'Gold',
                    4 => 'Platinum', 5 => 'Diamond', default => 'Award'
                };
            @endphp
            <div class="col-md-4 col-sm-6">
                <div class="aw-card aw-lvl-{{ $lvl }}">
                    <span class="aw-lvl-pill aw-pill-{{ $lvl }}">{{ $lvlLabel }}</span>
                    <img class="aw-card-img"
                         src="{{ asset($activeTemplateTrue . 'images/awards/' . $award->image_path) }}"
                         alt="{{ $award->name }}">
                    <div class="aw-card-name">{{ $award->name }}</div>
                    <div class="aw-card-desc">{{ $award->description }}</div>
                    <div class="aw-card-meta">
                        <div class="aw-meta-item">
                            <div class="aw-meta-label">Total PV</div>
                            <div class="aw-meta-val">{{ $award->required_pv_total }}</div>
                        </div>
                        <div class="aw-meta-item">
                            <div class="aw-meta-label">Level</div>
                            <div class="aw-meta-val">{{ $lvlLabel }}</div>
                        </div>
                    </div>
                    {{-- Payment status --}}
                    @if($award->pivot->paid_at)
                        <div class="aw-paid-badge aw-paid-badge--paid">
                            <i class="fas fa-check-circle"></i> Payment Received
                            <div class="aw-paid-date">{{ \Carbon\Carbon::parse($award->pivot->paid_at)->format('d M Y') }}</div>
                        </div>
                    @else
                        <div class="aw-paid-badge aw-paid-badge--pending">
                            <i class="fas fa-clock"></i> Payment Pending
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="aw-empty">
            <i class="fas fa-award aw-empty-icon"></i>
            <div class="aw-empty-title">No Achievements Yet</div>
            <div class="aw-empty-text">Start building your network to earn awards!</div>
            <a href="{{ route('user.awards.dashboard') }}" class="btn btn-sm"
               style="background:linear-gradient(135deg,#16a34a,#15803d);color:#fff;border-radius:10px;padding:8px 20px;font-weight:600;text-decoration:none;">
                <i class="fas fa-chart-line me-1"></i> Go to Dashboard
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
