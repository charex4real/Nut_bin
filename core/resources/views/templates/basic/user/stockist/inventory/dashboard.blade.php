@extends($activeTemplate . 'layouts.master_stockist')
@section('title', 'Inventory Management')
@section('content')
@include($activeTemplate.'layouts.breadcrumb')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h4 style="font-weight:700;color:#0f172a;margin-bottom:2px">Inventory Management</h4>
        <p style="font-size:13px;color:#64748b;margin:0">Manage your product inventory and place orders</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('user.stockist.inventory.checkout') }}" class="sk-btn-outline position-relative">
            <i class="fas fa-shopping-cart me-2"></i>Cart
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">
                {{ count($cart) }}
            </span>
        </a>
        <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-green">
            <i class="fas fa-shopping-cart me-2"></i>Order Products
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="row mb-3">
    <div class="col-sm-4">
        <div class="sk-stat">
            <div class="sk-stat-label">Total Products</div>
            <div class="sk-stat-value">{{ $stats['total_products'] }}</div>
            <div class="sk-stat-sub">In inventory</div>
            <i class="fas fa-boxes sk-stat-icon"></i>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="sk-stat" style="background:linear-gradient(135deg,#6b3256, #101113)">
            <div class="sk-stat-label">Low Stock</div>
            <div class="sk-stat-value">{{ $stats['low_stock_count'] }}</div>
            <div class="sk-stat-sub">Below minimum level</div>
            <i class="fas fa-exclamation-triangle sk-stat-icon"></i>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="sk-stat" style="background:linear-gradient(135deg, #3ecea3, #070808)">
            <div class="sk-stat-label">Out of Stock</div>
            <div class="sk-stat-value">{{ $stats['out_of_stock_count'] }}</div>
            <div class="sk-stat-sub">Needs restocking</div>
            <i class="fas fa-times-circle sk-stat-icon"></i>
        </div>
    </div>
</div>

<div class="row">
    {{-- Current Inventory --}}
    <div class="col-lg-8">
        <div class="nutry-card">
            <div class="aw-head">
                <div class="aw-head-icon"><i class="fas fa-boxes"></i></div>
                <div>
                    <div class="aw-head-title">Current Inventory</div>
                    <div class="aw-head-sub">Your current stock levels</div>
                </div>
            </div>
            <div class="nutry-card-body">
                @if($inventory->isEmpty())
                    <div class="text-center py-5" style="color:#94a3b8">
                        <i class="fas fa-box-open fa-3x mb-3 d-block" style="color:#cbd5e1"></i>
                        <h6 style="color:#64748b">No Inventory Yet</h6>
                        <p style="font-size:13px;margin-bottom:16px">You haven't added any products to your inventory yet.</p>
                        <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-green">
                            <i class="fas fa-shopping-cart me-2"></i>Order Products
                        </a>
                    </div>
                @else
                    {{-- Desktop table --}}
                    <div class="d-none d-md-block">
                        <div class="table-responsive">
                            <table class="aw-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Current Stock</th>
                                        <th>Min / Max</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inventory as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($item->product->thumbnail)
                                                    <img src="{{ getImage(getFilePath('products').'/'.$item->product->thumbnail, getFilePath('products')) }}"
                                                         alt="{{ $item->product->name }}"
                                                         style="width:38px;height:38px;object-fit:cover;border-radius:8px;border:1px solid #f1f5f9;">
                                                @else
                                                    <div style="width:38px;height:38px;background:#f1f5f9;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#94a3b8">
                                                        <i class="fas fa-box"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div style="font-weight:600;font-size:13px;color:#0f172a">{{ $item->product->name }}</div>
                                                    <small style="color:#94a3b8">SKU: {{ $item->product->id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-weight:700;color:{{ $item->is_low_stock ? '#d97706' : '#0f172a' }}">
                                                {{ $item->quantity }}
                                            </span>
                                        </td>
                                        <td>
                                            <small style="color:#94a3b8">
                                                Min: {{ $item->min_stock_level }}<br>
                                                Max: {{ $item->max_stock_level }}
                                            </small>
                                        </td>
                                        <td>
                                            @if($item->quantity < 1)
                                                <span class="sk-pill-cancelled">Out of Stock</span>
                                            @elseif($item->quantity < ($item->min_stock_level + 1))
                                                <span class="sk-pill-pending">Low Stock</span>
                                            @elseif($item->quantity >= $item->max_stock_level)
                                                <span class="sk-pill-approved">Over Stock</span>
                                            @else
                                                <span class="sk-pill-delivered">In Stock</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- Mobile cards --}}
                    <div class="d-md-none">
                        @foreach($inventory as $item)
                        <div style="background:#f8fafc;border-radius:12px;padding:14px;margin-bottom:10px;border:1px solid #f1f5f9">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                @if($item->product->thumbnail)
                                    <img src="{{ getImage(getFilePath('products').'/'.$item->product->thumbnail, getFilePath('products')) }}"
                                         alt="{{ $item->product->name }}"
                                         style="width:42px;height:42px;object-fit:cover;border-radius:8px">
                                @else
                                    <div style="width:42px;height:42px;background:#e2e8f0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#94a3b8"><i class="fas fa-box"></i></div>
                                @endif
                                <div style="flex:1;min-width:0">
                                    <div style="font-weight:700;font-size:13px;color:#0f172a">{{ $item->product->name }}</div>
                                    <div class="d-flex gap-2 mt-1">
                                        @if($item->quantity < 1)
                                            <span class="sk-pill-cancelled">Out of Stock</span>
                                        @elseif($item->quantity < ($item->min_stock_level + 1))
                                            <span class="sk-pill-pending">Low Stock</span>
                                        @else
                                            <span class="sk-pill-delivered">In Stock</span>
                                        @endif
                                    </div>
                                </div>
                                <div style="text-align:right">
                                    <div style="font-size:20px;font-weight:800;color:{{ $item->is_low_stock ? '#d97706' : '#0f172a' }}">{{ $item->quantity }}</div>
                                    <small style="color:#94a3b8">units</small>
                                </div>
                            </div>
                            <div style="display:flex;gap:12px;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;padding-top:8px">
                                <span>Min: {{ $item->min_stock_level }}</span>
                                <span>Max: {{ $item->max_stock_level }}</span>
                            </div>
                        </div>
                        @endforeach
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
                    <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-green text-start d-flex align-items-center gap-2">
                        <i class="fas fa-shopping-cart"></i> Order Products
                    </a>
                    <a href="{{ route('user.stockist.inventory.orders') }}" class="sk-btn-outline text-start d-flex align-items-center gap-2">
                        <i class="fas fa-history"></i> View Order History
                    </a>
                </div>
            </div>
        </div>

        {{-- Low Stock Alerts --}}
        @if($lowStockItems->isNotEmpty())
        <div class="nutry-card">
            <div class="aw-head aw-head-amber">
                <div class="aw-head-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                    <div class="aw-head-title">Low Stock Alerts</div>
                    <div class="aw-head-sub">Items needing reorder</div>
                </div>
            </div>
            <div class="nutry-card-body">
                @foreach($lowStockItems->take(3) as $item)
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#fffbeb;border-radius:10px;margin-bottom:8px;border-left:3px solid #f59e0b">
                    <i class="fas fa-exclamation-circle" style="color:#15803d"></i>
                    <div style="flex:1">
                        <div style="font-weight:600;font-size:13px;color:#0f172a">{{ $item->product->name }}</div>
                        <small style="color:#92400e">Stock: {{ $item->quantity }} (Min: {{ $item->min_stock_level }})</small>
                    </div>
                </div>
                @endforeach
                @if($lowStockItems->count() > 3)
                    <p style="font-size:12px;color:#94a3b8;text-align:center">+{{ $lowStockItems->count() - 3 }} more</p>
                @endif
                <div class="text-center mt-2">
                    <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-outline btn-sm" style="color:#d97706;border-color:rgba(217,119,6,.3)">
                        Reorder Now
                    </a>
                </div>
            </div>
        </div>
        @endif

        {{-- Out of Stock --}}
        @if($outOfStockItems->isNotEmpty())
        <div class="nutry-card">
            <div class="aw-head aw-head-red">
                <div class="aw-head-icon"><i class="fas fa-times-circle"></i></div>
                <div>
                    <div class="aw-head-title">Out of Stock</div>
                    <div class="aw-head-sub">Needs immediate restocking</div>
                </div>
            </div>
            <div class="nutry-card-body">
                @foreach($outOfStockItems->take(3) as $item)
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#fef2f2;border-radius:10px;margin-bottom:8px;border-left:3px solid #ef4444">
                    <i class="fas fa-times" style="color:#dc2626"></i>
                    <div style="flex:1">
                        <div style="font-weight:600;font-size:13px;color:#0f172a">{{ $item->product->name }}</div>
                        <small style="color:#991b1b">Completely out of stock</small>
                    </div>
                </div>
                @endforeach
                <div class="text-center mt-2">
                    <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-outline btn-sm" style="color:#dc2626;border-color:rgba(220,38,38,.3)">
                        Restock Now
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection

@push('modal')
<div class="modal fade" id="editInventoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Stock Levels</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editInventoryForm">
                    @csrf
                    <input type="hidden" name="inventory_id" id="editInventoryId">
                    <div class="mb-3">
                        <label class="sk-qty-label">Minimum Stock Level</label>
                        <input type="number" class="sk-input" name="min_stock_level" id="editMinLevel" min="0" required>
                        <small style="color:#94a3b8;font-size:12px">Alert when stock falls below this level</small>
                    </div>
                    <div class="mb-3">
                        <label class="sk-qty-label">Maximum Stock Level</label>
                        <input type="number" class="sk-input" name="max_stock_level" id="editMaxLevel" min="1" required>
                        <small style="color:#94a3b8;font-size:12px">Recommended maximum stock level</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="sk-btn-green" id="saveInventoryLevels">Save Changes</button>
            </div>
        </div>
    </div>
</div>
@endpush

@push('script')
<script>
$(document).ready(function() {
    $('#editInventoryModal').on('show.bs.modal', function(event) {
        const button = $(event.relatedTarget);
        $('#editInventoryId').val(button.data('inventory-id'));
        $('#editMinLevel').val(button.data('min-level'));
        $('#editMaxLevel').val(button.data('max-level'));
    });
    $('#saveInventoryLevels').on('click', function() {
        $.ajax({
            url: "{{ route('user.stockist.inventory.levels.update') }}",
            method: 'POST',
            data: $('#editInventoryForm').serialize(),
            success: function(response) {
                if (response.success) { $('#editInventoryModal').modal('hide'); location.reload(); }
            },
            error: function() { alert('Error updating inventory levels.'); }
        });
    });
});
</script>
@endpush
