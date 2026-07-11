{{-- resources/views/cart/index.blade.php --}}
@extends($activeTemplate . 'layouts.master')

@section('title', 'Shopping Cart')

@section('content')
@include($activeTemplate.'layouts.breadcrumb')
<div class="container-fluid py-5 bg-light">
    <div class="container">
        <!-- Header -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                       
                        <p class="text-muted">Review your items and proceed to checkout</p>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('user.products') }}" class="btn btn-outline-success rounded-pill px-4">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if($cart->items->isEmpty())
            <!-- Empty Cart State -->
            <div class="row justify-content-center">
                <div class="col-md-6 text-center">
                    <div class="card border-0 shadow-lg rounded-3">
                        <div class="card-body py-5">
                            <div class="empty-cart-icon mb-4">
                                <i class="fas fa-shopping-cart fa-4x text-muted opacity-25"></i>
                            </div>
                            <h3 class="text-muted mb-3">Your cart is empty</h3>
                            <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                            <a href="{{ route('user.products') }}" class="btn btn-primary rounded-pill px-5 py-2">
                                <i class="fas fa-bag-shopping me-2"></i>Start Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">
                                <i class="fas fa-shopping-basket me-2 text-success"></i>
                                Cart Items ({{ $cart->items->count() }})
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @foreach($cart->items as $item)
                            <div class="cart-item p-4 border-bottom" data-item-id="{{ $item->id }}">
                                <div class="row align-items-center">
                                    <!-- Product Image -->
                                    <div class="col-md-2">
                                        <div class="product-image-wrapper rounded-2 overflow-hidden">
                                            @if($item->product->thumbnail)
                                            <img class="img-fluid"  style="height: 80px; width: 100%; object-fit: cover;" src="{{ getImage(getFilePath('products') . '/' . $item->product->thumbnail, getFilePath('products')) }}" alt="products-details">

                                                
                                            @else
                                                <div class="bg-gradient-success text-white d-flex align-items-center justify-content-center" 
                                                     style="height: 80px; width: 100%;">
                                                    <i class="fas fa-image fa-lg"></i>
                                                </div>
                                              
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="col-md-4">
                                        <h6 class="fw-bold text-dark mb-1">{{ $item->product->name }}</h6>
                                       {{--
                                       @if($item->product->description)
                                            <p class="text-muted small mb-2">{{ Str::limit($item->product->description, 60) }}</p>
                                        @endif
                                        --}}
                                        <span class="text-success fw-bold">{{ showAmount($item->price, 2) }}</span>
                                    </div>
                                    
                                    <!-- Quantity Controls -->
                                    <div class="col-md-3">
                                        <div class="quantity-controls d-flex align-items-center">
                                            <button class="btn btn-outline-secondary btn-sm quantity-decrease" 
                                                    type="button"
                                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" 
                                                   class="form-control quantity-input text-center mx-2" 
                                                   value="{{ $item->quantity }}" 
                                                   min="1" 
                                                   max="99"
                                                   style="width: 70px;">
                                            <button class="btn btn-outline-secondary btn-sm quantity-increase" type="button">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <br/>
                                    <!-- Item Total -->
                                    <div class="col-md-2">
                                        <div class="text-end">
                                            <h6 class="fw-bold text-dark mb-1">{{ showAmount($item->price * $item->quantity, 2) }}</h6>
                                            <small class="text-muted">{{ showAmount($item->price, 2) }} each</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Remove Button -->
                                    <div class="col-md-1">
                                        <button class="btn btn-link text-danger remove-item p-0" title="Remove item">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    
                </div>
                <br>
                <hr>
                <!-- Order Summary -->
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-3 sticky-top" style="top: 100px;">
                        <div class="card-header bg-gradient-success text-white py-3 rounded-top">
                            <h5 class="mb-0 fw-semibold text-white">
                                <i class="fas fa-receipt me-2"></i>
                                Order Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Summary Details -->
                            <div class="summary-details mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">Subtotal</span>
                                    <span class="fw-semibold">{{ showAmount($cart->total_amount, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">Shipping</span>
                                    <span class="text-success fw-semibold">FREE</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">Tax</span>
                                    <span class="fw-semibold">$0.00</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="fw-bold fs-5">Total</span>
                                    <span class="fw-bold fs-5 text-success">{{ showAmount($cart->total_amount, 2) }}</span>
                                </div>
                            </div>
                            
                            <!-- Wallet Information -->
                            <div class="wallet-info mb-4 p-3 bg-light rounded-2">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold">
                                        <i class="fas fa-wallet me-2 text-success"></i>
                                        Wallet Balance
                                    </span>
                                    <span class="fw-bold text-success">{{ showAmount(auth()->user()->repurchase_balance) }}</span> 
                                </div>
                                
                                @if(auth()->user()->repurchase_balance < $cart->total_amount)
                                    <div class="alert alert-warning small mb-0 mt-2">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        You need {{ showAmount($cart->total_amount - auth()->user()->repurchase_balance) }} more
                                    </div>
                                @else
                                    <div class="alert alert-success small mb-0 mt-2">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Sufficient balance available
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Checkout Button -->
                            <div class="d-grid">
                                @if(auth()->user()->repurchase_balance >= $cart->total_amount)
                                    <a href="{{ route('user.checkout') }}" class="btn btn-success btn-sm rounded-pill py-3 fw-semibold">
                                        <i class="fas fa-lock me-2"></i>
                                        Proceed to Checkout
                                    </a>
                                @else
                                    <button class="btn btn-secondary btn-lg rounded-pill py-3 fw-semibold" disabled>
                                        <i class="fas fa-lock me-2"></i>
                                        Insufficient Funds
                                    </button>
                                    <a href="{{ route('user.deposit.index') }}" class="btn btn-outline-warning mt-2 rounded-pill">
                                        <i class="fas fa-plus-circle me-2"></i>
                                        Top Up Wallet
                                    </a>
                                @endif
                            </div>
                            
                            <!-- Security Notice -->
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Secure checkout xwith  SSL encryption
                                </small>
                            </div> 
                        </div>
                    </div>

                </div>
                <!-- Continue Shopping -->
                    <div class="mt-4">
                        <a href="{{ route('user.products') }}" class="btn btn-outline-success rounded-pill">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('style')
<style>

.sticky-top {
    position: sticky;
    z-index: 1020;
}

.cart-item {
    transition: all 0.3s ease;
}

.cart-item:hover {
    background-color: #f8f9fa;
    transform: translateY(-1px);
}

.quantity-controls .btn {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

.quantity-input {
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.product-image-wrapper {
    transition: transform 0.3s ease;
}

.product-image-wrapper:hover {
    transform: scale(1.05);
}

.btn-rounded {
    border-radius: 50px;
}

.empty-cart-icon {
    opacity: 0.5;
}

.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}

/* Custom scrollbar for cart items */
.card-body::-webkit-scrollbar {
    width: 6px;
}

.card-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.card-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.card-body::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endpush

@push('script')
<script>
$(document).ready(function() {
    // Quantity decrease
    $('.quantity-decrease').on('click', function() {
        const input = $(this).siblings('.quantity-input');
        let quantity = parseInt(input.val());
        if (quantity > 1) {
            input.val(quantity - 1);
            updateCartItem($(this).closest('.cart-item'));
        }
    });

    // Quantity increase
    $('.quantity-increase').on('click', function() {
        const input = $(this).siblings('.quantity-input');
        let quantity = parseInt(input.val());
        if (quantity < 99) {
            input.val(quantity + 1);
            updateCartItem($(this).closest('.cart-item'));
        }
    });

    // Direct input change
    $('.quantity-input').on('change', function() {
        let quantity = parseInt($(this).val());
        if (quantity < 1) $(this).val(1);
        if (quantity > 99) $(this).val(99);
        updateCartItem($(this).closest('.cart-item'));
    });

    // Remove item
    $('.remove-item').on('click', function() {
        const cartItem = $(this).closest('.cart-item');
        const itemId = cartItem.data('item-id');
        
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            removeCartItem(itemId, cartItem);
        }
    });

    function updateCartItem(cartItemElement) {
        const itemId = cartItemElement.data('item-id');
        const quantity = cartItemElement.find('.quantity-input').val();
        
        $.ajax({
            url: "{{ route('user.cart.update', '') }}/" + itemId,
            method: 'PUT',
            data: {
                quantity: quantity,
                _token: "{{ csrf_token() }}"
            },
            beforeSend: function() {
                cartItemElement.addClass('updating');
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Error updating cart item. Please try again.');
                location.reload();
            }
        });
    }

    function removeCartItem(itemId, cartItemElement) {
        $.ajax({
            url: "{{ route('user.cart.remove', '') }}/" + itemId,
            method: 'DELETE',
            data: {
                _token: "{{ csrf_token() }}"
            },
            beforeSend: function() {
                cartItemElement.css('opacity', '0.5');
            },
            success: function(response) {
                cartItemElement.slideUp(300, function() {
                    $(this).remove();
                    location.reload();
                });
            },
            error: function(xhr) {
                alert('Error removing item. Please try again.');
                cartItemElement.css('opacity', '1');
            }
        });
    }
});
</script>
@endpush