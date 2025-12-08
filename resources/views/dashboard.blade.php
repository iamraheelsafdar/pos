@extends('layouts.app')

@section('title', 'Dashboard - POS System')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Dashboard</h1>
            <p class="text-muted mb-0">Welcome back, <strong>{{ auth()->user()->name }}</strong>!</p>
        </div>
        <div>
            <a href="{{ route('dashboard.orders.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>New Order
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Today's Orders</h6>
                            <h2 class="mb-0 fw-bold" id="today-orders">0</h2>
                            <small class="text-muted">
                                <span id="today-orders-change" class="text-success">+0%</span> from yesterday
                            </small>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-cart-check text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Today's Revenue</h6>
                            <h2 class="mb-0 fw-bold" id="today-revenue">$0.00</h2>
                            <small class="text-muted">
                                <span id="today-revenue-change" class="text-success">+0%</span> from yesterday
                            </small>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-currency-dollar text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">This Month</h6>
                            <h2 class="mb-0 fw-bold" id="month-revenue">$0.00</h2>
                            <small class="text-muted">
                                <span id="month-orders" class="text-muted">0 orders</span>
                            </small>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-calendar-month text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Low Stock Items</h6>
                            <h2 class="mb-0 fw-bold" id="low-stock">0</h2>
                            <small class="text-muted">Items need restocking</small>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Tables Row -->
    <div class="row g-3 mb-4">
        <!-- Recent Orders -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-clock-history me-2"></i>Recent Orders
                        </h5>
                        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="recent-orders-tbody">
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                        Loading...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Items -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-star me-2"></i>Top Selling Items
                    </h5>
                </div>
                <div class="card-body">
                    <div id="top-items-list">
                        <div class="text-center text-muted py-4">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            Loading...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats Row -->
    <div class="row g-3">
        <!-- Customers -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Total Customers</h6>
                            <h3 class="mb-0 fw-bold" id="total-customers">0</h3>
                        </div>
                        <div class="bg-purple bg-opacity-10 p-3 rounded">
                            <i class="bi bi-people text-purple fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Year -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">This Year</h6>
                            <h3 class="mb-0 fw-bold" id="year-revenue">$0.00</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-graph-up text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Shifts -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Active Shifts</h6>
                            <h3 class="mb-0 fw-bold" id="active-shifts">0</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-clock text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .bg-purple {
        background-color: #9333ea !important;
    }
    .text-purple {
        color: #9333ea !important;
    }
</style>
@endpush

@push('scripts')
<script>
waitForDependencies(function() {
    // Load dashboard data from server-side data
    @php
        $defaultStats = [
            'today' => ['orders' => 0, 'revenue' => 0, 'customers' => 0],
            'this_month' => ['orders' => 0, 'revenue' => 0, 'customers' => 0],
            'this_year' => ['orders' => 0, 'revenue' => 0, 'customers' => 0],
            'recent_orders' => [],
            'top_items' => [],
            'active_shifts' => 0,
            'low_stock' => 0
        ];
        $statsData = $stats ?? $defaultStats;
    @endphp
    const stats = @json($statsData);
    
    function loadDashboardData() {
        // Update stats
        $('#today-orders').text(stats.today?.orders || 0);
        $('#today-revenue').text(formatCurrency(stats.today?.revenue || 0));
        $('#month-revenue').text(formatCurrency(stats.this_month?.revenue || 0));
        $('#month-orders').text((stats.this_month?.orders || 0) + ' orders');
        $('#year-revenue').text(formatCurrency(stats.this_year?.revenue || 0));
        $('#total-customers').text(stats.this_month?.customers || 0);
        $('#low-stock').text(stats.low_stock || 0);
        $('#active-shifts').text(stats.active_shifts || 0);
        
        // Update recent orders
        updateRecentOrders(stats.recent_orders || []);
        
        // Update top items
        updateTopItems(stats.top_items || []);
    }
    
    // Load data on page load
    loadDashboardData();
    
    function updateRecentOrders(orders) {
        if (orders.length === 0) {
            $('#recent-orders-tbody').html(
                '<tr><td colspan="6" class="text-center text-muted py-4">No orders yet</td></tr>'
            );
            return;
        }
        
            let html = '';
            orders.forEach(function(order) {
                const statusClass = order.status === 'completed' ? 'success' : 
                              order.status === 'pending' ? 'warning' : 'secondary';
                const statusText = order.status ? (order.status.charAt(0).toUpperCase() + order.status.slice(1)) : 'Pending';
                const customerName = (order.customer && order.customer.name) || order.customer_name || 'Walk-in';
                
                html += `
                <tr>
                    <td><strong>${order.order_number || 'N/A'}</strong></td>
                    <td>${customerName}</td>
                    <td><strong>${formatCurrency(order.total_amount || 0)}</strong></td>
                    <td><span class="badge bg-${statusClass}">${statusText}</span></td>
                    <td>${formatDate(order.created_at)}</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            `;
            });
        
        $('#recent-orders-tbody').html(html);
    }
    
    function updateTopItems(items) {
        if (items.length === 0) {
            $('#top-items-list').html('<p class="text-muted text-center py-4">No items yet</p>');
            return;
        }
        
        let html = '<div class="list-group list-group-flush">';
        items.forEach(function(item, index) {
            html += `
                <div class="list-group-item border-0 px-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-primary me-2">${index + 1}</span>
                            <div>
                                <h6 class="mb-0">${item.name}</h6>
                                <small class="text-muted">${item.total_sold || 0} sold</small>
                            </div>
                        </div>
                        <strong>${formatCurrency(item.price || 0)}</strong>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        
        $('#top-items-list').html(html);
    }
    
    function formatCurrency(amount) {
        return '$' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }
    
    function formatDate(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    }
    
    // Refresh data every 30 seconds
    setInterval(loadDashboardData, 30000);
});
</script>
@endpush
@endsection
