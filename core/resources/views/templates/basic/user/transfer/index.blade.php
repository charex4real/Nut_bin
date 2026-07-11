@extends($activeTemplate . 'layouts.master')
@section('title', 'Transfer Funds')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-exchange-alt me-2" style="color:#198754"></i>Transfer Funds</h1>
        <p class="nutry-page-subtitle">Move bonus earnings into your main wallet</p>
    </div>
</div>

@if(session('success'))
    <div class="nutry-alert nutry-alert--success">
        <i class="las la-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="nutry-alert nutry-alert--danger">
        <i class="las la-exclamation-circle"></i>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Bonus Balance Cards --}}
@if(count($bonusFields))
<div class="row g-3 mb-4">
    @foreach($bonusFields as $field => $data)
        @if($data['amount'] > 0)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="stat-card stat-card--primary">
                <div class="stat-card-icon"><i class="las la-coins"></i></div>
                <div class="stat-card-body">
                    <span class="stat-label">{{ $data['label'] }}</span>
                    <span class="stat-value">{{ showAmount($data['amount']) }}</span>
                </div>
            </div>
        </div>
        @endif
    @endforeach
</div>
@endif

<div class="row g-4">
    {{-- Transfer Form --}}
    <div class="col-lg-6">
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon"><i class="las la-paper-plane"></i></div>
                    <div>
                        <p class="nutry-card-title">Transfer Bonus to Wallet</p>
                        <p class="nutry-card-subtitle">Select source and amount</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                <div class="nutry-alert nutry-alert--info mb-4">
                    <i class="las la-info-circle"></i>
                    <div>
                        <strong>Available for Transfer:</strong> {{ showAmount($totalAvailable) }} &nbsp;|&nbsp;
                        <strong>Current Balance:</strong> {{ showAmount(auth()->user()->balance) }}
                    </div>
                </div>
                @php
                    $today = (int) now()->format('j');
                    $stockistWindowOpen = $today >= 26;
                @endphp

                {{-- Stockist Rebate window notice --}}
                @if(isset($bonusFields['stockist_rebate']) && $bonusFields['stockist_rebate']['amount'] > 0)
                    @if($stockistWindowOpen)
                        <div class="nutry-alert nutry-alert--success mb-3">
                            <i class="las la-check-circle"></i>
                            <div><strong>Transfer window open.</strong> Stockist Rebate can be transferred to your balance until the end of this month.</div>
                        </div>
                    @else
                        <div class="nutry-alert nutry-alert--warning mb-3">
                            <i class="las la-clock"></i>
                            <div>
                                <strong>Stockist Rebate is locked.</strong>
                                Transfers to your balance are only allowed between the <strong>26th and 31st</strong> of each month.
                                Available from the 26th.
                            </div>
                        </div>
                    @endif
                @endif

                <form action="{{ route('user.transfer.execute') }}" method="POST">
                    @csrf
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Transfer From</label>
                        <select name="source_field" id="source_field" class="nutry-form-control" required>
                            <option value="">Select Source Wallet</option>
                            @foreach($bonusFields as $field => $data)
                                @if($data['amount'] > 0)
                                    @php
                                        $isLocked = ($field === 'stockist_rebate' && !$stockistWindowOpen);
                                    @endphp
                                    <option value="{{ $field }}"
                                            data-available="{{ $data['amount'] }}"
                                            @if($isLocked) disabled @endif>
                                        {{ $data['label'] }} ({{ showAmount($data['amount']) }})
                                        @if($isLocked) — locked until 26th @endif
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="nutry-form-group">
                        <label class="nutry-form-label">Amount</label>
                        <div class="nutry-input-group">
                            <span class="nutry-input-group-text">{{ gs('cur_sym') }}</span>
                            <input type="number" name="amount" id="amount"
                                class="nutry-form-control" step="0.01" min="0.01"
                                placeholder="0.00" required>
                        </div>
                        <p class="nutry-form-hint">Available: <span id="availableAmount" style="font-weight:700;color:#198754">{{ gs('cur_sym') }}0.00</span></p>
                    </div>
                    <button type="submit" class="nutry-btn nutry-btn--primary w-100" style="justify-content:center;padding:13px">
                        <i class="las la-exchange-alt"></i> Transfer Amount
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Transfer History --}}
    <div class="col-lg-6">
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon"><i class="las la-history"></i></div>
                    <div>
                        <p class="nutry-card-title">Transfer History</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body--p0">
                <div class="nutry-table-wrap">
                    <table class="nutry-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Source</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($transfers->count() > 0)
                                @foreach($transfers as $transfer)
                                    <tr>
                                        <td>{{ $transfer->created_at->format('M d, Y H:i') }}</td>
                                        <td><span class="ntbl-meta" style="font-size:13px">{{ $transfer->source_label }}</span></td>
                                        <td><span class="ntbl-plus">+{{ showAmount($transfer->amount) }}</span></td>
                                        <td><span class="{{ $transfer->status_badge_class }}">{{ $transfer->status_text }}</span></td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4">
                                        <div class="nutry-empty" style="padding:32px">
                                            <div class="nutry-empty-icon"><i class="las la-exchange-alt"></i></div>
                                            <p class="nutry-empty-title">No transfers yet</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @if($transfers->hasPages())
                    <div class="p-3">{{ $transfers->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
$(document).ready(function() {
    $('#source_field').change(function() {
        const availableAmount = $(this).find('option:selected').data('available') || 0;
        $('#availableAmount').text('{{ gs('cur_sym') }}' + parseFloat(availableAmount).toFixed(2));
        $('#amount').attr('max', availableAmount);
    });
    $('#amount').on('input', function() {
        const maxAmount = parseFloat($(this).attr('max')) || 0;
        const currentAmount = parseFloat($(this).val()) || 0;
        if (currentAmount > maxAmount) $(this).val(maxAmount.toFixed(2));
    });
});
</script>
@endpush
