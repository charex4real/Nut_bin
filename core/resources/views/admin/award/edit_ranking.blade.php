@extends('admin.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Edit Ranking'): {{ $ranking->name }}</h5>
                <a href="{{ route('admin.award.rankings') }}" class="btn btn-outline--primary btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.award.rankings.update', $ranking->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Ranking Name') <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name', $ranking->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">@lang('Color Code')</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color"
                                           name="color_code" value="{{ old('color_code', $ranking->color_code ?? '#16a34a') }}"
                                           style="max-width:50px;">
                                    <input type="text" class="form-control" id="colorHex"
                                           value="{{ old('color_code', $ranking->color_code ?? '#16a34a') }}"
                                           oninput="document.querySelector('[name=color_code]').value=this.value">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">@lang('Sort Order')</label>
                                <input type="number" class="form-control" name="sort_order"
                                       value="{{ old('sort_order', $ranking->sort_order) }}" min="0">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">@lang('Description')</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          name="description" rows="3">{{ old('description', $ranking->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Total PV') <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('required_pv_total') is-invalid @enderror"
                                       name="required_pv_total" value="{{ old('required_pv_total', $ranking->required_pv_total) }}" min="0" required>
                                @error('required_pv_total')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Monthly PV')</label>
                                <input type="number" class="form-control @error('required_monthly_pv') is-invalid @enderror"
                                       name="required_monthly_pv" value="{{ old('required_monthly_pv', $ranking->required_monthly_pv ?? 0) }}" min="0">
                                @error('required_monthly_pv')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Badge Image')</label>
                                @if($ranking->badge_image)
                                    <div class="mb-2">
                                        <img src="{{ asset('assets/templates/basic/images/awards/' . $ranking->badge_image) }}"
                                             alt="{{ $ranking->name }}"
                                             style="height:60px;width:60px;object-fit:contain;border-radius:8px;border:1px solid #e2e8f0;">
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('badge_image') is-invalid @enderror"
                                       name="badge_image" accept="image/*">
                                <small class="text-muted">@lang('Leave blank to keep current image')</small>
                                @error('badge_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">@lang('Downline Prerequisite Ranking')</label>
                                <select class="form-select" name="requires_downline_ranking_id">
                                    <option value="">— None (no downline requirement) —</option>
                                    @foreach($rankings as $r)
                                        @php $selected = old('requires_downline_ranking_id', $ranking->requires_downline_ranking_id) == $r->id; @endphp
                                        <option value="{{ $r->id }}" {{ $selected ? 'selected' : '' }}>
                                            {{ $r->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">@lang('If set, a user must have at least one person on their LEFT leg AND one on their RIGHT leg who has achieved this ranking before qualifying.')</small>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                       id="isActive" {{ old('is_active', $ranking->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">@lang('Active')</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn--primary w-100">
                                <i class="las la-save me-1"></i> @lang('Update Ranking')
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.querySelector('[name=color_code]').addEventListener('input', function() {
    document.getElementById('colorHex').value = this.value;
});
</script>
@endpush
