
@extends($activeTemplate . 'layouts.master_stockist')
@section('title', 'Product Catalog')
@section('content')
@include($activeTemplate.'layouts.breadcrumb')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 style="font-weight:700;color:#0f172a;margin-bottom:2px">Product Catalog</h4>
        <p style="font-size:13px;color:#64748b;margin:0">Browse and order products for your inventory</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('user.stockist.inventory.checkout') }}" class="sk-btn-outline position-relative">
            <i class="fas fa-shopping-cart me-2"></i>Cart
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">
                {{ count($cart) }}
            </span>
        </a>
        <a href="{{ route('user.stockist.inventory.dashboard') }}" class="sk-btn-outline">
            <i class="fas fa-arrow-left me-2"></i>Back
        </a>
    </div>
</div>

{{-- Product Grid --}}
<div class="row g-3">
    @forelse($products as $product)
    <div class="col-12 col-sm-6 col-md-4 col-xl-3">
        <div class="sk-product-card">
            <div class="sk-product-img">
                @if($product->thumbnail)
                    <img src="{{ getImage(getFilePath('products').'/'.$product->thumbnail, getFileSize('products')) }}"
                         alt="{{ $product->name }}">
                @else
                    <div class="sk-product-img-placeholder">
                        <i class="fas fa-box"></i>
                    </div>
                @endif
                <span class="sk-stock-badge {{ $product->quantity > 0 ? 'sk-stock-in' : 'sk-stock-out' }}">
                    @if($product->quantity > 0)
                        <i class="fas fa-check me-1"></i>In Stock
                    @else
                        <i class="fas fa-times me-1"></i>Out of Stock
                    @endif
                </span>
            </div>
            <div class="sk-product-body">
                <div class="sk-product-name">{{ $product->name }}</div>
                <div class="sk-product-price">{{ $product->formatted_price }}</div>

                @if($product->is_available)
                <form class="add-to-cart-form" data-product-id="{{ $product->id }}">
                    @csrf
                    <div class="sk-qty-row">
                        <div class="sk-qty-wrap">
                            <label class="sk-qty-label">Quantity</label>
                            <input type="number"
                                   class="sk-qty-input quantity-input"
                                   name="quantity"
                                   value="{{ $product->min_order_quantity }}"
                                   min="{{ $product->min_order_quantity }}"
                                   max="{{ min($product->stock_quantity, $product->max_order_quantity) }}"
                                   required>
                            <div class="sk-product-meta mt-1">
                                Min: {{ $product->min_order_quantity }},
                                Max: {{ min($product->stock_quantity, $product->max_order_quantity) }}
                            </div>
                        </div>
                        <div style="padding-bottom:22px">
                            <button type="submit" class="sk-add-btn add-to-cart-btn">
                                <i class="fas fa-cart-plus me-1"></i>Add
                            </button>
                        </div>
                    </div>
                </form>
                @else
                <button class="sk-add-btn w-100" disabled>
                    <i class="fas fa-times me-1"></i>Out of Stock
                </button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="nutry-card">
            <div class="nutry-card-body text-center py-5" style="color:#94a3b8">
                <i class="fas fa-box-open fa-4x mb-3 d-block" style="color:#cbd5e1"></i>
                <h5 style="color:#64748b">No Products Available</h5>
                <p style="font-size:13px">There are currently no products available for ordering.</p>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($products->hasPages())
<div class="nutry-card mt-4">
    <div class="nutry-card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small style="color:#94a3b8">
                Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
            </small>
            {{ $products->links() }}
        </div>
    </div>
</div>
@endif

@endsection

@push('modal')
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="text-success mb-3"><i class="fas fa-check-circle fa-4x"></i></div>
                <h4 class="text-dark mb-3">Added to Cart!</h4>
                <p class="text-muted mb-4" id="successMessage">Product has been added to your cart successfully.</p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-success rounded-pill" data-bs-dismiss="modal">Continue Shopping</button>
                    <a href="{{ route('user.stockist.inventory.checkout') }}" class="btn btn-outline-success rounded-pill">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endpush

@push('script')
<script>
$(document).ready(function() {
    $('.add-to-cart-form').on('submit', function(e) {
        e.preventDefault();
        const form     = $(this);
        const productId = form.data('product-id');
        const quantity  = form.find('.quantity-input').val();
        const button    = form.find('.add-to-cart-btn');
        const origHtml  = button.html();
        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Adding...');
        $.ajax({
            url: "{{ route('user.stockist.inventory.cart.add') }}",
            method: 'POST',
            data: { product_id: productId, quantity: quantity, _token: "{{ csrf_token() }}" },
            success: function(response) {
                if (response.success) {
                    $('#cartCount').text(response.cart_count);
                    $('#successMessage').text(response.message);
                    $('#successModal').modal('show');
                    form.find('.quantity-input').val(form.find('.quantity-input').attr('min'));
                } else {
                    alert('Error: ' + response.message);
                }
                button.prop('disabled', false).html(origHtml);
            },
            error: function() {
                alert('An error occurred. Please try again.');
                button.prop('disabled', false).html(origHtml);
            }
        });
    });

    $('.quantity-input').on('change', function() {
        const input = $(this);
        const min = parseInt(input.attr('min'));
        const max = parseInt(input.attr('max'));
        let val = parseInt(input.val());
        if (val < min) input.val(min);
        else if (val > max) input.val(max);
    });

    setInterval(function() {
        $.get("{{ route('user.stockist.inventory.cart.get') }}", function(r) {
            $('#cartCount').text(r.count);
        });
    }, 30000);
});
</script>
@endpush
