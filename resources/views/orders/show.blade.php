@extends('layouts.app')

@section('title', 'Order Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Order Details</h1>
            <p class="text-muted mb-0">Order #{{ $id }}</p>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div id="orderDetails" class="text-center text-muted py-4">
                <div class="spinner-border" role="status"></div>
                <p class="mt-2">Loading order details...</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    loadOrderDetails('{{ $id }}');
});

function loadOrderDetails(orderId) {
    $.ajax({
        url: `/api/orders/${orderId}`,
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderOrderDetails(response.data);
            }
        },
        error: function() {
            $('#orderDetails').html('<p class="text-danger">Error loading order details</p>');
        }
    });
}

function renderOrderDetails(order) {
    const statusClass = order.status === 'completed' ? 'success' : order.status === 'pending' ? 'warning' : 'secondary';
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
    
    const html = `
        <div class="text-start">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Order Information</h5>
                    <p><strong>Order #:</strong> ${order.order_number || order.id}</p>
                    <p><strong>Customer:</strong> ${order.customer?.name || order.customer_name || 'Walk-in'}</p>
                    <p><strong>Type:</strong> ${order.type || 'N/A'}</p>
                    <p><strong>Status:</strong> <span class="badge bg-${statusClass}">${(order.status || 'pending').charAt(0).toUpperCase() + (order.status || 'pending').slice(1)}</span></p>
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
</script>
@endpush
@endsection

