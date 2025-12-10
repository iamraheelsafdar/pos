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
        <div class="receipt-container" style="width: 80mm; margin: 0 auto; padding: 10px; font-family: 'Consolas', 'Courier New', monospace; font-size: 10px;">
            <div class="text-center mb-2">
                <h4 style="margin-bottom: 5px; text-transform: uppercase; font-size: 14px;" id="receiptShopName">THE GARDEN RESTAURANT</h4>
                <p style="margin-bottom: 3px; font-size: 9px;" id="receiptShopAddress">Urban Estate, Phase II, Jalandhar-144001</p>
                <p style="margin-bottom: 3px; font-size: 9px;" id="receiptShopPhone"></p>
            </div>
            <div style="border-top: 1px dashed #000; margin: 8px 0;"></div>
            <div class="text-center" style="font-weight: bold; margin-bottom: 8px; font-size: 12px;">RECEIPT</div>
            
            <!-- Order Info - Horizontal Layout -->
            <div style="font-size: 9px; margin-bottom: 8px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>Name:</span>
                    <span id="receiptCustomer" style="font-weight: bold; text-align: right; max-width: 60%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Walk-in</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>Table:</span>
                    <span id="receiptTable" style="text-align: right;">-</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>Invoice No:</span>
                    <span id="receiptOrderNumber" style="font-weight: bold; font-size: 11px; white-space: nowrap; text-align: right;">-</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>Date:</span>
                    <span id="receiptDate" style="text-align: right;">-</span>
                </div>
            </div>
            
            <!-- Items Table Header -->
            <div style="border-top: 1px solid #000; border-bottom: 1px solid #000; padding: 5px 0; margin: 8px 0; font-weight: bold; font-size: 9px;">
                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3px;">
                    <div>Item</div>
                    <div style="text-align: right;">Price</div>
                    <div style="text-align: center;">Qty</div>
                    <div style="text-align: right;">Total</div>
                </div>
            </div>
            
            <!-- Items List -->
            <div id="receiptItems" style="margin-bottom: 8px; font-size: 9px;"></div>
            
            <!-- Summary Section -->
            <div style="border-top: 1px dashed #000; padding-top: 6px; font-size: 9px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>Sub-Total:</span>
                    <span><span id="receiptCurrency"></span><span id="receiptSubtotal">0.00</span></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px; display: none;" id="receiptDiscountRow">
                    <span>Discount:</span>
                    <span style="color: #28a745;"><span id="receiptCurrencyDiscount"></span><span id="receiptDiscount">0.00</span></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>GST (<span id="receiptTaxRate">0</span>%):</span>
                    <span><span id="receiptCurrency2"></span><span id="receiptGST">0.00</span></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                    <span>Mode:</span>
                    <span id="receiptPaymentMethod">Cash</span>
                </div>
                <div style="border-top: 1px dashed #000; padding-top: 4px; margin-top: 4px; font-weight: bold; display: flex; justify-content: space-between; font-size: 10px;">
                    <span>Total:</span>
                    <span><span id="receiptCurrency3"></span><span id="receiptTotal">0.00</span></span>
                </div>
            </div>
            
            <!-- Footer -->
            <div style="border-top: 1px dashed #000; margin-top: 10px; padding-top: 8px; text-align: center;">
                <div style="font-weight: bold; margin-bottom: 3px; font-size: 9px;" id="receiptFooterMessage">**SAVE PAPER SAVE NATURE !!**</div>
                <div style="font-size: 8px;">Time: <span id="receiptTime">-</span></div>
            </div>
            <div style="border-top: 1px dashed #000; margin-top: 8px;"></div>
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
                    <td>${formatCurrency(item.price || 0)}</td>
                    <td>${formatCurrency(item.total || 0)}</td>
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
                    <p><strong>Phone:</strong> ${order.customer?.phone || order.customer_phone || 'N/A'}</p>
                    <p><strong>Type:</strong> ${order.type || 'N/A'}</p>
                    <p><strong>Status:</strong> <span class="badge bg-${statusClass}" id="currentStatusBadge">${(order.status || 'pending').charAt(0).toUpperCase() + (order.status || 'pending').slice(1)}</span></p>
                </div>
                <div class="col-md-6">
                    <h5>Payment</h5>
                    <p><strong>Subtotal:</strong> ${formatCurrency(order.subtotal || 0)}</p>
                    <p><strong>Tax:</strong> ${formatCurrency(order.tax || 0)}</p>
                    <p><strong>Total:</strong> <strong class="fs-5">${formatCurrency(order.total_amount || 0)}</strong></p>
                    <p><strong>Payment Method:</strong> ${order.payment_method || 'N/A'}</p>
                </div>
            </div>
            <h5>Order Items</h5>
            ${itemsHtml || '<p class="text-muted">No items</p>'}
            ${order.notes ? `<div class="mt-3"><h5>Notes</h5><p class="text-muted">${order.notes}</p></div>` : ''}
        </div>
    `;
    $('#orderDetails').html(html);
}

// Store shop settings globally for receipt
let shopSettings = null;

function prepareReceiptData(order) {
    // Get shop information from order's shop relationship
    const shopId = order.shop_id || getShopId();
    let currency = globalCurrency || '₹';
    let shopName = order.shop?.name || 'POS SYSTEM';
    let shopAddress = order.shop?.address || '';
    let shopPhone = order.shop?.phone || '';
    let footerMessage = '**SAVE PAPER SAVE NATURE !!**';
    
    // Fetch shop settings only for currency and footer message
    if (shopId) {
        apiCall({
            url: `/api/shop-settings?shop_id=${shopId}`,
            method: 'GET',
            onSuccess: function(response) {
                if (response.success && response.data) {
                    shopSettings = response.data;
                    const settings = response.data;
                    currency = settings.currency || globalCurrency || '₹';
                    // Get footer message from settings
                    if (settings.receipt_footer_message) {
                        footerMessage = settings.receipt_footer_message;
                    }
                    
                    // Update global currency
                    if (settings.currency) {
                        globalCurrency = settings.currency;
                    }
                    
                    updateReceiptDisplay();
                } else {
                    // Use global currency if no settings
                    currency = globalCurrency || '₹';
                    updateReceiptDisplay();
                }
            },
            onError: function() {
                // Use global currency on error
                currency = globalCurrency || '₹';
                updateReceiptDisplay();
            }
        });
    } else {
        // Use global currency if no shop
        currency = globalCurrency || '₹';
        updateReceiptDisplay();
    }
    
    function updateReceiptDisplay() {
        // Get shop information
        $('#receiptShopName').text(shopName.toUpperCase());
        $('#receiptShopAddress').text(shopAddress || '');
        $('#receiptShopPhone').text(shopPhone || '');
        
        // Set currency
        $('#receiptCurrency, #receiptCurrency2, #receiptCurrency3').text(currency);
        
        // Order information
        const orderNumber = order.order_number || order.id;
        $('#receiptOrderNumber').text(orderNumber);
        const orderDate = new Date(order.created_at);
        const dateStr = orderDate.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        $('#receiptDate').text(dateStr);
        const customerName = order.customer?.name || order.customer_name || 'Walk-in';
        $('#receiptCustomer').text(customerName);
        // Fix table display - check if table exists and get name properly
        let tableName = '-';
        if (order.table) {
            tableName = order.table.name || (order.table_id ? 'Table #' + order.table_id : '-');
        } else if (order.table_id) {
            tableName = 'Table #' + order.table_id;
        }
        $('#receiptTable').text(tableName);
        
        // Format time
        const timeStr = orderDate.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', hour12: false });
        $('#receiptTime').text(timeStr);
        
        // Items - formatted as table rows
        let itemsHtml = '';
        if (order.order_items && order.order_items.length > 0) {
            order.order_items.forEach(function(item) {
                const itemName = (item.item?.name || 'N/A').toUpperCase();
                const qty = item.quantity || 1;
                
                itemsHtml += `
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3px; padding: 2px 0; font-size: 9px; border-bottom: 1px dotted #ccc;">
                        <div style="word-break: break-word; overflow: hidden; text-overflow: ellipsis;">${itemName}</div>
                        <div style="text-align: right;">${formatCurrency(item.price || 0)}</div>
                        <div style="text-align: center;">${qty}</div>
                        <div style="text-align: right;">${formatCurrency(item.total || 0)}</div>
                    </div>
                `;
            });
        }
        $('#receiptItems').html(itemsHtml);
        
        // Calculate totals - use actual tax from order
        const subtotal = parseFloat(order.subtotal || 0);
        const discount = parseFloat(order.discount_amount || order.discount || 0);
        const tax = parseFloat(order.tax || 0);
        const total = parseFloat(order.total_amount || 0);
        
        // Get actual tax rate from shop settings based on payment method
        let taxRate = '0';
        if (shopSettings && shopSettings.tax_enabled && subtotal > 0) {
            const paymentMethod = order.payment_method || 'cash';
            switch(paymentMethod) {
                case 'card':
                    taxRate = parseFloat(shopSettings.tax_rate_card || 0).toFixed(1);
                    break;
                case 'cash':
                    taxRate = parseFloat(shopSettings.tax_rate_cash || 0).toFixed(1);
                    break;
                case 'wallet':
                    taxRate = parseFloat(shopSettings.tax_rate_wallet || 0).toFixed(1);
                    break;
            }
        }
        
        // Update currency symbols
        $('#receiptCurrency, #receiptCurrency2, #receiptCurrency3, #receiptCurrencyDiscount').text(currency);
        
        $('#receiptSubtotal').text(subtotal.toFixed(2));
        
        // Show discount if exists
        if (discount > 0) {
            $('#receiptDiscountRow').show();
            $('#receiptDiscount').text(discount.toFixed(2));
        } else {
            $('#receiptDiscountRow').hide();
        }
        
        $('#receiptTaxRate').text(taxRate);
        $('#receiptGST').text(tax.toFixed(2));
        $('#receiptTotal').text(total.toFixed(2));
        $('#receiptPaymentMethod').text((order.payment_method || 'Cash').toUpperCase());
        
        // Update footer message
        if (footerMessage) {
            $('#receiptFooterMessage').text(footerMessage);
        }
    }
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
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: 'Courier New', monospace;
                    margin: 0;
                    padding: 20px;
                    background: white;
                }
                .receipt-container {
                    max-width: 300px;
                    margin: 0 auto;
                    background: white;
                }
                @media print {
                    @page {
                        size: 80mm auto;
                        margin: 5mm;
                    }
                    body {
                        margin: 0;
                        padding: 0;
                    }
                    .receipt-container {
                        max-width: 100%;
                        padding: 10px;
                    }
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
        // Don't close immediately, let user see the print dialog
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

