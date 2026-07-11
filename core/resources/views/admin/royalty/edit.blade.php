@extends('admin.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    @lang('Edit Royalty Member') — <span class="text-primary">@{{ $member->user->username }}</span>
                </h5>
                <a href="{{ route('admin.royalty.members') }}" class="btn btn-outline--primary btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
            <div class="card-body">

                {{-- Current wallet balance info card --}}
                <div class="alert alert-info d-flex align-items-center gap-2 mb-4">
                    <i class="las la-wallet fs-5"></i>
                    <div>
                        <strong>@lang('Current royalty wallet balance:')</strong>
                        {{ showAmount($member->user->royalty_wallet ?? 0) }}
                    </div>
                </div>

                <form action="{{ route('admin.royalty.members.update', $member->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">@lang('Username')</label>
                        <input type="text" class="form-control" value="{{ $member->user->username }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">@lang('Royalty Percentage (%)')</label>
                        <div class="input-group">
                            <input type="number" name="percentage" step="0.01" min="0.01" max="100"
                                   class="form-control @error('percentage') is-invalid @enderror"
                                   value="{{ old('percentage', $member->percentage) }}">
                            <span class="input-group-text">%</span>
                        </div>
                        @error('percentage')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">@lang('Status')</label>
                        <select name="is_active" class="form-select @error('is_active') is-invalid @enderror">
                            <option value="1" @selected(old('is_active', $member->is_active) == 1)>@lang('Active')</option>
                            <option value="0" @selected(old('is_active', $member->is_active) == 0)>@lang('Inactive')</option>
                        </select>
                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">@lang('Notes')</label>
                        <textarea name="notes" rows="3"
                                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $member->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn--primary w-100">
                        <i class="las la-save"></i> @lang('Save Changes')
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
