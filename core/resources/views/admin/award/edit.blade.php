@extends('admin.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Edit Award'): {{ $award->name }}</h5>
                <a href="{{ route('admin.award.index') }}" class="btn btn-outline--primary btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.award.update', $award->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Award Name') <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name', $award->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Level') <span class="text-danger">*</span></label>
                                <select class="form-select @error('level') is-invalid @enderror" name="level" required>
                                    @php $lvl = old('level', $award->level ?? 0); @endphp
                                    <option value="0" {{ $lvl == 0 ? 'selected' : '' }}>Basic</option>
                                    <option value="1" {{ $lvl == 1 ? 'selected' : '' }}>Bronze</option>
                                    <option value="2" {{ $lvl == 2 ? 'selected' : '' }}>Silver</option>
                                    <option value="3" {{ $lvl == 3 ? 'selected' : '' }}>Gold</option>
                                    <option value="4" {{ $lvl == 4 ? 'selected' : '' }}>Platinum</option>
                                    <option value="5" {{ $lvl == 5 ? 'selected' : '' }}>Diamond</option>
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
                                          name="description" rows="3">{{ old('description', $award->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Total PV') <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('required_pv_total') is-invalid @enderror"
                                       name="required_pv_total" value="{{ old('required_pv_total', $award->required_pv_total) }}" min="0" required>
                                @error('required_pv_total')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Left PV') <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('required_pv_left') is-invalid @enderror"
                                       name="required_pv_left" value="{{ old('required_pv_left', $award->required_pv_left) }}" min="0" required>
                                @error('required_pv_left')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('Required Right PV') <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('required_pv_right') is-invalid @enderror"
                                       name="required_pv_right" value="{{ old('required_pv_right', $award->required_pv_right) }}" min="0" required>
                                @error('required_pv_right')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Award Image')</label>
                                @if($award->image_path)
                                    <div class="mb-2">
                                        <img src="{{ asset('assets/templates/basic/images/awards/' . $award->image_path) }}"
                                             alt="{{ $award->name }}"
                                             style="height:60px;width:60px;object-fit:contain;border-radius:8px;border:1px solid #e2e8f0;">
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('image_path') is-invalid @enderror"
                                       name="image_path" accept="image/*">
                                <small class="text-muted">@lang('Leave blank to keep current image')</small>
                                @error('image_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Sort Order')</label>
                                <input type="number" class="form-control" name="sort_order"
                                       value="{{ old('sort_order', $award->sort_order) }}" min="0">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">@lang('Downline Prerequisite Award')</label>
                                <select class="form-select" name="requires_downline_award_id">
                                    <option value="">— None (no downline requirement) —</option>
                                    @foreach($awards as $a)
                                        @php $selected = old('requires_downline_award_id', $award->requires_downline_award_id) == $a->id; @endphp
                                        <option value="{{ $a->id }}" {{ $selected ? 'selected' : '' }}>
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
                                       id="isActive" {{ old('is_active', $award->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">@lang('Active')</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn--primary w-100">
                                <i class="las la-save me-1"></i> @lang('Update Award')
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
