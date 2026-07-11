@extends($activeTemplate . 'layouts.master')

@section('title', 'Order Details - ' . $order->invoice_code)

@section('content')
@include($activeTemplate.'layouts.breadcrumb')

<div class="container-fluid py-5 bg-light">
    <div class="container">
        <!-- Header -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0"><strong> Invoice: {{ $order->invoice_code }}</strong></p>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('user.orders.index') }}" class="btn btn-outline-success rounded-pill px-4">
                            <i class="fas fa-arrow-left me-2"></i>Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Order Information -->
            <div class="col-lg-8">
                <!-- Order Status Card -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center">
                                    <div class="status-icon me-4">
                                        @switch($order->status)
                                            @case(Status::ORDER_PENDING)
                                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="fas fa-clock fa-2x text-white"></i>
                                                </div>
                                                @break
                                            @case(Status::ORDER_PAID)
                                                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="fas fa-check fa-2x text-white"></i>
                                                </div>
                                                @break
                                            @case(Status::ORDER_REDEEMED)
                                                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="fas fa-box-open fa-2x text-white"></i>
                                                </div>
                                                @break
                                            @case(Status::ORDER_CANCELED)
                                                <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="fas fa-times fa-2x text-white"></i>
                                                </div>
                                                @break
                                        @endswitch
                                    </div>
                                    <div>
                                        <h4 class="fw-bold mb-1 text-capitalize">{{ $order->statusShowBadge }}</h4>
                                        <p class="text-muted mb-0">
                                            Order placed on {{ showDateTime($order->created_at) }}
                                        </p>
                                        @if($order->invoice && $order->invoice->redeemed_at)
                                            <p class="text-success mb-0 small">
                                                Redeemed on {{ showDateTime($order->invoice->redeemed_at) }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="total-amount">
                                    <h3 class="fw-bold text-success mb-0">{{ showAmount($order->total_amount, 2) }}</h3>
                                    <small class="text-muted">Total Amount</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-boxes me-2 text-success"></i>
                            Order Items
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @foreach($order->items as $item)
                        <div class="order-item p-4 border-bottom">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <div class="product-image rounded-2 overflow-hidden">
                                        @if($item->product->thumbnail) 
                                            <img 
                                            src="{{ getImage(getFilePath('products') . '/' . $item->product->thumbnail, getFilePath('products')) }}"

                                                 alt="{{ $item->product->name }}" 
                                                 class="img-fluid"
                                                 style="height: 80px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                                 style="height: 80px; width: 100%;">
                                                <i class="fas fa-image text-muted fa-lg"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <h6 class="fw-bold text-dark mb-1">{{ $item->product->name }}</h6>
                                    @php
                                        $preview = html_entity_decode(strip_tags($item->product->description ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                        $preview = trim(preg_replace('/[\x{00A0}\s]+/u', ' ', $preview));
                                    @endphp
                                    @if($preview)
                                        <p class="text-muted small mb-2">{{ Str::limit($preview, 80) }}</p>
                                    @endif
                                    <span class="text-success fw-semibold">{{ showAmount($item->price, 2) }}</span>
                                </div>
                                <div class="col-md-2 text-center">
                                    <span class="badge bg-secondary fs-6">Qty: {{ $item->quantity }}</span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <h6 class="fw-bold text-dark">{{ showAmount($item->price * $item->quantity, 2) }}</h6>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Invoice Information -->
                @if($order->invoice)
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-receipt me-2 text-success"></i>
                            Invoice Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Invoice Code</label>
                                    <div class="input-group">
                                        <input type="text" 
                                               class="form-control fw-bold text-success" 
                                               value="{{ $order->invoice->invoice_code }}" 
                                               readonly
                                               id="invoiceCode">
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyInvoiceCode()">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">Present this code to redeem your products</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Invoice Status</label>
                                    <div>
                                        @if($order->invoice->redeemed_at)
                                            <span class="badge bg-success fs-6 p-2">
                                                <i class="fas fa-check-circle me-1"></i>
                                                Redeemed on {{ showDateTime($order->invoice->redeemed_at) }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning fs-6 p-2">
                                                <i class="fas fa-clock me-1"></i>
                                                Awaiting Redemption
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Redemption Instructions -->
                        <div class="alert alert-info mt-3">
                            <div class="d-flex">
                                <i class="fas fa-info-circle fa-lg me-3 mt-1"></i>
                                <div>
                                    <h6 class="alert-heading mb-2">How to Redeem Your Products</h6>
                                    <ol class="mb-0 ps-3">
                                        <li>Visit any authorized stockist location</li>
                                        <li>Present your invoice code: <strong>{{ $order->invoice->invoice_code }}</strong></li>
                                        <li>Show your ID for verification</li>
                                        <li>Collect your products</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Order Summary & Actions -->
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-gradient-success text-white py-3 rounded-top">
                        <h5 class="mb-0 fw-semibold text-white">
                            <i class="fas fa-file-invoice me-2"></i>
                            Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="summary-item d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-semibold">{{ showAmount($order->total_amount, 2) }}</span>
                        </div>
                        <!-- <div class="summary-item d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success fw-semibold">FREE</span>
                        </div> -->
                        <!-- <div class="summary-item d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Tax</span>
                            <span class="fw-semibold">$0.00</span>
                        </div> -->
                        <hr>
                        <div class="summary-item d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold fs-5">Total</span>
                            <span class="fw-bold fs-5 text-success">{{ showAmount($order->total_amount, 2) }}</span>
                        </div>
                        
                        <!-- Payment Method -->
                        <div class="payment-method mt-4 p-3 bg-light rounded-2">
                            <div class="d-flex align-items-center">
                                <div class="payment-icon bg-success rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-wallet text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Wallet Payment</h6>
                                    <small class="text-muted">Paid from your wallet balance</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-history me-2 text-info"></i>
                            Order Timeline
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @php
                                $timelineItems = [
                                    ['icon' => 'fas fa-shopping-cart', 'color' => 'success', 'text' => 'Order Placed', 'date' => $order->created_at],
                                    ['icon' => 'fas fa-credit-card', 'color' => 'success', 'text' => 'Payment Confirmed', 'date' => $order->created_at->addMinutes(5)],
                                ];
                                
                                if ($order->invoice && $order->invoice->redeemed_at) {
                                    $timelineItems[] = ['icon' => 'fas fa-box-open', 'color' => 'info', 'text' => 'Products Redeemed', 'date' => $order->invoice->redeemed_at];
                                }
                            @endphp
                            
                            @foreach($timelineItems as $item)
                            <div class="timeline-item d-flex mb-3">
                                <div class="timeline-icon me-3">
                                    <div class="bg-{{ $item['color'] }} rounded-circle d-flex align-items-center justify-content-center"
                                         style="width: 40px; height: 40px;">
                                        <i class="{{ $item['icon'] }} text-white"></i>
                                    </div>
                                </div>
                                <div class="timeline-content flex-grow-1">
                                    <h6 class="mb-1 fw-semibold">{{ $item['text'] }}</h6>
                                    <small class="text-muted">{{ showDateTime($item['date']) }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-bolt me-2 text-warning"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if($order->invoice && !$order->invoice->redeemed_at)
                                <button class="btn btn-outline-success rounded-pill" onclick="copyInvoiceCode()">
                                    <i class="fas fa-copy me-2"></i>Copy Invoice Code
                                </button>
                            @endif
                            
                            <a href="{{ route('user.orders.index') }}" class="btn btn-outline-secondary rounded-pill">
                                <i class="fas fa-list me-2"></i>View All Orders
                            </a>
                            
                            @if($order->status === 'paid' && $order->invoice && !$order->invoice->redeemed_at)
                                <a href="#" class="btn btn-success rounded-pill">
                                    <i class="fas fa-store me-2"></i>Find Stockist
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('modal')

    <!-- Success Modal -->
    <div class="modal fade" id="copySuccessModal" tabindex="-1" aria-labelledby="copySuccessModal" aria-hidden="true">
   
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="text-success mb-3">
                        <i class="fas fa-check-circle fa-4x"></i>
                    </div>
                    <h4 class="text-dark mb-3">Invoice Code Copied!</h4>
                    <p class="text-muted mb-4">The invoice code has been copied to your clipboard. Present it to the stockist to redeem your products.</p>
                    <button type="button" class="btn btn-success rounded-pill px-4" data-bs-dismiss="modal">Got It</button>
                </div>
            </div>
        </div>
    </div>

@endpush


@push('styles')
<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #00715D 0%, #19bfa2 100%) !important;
}



.status-icon .bg-warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important; }
.status-icon .bg-success { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important; }
.status-icon .bg-info { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important; }
.status-icon .bg-danger { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important; }

.order-item {
    transition: background-color 0.3s ease;
}

.order-item:hover {
    background-color: #f8f9fa;
}

.timeline-item {
    position: relative;
}

.timeline-item:not(:last-child):after {
    content: '';
    position: absolute;
    left: 20px;
    top: 50px;
    bottom: -20px;
    width: 2px;
    background: #e9ecef;
}

.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}

.input-group .btn {
    border-radius: 0 8px 8px 0;
}

.form-control {
    border-radius: 8px 0 0 8px;
}
</style>
@endpush

@push('script')
<script>
function copyInvoiceCode() {
    const invoiceCode = document.getElementById('invoiceCode');
    invoiceCode.select();
    invoiceCode.setSelectionRange(0, 99999);
    
    navigator.clipboard.writeText(invoiceCode.value).then(function() {
        $('#copySuccessModal').modal('show');
    }).catch(function(err) {
        alert('Failed to copy invoice code: ' + err);
    });
}

// Print order details
function printOrder() {
    window.print();
}

$(document).ready(function() {
    // Add some interactive effects
    $('.card').hover(
        function() {
            $(this).css('transform', 'translateY(-2px)');
            $(this).css('box-shadow', '0 8px 25px rgba(0, 0, 0, 0.1)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
            $(this).css('box-shadow', '0 0.125rem 0.25rem rgba(0, 0, 0, 0.075)');
        }
    );
});
</script>
@endpush