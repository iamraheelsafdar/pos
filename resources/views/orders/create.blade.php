@extends('layouts.app')

@section('title', 'New Order - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">New Order</h1>
            <p class="text-muted mb-0">Create a new order</p>
        </div>
        <a href="{{ route('dashboard.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Select Items</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <input type="text" class="form-control" id="searchItems" placeholder="Search items...">
                    </div>
                    <div id="itemsList" class="row g-3">
                        <div class="col-12 text-center text-muted py-4">Loading items...</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3 sticky-top" style="top: 80px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Details</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="orderType" class="form-label">Order Type *</label>
                        <select class="form-select" id="orderType" required>
                            <option value="dine_in">Dine In</option>
                            <option value="takeaway">Takeaway</option>
                            <option value="delivery">Delivery</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="customerSelect" class="form-label">Customer</label>
                        <select class="form-select mb-2" id="customerSelect">
                            <option value="">Walk-in Customer</option>
                            <option value="call_order">Call Order</option>
                        </select>
                        <div class="text-muted small mb-2">OR</div>
                        <input type="text" class="form-control mb-2" id="customerName" placeholder="Customer Name (optional)">
                        <input type="text" class="form-control" id="customerPhone" placeholder="Customer Phone (optional)">
                        <small class="text-muted">If name/phone provided, customer will be created automatically</small>
                    </div>
                    <div class="mb-3" id="tableSelectContainer" style="display: none;">
                        <label for="tableSelect" class="form-label">Table</label>
                        <select class="form-select" id="tableSelect">
                            <option value="">No Table</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="paymentMethod" class="form-label">Payment Method *</label>
                        <select class="form-select" id="paymentMethod" required>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="wallet">Wallet</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="orderNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="orderNotes" rows="2" placeholder="Optional notes..."></textarea>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div id="orderItems" class="mb-3">
                        <p class="text-muted text-center">No items added</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong id="subtotal">₹0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax:</span>
                        <strong id="tax">₹0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total:</span>
                        <strong class="fs-5" id="total">₹0.00</strong>
                    </div>
                    <button class="btn btn-primary w-100" id="checkoutBtn" disabled>
                        <i class="bi bi-check-circle me-2"></i>Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .order-item-card {
        transition: all 0.2s;
    }
    .order-item-card:hover {
        background-color: #f8f9fa;
    }
    .quantity-controls .btn {
        border-radius: 0;
    }
    .quantity-controls .btn:first-child {
        border-top-left-radius: 0.25rem;
        border-bottom-left-radius: 0.25rem;
    }
    .quantity-controls .btn:last-child {
        border-top-right-radius: 0.25rem;
        border-bottom-right-radius: 0.25rem;
    }
</style>
@endpush

@push('scripts')
<script>
let orderItems = [];
let items = [];
let customers = [];
let tables = [];

waitForDependencies(function() {
    loadItems();
    loadCustomers();
    loadTables();
    loadShopSettings();
    
    // Update summary when payment method changes
    $('#paymentMethod').on('change', function() {
        updateOrderSummary();
    });
    
    // Show customer name/phone fields when "Call Order" is selected
    $('#customerSelect').on('change', function() {
        if ($(this).val() === 'call_order') {
            $('#customerName').closest('.mb-3').find('.text-muted').text('Required for call orders');
            $('#customerName').attr('required', true);
            $('#customerPhone').attr('required', true);
        } else {
            $('#customerName').removeAttr('required');
            $('#customerPhone').removeAttr('required');
            $('#customerName').closest('.mb-3').find('.text-muted').text('If name/phone provided, customer will be created automatically');
        }
    });
    
    $('#searchItems').on('keyup', function() {
        filterItems($(this).val());
    });
    
    // Show/hide table selection based on order type
    function toggleTableField() {
        if ($('#orderType').val() === 'dine_in') {
            $('#tableSelectContainer').slideDown();
        } else {
            $('#tableSelectContainer').slideUp();
            $('#tableSelect').val('');
        }
    }
    
    // Check on page load
    toggleTableField();
    
    $('#orderType').on('change', function() {
        toggleTableField();
    });
    
    $('#checkoutBtn').on('click', function() {
        createOrder();
    });
});

function loadItems() {
    apiCall({
        url: '/api/items',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                items = response.data.data || [];
                renderItems(items);
            }
        }
    });
}

function loadCustomers() {
    apiCall({
        url: '/api/customers',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                customers = response.data.data || [];
                renderCustomers();
            }
        }
    });
}

function renderCustomers() {
    let html = '<option value="">Walk-in Customer</option>';
    html += '<option value="call_order">Call Order</option>';
    customers.forEach(function(customer) {
        html += `<option value="${customer.id}">${customer.name}${customer.phone ? ' - ' + customer.phone : ''}</option>`;
    });
    $('#customerSelect').html(html);
}

function loadTables() {
    apiCall({
        url: '/api/tables',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                tables = response.data.data || [];
                renderTables();
            }
        }
    });
}

function renderTables() {
    let html = '<option value="">No Table</option>';
    tables.forEach(function(table) {
        if (table.status === 'available') {
            html += `<option value="${table.id}">${table.name} (${table.capacity} seats)</option>`;
        }
    });
    $('#tableSelect').html(html);
}

function renderItems(itemsToRender) {
    if (itemsToRender.length === 0) {
        $('#itemsList').html('<div class="col-12 text-center text-muted py-4">No items found</div>');
        return;
    }
    
    let html = '';
    itemsToRender.forEach(function(item) {
        html += `
            <div class="col-md-6 col-lg-4">
                <div class="card border h-100">
                    <div class="card-body">
                        <h6 class="card-title">${item.name}</h6>
                        <p class="text-muted small mb-2">${item.description || ''}</p>
                        <p class="fw-bold text-primary mb-3">${formatCurrency(item.price || 0)}</p>
                        <button class="btn btn-sm btn-primary w-100" onclick="addToOrder('${item.id}', '${item.name}', ${item.price})">
                            <i class="bi bi-plus"></i> Add
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    $('#itemsList').html(html);
}

function filterItems(search) {
    const filtered = items.filter(item => 
        item.name.toLowerCase().includes(search.toLowerCase())
    );
    renderItems(filtered);
}

function addToOrder(itemId, itemName, price) {
    const existing = orderItems.find(item => item.item_id === itemId);
    if (existing) {
        existing.quantity++;
    } else {
        orderItems.push({
            item_id: itemId,
            name: itemName,
            price: price,
            quantity: 1
        });
    }
    updateOrderSummary();
}

// Store shop settings for tax calculation
let shopSettings = null;

function loadShopSettings() {
    const shopId = getShopId();
    if (!shopId) return;
    
    apiCall({
        url: `/api/shop-settings?shop_id=${shopId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                shopSettings = response.data;
                updateOrderSummary();
            }
        }
    });
}

function updateOrderSummary() {
    let subtotal = orderItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    // Calculate tax based on payment method and shop settings
    let tax = 0;
    let taxRate = 0;
    
    if (shopSettings && shopSettings.tax_enabled) {
        const paymentMethod = $('#paymentMethod').val() || 'cash';
        switch(paymentMethod) {
            case 'card':
                taxRate = parseFloat(shopSettings.tax_rate_card || 0);
                break;
            case 'cash':
                taxRate = parseFloat(shopSettings.tax_rate_cash || 0);
                break;
            case 'wallet':
                taxRate = parseFloat(shopSettings.tax_rate_wallet || 0);
                break;
        }
        tax = subtotal * (taxRate / 100);
    }
    
    let total = subtotal + tax;
    
    $('#subtotal').text(formatCurrency(subtotal));
    $('#tax').text(formatCurrency(tax) + (taxRate > 0 ? ` (${taxRate}%)` : ''));
    $('#total').text(formatCurrency(total));
    
    // Enable/disable checkout button
    $('#checkoutBtn').prop('disabled', orderItems.length === 0);
    
    // Render order items
    let html = '';
    orderItems.forEach(function(item, index) {
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                <div class="flex-grow-1">
                    <small class="fw-bold">${item.name}</small><br>
                    <small class="text-muted">${formatCurrency(item.price)} each</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-outline-secondary" onclick="decreaseQuantity(${index})" title="Decrease">
                            <i class="bi bi-dash"></i>
                        </button>
                        <span class="btn btn-outline-secondary disabled" style="min-width: 40px;">${item.quantity}</span>
                        <button class="btn btn-outline-secondary" onclick="increaseQuantity(${index})" title="Increase">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <strong class="ms-2" style="min-width: 60px; text-align: right;">${formatCurrency(item.price * item.quantity)}</strong>
                    <button class="btn btn-sm btn-link text-danger" onclick="removeFromOrder(${index})" title="Remove">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    $('#orderItems').html(html || '<p class="text-muted text-center">No items added</p>');
}

function increaseQuantity(index) {
    if (orderItems[index]) {
        orderItems[index].quantity++;
        updateOrderSummary();
    }
}

function decreaseQuantity(index) {
    if (orderItems[index]) {
        if (orderItems[index].quantity > 1) {
            orderItems[index].quantity--;
        } else {
            removeFromOrder(index);
        }
        updateOrderSummary();
    }
}

function removeFromOrder(index) {
    if (confirm('Remove this item from the order?')) {
        orderItems.splice(index, 1);
        updateOrderSummary();
    }
}


function createOrder() {
    if (orderItems.length === 0) {
        Toast.warning('Please add at least one item to the order');
        return;
    }
    
            const shopId = getShopId();
    
    if (!shopId) {
        Toast.error('Shop ID is missing. Please contact administrator.');
        return;
    }
    
    // Get form values
    const orderType = $('#orderType').val();
    let customerId = $('#customerSelect').val() || null;
    let customerName = $('#customerName').val()?.trim() || null;
    let customerPhone = $('#customerPhone').val()?.trim() || null;
    const tableId = $('#tableSelect').val() || null;
    const paymentMethod = $('#paymentMethod').val();
    const notes = $('#orderNotes').val() || null;
    
    // Handle "Call Order" option
    if (customerId === 'call_order') {
        customerId = null;
        // Name and phone are required for call orders
        if (!customerName || !customerPhone) {
            Toast.error('Customer name and phone are required for call orders');
            return;
        }
    }
    
    // If customer name/phone provided but no customer selected, backend will create customer
    
    if (!orderType) {
        Toast.error('Please select an order type');
        return;
    }
    
    if (!paymentMethod) {
        Toast.error('Please select a payment method');
        return;
    }
    
    // Get authenticated user ID
    const user = @json(auth()->user());
    
    // Ensure all item_ids are strings, not objects
    const orderData = {
        shop_id: shopId,
        cashier_id: user ? user.id : null,
        type: orderType,
        customer_id: customerId,
        customer_name: customerName,
        customer_phone: customerPhone,
        table_id: tableId,
        payment_method: paymentMethod,
        notes: notes,
        items: orderItems.map(item => {
            // Ensure item_id is a string
            let itemId = item.item_id;
            if (typeof itemId === 'object' && itemId !== null) {
                itemId = itemId.id || itemId.toString();
            }
            
            // Ensure variant_id is a string or null
            let variantId = item.variant_id || null;
            if (variantId && typeof variantId === 'object') {
                variantId = variantId.id || variantId.toString();
            }
            
            return {
                item_id: String(itemId),
                variant_id: variantId ? String(variantId) : null,
                quantity: parseInt(item.quantity) || 1
            };
        })
    };
    
    apiCall({
        url: '/api/orders',
        method: 'POST',
        data: orderData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                Toast.success('Order created successfully!');
                setTimeout(() => {
                    window.location.href = '/dashboard/orders';
                }, 1500);
            }
        }
    });
}
</script>
@endpush
@endsection

