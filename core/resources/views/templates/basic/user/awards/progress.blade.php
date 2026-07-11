@extends($activeTemplate . 'layouts.master')
@section('title', 'Progress Tracking')

@section('content')
@include($activeTemplate.'layouts.breadcrumb')

<div class="row">
    {{-- ── Main column ──────────────────────────────────────── --}}
    <div class="col-md-8">
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-flag-checkered"></i></div>
                <div>
                    <div class="aw-head-title">Awards Progress</div>
                    <div class="aw-head-sub">Track your path to every award</div>
                </div>
            </div>
            <div class="nutry-card-body--p0">
                <div class="table-responsive">
                    <table class="aw-table">
                        <thead>
                            <tr>
                                <th>Award</th>
                                <th>Required PV</th>
                                <th style="min-width:140px">Progress</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allAwards as $award)
                            @php
                                $pct   = $award['progress'];
                                $fill  = $award['achieved'] ? 'aw-fill-green' : ($pct >= 80 ? 'aw-fill-yellow' : 'aw-fill-blue');
                            @endphp
                            <tr>
                                <td>
                                    <div class="aw-tbl-name">{{ $award['name'] }}</div>
                                    <div class="aw-tbl-desc">{{ $award['description'] }}</div>
                                </td>
                                <td>
                                    <span class="aw-tbl-req">{{ $award['required_pv_total'] }} PV</span>
                                </td>
                                <td>
                                    <div class="aw-tbl-track">
                                        <div class="aw-tbl-fill {{ $fill }}" style="width:{{ $pct }}%"></div>
                                    </div>
                                    <div class="aw-tbl-pct">{{ round($pct, 1) }}%</div>
                                </td>
                                <td>
                                    @if($award['achieved'])
                                        <span class="aw-pill-achieved">
                                            <i class="fas fa-check"></i> Achieved
                                        </span>
                                    @elseif($award['progress'] == 100)
                                        <span class="aw-pill-ready">
                                            <i class="fas fa-star"></i> Ready
                                        </span>
                                    @else
                                        <span class="aw-pill-pending">{{ round($pct, 1) }}%</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Sidebar ──────────────────────────────────────────── --}}
    <div class="col-md-4">

        {{-- Rankings --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-ranking-star"></i></div>
                <div>
                    <div class="aw-head-title">Rankings Progress</div>
                    <div class="aw-head-sub">Your path through the ranks</div>
                </div>
            </div>
            <div class="nutry-card-body">
                @foreach($rankings as $ranking)
                @php
                    $achieved = $user->total_pv >= $ranking->required_pv_total;
                    $prevPv   = $loop->index > 0 ? $rankings[$loop->index - 1]->required_pv_total : 0;
                    $isCurrent = !$achieved && $user->total_pv > $prevPv;
                    $range    = $ranking->required_pv_total - $prevPv;
                    $pct      = $range > 0 ? min(100, ($user->total_pv - $prevPv) / $range * 100) : 0;
                @endphp
                <div class="aw-rank-row">
                    <img class="aw-rank-row-img"
                         src="{{ asset($activeTemplateTrue . 'images/awards/' . $ranking->badge_image) }}"
                         alt="{{ $ranking->name }}">
                    <div style="flex:1;min-width:0">
                        <div class="aw-rank-row-name">{{ $ranking->name }}</div>
                        <div class="aw-rank-row-pv">{{ $ranking->required_pv_total }} PV</div>
                        @if($isCurrent)
                        <div class="aw-tbl-track" style="margin-top:5px">
                            <div class="aw-tbl-fill aw-fill-blue" style="width:{{ round($pct,1) }}%"></div>
                        </div>
                        @endif
                    </div>
                    <div class="aw-rank-row-badge">
                        @if($achieved)
                            <span class="aw-pill-achieved"><i class="fas fa-check"></i></span>
                        @else
                            <span class="aw-pill-pending" style="white-space:nowrap">
                                {{ $ranking->required_pv_total - $user->total_pv }} more
                            </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Stats Summary --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-chart-bar"></i></div>
                <div><div class="aw-head-title">Your Stats</div></div>
            </div>
            <div class="nutry-card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="aw-mini-stat">
                            <div class="aw-mini-label">Total PV</div>
                            <div class="aw-mini-val">{{ $user->formatted_pv }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="aw-mini-stat">
                            <div class="aw-mini-label">Awards</div>
                            <div class="aw-mini-val">{{ $user->awards()->count() }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="aw-mini-stat">
                            <div class="aw-mini-label">Balance</div>
                            <div class="aw-mini-val">{{ $user->matrix ? round($user->matrix->balance, 1) : 0 }}%</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="aw-mini-stat">
                            <div class="aw-mini-label">Rank</div>
                            <div class="aw-mini-val" style="font-size:14px">
                                {{ $user->getCurrentRanking() ? $user->getCurrentRanking()->name : '—' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
