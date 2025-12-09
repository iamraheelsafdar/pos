@extends('layouts.app')

@section('title', 'Order Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Order Details</h1>
            <p class="text-muted mb-0">Order #{{ $id }}</p>
        </div>
        <div>
            <button class="btn btn-outline-primary me-2" onclick="printReceipt()" id="printBtn" style="display: none;">
                <i class="bi bi-printer me-2"></i>Print Receipt
            </button>
            <a href="{{ route('dashboard.orders.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>

    <!-- Print Receipt Section (Hidden by default) -->
    <div id="printReceipt" style="display: none;">
        <div class="receipt-container" style="max-width: 300px; margin: 0 auto; padding: 20px; font-family: monospace;">
            <div class="text-center mb-3">
                <h4 id="receiptShopName">Shop Name</h4>
                <p class="mb-1" id="receiptShopAddress">Shop Address</p>
                <p class="mb-1" id="receiptShopPhone">Phone</p>
            </div>
            <hr>
            <div class="mb-2">
                <p class="mb-1"><strong>Order #:</strong> <span id="receiptOrderNumber"></span></p>
                <p class="mb-1"><strong>Date:</strong> <span id="receiptDate"></span></p>
                <p class="mb-1"><strong>Customer:</strong> <span id="receiptCustomer"></span></p>
                <p class="mb-1"><strong>Type:</strong> <span id="receiptType"></span></p>
            </div>
            <hr>
            <div id="receiptItems"></div>
            <hr>
            <div class="text-end">
                <p class="mb-1">Subtotal: $<span id="receiptSubtotal">0.00</span></p>
                <p class="mb-1">Tax: $<span id="receiptTax">0.00</span></p>
                <p class="mb-1"><strong>Total: $<span id="receiptTotal">0.00</span></strong></p>
                <p class="mb-1">Payment: <span id="receiptPaymentMethod"></span></p>
            </div>
            <hr>
            <div class="text-center mt-3">
                <p class="mb-0">Thank you for your business!</p>
            </div>
        </div>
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

let currentOrder = null;

function renderOrderDetails(order) {
    currentOrder = order; // Store order for printing
    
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
    
    // Show print button
    $('#printBtn').show();
    
    // Prepare receipt data
    prepareReceiptData(order);
    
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

function prepareReceiptData(order) {
    // Get shop information
    const shop = order.shop || {};
    $('#receiptShopName').text(shop.name || 'POS System');
    $('#receiptShopAddress').text(shop.address || '');
    $('#receiptShopPhone').text(shop.phone || '');
    
    // Order information
    $('#receiptOrderNumber').text(order.order_number || order.id);
    $('#receiptDate').text(new Date(order.created_at).toLocaleString());
    $('#receiptCustomer').text(order.customer?.name || order.customer_name || 'Walk-in Customer');
    $('#receiptType').text((order.type || 'N/A').replace('_', ' ').toUpperCase());
    
    // Items
    let itemsHtml = '';
    if (order.order_items && order.order_items.length > 0) {
        order.order_items.forEach(function(item) {
            itemsHtml += `
                <div class="d-flex justify-content-between mb-2">
                    <div>
                        <div>${item.item?.name || 'N/A'}</div>
                        <small>${item.quantity} x $${parseFloat(item.price || 0).toFixed(2)}</small>
                    </div>
                    <div>$${parseFloat(item.total || 0).toFixed(2)}</div>
                </div>
            `;
        });
    }
    $('#receiptItems').html(itemsHtml);
    
    // Totals
    $('#receiptSubtotal').text(parseFloat(order.subtotal || 0).toFixed(2));
    $('#receiptTax').text(parseFloat(order.tax || 0).toFixed(2));
    $('#receiptTotal').text(parseFloat(order.total_amount || 0).toFixed(2));
    $('#receiptPaymentMethod').text((order.payment_method || 'N/A').toUpperCase());
}

function printReceipt() {
    if (!currentOrder) {
        Toast.error('Order data not available');
        return;
    }
    
    // Create a new window for printing
    const printWindow = window.open('', '_blank');
    const printContent = document.getElementById('printReceipt').innerHTML;
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Receipt - Order #${currentOrder.order_number || currentOrder.id}</title>
            <style>
                body {
                    font-family: 'Courier New', monospace;
                    margin: 0;
                    padding: 20px;
                }
                .receipt-container {
                    max-width: 300px;
                    margin: 0 auto;
                }
                @media print {
                    body { margin: 0; padding: 10px; }
                    .receipt-container { max-width: 100%; }
                }
            </style>
        </head>
        <body>
            ${printContent}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    
    // Wait for content to load, then print
    setTimeout(function() {
        printWindow.print();
        printWindow.close();
    }, 250);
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

