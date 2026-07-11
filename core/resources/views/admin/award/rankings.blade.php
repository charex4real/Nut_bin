@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Rankings')</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.award.index') }}" class="btn btn-outline--primary btn-sm">
                        <i class="las la-trophy"></i> @lang('Awards')
                    </a>
                    <a href="{{ route('admin.award.rankings.create') }}" class="btn btn--primary btn-sm">
                        <i class="las la-plus"></i> @lang('Add Ranking')
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table--light style--two table">
                        <thead>
                            <tr>
                                <th>@lang('Ranking')</th>
                                <th>@lang('Required PV')</th>
                                <th>@lang('Monthly PV')</th>
                                <th>@lang('Sort Order')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rankings as $ranking)
                            <tr>
                                <td>
                                    <div class="user">
                                        <div class="thumb justify-content-end justify-content-md-start">
                                            @if($ranking->badge_image)
                                                <img src="{{ asset('assets/templates/basic/images/awards/' . $ranking->badge_image) }}"
                                                     alt="{{ $ranking->name }}">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center rounded"
                                                     style="width:40px;height:40px;background:#f1f5f9;">
                                                    <i class="las la-medal text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <span>{{ $ranking->name }}</span>
                                                @if($ranking->color_code)
                                                    <small class="d-block text-muted">
                                                        <span class="d-inline-block rounded"
                                                              style="width:12px;height:12px;background:{{ $ranking->color_code }};vertical-align:middle;"></span>
                                                        {{ $ranking->color_code }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ number_format($ranking->required_pv_total) }} PV</td>
                                <td>{{ number_format($ranking->required_monthly_pv ?? 0) }} PV</td>
                                <td>{{ $ranking->sort_order }}</td>
                                <td>@php echo $ranking->statusBadge @endphp</td>
                                <td>
                                    <div class="button--group">
                                        <a href="{{ route('admin.award.rankings.edit', $ranking->id) }}"
                                           class="btn btn-outline--primary btn-sm">
                                            <i class="la la-pencil"></i> @lang('Edit')
                                        </a>
                                        <button class="btn btn-outline--danger btn-sm confirmationBtn"
                                                data-question="@lang('Are you sure you want to delete this ranking?')"
                                                data-action="{{ route('admin.award.rankings.destroy', $ranking->id) }}">
                                            <i class="las la-trash"></i> @lang('Delete')
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">@lang('No rankings found')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection
