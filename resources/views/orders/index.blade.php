@extends('layouts.app')

@section('title', 'Orders - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Orders</h1>
            <p class="text-muted mb-0">Manage all orders</p>
        </div>
        <a href="{{ route('dashboard.orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>New Order
        </a>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showStatusFilter' => true,
        'showDateRange' => true,
        'statusOptions' => [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled'
        ]
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="ordersTable">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                Loading...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div id="paginationContainer"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentPage = 1;

waitForDependencies(function() {
    loadOrders(1);
});

function loadOrders(page = 1, filters = {}) {
    currentPage = page;
    
    let queryParams = `page=${page}&per_page=15`;
    const shopFilter = getShopFilter();
    if (shopFilter) {
        queryParams += shopFilter;
    }
    
    if (filters && Object.keys(filters).length > 0) {
        Object.keys(filters).forEach(key => {
            if (filters[key]) {
                queryParams += `&${key}=${encodeURIComponent(filters[key])}`;
            }
        });
    }
    
    apiCall({
        url: `/api/orders?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderOrders(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadOrders(p, filters);
                    });
                }
            }
        },
        onError: function() {
            if (typeof $ !== 'undefined') {
                $('#ordersTable tbody').html('<tr><td colspan="7" class="text-center text-danger py-4">Error loading orders</td></tr>');
            } else {
                const tbody = document.querySelector('#ordersTable tbody');
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger py-4">Error loading orders</td></tr>';
                }
            }
        }
    });
}

function applyFilters(event) {
    if (event) event.preventDefault();
    const formData = new FormData(document.getElementById('filterForm'));
    currentFilters = {};
    for (let [key, value] of formData.entries()) {
        if (value && value.trim() !== '') {
            currentFilters[key] = value.trim();
        }
    }
    loadOrders(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadOrders(1, {});
    updateFilterBadge();
}

function renderOrders(orders) {
    const tbody = document.querySelector('#ordersTable tbody');
    if (!tbody) return;
    
    if (orders.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No orders found</td></tr>';
        return;
    }
    
    let html = '';
    orders.forEach(function(order) {
        const statusClass = order.status === 'completed' ? 'success' : order.status === 'pending' ? 'warning' : 'secondary';
        html += `
            <tr>
                <td><strong>${order.order_number || order.id}</strong></td>
                <td>${order.customer?.name || order.customer_name || 'Walk-in'}</td>
                <td><span class="badge bg-info">${order.type || 'N/A'}</span></td>
                <td><strong>${formatCurrency(order.total_amount || 0)}</strong></td>
                <td><span class="badge bg-${statusClass}">${(order.status || 'pending').charAt(0).toUpperCase() + (order.status || 'pending').slice(1)}</span></td>
                <td>${new Date(order.created_at).toLocaleString()}</td>
                <td>
                    <a href="/dashboard/orders/${order.id}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>
        `;
    });
    tbody.innerHTML = html;
}
</script>
@include('partials.pagination')
@endpush
@endsection

