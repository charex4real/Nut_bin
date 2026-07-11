@extends($activeTemplate . 'layouts.master')
@section('title', 'My Orders')

@section('content')
@include($activeTemplate.'layouts.breadcrumb')

<div class="container-fluid py-5 bg-light">
    <div class="container">
        <!-- Header Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        
                        <p class="text-muted mb-0">Track and manage your purchase history</p>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('user.products') }}" class="btn btn-success rounded-pill px-4">
                            <i class="fas fa-bag-shopping me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if($orders->isEmpty())
            <!-- Empty State -->
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="card border-0 shadow-lg rounded-3">
                        <div class="card-body py-5">
                            <div class="empty-orders-icon mb-4">
                                <i class="fas fa-receipt fa-4x text-muted opacity-25"></i>
                            </div>
                            <h3 class="text-muted mb-3">No Orders Yet</h3>
                            <p class="text-muted mb-4">You haven't placed any orders. Start shopping to see your order history here.</p>
                            <a href="{{ route('user.products') }}" class="btn btn-success rounded-pill px-5 py-2">
                                <i class="fas fa-bag-shopping me-2"></i>Start Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Stats Overview -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body py-3">
                            <div class="row text-center">

                                <div class="col-md-3">
                                    <h4 class="fw-bold text-primary">{{ $orders->count() }}</h4>
                                    <small class="text-muted">Total Orders</small>
                                </div>
                                <div class="col-md-3">
                                    <h4 class="fw-bold text-info mb-1">{{ $orders->where('status', '0')->count() }}</h4>
                                    <small class="text-muted">Pending</small>
                                </div>

                                <div class="col-md-3 border-end">
                                    <h4 class="fw-bold text-success mb-1">{{ $orders->where('status', 1)->count() }}</h4>
                                    <small class="text-muted">Redeemed</small>
                                </div>
                                <div class="col-md-3 border-end">
                                    <h4 class="fw-bold text-warning mb-1">{{ $orders->where('status', 3)->count() }}</h4>
                                    <small class="text-muted">Cancel</small>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Search -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Filter by Status</label>
                                    <select class="form-select" id="statusFilter">
                                        <option value="all">All Orders</option>
                                        <option value="0">Pending</option>
                                        <option value="1">Paid</option>
                                        <option value="1">Redeemed</option>
                                        <option value="3">Cancelled</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Sort By</label>
                                    <select class="form-select" id="sortBy">
                                        <option value="newest">Newest First</option>
                                        <option value="oldest">Oldest First</option>
                                        <option value="amount_high">Amount: High to Low</option>
                                        <option value="amount_low">Amount: Low to High</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Search Orders</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search by invoice code..." id="searchOrders">
                                        <button class="btn btn-outline-secondary" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders List -->
            <div class="row">
                <div class="col-12">
                    @foreach($orders as $order)
                    <div class="card order-card border-0 shadow-sm rounded-3 mb-4" 
                         data-status="{{ $order->status }}"
                         data-invoice="{{ $order->invoice_code }}"
                         data-amount="{{ $order->total_amount }}"
                         data-date="{{ $order->created_at->timestamp }}">
                        <div class="card-body p-0">
                            <div class="row g-0">
                                <!-- Order Header -->
                                <div class="col-12">
                                    <div class="p-4 border-bottom bg-light">
                                        <div class="row align-items-center">
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center">
                                                    <div class="order-status-icon me-3">
                                                        @switch($order->status)
                                                            @case('0')
                                                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" 
                                                                     style="width: 50px; height: 50px;">
                                                                    <i class="fas fa-clock fa-lg text-white"></i>
                                                                </div>
                                                                @break
                                                            
                                                            @case('1')
                                                                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center" 
                                                                     style="width: 50px; height: 50px;">
                                                                    <i class="fas fa-box-open fa-lg text-white"></i>
                                                                </div>
                                                                @break
                                                            @case('2')
                                                                <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" 
                                                                     style="width: 50px; height: 50px;">
                                                                    <i class="fas fa-times fa-lg text-white"></i>
                                                                </div>
                                                                @break
                                                        @endswitch
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-bold mb-1">Order #{{ $order->invoice_code }}</h5>
                                                        <p class="text-muted mb-0">
                                                            <i class="fas fa-calendar me-1"></i>
                                                            {{ showDateTime($order->created_at) }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-center">
                                                <div class="order-amount">
                                                    <h4 class="fw-bold text-success mb-0">{{ showAmount($order->total_amount, 2) }}</h4>
                                                    <small class="text-muted">Total Amount</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-end">
                                                <div class="order-actions">
                                                    <span class="badge status-badge bg-{{ $order->status === 'pending' ? 'warning' : ($order->status == Status::ORDER_PAID ? 'success' : ($order->status == Status::ORDER_REDEEMED ? 'info' : 'danger')) }} fs-6 px-3 py-2 mb-2">
                                                        {{ ucfirst($order->statusShowBadge) }}
                                                    </span>
                                                    <br>
                                                    <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-outline-success btn-sm rounded-pill">
                                                        <i class="fas fa-eye me-1"></i>View Details
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items Preview -->
                                <div class="col-12">
                                    <div class="p-4">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <h6 class="fw-semibold mb-3">
                                                    <i class="fas fa-boxes me-2 text-muted"></i>
                                                    Order Items ({{ $order->items->count() }})
                                                </h6>
                                                <div class="row">
                                                    @foreach($order->items->take(3) as $item)
                                                    <div class="col-md-4 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="product-image-preview me-3">
                                                                @if($item->product->thumbnail)
                                                                    <img 
                                                                    src="{{ getImage(getFilePath('products') . '/' . $item->product->thumbnail, getFilePath('products')) }}"

                                                                         alt="{{ $item->product->name }}" 
                                                                         class="rounded-2"
                                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                                @else
                                                                    <div class="bg-light rounded-2 d-flex align-items-center justify-content-center"
                                                                         style="width: 50px; height: 50px;">
                                                                        <i class="fas fa-image text-muted"></i>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <p class="fw-semibold mb-0 small">{{ Str::limit($item->product->name, 20) }}</p>
                                                                <small class="text-muted">Qty: {{ $item->quantity }}</small>
                                                                <br>
                                                                <small class="text-success fw-semibold">{{ showAmount($item->price, 2) }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                    
                                                    @if($order->items->count() > 3)
                                                    <div class="col-md-4 mb-3">
                                                        <div class="d-flex align-items-center justify-content-center h-100">
                                                            <div class="text-center">
                                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                                                                     style="width: 50px; height: 50px;">
                                                                    <span class="fw-bold text-muted">+{{ $order->items->count() - 3 }}</span>
                                                                </div>
                                                                <small class="text-muted">More items</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <!-- Quick Info -->
                                            <div class="col-md-4">
                                                <div class="quick-info-card bg-light rounded-3 p-3 h-100">
                                                    <h6 class="fw-semibold mb-3">Order Summary</h6>
                                                    <div class="info-item d-flex justify-content-between mb-2">
                                                        <small class="text-muted">Items:</small>
                                                        <small class="fw-semibold">{{ $order->items->sum('quantity') }}</small>
                                                    </div>
                                                    <div class="info-item d-flex justify-content-between mb-2">
                                                        <small class="text-muted">Subtotal:</small>
                                                        <small class="fw-semibold">{{ showAmount($order->total_amount, 2) }}</small>
                                                    </div>
                                                    <!-- <div class="info-item d-flex justify-content-between mb-2">
                                                        <small class="text-muted">Shipping:</small>
                                                        <small class="text-success fw-semibold">FREE</small>
                                                    </div> -->
                                                    <div class="info-item d-flex justify-content-between mb-3">
                                                        <small class="text-muted">Payment:</small>
                                                        <small class="fw-semibold text-capitalize">Wallet</small>
                                                    </div>
                                                    
                                                    @if($order->invoice)
                                                    <div class="invoice-info mt-3 pt-3 border-top">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <small class="text-muted">Invoice:</small>
                                                            <code class="small text-success">{{ $order->invoice->invoice_code }}</code>
                                                        </div>
                                                        @if($order->invoice->redeemed_at)
                                                            <div class="d-flex justify-content-between align-items-center mt-1">
                                                                <small class="text-muted">Redeemed:</small>
                                                                <small class="text-success">{{ showDateTime($order->invoice->redeemed_at) }}</small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Footer -->
                                <div class="col-12">
                                    <div class="px-4 py-3 bg-light border-top">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <div class="d-flex align-items-center">
                                                    @if($order->status == '0' && $order->invoice && !$order->invoice->redeemed_at)
                                                        <div class="alert alert-warning alert-sm mb-0 py-2 px-3 me-3">
                                                            <i class="fas fa-exclamation-circle me-1"></i>
                                                            <small>Ready for redemption</small>
                                                        </div>
                                                    @endif
                                                    @if($order->status == '1')
                                                        <div class="alert alert-success alert-sm mb-0 py-2 px-3">
                                                            <i class="fas fa-check-circle me-1"></i>
                                                            <small>Successfully redeemed</small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <div class="btn-group">
                                                    <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-success btn-sm rounded-pill">
                                                        <i class="fas fa-eye me-1"></i>View Order
                                                    </a>
                                                    @if($order->status == '0' && $order->invoice && !$order->invoice->redeemed_at)
                                                        <button class="btn btn-outline-success btn-sm rounded-pill ms-2 copy-invoice" 
                                                                data-invoice="{{ $order->invoice->invoice_code }}">
                                                            <i class="fas fa-copy me-1"></i>Copy Code
                                                        </button>
                                                    @endif

                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <!-- Pagination -->
                    @if($orders->hasPages())
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-3">
                                <div class="card-body py-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">
                                                Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                                            </small>
                                        </div>
                                        <div>
                                            {{ $orders->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
@push('modal')

<!-- Copy Success Modal -->
<div class="modal fade" id="copySuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="text-success mb-3">
                    <i class="fas fa-check-circle fa-4x"></i>
                </div>
                <h4 class="text-dark mb-3">Invoice Code Copied!</h4>
                <p class="text-muted mb-4" id="copiedInvoiceText">The invoice code has been copied to your clipboard.</p>
                <button type="button" class="btn btn-success rounded-pill px-4" data-bs-dismiss="modal">Got It</button>
            </div>
        </div>
    </div>
</div>
@endpush
@push('style')
<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.order-card {
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1) !important;
    border-color: #667eea;
}

.order-status-icon .bg-warning { 
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important; 
}
.order-status-icon .bg-success { 
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important; 
}
.order-status-icon .bg-info { 
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important; 
}
.order-status-icon .bg-danger { 
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important; 
}

.status-badge {
    font-size: 0.75rem !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.quick-info-card {
    border-left: 4px solid #667eea;
}

.product-image-preview img {
    transition: transform 0.3s ease;
}

.product-image-preview:hover img {
    transform: scale(1.1);
}

.alert-sm {
    font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
}

.empty-orders-icon {
    opacity: 0.5;
}

/* Custom pagination styles */
.pagination .page-link {
    border: none;
    border-radius: 8px;
    margin: 0 2px;
    color: #667eea;
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.pagination .page-link:hover {
    background-color: #f8f9fa;
    color: #764ba2;
}

/* Filter animations */
.order-card {
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .order-amount {
        text-align: left !important;
        margin-top: 1rem;
    }
    
    .order-actions {
        text-align: left !important;
        margin-top: 1rem;
    }
    
    .quick-info-card {
        margin-top: 1rem;
    }
}
</style>
@endpush

@push('script')
<script>
$(document).ready(function() {
    // Copy invoice code functionality
    $('.copy-invoice').on('click', function() {
        const invoiceCode = $(this).data('invoice');
        
        // Copy to clipboard
        navigator.clipboard.writeText(invoiceCode).then(function() {
            $('#copiedInvoiceText').html(
                `Invoice code <strong>${invoiceCode}</strong> has been copied to your clipboard. Present it to the stockist to redeem your products.`
            );
            $('#copySuccessModal').modal('show');
        }).catch(function(err) {
            alert('Failed to copy invoice code: ' + err);
        });
    });

    // Filter functionality
    $('#statusFilter, #sortBy').on('change', function() {
       
        filterAndSortOrders();
    });

    $('#searchOrders').on('input', function() {
        filterAndSortOrders();
    });

    function filterAndSortOrders() {
        const statusFilter = $('#statusFilter').val();
        //alert(statusFilter);
        const sortBy = $('#sortBy').val();
        const searchTerm = $('#searchOrders').val().toLowerCase();
        
        $('.order-card').each(function() {
            const $card = $(this);
            const status = $card.data('status');
            const invoice = $card.data('invoice').toLowerCase();
            const amount = parseFloat($card.data('amount'));
            const date = parseInt($card.data('date'));
            
            // Status filter
            let statusMatch = statusFilter == 'all' || status == statusFilter;
            
            // Search filter
            let searchMatch = invoice.includes(searchTerm) || searchTerm == '';
            
            // Show/hide based on filters
            if (statusMatch && searchMatch) {
                $card.show();
            } else {
                $card.hide();
            }
        });
        
        // Sort orders
        sortOrders(sortBy);
    }

    function sortOrders(sortBy) {
        const $container = $('.order-card').parent();
        const $orders = $('.order-card').get();
        
        $orders.sort(function(a, b) {
            const $a = $(a);
            const $b = $(b);
            
            switch(sortBy) {
                case 'newest':
                    return parseInt($b.data('date')) - parseInt($a.data('date'));
                case 'oldest':
                    return parseInt($a.data('date')) - parseInt($b.data('date'));
                case 'amount_high':
                    return parseFloat($b.data('amount')) - parseFloat($a.data('amount'));
                case 'amount_low':
                    return parseFloat($a.data('amount')) - parseFloat($b.data('amount'));
                default:
                    return 0;
            }
        });
        
        $.each($orders, function(i, order) {
            $container.append(order);
        });
    }

    // Add hover effects
    $('.order-card').hover(
        function() {
            $(this).css('transform', 'translateY(-3px)');
            $(this).css('box-shadow', '0 12px 35px rgba(0, 0, 0, 0.1)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
            $(this).css('box-shadow', '0 0.125rem 0.25rem rgba(0, 0, 0, 0.075)');
        }
    );

    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>
@endpush