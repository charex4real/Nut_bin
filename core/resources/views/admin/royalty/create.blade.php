@extends('admin.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Add Royalty Member')</h5>
                <a href="{{ route('admin.royalty.members') }}" class="btn btn-outline--primary btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.royalty.members.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label required">@lang('Username')</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username') }}"
                               placeholder="@lang('Enter exact username')">
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">@lang('The user must already exist in the system.')</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">@lang('Royalty Percentage (%)')</label>
                        <div class="input-group">
                            <input type="number" name="percentage" step="0.01" min="0.01" max="100"
                                   class="form-control @error('percentage') is-invalid @enderror"
                                   value="{{ old('percentage') }}"
                                   placeholder="e.g. 5.00">
                            <span class="input-group-text">%</span>
                        </div>
                        @error('percentage')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            @lang('This percentage of the product\'s cost price is awarded as royalty when a downline redeems.')
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">@lang('Notes') <span class="text-muted">(optional)</span></label>
                        <textarea name="notes" rows="3"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="@lang('Internal notes about this member…')">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn--primary w-100">
                        <i class="las la-save"></i> @lang('Enroll Member')
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
