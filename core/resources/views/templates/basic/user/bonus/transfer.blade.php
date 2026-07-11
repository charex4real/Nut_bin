@extends($activeTemplate . 'layouts.master')
@section('title', 'Transfer Unilevel Bonus')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-level-up-alt me-2" style="color:#198754"></i>Transfer Unilevel Bonus</h1>
        <p class="nutry-page-subtitle">Move your unilevel bonus into your main balance</p>
    </div>
</div>

{{-- Wallet + Status --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card stat-card--primary">
            <div class="stat-card-icon"><i class="las la-level-up-alt"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Unilevel Bonus</span>
                <span class="stat-value">₦{{ number_format($user->unilevel_bonus, 2) }}</span>
            </div>
            <span class="stat-card-action" style="color:#94a3b8">Available to transfer</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card stat-card--teal">
            <div class="stat-card-icon"><i class="las la-wallet"></i></div>
            <div class="stat-card-body">
                <span class="stat-label">Main Balance</span>
                <span class="stat-value">₦{{ number_format($user->balance, 2) }}</span>
            </div>
            <span class="stat-card-action" style="color:#94a3b8">Destination wallet</span>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Transfer Form / Lock --}}
    <div class="col-lg-7">
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon"><i class="las la-exchange-alt"></i></div>
                    <div>
                        <p class="nutry-card-title">Transfer Funds</p>
                        <p class="nutry-card-subtitle">Unilevel Bonus → Main Balance</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                @if($purchaseStatus['can_transfer'])
                    <form id="transferForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="nutry-form-group">
                                    <label class="nutry-form-label">Amount to Transfer</label>
                                    <div class="nutry-input-group">
                                        <span class="nutry-input-group-text">₦</span>
                                        <input type="number" class="nutry-form-control" name="amount"
                                            placeholder="0.00" min="1" max="{{ $user->unilevel_bonus }}"
                                            step="0.01" required>
                                    </div>
                                    <p class="nutry-form-hint">Max: ₦{{ number_format($user->unilevel_bonus, 2) }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="nutry-form-group">
                                    <label class="nutry-form-label">From Wallet</label>
                                    <input type="text" class="nutry-form-control" value="Unilevel Bonus" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="nutry-form-group">
                                    <label class="nutry-form-label">To Wallet</label>
                                    <input type="text" class="nutry-form-control" value="Main Balance" readonly>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="nutry-btn nutry-btn--primary w-100 mt-2" id="transferSubmit" style="justify-content:center;padding:13px">
                            <i class="las la-paper-plane"></i> Transfer Now
                        </button>
                    </form>
                @else
                    <div class="text-center py-4">
                        <div style="width:64px;height:64px;border-radius:50%;background:#fef3c7;color:#d97706;font-size:28px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                            <i class="las la-lock"></i>
                        </div>
                        <h5 style="font-weight:700;color:#0f172a;margin-bottom:10px">Transfer Not Available</h5>
                        <p style="color:#64748b;font-size:13.5px;margin-bottom:20px">
                            {{ $purchaseStatus['has_purchase']
                                ? 'You have skipped purchases in previous months. Please make purchases for all skipped months.'
                                : 'You need to make a product purchase for this month before transferring bonus.' }}
                        </p>
                        <a href="{{ route('user.products') }}" class="nutry-btn nutry-btn--primary" style="margin:0 auto">
                            <i class="las la-shopping-bag"></i> Make Purchase
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Purchase Status --}}
    <div class="col-lg-5">
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon"><i class="las la-calendar-check"></i></div>
                    <div>
                        <p class="nutry-card-title">Monthly Purchase Status</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                <div class="row g-3 text-center mb-3">
                    <div class="col-4">
                        <div class="nutry-binary-stat">
                            <div class="nutry-binary-stat-label">This Month</div>
                            <span class="nutry-badge {{ $purchaseStatus['has_purchase'] ? 'nutry-badge--success' : 'nutry-badge--warning' }} mt-1" style="margin:0 auto">
                                {{ $purchaseStatus['has_purchase'] ? 'Done' : 'Pending' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="nutry-binary-stat">
                            <div class="nutry-binary-stat-label">Skipped</div>
                            <div class="nutry-binary-stat-val {{ $purchaseStatus['skipped_count'] > 0 ? '' : '' }}" style="font-size:20px;color:{{ $purchaseStatus['skipped_count'] > 0 ? '#d97706' : '#15803d' }}">
                                {{ $purchaseStatus['skipped_count'] }}
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="nutry-binary-stat">
                            <div class="nutry-binary-stat-label">Eligible</div>
                            <span class="nutry-badge {{ $purchaseStatus['can_transfer'] ? 'nutry-badge--success' : 'nutry-badge--danger' }} mt-1" style="margin:0 auto">
                                {{ $purchaseStatus['can_transfer'] ? 'Yes' : 'No' }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($purchaseStatus['has_purchase'])
                    <div class="nutry-alert nutry-alert--success" style="padding:10px 14px">
                        <i class="las la-check-circle"></i>
                        Purchase made for {{ now()->format('F Y') }}
                    </div>
                @else
                    <div class="nutry-alert nutry-alert--warning" style="padding:10px 14px">
                        <i class="las la-exclamation-triangle"></i>
                        No purchase for {{ now()->format('F Y') }}
                    </div>
                @endif

                @if($purchaseStatus['skipped_count'] > 0)
                    <div class="nutry-alert nutry-alert--warning mt-2" style="padding:10px 14px">
                        <i class="las la-history"></i>
                        <div>
                            <strong>Skipped months:</strong>
                            <p class="mb-0 mt-1" style="font-size:12px">
                                {{ implode(', ', array_map(function($month) {
                                    return \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y');
                                }, $purchaseStatus['skipped_months'])) }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Transfer History --}}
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
                                <td><span class="ntbl-meta" style="font-size:13px">{{ $transfer->from_wallet }}</span></td>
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

@endsection

@push('modal')
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 12px 48px rgba(0,0,0,.18)">
            <div class="modal-body text-center" style="padding:36px">
                <div style="width:64px;height:64px;border-radius:50%;background:#dcfce7;color:#15803d;font-size:28px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                    <i class="las la-check-circle"></i>
                </div>
                <h4 style="font-weight:800;color:#0f172a;margin-bottom:8px">Transfer Successful!</h4>
                <p class="text-muted" id="successMessage" style="font-size:13.5px;margin-bottom:24px"></p>
                <button type="button" class="nutry-btn nutry-btn--primary" data-bs-dismiss="modal" style="margin:0 auto">Continue</button>
            </div>
        </div>
    </div>
</div>
@endpush

@push('script')
<script>
$(document).ready(function() {
    $('#transferForm').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const btn = $('#transferSubmit');
        btn.prop('disabled', true).html('<i class="las la-spinner la-spin me-2"></i>Processing…');

        $.ajax({
            url: "{{ route('user.bonus.transfer.submit') }}",
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#successMessage').html(
                        `Transferred <strong>₦${response.amount}</strong> successfully.<br>
                         New Unilevel Bonus: <strong>₦${response.new_unilevel_bonus}</strong><br>
                         New Balance: <strong>₦${response.new_balance}</strong>`
                    );
                    $('#successModal').modal('show');
                    $('#successModal').on('hidden.bs.modal', function() { location.reload(); });
                } else {
                    alert('Error: ' + response.message);
                    btn.prop('disabled', false).html('<i class="las la-paper-plane"></i> Transfer Now');
                }
            },
            error: function() {
                alert('An error occurred. Please try again.');
                btn.prop('disabled', false).html('<i class="las la-paper-plane"></i> Transfer Now');
            }
        });
    });

    setInterval(function() {
        $.get("{{ route('user.bonus.purchase-status') }}", function(response) {
            if (response.success && !response.purchase_status.can_transfer) location.reload();
        });
    }, 30000);
});
</script>
@endpush
