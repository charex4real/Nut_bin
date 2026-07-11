@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Royalty Members')</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.royalty.transactions') }}" class="btn btn-outline--primary btn-sm">
                        <i class="las la-history"></i> @lang('Transaction Log')
                    </a>
                    <a href="{{ route('admin.royalty.members.create') }}" class="btn btn--primary btn-sm">
                        <i class="las la-plus"></i> @lang('Add Member')
                    </a>
                </div>
            </div>

            {{-- Search bar --}}
            <div class="card-body border-bottom pb-3">
                <form>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label">@lang('Search by username or email')</label>
                            <input type="text" name="search" class="form-control"
                                   value="{{ request('search') }}" placeholder="@lang('Username or email…')">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn--primary w-100">
                                <i class="las la-search"></i> @lang('Search')
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table--light style--two table">
                        <thead>
                            <tr>
                                <th>@lang('User')</th>
                                <th>@lang('Royalty %')</th>
                                <th>@lang('Royalty Wallet')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Added By')</th>
                                <th>@lang('Enrolled At')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($members as $member) 
                            <tr>
                                <td>
                                    <div class="user">
                                        <div class="thumb justify-content-end justify-content-md-start">
                                            <span class="fw-bold">{{ $member->user->fullname }}</span>
                                            <br>
                                            <span class="small text-muted">
                                                <a href="{{ route('admin.users.detail', $member->user_id) }}">
                                                    @ {{ $member->user->username }}
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary">{{ $member->percentage }}%</span>
                                </td>
                                <td>
                                    {{ showAmount($member->user->royalty_wallet ?? 0) }}
                                </td>
                                <td>
                                    @if($member->is_active)
                                        <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                        <span class="badge badge--danger">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td>{{ $member->addedBy->name ?? '—' }}</td>
                                <td>{{ $member->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="button--group">
                                        <a href="{{ route('admin.royalty.members.edit', $member->id) }}"
                                           class="btn btn-outline--primary btn-sm">
                                            <i class="la la-pencil"></i> @lang('Edit')
                                        </a>
                                        @if($member->is_active)
                                        <button class="btn btn-outline--warning btn-sm confirmationBtn"
                                                data-question="@lang('Deactivate this royalty member?')"
                                                data-action="{{ route('admin.royalty.members.deactivate', $member->id) }}">
                                            <i class="las la-ban"></i> @lang('Deactivate')
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">
                                    @lang('No royalty members enrolled yet.')
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($members->hasPages())
            <div class="card-footer">
                {{ $members->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection
