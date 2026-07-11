
@extends($activeTemplate . 'layouts.master_stockist')
@section('title', 'Stockist Dashboard')
@section('content')
@include($activeTemplate.'layouts.breadcrumb')

{{-- Banner --}}
<div class="sk-banner">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="sk-banner-title">Welcome back, {{ auth()->user()->fullname }}</div>
            <div class="sk-banner-sub">Manage your redemptions and stockist activity below</div>
        </div>
        <span class="sk-active-badge"><i class="fas fa-check-circle"></i> Active Stockist</span>
    </div>
</div>

{{-- Stats --}}
<div class="row mb-3">
    <div class="col-sm-4">
        <div class="sk-stat">
            <div class="sk-stat-label">Stockist Rebate</div>
            <div class="sk-stat-value">{{ showAmount(auth()->user()->stockist_rebate) }}</div>
            <div class="sk-stat-sub">Earned balance</div>
            <i class="fas fa-file-invoice sk-stat-icon"></i>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="sk-stat">
            <div class="sk-stat-label">Total Redemptions</div>
            <div class="sk-stat-value">{{ $stats['total_redemptions'] }}</div>
            <div class="sk-stat-sub">All time</div>
            <i class="fas fa-receipt sk-stat-icon"></i>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="sk-stat">
            <div class="sk-stat-label">Today's Redemptions</div>
            <div class="sk-stat-value">{{ $stats['today_redemptions'] }}</div>
            <div class="sk-stat-sub">Today</div>
            <i class="fas fa-calendar-day sk-stat-icon"></i>
        </div>
    </div>
</div>

<div class="row">
    {{-- Main column --}}
    <div class="col-lg-8">

        {{-- Redeem Invoice --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-qrcode"></i></div>
                <div>
                    <div class="aw-head-title">Redeem Invoice</div>
                    <div class="aw-head-sub">Verify and process customer invoices</div>
                </div>
            </div>
            <div class="nutry-card-body">
                <form id="redeemInvoiceForm">
                    <div class="mb-3">
                        <label class="sk-qty-label">Invoice Code</label>
                        <input type="text" id="invoiceCodeInput" class="invoiceC sk-input"
                               name="invoice_code" placeholder="Enter invoice code" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="sk-btn-green px-5">
                            <i class="fas fa-search me-2"></i>Verify Invoice
                        </button>
                    </div>
                </form>

                {{-- Invoice Details (rendered by JS) --}}
                <div id="invoiceDetails" class="mt-4 d-none">
                    <div class="nutry-card" style="border:1px solid rgba(22,163,74,.2)">
                        <div class="aw-head" style="background:linear-gradient(135deg,#134e26,#166534)">
                            <div class="aw-head-icon"><i class="fas fa-check-circle"></i></div>
                            <div><div class="aw-head-title">Invoice Verified</div></div>
                        </div>
                        <div class="nutry-card-body">
                            <div id="invoiceItems"></div>
                            <form id="processRedemptionForm" class="mt-3">
                                <div id="redemptionItems"></div>
                                <div class="mb-3">
                                    <label class="sk-qty-label">Notes (Optional)</label>
                                    <textarea class="sk-input sk-textarea" name="notes" rows="2"
                                              placeholder="Add any notes about this redemption..."></textarea>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="sk-btn-green px-4">
                                        <i class="fas fa-check me-2"></i>Process Redemption
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Redemptions --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-history"></i></div>
                <div>
                    <div class="aw-head-title">Recent Redemptions</div>
                    <div class="aw-head-sub">Your latest processed invoices</div>
                </div>
            </div>
            <div class="nutry-card-body">
                @if($recentRedemptions->count() > 0)
                    {{-- Desktop table --}}
                    <div class="d-none d-md-block">
                        <div class="table-responsive">
                            <table class="aw-table">
                                <thead>
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentRedemptions as $redemption)
                                    <tr>
                                        <td><span style="font-weight:600;color:#0f172a">{{ $redemption->invoice->invoice_code }}</span></td>
                                        <td>{{ $redemption->user->username }}</td>
                                        <td><strong style="color:#16a34a">₦{{ number_format($redemption->total_amount, 2) }}</strong></td>
                                        <td><small class="text-muted">{{ $redemption->created_at->format('M j, H:i') }}</small></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- Mobile cards --}}
                    <div class="d-md-none">
                        @foreach($recentRedemptions as $redemption)
                        <div style="background:#f8fafc;border-radius:12px;padding:14px;margin-bottom:10px;border:1px solid #f1f5f9;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span style="font-weight:700;font-size:14px;color:#0f172a">{{ $redemption->invoice->invoice_code }}</span>
                                <strong style="color:#16a34a">₦{{ number_format($redemption->total_amount, 2) }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ $redemption->user->username }}</small>
                                <small class="text-muted">{{ $redemption->created_at->format('M j, H:i') }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-2">
                        <a href="{{ route('user.stockist.history') }}" class="sk-btn-outline btn-sm">
                            View Full History
                        </a>
                    </div>
                @else
                    <div class="text-center py-4" style="color:#94a3b8">
                        <i class="fas fa-receipt fa-3x mb-3 d-block" style="color:#cbd5e1"></i>
                        No redemptions yet
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">

        {{-- Quick Actions --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-bolt"></i></div>
                <div><div class="aw-head-title">Quick Actions</div></div>
            </div>
            <div class="nutry-card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('user.stockist.history') }}" class="sk-btn-outline text-start d-flex align-items-center gap-2">
                        <i class="fas fa-history"></i> Redemption History
                    </a>
                    <button onclick="clearForm()" class="sk-btn-outline text-start d-flex align-items-center gap-2">
                        <i class="fas fa-broom"></i> Clear Form
                    </button>
                </div>
            </div>
        </div>

        {{-- Redemption Guide --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-info-circle"></i></div>
                <div><div class="aw-head-title">Redemption Guide</div></div>
            </div>
            <div class="nutry-card-body">
                <ol style="padding-left:20px;color:#475569;font-size:13px;line-height:1.9">
                    <li>Enter the customer's invoice code</li>
                    <li>Verify the invoice details</li>
                    <li>Adjust quantities based on available stock</li>
                    <li>Process partial or full redemption</li>
                    <li>Provide remaining items to customer</li>
                </ol>
                <div style="background:rgba(245,158,11,.08);border-left:3px solid #f59e0b;border-radius:8px;padding:10px 12px;font-size:12px;color:#92400e">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Customers can redeem remaining items at other stockists
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('modal')
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="text-success mb-3"><i class="fas fa-check-circle fa-4x"></i></div>
                <h4 class="text-dark mb-3">Redemption Successful!</h4>
                <p class="text-muted mb-4" id="successMessage"></p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary rounded-pill" data-bs-dismiss="modal">Continue</button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="clearForm()">Process Another</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="invoiceAlreadyRedeem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="text-warning mb-3"><i class="fas fa-exclamation-triangle fa-4x"></i></div>
                <h4 class="text-dark mb-3">Note!</h4>
                <p class="text-muted mb-4" id="copiedInvoiceText"></p>
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Continue</button>
            </div>
        </div>
    </div>
</div>
@endpush

@push('script')
<script>
function clearForm() {
    $('#redeemInvoiceForm')[0].reset();
    $('#invoiceDetails').addClass('d-none');
    $('.invoiceC').focus();
}
$(document).ready(function() {
    $('#redeemInvoiceForm').on('submit', function(e) {
        e.preventDefault();
        var invoiceCode = $('.invoiceC').val();
        $.ajax({
            url: "{{ route('user.stockist.verify.invoice') }}",
            method: 'POST',
            data: { invoice_code: invoiceCode, _token: "{{ csrf_token() }}" },
            success: function(response) {
                if (response.success) {
                    displayInvoiceDetails(response);
                } else {
                    $('#copiedInvoiceText').html(response.message);
                    $('#invoiceAlreadyRedeem').modal('show');
                }
            },
            error: function() { alert('Error verifying invoice. Please try again.'); }
        });
    });

    $('#processRedemptionForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('invoice_code', $('.invoiceC').val());
        formData.append('_token', "{{ csrf_token() }}");
        $.ajax({
            url: "{{ route('user.stockist.process.redemption') }}",
            method: 'POST',
            data: formData, processData: false, contentType: false,
            success: function(response) {
                if (response.success) {
                    showSuccessModal(response);
                } else {
                    $('#copiedInvoiceText').html(response.message);
                    $('#invoiceAlreadyRedeem').modal('show');
                }
            },
            error: function() { alert('Error processing redemption. Please try again.'); }
        });
    });

    function displayInvoiceDetails(response) {
        const { invoice, remaining_items, original_items } = response;
        let itemsHtml = `<h6 class="fw-bold mb-3">Order Items</h6>
            <div class="table-responsive">
                <table class="aw-table"><thead><tr>
                    <th>Product</th><th>Original Qty</th><th>Redeemed</th><th>Remaining</th><th>Redeem Qty</th>
                </tr></thead><tbody>`;
        original_items.forEach(item => {
            const remaining = remaining_items[item.product_id] || 0;
            const redeemed  = item.quantity - remaining;
            itemsHtml += `<tr>
                <td>${item.product_name}</td>
                <td>${item.quantity}</td>
                <td>${redeemed}</td>
                <td>${remaining}</td>
                <td><input type="number" class="sk-qty-input redemption-qty"
                           name="redeemed_items[${item.product_id}]"
                           value="${remaining}" min="0" max="${remaining}"
                           style="width:80px;display:inline-block"></td>
            </tr>`;
        });
        itemsHtml += '</tbody></table></div>';
        $('#redemptionItems').html(itemsHtml);
        $('#invoiceDetails').removeClass('d-none');
    }

    function showSuccessModal(response) {
        const message = response.remaining_items && Object.keys(response.remaining_items).length > 0
            ? 'Partial redemption processed. Customer can redeem remaining items at other stockists.'
            : 'Full redemption processed successfully.';
        $('#successMessage').text(message);
        $('#successModal').modal('show');
    }
});
</script>
@endpush
