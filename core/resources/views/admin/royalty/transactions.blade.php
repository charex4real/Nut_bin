@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Royalty Transaction Log')</h5>
                <a href="{{ route('admin.royalty.members') }}" class="btn btn-outline--primary btn-sm">
                    <i class="las la-users"></i> @lang('Members')
                </a>
            </div>

            {{-- Filters --}}
            <div class="card-body border-bottom pb-3">
                <form>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">@lang('Recipient username')</label>
                            <input type="text" name="username" class="form-control"
                                   value="{{ request('username') }}" placeholder="@lang('Search recipient…')">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">@lang('Status')</label>
                            <select name="status" class="form-select">
                                <option value="">@lang('All')</option>
                                <option value="0" @selected(request('status') === '0')>@lang('Pending')</option>
                                <option value="1" @selected(request('status') === '1')>@lang('Credited')</option>
                            </select>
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
                                <th>@lang('Recipient')</th>
                                <th>@lang('Downline')</th>
                                <th>@lang('Product')</th>
                                <th>@lang('Cost Price')</th>
                                <th>@lang('%')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Processed At')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $tx)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $tx->recipient->username ?? '—' }}</span>
                                </td>
                                <td>{{ $tx->downline->username ?? '—' }}</td>
                                <td>{{ $tx->product->name ?? '—' }}</td>
                                <td>{{ showAmount($tx->cost_price) }}</td>
                                <td>{{ $tx->percentage }}%</td>
                                <td class="fw-bold text-success">{{ showAmount($tx->amount) }}</td>
                                <td>
                                    @if($tx->status == 1)
                                        <span class="badge badge--success">@lang('Credited')</span>
                                    @else
                                        <span class="badge badge--warning">@lang('Pending')</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $tx->processed_at ? $tx->processed_at->format('d M Y H:i') : '—' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">
                                    @lang('No royalty transactions found.')
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($transactions->hasPages())
            <div class="card-footer">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
