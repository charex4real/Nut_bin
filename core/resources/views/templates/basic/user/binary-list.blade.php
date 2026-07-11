@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Page Header --}}
<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title">
            <i class="las la-sitemap me-2" style="color:#198754"></i>My Binary Downline
        </h1>
        <p class="nutry-page-subtitle">All users placed under you in the binary matrix</p>
    </div>
    <div class="nutry-page-actions">
        <a href="{{ route('user.my.tree') }}" class="nutry-btn nutry-btn--secondary">
            <i class="las la-project-diagram"></i> View Tree
        </a>
    </div>
</div>

{{-- Summary cards --}}
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="stat-card stat-card--primary">
            <div class="stat-card-icon"><i class="las la-users"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Total Downliners</span>
                <span class="stat-value">{{ number_format($totalCount) }}</span>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card stat-card--teal">
            <div class="stat-card-icon"><i class="las la-arrow-left"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Left Leg</span>
                <span class="stat-value">{{ number_format($leftCount) }}</span>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card stat-card--amber">
            <div class="stat-card-icon"><i class="las la-arrow-right"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Right Leg</span>
                <span class="stat-value">{{ number_format($rightCount) }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Filter bar --}}
<div class="nutry-card mb-3">
    <div class="nutry-card-body">
        <form method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="nutry-form-label">Search</label>
                    <input type="text" name="search" class="nutry-form-control"
                           value="{{ request('search') }}" placeholder="Name, username or email…">
                </div>
                <div class="col-md-3">
                    <label class="nutry-form-label">Leg</label>
                    <select name="leg" class="nutry-form-control">
                        <option value="">All Legs</option>
                        <option value="left"  @selected(request('leg') === 'left') >Left</option>
                        <option value="right" @selected(request('leg') === 'right')>Right</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="nutry-btn nutry-btn--primary w-100">
                        <i class="las la-search"></i> Filter
                    </button>
                </div>
                @if(request()->hasAny(['search', 'leg']))
                <div class="col-md-2">
                    <a href="{{ route('user.binary.list') }}" class="nutry-btn nutry-btn--secondary w-100">
                        <i class="las la-times"></i> Clear
                    </a>
                </div>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-list-ul"></i></div>
            <div>
                <p class="nutry-card-title">Downline Members</p>
                <p class="nutry-card-subtitle">
                    Showing {{ $downliners->firstItem() }}–{{ $downliners->lastItem() }}
                    of {{ $downliners->total() }} results
                </p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body--p0">
        <div class="nutry-table-wrap">
            <table class="nutry-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Level</th>
                        <th>Leg</th>
                        <th>Plan</th>
                        <th>Left PV</th>
                        <th>Right PV</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($downliners as $index => $member)
                    <tr>
                        <td>
                            <span class="ntbl-meta">
                                {{ ($downliners->currentPage() - 1) * 15 + $loop->iteration }}
                            </span>
                        </td>
                        <td>
                            <span class="ntbl-primary fw-bold">{{ $member->fullname }}</span>
                            <div class="ntbl-meta">@ {{ $member->username }}</div>
                            <div class="ntbl-meta" style="font-size:11px">{{ $member->email }}</div>
                        </td>
                        <td>
                            <span class="badge" style="background:#6366f1;color:#fff">
                                L{{ $levelMap[$member->id] ?? '?' }}
                            </span>
                        </td>
                        <td>
                            @if($member->position == 1)
                                <span class="badge" style="background:#0d9488;color:#fff">
                                    <i class="las la-arrow-left"></i> Left
                                </span>
                            @elseif($member->position == 2)
                                <span class="badge" style="background:#d97706;color:#fff">
                                    <i class="las la-arrow-right"></i> Right
                                </span>
                            @else
                                <span class="ntbl-meta">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="ntbl-meta">
                                {{ $member->plan->name ?? '—' }}
                            </span>
                        </td>
                        <td>
                            <span class="ntbl-primary">
                                {{ number_format($member->userMatrix->pv_left ?? 0) }}
                            </span>
                        </td>
                        <td>
                            <span class="ntbl-primary">
                                {{ number_format($member->userMatrix->pv_right ?? 0) }}
                            </span>
                        </td>
                        <td>
                            <span class="ntbl-primary">{{ showDateTime($member->created_at) }}</span>
                            <div class="ntbl-meta">{{ diffForHumans($member->created_at) }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="100%">
                            <div class="nutry-empty">
                                <div class="nutry-empty-icon"><i class="las la-sitemap"></i></div>
                                <p class="nutry-empty-title">No Downliners Yet</p>
                                <p class="nutry-empty-sub">
                                    @if(request()->hasAny(['search', 'leg']))
                                        No members match your search. <a href="{{ route('user.binary.list') }}">Clear filters</a>
                                    @else
                                        No users have been placed under you in the binary matrix yet.
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($downliners->hasPages())
    <div class="mt-3">{{ paginateLinks($downliners) }}</div>
@endif

@endsection
