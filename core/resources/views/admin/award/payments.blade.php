@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">

        {{-- Filter Card --}}
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.award.payments') }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">@lang('Search User')</label>
                            <input type="text" name="search" class="form-control"
                                   placeholder="Username, email or name"
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">@lang('Award')</label>
                            <select name="award_id" class="form-select">
                                <option value="">— All Awards —</option>
                                @foreach($awards as $a)
                                    <option value="{{ $a->id }}" {{ request('award_id') == $a->id ? 'selected' : '' }}>
                                        {{ $a->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">@lang('Status')</label>
                            <select name="status" class="form-select">
                                <option value="">— All —</option>
                                <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid"   {{ request('status') === 'paid'   ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn--primary">
                                <i class="las la-filter"></i> @lang('Filter')
                            </button>
                            <a href="{{ route('admin.award.payments') }}" class="btn btn-outline--primary">
                                @lang('Reset')
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Results Table --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    @lang('Award Payments')
                    <span class="badge badge--primary ms-2">{{ $achievements->total() }}</span>
                </h5>
                <a href="{{ route('admin.award.index') }}" class="btn btn-outline--primary btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back to Awards')
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table--light style--two table">
                        <thead>
                            <tr>
                                <th>@lang('User')</th>
                                <th>@lang('Award')</th>
                                <th>@lang('Level')</th>
                                <th>@lang('Achieved')</th>
                                <th>@lang('Payment Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $levelLabels = [0=>'Basic',1=>'Bronze',2=>'Silver',3=>'Gold',4=>'Platinum',5=>'Diamond'];
                                $levelColors = [0=>'secondary',1=>'warning',2=>'light',3=>'warning',4=>'info',5=>'primary'];
                            @endphp
                            @forelse($achievements as $row)
                            @php $lvl = $row->award_level ?? 0; @endphp
                            <tr>
                                <td>
                                    <div>
                                        <span class="fw-semibold">{{ $row->username }}</span><br>
                                        <small class="text-muted">{{ $row->email }}</small>
                                    </div>
                                </td>
                                <td class="fw-semibold">{{ $row->award_name }}</td>
                                <td>
                                    <span class="badge badge--{{ $levelColors[$lvl] ?? 'secondary' }}">
                                        {{ $levelLabels[$lvl] ?? 'Basic' }}
                                    </span>
                                </td>
                                <td>
                                    @if($row->achieved_date)
                                        {{ \Carbon\Carbon::parse($row->achieved_date)->format('d M Y') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($row->paid_at)
                                        <span class="badge badge--success">
                                            <i class="las la-check-circle"></i> Paid
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($row->paid_at)->format('d M Y, h:i A') }}
                                        </small>
                                    @else
                                        <span class="badge badge--warning">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$row->paid_at)
                                        <form method="POST"
                                              action="{{ route('admin.award.payments.pay', [$row->user_id, $row->award_id]) }}"
                                              onsubmit="return confirm('Mark this award as paid for {{ $row->username }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn--success btn-sm">
                                                <i class="las la-check"></i> @lang('Mark Paid')
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="6">@lang('No award achievements found')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($achievements->hasPages())
                <div class="card-footer">
                    {{ $achievements->links() }}
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
