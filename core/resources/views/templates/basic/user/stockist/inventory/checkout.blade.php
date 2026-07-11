
@extends($activeTemplate . 'layouts.master_stockist')
@section('title', 'Checkout - Stockist Order')
@section('content')
@include($activeTemplate.'layouts.breadcrumb')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 style="font-weight:700;color:#0f172a;margin-bottom:2px">Checkout</h4>
        <p style="font-size:13px;color:#64748b;margin:0">Review your order and complete purchase</p>
    </div>
    <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back to Catalog
    </a>
</div>

@if(empty($cart))
    <div class="nutry-card">
        <div class="nutry-card-body text-center py-5" style="color:#94a3b8">
            <i class="fas fa-shopping-cart fa-4x mb-3 d-block" style="color:#cbd5e1"></i>
            <h5 style="color:#64748b">Your Cart is Empty</h5>
            <p style="font-size:13px;margin-bottom:16px">Add some products to your cart before checking out.</p>
            <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-green">
                <i class="fas fa-shopping-cart me-2"></i>Browse Products
            </a>
        </div>
    </div>
@else
@php
$subtotal = 0;
foreach ($cart as $_ci) { $subtotal += $_ci['price'] * $_ci['quantity']; }
@endphp

<div class="row">
    {{-- Order Summary --}}
    <div class="col-lg-8">
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-shopping-bag"></i></div>
                <div>
                    <div class="aw-head-title">Order Summary</div>
                    <div class="aw-head-sub">{{ count($cart) }} item(s) in your cart</div>
                </div>
            </div>
            <div class="nutry-card-body">

                {{-- Desktop table --}}
                <div class="d-none d-md-block">
                    <div class="table-responsive">
                        <table class="aw-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $item)
                                @php $itemTotal = $item['price'] * $item['quantity']; @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($item['image'])
                                                <img src="{{ getImage(getFilePath('products').'/'.$item['image'], getFilePath('products')) }}"
                                                     alt="{{ $item['name'] }}"
                                                     style="width:46px;height:46px;object-fit:cover;border-radius:8px;">
                                            @else
                                                <div style="width:46px;height:46px;background:#f1f5f9;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#94a3b8"><i class="fas fa-box"></i></div>
                                            @endif
                                            <div>
                                                <div style="font-weight:600;font-size:13px;color:#0f172a">{{ $item['name'] }}</div>
                                                <small style="color:#94a3b8">SKU: {{ $item['product_id'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₦{{ number_format($item['price'], 2) }}</td>
                                    <td>
                                        <input type="number"
                                               class="sk-qty-input quantity-update"
                                               value="{{ $item['quantity'] }}"
                                               min="1" max="{{ $item['max_quantity'] }}"
                                               style="width:80px;display:inline-block"
                                               data-product-id="{{ $item['product_id'] }}">
                                    </td>
                                    <td><strong style="color:#16a34a">₦{{ number_format($itemTotal, 2) }}</strong></td>
                                    <td>
                                        <button class="remove-item" data-product-id="{{ $item['product_id'] }}"
                                                style="background:none;border:none;color:#dc2626;cursor:pointer;font-size:16px;padding:4px">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Mobile cards --}}
                <div class="d-md-none">
                    @foreach($cart as $item)
                    @php $itemTotal = $item['price'] * $item['quantity']; @endphp
                    <div class="sk-order-card">
                        <div class="sk-order-card-top">
                            @if($item['image'])
                                <img src="{{ getImage(getFilePath('products').'/'.$item['image'], getFilePath('products')) }}"
                                     alt="{{ $item['name'] }}" class="sk-order-card-img">
                            @else
                                <div class="sk-order-card-img-ph"><i class="fas fa-box"></i></div>
                            @endif
                            <div style="flex:1;min-width:0">
                                <div class="sk-order-card-name">{{ $item['name'] }}</div>
                                <div class="sk-order-card-sku">SKU: {{ $item['product_id'] }}</div>
                            </div>
                            <button class="remove-item" data-product-id="{{ $item['product_id'] }}"
                                    style="background:none;border:none;color:#dc2626;cursor:pointer;font-size:16px;padding:4px;flex-shrink:0">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="sk-order-card-bottom">
                            <div class="sk-order-price-col">
                                <span class="sk-order-price-label">Unit Price</span>
                                <span class="sk-order-price-val">₦{{ number_format($item['price'], 2) }}</span>
                            </div>
                            <div class="sk-order-price-col">
                                <span class="sk-order-price-label">Quantity</span>
                                <input type="number"
                                       class="sk-qty-input quantity-update"
                                       value="{{ $item['quantity'] }}"
                                       min="1" max="{{ $item['max_quantity'] }}"
                                       style="width:70px;display:inline-block;padding:4px 8px;font-size:13px"
                                       data-product-id="{{ $item['product_id'] }}">
                            </div>
                            <div class="sk-order-price-col">
                                <span class="sk-order-price-label">Total</span>
                                <span class="sk-order-price-val is-total">₦{{ number_format($itemTotal, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>

        {{-- Order Notes --}}
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-sticky-note"></i></div>
                <div><div class="aw-head-title">Order Notes (Optional)</div></div>
            </div>
            <div class="nutry-card-body">
                <textarea class="sk-input sk-textarea" id="orderNotes" rows="3"
                          placeholder="Add any special instructions or notes for your order..."></textarea>
            </div>
        </div>
    </div>

    {{-- Order Total --}}
    <div class="col-lg-4">
        <div class="sk-total-card" style="position:sticky;top:100px">
            <div class="sk-total-card-title">Order Total</div>
            <div class="sk-total-row">
                <span class="sk-total-label">Subtotal</span>
                <span class="sk-total-val">₦{{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="sk-total-row">
                <span class="sk-total-label">Shipping</span>
                <span style="color:#4ade80;font-weight:600;font-size:13px">FREE</span>
            </div>
            <hr class="sk-total-divider">
            <div class="sk-total-row">
                <span class="sk-grand-label">Total</span>
                <span class="sk-grand-val" id="grandTotal">₦{{ number_format($subtotal, 2) }}</span>
            </div>
            <button type="button" class="sk-place-btn" id="placeOrderBtn">
                <i class="fas fa-check-circle me-2"></i>Place Order
            </button>
            <div class="text-center mt-3">
                <small style="color:#475569;font-size:12px">
                    <i class="fas fa-shield-alt me-1" style="color:#4ade80"></i>Secure payment
                </small>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Loading Modal --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 bg-transparent shadow-none">
            <div class="modal-body text-center">
                <div class="spinner-border text-success mb-3" style="width:3rem;height:3rem" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5 class="text-white">Processing Order...</h5>
                <p class="text-white-50 mb-0">Please wait while we process your order</p>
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
                <h4 class="text-dark mb-3">Order Placed Successfully!</h4>
                <p class="text-muted mb-4" id="successMessage"></p>
                <div class="d-grid gap-2">
                    <a href="{{ route('user.stockist.inventory.orders') }}" class="btn btn-success rounded-pill">
                        <i class="fas fa-list me-2"></i>View Orders
                    </a>
                    <a href="{{ route('user.stockist.inventory.dashboard') }}" class="btn btn-outline-success rounded-pill">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endpush

@push('script')
<script>
$(document).ready(function() {
    $('.quantity-update').on('change', function() {
        const productId = $(this).data('product-id');
        const quantity  = $(this).val();
        $.ajax({
            url: "{{ route('user.stockist.inventory.cart.update') }}",
            method: 'POST',
            data: { product_id: productId, quantity: quantity, _token: "{{ csrf_token() }}" },
            success: function(r) { if (r.success) location.reload(); },
            error: function() { alert('Error updating quantity.'); location.reload(); }
        });
    });

    $('.remove-item').on('click', function() {
        const productId = $(this).data('product-id');
        if (confirm('Remove this item from your cart?')) {
            $.ajax({
                url: "{{ route('user.stockist.inventory.cart.update') }}",
                method: 'POST',
                data: { product_id: productId, quantity: 0, _token: "{{ csrf_token() }}" },
                success: function(r) { if (r.success) location.reload(); },
                error: function() { alert('Error removing item.'); location.reload(); }
            });
        }
    });

    $('#placeOrderBtn').on('click', function() {
        const notes = $('#orderNotes').val();
        $('#loadingModal').modal('show');
        $.ajax({
            url: "{{ route('user.stockist.inventory.order.place') }}",
            method: 'POST',
            data: { notes: notes, _token: "{{ csrf_token() }}" },
            success: function(response) {
                $('#loadingModal').modal('hide');
                if (response.success) {
                    $('#successMessage').html(
                        'Your order <strong>' + response.order_number + '</strong> has been placed!<br>' +
                        'Order ID: <strong>#' + response.order_id + '</strong>'
                    );
                    $('#successModal').modal('show');
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                $('#loadingModal').modal('hide');
                alert('An error occurred. Please try again.');
            }
        });
    });
});
</script>
@endpush
