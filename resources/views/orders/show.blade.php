@extends('layouts.app')

@section('title', 'Order Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Order Details</h1>
            <p class="text-muted mb-0">Order #{{ $id }}</p>
        </div>
        <a href="{{ route('dashboard.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div id="orderDetails" class="text-center text-muted py-4">
                        <div class="spinner-border" role="status"></div>
                        <p class="mt-2">Loading order details...</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Update Status</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="orderStatus" class="form-label">Order Status</label>
                        <select class="form-select" id="orderStatus">
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100" id="updateStatusBtn" onclick="updateOrderStatus()">
                        <i class="bi bi-check-circle me-2"></i>Update Status
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadOrderDetails('{{ $id }}');
});

function loadOrderDetails(orderId) {
    apiCall({
        url: `/api/orders/${orderId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderOrderDetails(response.data);
            }
        },
        onError: function() {
            $('#orderDetails').html('<p class="text-danger">Error loading order details</p>');
        }
    });
}

let currentOrderId = '{{ $id }}';

function renderOrderDetails(order) {
    const statusClass = order.status === 'completed' ? 'success' : 
                       order.status === 'paid' ? 'info' : 
                       order.status === 'cancelled' ? 'danger' : 
                       'warning';
    let itemsHtml = '';
    if (order.order_items && order.order_items.length > 0) {
        itemsHtml = '<table class="table"><thead><tr><th>Item</th><th>Quantity</th><th>Price</th><th>Total</th></tr></thead><tbody>';
        order.order_items.forEach(function(item) {
            itemsHtml += `
                <tr>
                    <td>${item.item?.name || 'N/A'}</td>
                    <td>${item.quantity}</td>
                    <td>$${parseFloat(item.price || 0).toFixed(2)}</td>
                    <td>$${parseFloat(item.total || 0).toFixed(2)}</td>
                </tr>
            `;
        });
        itemsHtml += '</tbody></table>';
    }
    
    // Set status in dropdown
    $('#orderStatus').val(order.status || 'pending');
    
    const html = `
        <div class="text-start">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Order Information</h5>
                    <p><strong>Order #:</strong> ${order.order_number || order.id}</p>
                    <p><strong>Customer:</strong> ${order.customer?.name || order.customer_name || 'Walk-in'}</p>
                    <p><strong>Type:</strong> ${order.type || 'N/A'}</p>
                    <p><strong>Status:</strong> <span class="badge bg-${statusClass}" id="currentStatusBadge">${(order.status || 'pending').charAt(0).toUpperCase() + (order.status || 'pending').slice(1)}</span></p>
                </div>
                <div class="col-md-6">
                    <h5>Payment</h5>
                    <p><strong>Subtotal:</strong> $${parseFloat(order.subtotal || 0).toFixed(2)}</p>
                    <p><strong>Tax:</strong> $${parseFloat(order.tax || 0).toFixed(2)}</p>
                    <p><strong>Total:</strong> <strong class="fs-5">$${parseFloat(order.total_amount || 0).toFixed(2)}</strong></p>
                    <p><strong>Payment Method:</strong> ${order.payment_method || 'N/A'}</p>
                </div>
            </div>
            <h5>Order Items</h5>
            ${itemsHtml || '<p class="text-muted">No items</p>'}
        </div>
    `;
    $('#orderDetails').html(html);
}

function updateOrderStatus() {
    const newStatus = $('#orderStatus').val();
    
    if (!newStatus) {
        Toast.error('Please select a status');
        return;
    }
    
    apiCall({
        url: `/api/orders/${currentOrderId}/status`,
        method: 'PATCH',
        data: { status: newStatus },
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                // Reload order details
                loadOrderDetails(currentOrderId);
            }
        }
    });
}
</script>
@endpush
@endsection

