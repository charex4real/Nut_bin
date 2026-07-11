
@extends($activeTemplate . 'layouts.master_stockist')
@section('title', 'Order History')
@section('content')
@include($activeTemplate.'layouts.breadcrumb')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h4 style="font-weight:700;color:#0f172a;margin-bottom:2px">Order History</h4>
        <p style="font-size:13px;color:#64748b;margin:0">Track and manage your product orders</p>
    </div>
    <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-green">
        <i class="fas fa-plus me-2"></i>New Order
    </a>
</div>

{{-- Stats --}}
<div class="row mb-3">
    <div class="col-6 col-md-3">
        <div class="sk-stat">
            <div class="sk-stat-label">Total Orders</div>
            <div class="sk-stat-value">{{ $orders->total() }}</div>
            <i class="fas fa-shopping-bag sk-stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sk-stat" style="background:linear-gradient(135deg,#78350f,#92400e)">
            <div class="sk-stat-label">Pending</div>
            <div class="sk-stat-value">{{ $orders->where('status','pending')->count() }}</div>
            <i class="fas fa-clock sk-stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sk-stat" style="background:linear-gradient(135deg,#1e3a5f,#1e40af)">
            <div class="sk-stat-label">Approved</div>
            <div class="sk-stat-value">{{ $orders->where('status','approved')->count() }}</div>
            <i class="fas fa-check-circle sk-stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sk-stat" style="background:linear-gradient(135deg,#134e26,#166534)">
            <div class="sk-stat-label">Delivered</div>
            <div class="sk-stat-value">{{ $orders->where('status','delivered')->count() }}</div>
            <i class="fas fa-truck sk-stat-icon"></i>
        </div>
    </div>
</div>

{{-- Orders --}}
<div class="nutry-card">
    <div class="aw-head">
        <div class="aw-head-icon"><i class="fas fa-history"></i></div>
        <div>
            <div class="aw-head-title">Recent Orders</div>
            <div class="aw-head-sub">All your stockist inventory orders</div>
        </div>
    </div>
    <div class="nutry-card-body">
        @if($orders->isEmpty())
            <div class="text-center py-5" style="color:#94a3b8">
                <i class="fas fa-shopping-bag fa-4x mb-3 d-block" style="color:#cbd5e1"></i>
                <h5 style="color:#64748b">No Orders Yet</h5>
                <p style="font-size:13px;margin-bottom:16px">You haven't placed any orders yet.</p>
                <a href="{{ route('user.stockist.inventory.catalog') }}" class="sk-btn-green">
                    <i class="fas fa-shopping-cart me-2"></i>Place Your First Order
                </a>
            </div>
        @else

            {{-- Desktop table --}}
            <div class="d-none d-md-block">
                <div class="table-responsive">
                    <table class="aw-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td><strong style="color:#0f172a">{{ $order->order_number }}</strong></td>
                                <td>
                                    <div style="font-size:13px;color:#0f172a">{{ $order->created_at->format('M j, Y') }}</div>
                                    <small style="color:#94a3b8">{{ $order->created_at->format('g:i A') }}</small>
                                </td>
                                <td>
                                    <div style="font-size:13px">{{ $order->items->count() }} item(s)</div>
                                    <small style="color:#94a3b8">{{ $order->items->sum('quantity') }} units</small>
                                </td>
                                <td><strong style="color:#16a34a">₦{{ number_format($order->grand_total, 2) }}</strong></td>
                                <td>
                                    @switch($order->status)
                                    @case('pending')    <span class="sk-pill-pending"><i class="fas fa-clock me-1"></i>Pending</span> @break
                                    @case('approved')   <span class="sk-pill-approved"><i class="fas fa-check me-1"></i>Approved</span> @break
                                    @case('processing') <span class="sk-pill-processing"><i class="fas fa-cog me-1"></i>Processing</span> @break
                                    @case('shipped')    <span class="sk-pill-shipped"><i class="fas fa-shipping-fast me-1"></i>Shipped</span> @break
                                    @case('delivered')  <span class="sk-pill-delivered"><i class="fas fa-check-circle me-1"></i>Delivered</span> @break
                                    @case('cancelled')  <span class="sk-pill-cancelled"><i class="fas fa-times me-1"></i>Cancelled</span> @break
                                    @default            <span class="sk-pill-shipped">{{ $order->status }}</span>
                                @endswitch
                                </td>
                                <td>
                                    <a href="{{ route('user.stockist.inventory.order.details', $order->id) }}"
                                       class="sk-btn-outline btn-sm" style="padding:5px 12px;font-size:12px">
                                        <i class="fas fa-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Mobile cards --}}
            <div class="d-md-none">
                @foreach($orders as $order)
                <div style="background:#f8fafc;border-radius:12px;padding:14px;margin-bottom:10px;border:1px solid #f1f5f9">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div style="font-weight:700;font-size:14px;color:#0f172a">{{ $order->order_number }}</div>
                            <small style="color:#94a3b8">{{ $order->created_at->format('M j, Y g:i A') }}</small>
                        </div>
                        @switch($order->status)
                            @case('pending')    <span class="sk-pill-pending"><i class="fas fa-clock me-1"></i>Pending</span> @break
                            @case('approved')   <span class="sk-pill-approved"><i class="fas fa-check me-1"></i>Approved</span> @break
                            @case('processing') <span class="sk-pill-processing"><i class="fas fa-cog me-1"></i>Processing</span> @break
                            @case('shipped')    <span class="sk-pill-shipped"><i class="fas fa-shipping-fast me-1"></i>Shipped</span> @break
                            @case('delivered')  <span class="sk-pill-delivered"><i class="fas fa-check-circle me-1"></i>Delivered</span> @break
                            @case('cancelled')  <span class="sk-pill-cancelled"><i class="fas fa-times me-1"></i>Cancelled</span> @break
                            @default            <span class="sk-pill-shipped">{{ $order->status }}</span>
                        @endswitch
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="font-size:13px;color:#475569">
                            {{ $order->items->count() }} item(s) &middot; {{ $order->items->sum('quantity') }} units
                        </div>
                        <strong style="color:#16a34a">₦{{ number_format($order->grand_total, 2) }}</strong>
                    </div>
                    <div class="text-end mt-2">
                        <a href="{{ route('user.stockist.inventory.order.details', $order->id) }}"
                           class="sk-btn-outline btn-sm" style="padding:5px 12px;font-size:12px">
                            <i class="fas fa-eye me-1"></i>View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($orders->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-3"
                 style="border-top:1px solid #f1f5f9">
                <small style="color:#94a3b8">
                    Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                </small>
                {{ $orders->links() }}
            </div>
            @endif
        @endif
    </div>
</div>
@endsection
