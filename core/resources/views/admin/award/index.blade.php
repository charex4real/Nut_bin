@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="card-title mb-0">@lang('All Awards')</h5>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.award.payments') }}" class="btn btn-outline--success btn-sm">
                        <i class="las la-money-check"></i> @lang('Award Payments')
                    </a>
                    <a href="{{ route('admin.award.rankings') }}" class="btn btn-outline--primary btn-sm">
                        <i class="las la-medal"></i> @lang('Rankings')
                    </a>
                    <a href="{{ route('admin.award.create') }}" class="btn btn--primary btn-sm">
                        <i class="las la-plus"></i> @lang('Add Award')
                    </a>
                </div>
            </div>

            <div class="card-body">
                @php
                    $levelLabels = [0=>'Basic',1=>'Bronze',2=>'Silver',3=>'Gold',4=>'Platinum',5=>'Diamond'];
                    $levelColors = [0=>'#64748b',1=>'#d97706',2=>'#94a3b8',3=>'#ca8a04',4=>'#0891b2',5=>'#7c3aed'];
                    $levelBg     = [0=>'#f1f5f9',1=>'#fef3c7',2=>'#f1f5f9',3=>'#fefce8',4=>'#e0f2fe',5=>'#f5f3ff'];
                @endphp

                @if($awards->count())
                <div class="row g-3">
                    @foreach($awards as $award)
                    @php $lvl = $award->level ?? 0; @endphp
                    <div class="col-12 col-sm-6 col-xl-4">
                        <div class="award-admin-card">

                            {{-- Top stripe coloured by level --}}
                            <div class="award-admin-card__stripe"
                                 style="background: {{ $levelColors[$lvl] ?? '#64748b' }}"></div>

                            <div class="award-admin-card__body">

                                {{-- Image + name row --}}
                                <div class="award-admin-card__header">
                                    <div class="award-admin-card__img-wrap">
                                        @if($award->image_path)
                                            <img src="{{ asset('assets/templates/basic/images/awards/' . $award->image_path) }}"
                                                 alt="{{ $award->name }}"
                                                 class="award-admin-card__img">
                                        @else
                                            <div class="award-admin-card__img-placeholder">
                                                <i class="las la-trophy"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="award-admin-card__title-wrap">
                                        <div class="award-admin-card__name">{{ $award->name }}</div>
                                        <span class="award-admin-card__level-badge"
                                              style="background:{{ $levelBg[$lvl] ?? '#f1f5f9' }};color:{{ $levelColors[$lvl] ?? '#64748b' }}">
                                            {{ $levelLabels[$lvl] ?? 'Basic' }}
                                        </span>
                                    </div>
                                    <div class="ms-auto">
                                        @php echo $award->statusBadge @endphp
                                    </div>
                                </div>

                                {{-- PV metrics --}}
                                <div class="award-admin-card__metrics">
                                    <div class="award-admin-card__metric">
                                        <div class="award-admin-card__metric-label">Total PV</div>
                                        <div class="award-admin-card__metric-val">{{ number_format($award->required_pv_total) }}</div>
                                    </div>
                                    <div class="award-admin-card__metric">
                                        <div class="award-admin-card__metric-label">Left PV</div>
                                        <div class="award-admin-card__metric-val">{{ number_format($award->required_pv_left) }}</div>
                                    </div>
                                    <div class="award-admin-card__metric">
                                        <div class="award-admin-card__metric-label">Right PV</div>
                                        <div class="award-admin-card__metric-val">{{ number_format($award->required_pv_right) }}</div>
                                    </div>
                                    <div class="award-admin-card__metric">
                                        <div class="award-admin-card__metric-label">Achieved</div>
                                        <div class="award-admin-card__metric-val" style="color:#16a34a">
                                            {{ $award->users_count }}
                                            <span style="font-size:11px;font-weight:500;color:#64748b">users</span>
                                        </div>
                                    </div>
                                </div>

                                @if($award->requires_downline_award_id && $award->prerequisiteAward)
                                <div class="award-admin-card__prereq">
                                    <i class="las la-sitemap"></i>
                                    Requires <strong>{{ $award->prerequisiteAward->name }}</strong> on both legs
                                </div>
                                @endif

                                {{-- Actions --}}
                                <div class="award-admin-card__actions">
                                    <a href="{{ route('admin.award.payments', ['award_id' => $award->id]) }}"
                                       class="btn btn-outline--success btn-sm flex-fill">
                                        <i class="las la-money-check"></i> Payments
                                    </a>
                                    <a href="{{ route('admin.award.edit', $award->id) }}"
                                       class="btn btn-outline--primary btn-sm flex-fill">
                                        <i class="la la-pencil"></i> Edit
                                    </a>
                                    <button class="btn btn-outline--danger btn-sm confirmationBtn"
                                            data-question="@lang('Are you sure you want to delete this award?')"
                                            data-action="{{ route('admin.award.destroy', $award->id) }}">
                                        <i class="las la-trash"></i>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i class="las la-trophy" style="font-size:48px;opacity:.3"></i>
                    <p class="mt-2">@lang('No awards found. Create your first award.')</p>
                    <a href="{{ route('admin.award.create') }}" class="btn btn--primary btn-sm">
                        <i class="las la-plus"></i> @lang('Add Award')
                    </a>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

<x-confirmation-modal />
@endsection

@push('style')
<style>
/* ── Award Admin Cards ─────────────────────────────────────────── */
.award-admin-card {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    background: #fff;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    transition: box-shadow .2s, transform .2s;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.award-admin-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,.1);
    transform: translateY(-2px);
}
.award-admin-card__stripe {
    height: 5px;
    width: 100%;
}
.award-admin-card__body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    flex: 1;
}
.award-admin-card__header {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.award-admin-card__img-wrap {
    flex-shrink: 0;
}
.award-admin-card__img {
    width: 48px;
    height: 48px;
    object-fit: contain;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
}
.award-admin-card__img-placeholder {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: #94a3b8;
}
.award-admin-card__title-wrap {
    flex: 1;
    min-width: 0;
}
.award-admin-card__name {
    font-weight: 700;
    font-size: 15px;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.award-admin-card__level-badge {
    display: inline-block;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 10px;
    border-radius: 20px;
    margin-top: 4px;
    letter-spacing: .3px;
    text-transform: uppercase;
}
.award-admin-card__metrics {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    background: #f8fafc;
    border-radius: 8px;
    padding: 10px 8px;
}
.award-admin-card__metric {
    text-align: center;
}
.award-admin-card__metric-label {
    font-size: 10px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: .4px;
    font-weight: 600;
}
.award-admin-card__metric-val {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-top: 2px;
}
.award-admin-card__prereq {
    font-size: 12px;
    color: #7c3aed;
    background: #f5f3ff;
    border-radius: 6px;
    padding: 6px 10px;
}
.award-admin-card__actions {
    display: flex;
    gap: 6px;
    margin-top: auto;
}
</style>
@endpush
