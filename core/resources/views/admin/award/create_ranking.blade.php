@extends('admin.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Create Ranking')</h5>
                <a href="{{ route('admin.award.rankings') }}" class="btn btn-outline--primary btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.award.rankings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Ranking Name') <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}" required>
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
                                           name="color_code" value="{{ old('color_code', '#16a34a') }}"
                                           style="max-width:50px;">
                                    <input type="text" class="form-control" id="colorHex"
                                           value="{{ old('color_code', '#16a34a') }}"
                                           oninput="document.querySelector('[name=color_code]').value=this.value">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">@lang('Sort Order')</label>
                                <input type="number" class="form-control" name="sort_order"
                                       value="{{ old('sort_order', 0) }}" min="0">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">@lang('Description')</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Total PV') <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('required_pv_total') is-invalid @enderror"
                                       name="required_pv_total" value="{{ old('required_pv_total', 0) }}" min="0" required>
                                @error('required_pv_total')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Monthly PV')</label>
                                <input type="number" class="form-control @error('required_monthly_pv') is-invalid @enderror"
                                       name="required_monthly_pv" value="{{ old('required_monthly_pv', 0) }}" min="0">
                                @error('required_monthly_pv')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Badge Image')</label>
                                <input type="file" class="form-control @error('badge_image') is-invalid @enderror"
                                       name="badge_image" accept="image/*">
                                <small class="text-muted">@lang('JPEG, JPG or PNG')</small>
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
                                        <option value="{{ $r->id }}" {{ old('requires_downline_ranking_id') == $r->id ? 'selected' : '' }}>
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
                                       id="isActive" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">@lang('Active')</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn--primary w-100">
                                <i class="las la-save me-1"></i> @lang('Save Ranking')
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
