@extends($activeTemplate . 'layouts.master')
@section('title', 'Awards Dashboard')

@section('content')
@include($activeTemplate.'layouts.breadcrumb')

{{-- ── Stat Row ─────────────────────────────────────────────── --}}
<div class="row mb-2">
    <div class="col-md-4">
        <div class="aw-stat">
            <div class="aw-stat-label">Total PV</div>
            <div class="aw-stat-value">{{ $stats['total_pv'] }}</div>
            <div class="aw-stat-sub">PV Score</div>
            <i class="fas fa-chart-line aw-stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="aw-stat">
            <div class="aw-stat-label">Network Balance</div>
            <div class="aw-stat-value">{{ $stats['balance'] }}<span style="font-size:16px;font-weight:600">%</span></div>
            <div class="aw-stat-sub">L: {{ $stats['pv_left'] }} &nbsp;|&nbsp; R: {{ $stats['pv_right'] }}</div>
            <i class="fas fa-network-wired aw-stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="aw-stat">
            <div class="aw-stat-label">Awards Earned</div>
            <div class="aw-stat-value">{{ $stats['awards_count'] }}</div>
            <div class="aw-stat-sub">Achievements</div>
            <i class="fas fa-trophy aw-stat-icon"></i>
        </div>
    </div>
</div>

<div class="row">
    {{-- ── Left column ──────────────────────────────────────── --}}
    <div class="col-md-8">

        {{-- Current Rank --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-ranking-star"></i></div>
                <div>
                    <div class="aw-head-title">Current Rank</div>
                    <div class="aw-head-sub">Your position in the network</div>
                </div>
            </div>
            <div class="nutry-card-body">
                @if($currentRank)
                <div class="aw-rank-wrap">
                    <div class="aw-rank-badge-box">
                        <img src="{{ asset($activeTemplateTrue . 'images/awards/' . $currentRank->badge_image) }}"
                             alt="{{ $currentRank->name }}">
                        <div class="aw-rank-badge-name">{{ $currentRank->name }}</div>
                    </div>
                    <div class="aw-rank-detail">
                        <div class="aw-rank-title">{{ $currentRank->name }} Rank</div>
                        <div class="aw-rank-desc">{{ $currentRank->description }}</div>

                        @if($nextRank)
                            <div class="aw-prog-label">
                                <span>Progress to <strong>{{ $nextRank->name }}</strong></span>
                                <span>{{ $user->rank_progress }}%</span>
                            </div>
                            <div class="aw-prog-track">
                                <div class="aw-prog-fill" style="width: {{ $user->rank_progress }}%"></div>
                            </div>
                            <div class="aw-prog-sub">
                                {{ $stats['total_pv'] }} / {{ $nextRank->required_pv_total }} PV needed
                            </div>
                        @else
                            <div class="aw-max-rank">
                                <i class="fas fa-crown"></i> You've reached the highest rank!
                            </div>
                        @endif
                    </div>
                </div>
                @else
                    <div class="aw-no-rank">
                        <i class="fas fa-seedling me-2" style="color:#4ade80"></i>
                        No rank achieved yet — start building your network!
                    </div>
                @endif
            </div>
        </div>

        {{-- PV Distribution --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-chart-pie"></i></div>
                <div>
                    <div class="aw-head-title">PV Distribution</div>
                    <div class="aw-head-sub">Left vs right network breakdown</div>
                </div>
            </div>
            <div class="nutry-card-body">
                @php
                    $leftPct  = $stats['total_pv'] > 0 ? round($stats['pv_left']  / $stats['total_pv'] * 100, 1) : 0;
                    $rightPct = $stats['total_pv'] > 0 ? round($stats['pv_right'] / $stats['total_pv'] * 100, 1) : 0;
                @endphp

                <div class="aw-pv-row">
                    <div class="aw-pv-label">
                        <span>Left Network</span>
                        <span class="aw-pv-val">{{ $stats['pv_left'] }} PV &nbsp;({{ $leftPct }}%)</span>
                    </div>
                    <div class="aw-pv-track">
                        <div class="aw-pv-fill-l" style="width: {{ $leftPct }}%"></div>
                    </div>
                </div>

                <div class="aw-pv-row" style="margin-bottom:0">
                    <div class="aw-pv-label">
                        <span>Right Network</span>
                        <span class="aw-pv-val">{{ $stats['pv_right'] }} PV &nbsp;({{ $rightPct }}%)</span>
                    </div>
                    <div class="aw-pv-track">
                        <div class="aw-pv-fill-r" style="width: {{ $rightPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Right column ─────────────────────────────────────── --}}
    <div class="col-md-4">

        {{-- Recent Awards --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-trophy"></i></div>
                <div>
                    <div class="aw-head-title">Recent Awards</div>
                    <div class="aw-head-sub">Latest achievements</div>
                </div>
            </div>
            <div class="nutry-card-body">
                @if($achievedAwards->count() > 0)
                    @foreach($achievedAwards->take(3) as $award)
                    <div class="aw-recent-item">
                        <div class="aw-recent-thumb">
                            <img src="{{ asset($activeTemplateTrue . 'images/awards/' . $award->image_path) }}"
                                 alt="{{ $award->name }}">
                        </div>
                        <div style="flex:1;min-width:0">
                            <div class="aw-recent-name">{{ $award->name }}</div>
                            <div class="aw-recent-desc">{{ $award->description }}</div>
                            <div class="aw-recent-date">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ \Carbon\Carbon::parse($award->pivot->achieved_date)->format('M d, Y') }}
                            </div>
                        </div>
                        <div class="aw-recent-pay">
                            @if($award->pivot->paid_at)
                                <span class="aw-pay-dot aw-pay-dot--paid" title="Payment received {{ \Carbon\Carbon::parse($award->pivot->paid_at)->format('d M Y') }}">
                                    <i class="fas fa-check-circle"></i> Paid
                                </span>
                            @else
                                <span class="aw-pay-dot aw-pay-dot--pending" title="Payment pending">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    @if($achievedAwards->count() > 3)
                        <a href="{{ route('user.awards.achievements') }}" class="aw-view-all-link">
                            View all {{ $achievedAwards->count() }} awards <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    @endif
                @else
                    <div class="aw-empty" style="padding: 32px 16px;">
                        <i class="fas fa-award aw-empty-icon"></i>
                        <div class="aw-empty-title">No Awards Yet</div>
                        <div class="aw-empty-text">Start building your network to earn awards!</div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
