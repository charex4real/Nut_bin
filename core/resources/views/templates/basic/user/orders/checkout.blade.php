@extends($activeTemplate . 'layouts.master')
@section('title', 'Checkout - Complete Your Purchase')

@section('content')
@include($activeTemplate.'layouts.breadcrumb')

<div class="container py-4">
    <!-- Checkout Header -->
    <div class="row mb-4">
        <div class="col-12">
           
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('user.home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.cart.index') }}">Cart</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol> 
            </nav>
        </div>
    </div>

    <div class="messageProcessing"></div>

    @if(!$cart || $cart->items->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <h4>Your cart is empty!</h4>
                    <p>Add some products to your cart before proceeding to checkout.</p>
                    <a href="{{ route('user.products.index') }}" class="btn btn-primary">Continue Shopping</a>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <!-- Order Summary -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0 text-white"><i class="fas fa-shopping-cart me-2"></i>Order Summary</h5>
                    </div>
                    <div class="card-body">

                        {{-- Desktop: table (md and up) --}}
                        <div class="d-none d-md-block">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cart->items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->product->thumbnail)
                                                        <img class="img-thumbnail me-3"
                                                             style="width:60px;height:60px;object-fit:cover;"
                                                             src="{{ getImage(getFilePath('products') . '/' . $item->product->thumbnail, getFilePath('products')) }}"
                                                             alt="{{ $item->product->name }}">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center me-3"
                                                             style="width:60px;height:60px;">
                                                            <i class="fas fa-image text-muted"></i>
                                                        </div>
                                                    @endif
                                                    <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                </div>
                                            </td>
                                            <td>{{ showAmount($item->price, 2) }}</td>
                                            <td><span class="badge bg-secondary">{{ $item->quantity }}</span></td>
                                            <td><strong>{{ showAmount($item->price * $item->quantity) }}</strong></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Mobile: card list (below md) --}}
                        <div class="d-md-none">
                            @foreach($cart->items as $item)
                            <div class="co-item-card">
                                <div class="co-item-top">
                                    <div class="co-item-thumb">
                                        @if($item->product->thumbnail)
                                            <img src="{{ getImage(getFilePath('products') . '/' . $item->product->thumbnail, getFilePath('products')) }}"
                                                 alt="{{ $item->product->name }}">
                                        @else
                                            <div class="co-item-thumb-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="co-item-info">
                                        <div class="co-item-name">{{ $item->product->name }}</div>
                                        <span class="co-item-qty-badge">
                                            <i class="fas fa-times" style="font-size:9px"></i>
                                            {{ $item->quantity }}
                                        </span>
                                    </div>
                                </div>
                                <div class="co-item-bottom">
                                    <div class="co-item-price-col">
                                        <span class="co-item-price-label">Unit Price</span>
                                        <span class="co-item-price-val">{{ showAmount($item->price, 2) }}</span>
                                    </div>
                                    <div class="co-item-price-col">
                                        <span class="co-item-price-label">Quantity</span>
                                        <span class="co-item-price-val">{{ $item->quantity }}</span>
                                    </div>
                                    <div class="co-item-price-col">
                                        <span class="co-item-price-label">Total</span>
                                        <span class="co-item-price-val is-total">{{ showAmount($item->price * $item->quantity) }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>

                <!-- Customer Information -->
                {{-- 
                    <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0 text-white"><i class="fas fa-user me-2"></i>Customer Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"><strong>Name:</strong></label>
                                    <p class="mb-0">{{ auth()->user()->name }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"><strong>Email:</strong></label>
                                    <p class="mb-0">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </div>
                        @if(auth()->user()->phone || auth()->user()->address)
                        <div class="row">
                            @if(auth()->user()->phone)
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"><strong>Phone:</strong></label>
                                    <p class="mb-0">{{ auth()->user()->phone }}</p>
                                </div>
                            </div>
                            @endif
                            @if(auth()->user()->address)
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"><strong>Address:</strong></label>
                                    <p class="mb-0">{{ auth()->user()->address }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                --}}
            </div>

            <!-- Payment Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0 text-white"><i class="fas fa-credit-card me-2"></i>Payment Summary</h5>
                    </div>
                    <div class="card-body">
                        <!-- Order Totals -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>{{ showAmount($cart->total_amount, 2) }}</span>
                            </div>
                            <!-- <div class="d-flex justify-content-between mb-2">
                                <span>Tax (0%):</span>
                                <span>$0.00</span>
                            </div> -->
                            <!-- <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>FREE</span>
                            </div> -->
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="text-success">{{ showAmount($cart->total_amount, 2) }}</strong>
                            </div>
                        </div>

                        <!-- Wallet Information -->
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-wallet me-2"></i>Wallet Balance:</span>
                                <strong>{{ showAmount(auth()->user()->repurchase_balance, 2) }}</strong>
                            </div>
                        </div>

                        <!-- Payment Status -->
                        @if(auth()->user()->repurchase_balance < $cart->total_amount)
                            <div class="alert alert-warning">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div>
                                        <strong>Insufficient Balance</strong>
                                        <p class="mb-0 small">You need additional 
                                            <strong>{{ showAmount($cart->total_amount - auth()->user()->repurchase_balance) }}</strong>
                                            in your wallet to complete this purchase.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Top Up Options -->
                            <div class="mb-3">
                                <a href="{{ route('user.deposit.index') }}" class="btn btn-warning btn-block w-100">
                                    <i class="fas fa-plus-circle me-2"></i>Top Up Wallet
                                </a>
                            </div>
                        @else
                            <div class="alert alert-success">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <div>
                                        <strong>Sufficient Balance</strong>
                                        <p class="mb-0 small">Your wallet has enough funds to complete this purchase.</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Payment Button -->
                        <div class="d-grid gap-2">
                            @if(auth()->user()->repurchase_balance >= $cart->total_amount)
                                <button type="button" id="pay-now" class="btn btn-success btn-lg">
                                    <i class="fas fa-lock me-2"></i>Pay Now
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary btn-lg" disabled>
                                    <i class="fas fa-lock me-2"></i>Insufficient Funds
                                </button>
                            @endif
                            
                            <a href="{{ route('user.cart.index') }}" class="btn btn-outline-success">
                                <i class="fas fa-arrow-left me-2"></i>Back to Cart
                            </a>
                        </div>

                        <!-- Security Notice -->
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Your payment is secure and encrypted
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Important Information -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Important Information</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled small">
                            <li class="mb-2">
                                <i class="fas fa-receipt text-primary me-2"></i>
                                You will receive an invoice code after payment
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-store text-success me-2"></i>
                                Present the code at any stockist to redeem your products
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-clock text-warning me-2"></i>
                                Invoice codes are valid for 30 days
                            </li>
                            <li>
                                <i class="fas fa-undo text-info me-2"></i>
                                Refunds are processed within 7 business days
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
@push('modal')
<!-- Loading Modal -->

<div class="modal fade" id="processingModal" tabindex="-1" aria-labelledby="processingModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Processing Payment</h5>
            </div>
            <div class="modal-body text-center">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p>Please wait while we process your payment...</p>
                <p class="small text-muted">Do not refresh or close this page.</p>
            </div>
        </div>
    </div>
</div>
@endpush

@push('style')
<style>
.sticky-top {
    position: sticky;
    z-index: 100;
}
.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    margin-bottom: 1rem;
}
.card-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}
.table th {
    border-top: none;
    font-weight: 600;
}
.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}
.breadcrumb {
    background: transparent;
    padding: 0;
}
/* Additional custom styles */
.alert {
    border: none;
    border-left: 4px solid;
}

.alert-warning {
    border-left-color: #ffc107;
}

.alert-success {
    border-left-color: #198754;
}

.alert-danger {
    border-left-color: #dc3545;
}

.alert-info {
    border-left-color: #0dcaf0;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.025);
}

.btn {
    transition: all 0.3s ease;
}

.card {
    transition: all 0.3s ease;
}
</style>
@endpush

@push('script')
<script>
$(document).ready(function() {
    // Pay Now button handler
    $('#pay-now').on('click', function() {
        const $button = $(this);
        const originalText = $button.html();
        
        // Disable button and show loading state
        $button.prop('disabled', true).html(
            '<i class="fas fa-spinner fa-spin me-2"></i>Processing...'
        );
        
        // Show processing modal
        $('#processingModal').modal('show');
        
        // Make AJAX request
        $.ajax({ 
            url: "{{ route('user.process.payment') }}",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                $('#processingModal').modal('hide');
                
                if (response.success) {
                    // Show success message and redirect
                    showSuccessAlert('Payment successful! Redirecting to your order...');
                    
                    setTimeout(function() {
                        window.location.href = response.redirect_url;
                    }, 1000);
                } else {
                    // Show error message
                    showErrorAlert(response.message);
                    $button.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr) {
                $('#processingModal').modal('hide');
                
                let errorMessage = 'An error occurred while processing your payment.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                 
                showErrorAlert(errorMessage);
                $button.prop('disabled', false).html(originalText);
            }
        });
    });
    
    function showSuccessAlert(message) {
        const alert = `
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        $('.messageProcessing').prepend(alert);
    }
    
    function showErrorAlert(message) {
        const alert = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        $('.messageProcessing').prepend(alert);
    }
    
    // Add some interactive effects
    $('.card').hover(
        function() {
            $(this).css('transform', 'translateY(-2px)');
            $(this).css('box-shadow', '0 0.5rem 1rem rgba(0, 0, 0, 0.15)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
            $(this).css('box-shadow', '0 0.125rem 0.25rem rgba(0, 0, 0, 0.075)');
        }
    );
});
</script>
@endpush