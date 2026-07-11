@extends('admin.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Create Award')</h5>
                <a href="{{ route('admin.award.index') }}" class="btn btn-outline--primary btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.award.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Award Name') <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Level') <span class="text-danger">*</span></label>
                                <select class="form-select @error('level') is-invalid @enderror" name="level" required>
                                    <option value="0" {{ old('level') == '0' ? 'selected' : '' }}>Basic</option>
                                    <option value="1" {{ old('level') == '1' ? 'selected' : '' }}>Bronze</option>
                                    <option value="2" {{ old('level') == '2' ? 'selected' : '' }}>Silver</option>
                                    <option value="3" {{ old('level') == '3' ? 'selected' : '' }}>Gold</option>
                                    <option value="4" {{ old('level') == '4' ? 'selected' : '' }}>Platinum</option>
                                    <option value="5" {{ old('level') == '5' ? 'selected' : '' }}>Diamond</option>
                                </select>
                                @error('level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Total PV') <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('required_pv_total') is-invalid @enderror"
                                       name="required_pv_total" value="{{ old('required_pv_total', 0) }}" min="0" required>
                                @error('required_pv_total')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Left PV') <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('required_pv_left') is-invalid @enderror"
                                       name="required_pv_left" value="{{ old('required_pv_left', 0) }}" min="0" required>
                                @error('required_pv_left')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Right PV') <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('required_pv_right') is-invalid @enderror"
                                       name="required_pv_right" value="{{ old('required_pv_right', 0) }}" min="0" required>
                                @error('required_pv_right')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Award Image')</label>
                                <input type="file" class="form-control @error('image_path') is-invalid @enderror"
                                       name="image_path" accept="image/*">
                                <small class="text-muted">@lang('JPEG, JPG or PNG')</small>
                                @error('image_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Sort Order')</label>
                                <input type="number" class="form-control" name="sort_order"
                                       value="{{ old('sort_order', 0) }}" min="0">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">@lang('Downline Prerequisite Award')</label>
                                <select class="form-select" name="requires_downline_award_id">
                                    <option value="">— None (no downline requirement) —</option>
                                    @foreach($awards as $a)
                                        <option value="{{ $a->id }}" {{ old('requires_downline_award_id') == $a->id ? 'selected' : '' }}>
                                            {{ $a->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">@lang('If set, a user must have at least one person on their LEFT leg AND one on their RIGHT leg who has earned this award before qualifying.')</small>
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
                                <i class="las la-save me-1"></i> @lang('Save Award')
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
