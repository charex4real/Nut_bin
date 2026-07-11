@extends('admin.layouts.app')
@section('panel')

    {{-- Root / search context banner --}}
    @if(request()->filled('search') && !$searchRoot)
        <div class="alert alert-warning mb-3">
            <i class="las la-exclamation-triangle me-1"></i>
            No user found for <strong>{{ request('search') }}</strong>. Showing the full network from the top.
        </div>
    @elseif($searchRoot)
        <div class="alert alert-info d-flex align-items-center justify-content-between mb-3">
            <span>
                <i class="las la-filter me-1"></i>
                Viewing subtree rooted at
                <strong>{{ $searchRoot->fullname }}</strong>
                (<a href="{{ route('admin.users.detail', $searchRoot->id) }}">@ {{ $searchRoot->username }}</a>)
                — {{ number_format($totalCount) }} member(s) in this subtree
            </span>
            <a href="{{ route('admin.users.binary.tree') }}" class="btn btn-sm btn-outline--dark">
                <i class="las la-times"></i> Clear
            </a>
        </div>
    @endif

    {{-- Summary bar --}}
    <div class="row mb-3">
        <div class="col-sm-4">
            <div class="card widget-flat text-center">
                <div class="card-body">
                    <h4 class="fw-bold mb-0">{{ number_format($totalCount) }}</h4>
                    <p class="text-muted mb-0 small">Total Network Members</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('#')</th>
                                    <th>@lang('Member')</th>
                                    <th>@lang('Level')</th>
                                    <th>@lang('Leg')</th>
                                    <th>@lang('Plan')</th>
                                    <th>@lang('Left PV')</th>
                                    <th>@lang('Right PV')</th>
                                    <th>@lang('Joined')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($users as $member)
                                <tr>
                                    <td>
                                        {{ ($users->currentPage() - 1) * 15 + $loop->iteration }}
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ $member->fullname }}</span><br>
                                        <span class="small">
                                            <a href="{{ route('admin.users.detail', $member->id) }}">
                                                @ {{ $member->username }}
                                            </a>
                                        </span><br>
                                        <span class="small text-muted">{{ $member->email }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge--primary">
                                            L{{ $levelMap[$member->id] ?? '?' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($member->position == 1)
                                            <span class="badge badge--success">
                                                <i class="las la-arrow-left"></i> Left
                                            </span>
                                        @elseif($member->position == 2)
                                            <span class="badge badge--warning">
                                                <i class="las la-arrow-right"></i> Right
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $member->plan->name ?? '—' }}</td>
                                    <td>{{ number_format($member->userMatrix->pv_left ?? 0) }}</td>
                                    <td>{{ number_format($member->userMatrix->pv_right ?? 0) }}</td>
                                    <td>
                                        {{ showDateTime($member->created_at) }}<br>
                                        <span class="small">{{ diffForHumans($member->created_at) }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.users.detail', $member->id) }}"
                                           class="btn btn-sm btn-outline--primary">
                                            <i class="las la-desktop"></i> @lang('Details')
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">
                                        @lang('No network members found.')
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($users->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($users) }}
                </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Username / Email" />
@endpush
