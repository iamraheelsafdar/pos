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

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="max-height: calc(100vh - var(--header-height) - 40px); overflow-y: auto;">
                <div class="card-header bg-white sticky-top" style="z-index: 5; background: white !important;">
                    <h5 class="mb-0">Select Items</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <input type="text" class="form-control" id="searchItems" placeholder="Search items...">
                    </div>
                    <div id="itemsList" class="row g-3 g-md-4">
                        <div class="col-12 text-center text-muted py-4">Loading items...</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-3" id="orderDetailsCard">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Details</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3" id="shopSelectContainer" style="display: none;">
                        <label for="shopSelect" class="form-label">Shop *</label>
                        <select class="form-select" id="shopSelect" required>
                            <option value="">Select Shop</option>
                        </select>
                        <small class="text-muted">Select the shop for this order</small>
                    </div>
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
                        <label for="flatDiscountSelect" class="form-label">Flat Discount</label>
                        <select class="form-select" id="flatDiscountSelect" onchange="applySelectedFlatDiscount()">
                            <option value="">No Flat Discount</option>
                        </select>
                        <small class="text-muted">Select a flat discount to apply automatically</small>
                    </div>
                    <div class="mb-3">
                        <label for="discountCode" class="form-label">Discount Code</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="discountCode" placeholder="Enter discount code" disabled>
                            <button class="btn btn-outline-secondary" type="button" id="applyDiscountBtn" onclick="applyDiscountCode()" disabled>
                                <i class="bi bi-check-lg"></i> Apply
                            </button>
                        </div>
                        <small class="text-muted" id="discountMessage"></small>
                        <small class="text-muted d-block" id="autoFlatDiscountMessage" style="display: none;"></small>
                    </div>
                    <div class="mb-3">
                        <label for="orderNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="orderNotes" rows="2" placeholder="Optional notes..."></textarea>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm" id="orderSummaryCard">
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
                        <strong id="subtotal">0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2" id="discountRow" style="display: none;">
                        <span>Discount:</span>
                        <strong class="text-success" id="discount">-0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax:</span>
                        <strong id="tax">0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total:</span>
                        <strong class="fs-5" id="total">0.00</strong>
                    </div>
                    <button class="btn btn-primary w-100" id="checkoutBtn" disabled>
                        <i class="bi bi-check-circle me-2"></i>Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Variant Selection Modal -->
<div class="modal fade" id="variantModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select Variant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="variantItemId">
                <input type="hidden" id="variantItemName">
                <input type="hidden" id="variantItemShopId">
                <input type="hidden" id="variantItemShopName">
                <div class="mb-3">
                    <label class="form-label">Choose Variant *</label>
                    <select class="form-select" id="variantSelect" required>
                        <option value="">Select Variant</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="confirmVariantSelection()">Add to Order</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .item-card {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .item-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2) !important;
        border-color: #667eea;
    }
    
    .item-card .card-title {
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        hyphens: auto;
        -webkit-hyphens: auto;
        -ms-hyphens: auto;
        line-height: 1.4;
    }
    
    #orderDetailsCard {
        position: sticky;
        top: calc(var(--header-height) + 20px);
        max-height: calc(100vh - var(--header-height) - 40px);
        overflow-y: auto;
        z-index: 10;
    }
    
    #orderSummaryCard {
        position: sticky;
        top: calc(var(--header-height) + 20px);
        max-height: calc(100vh - var(--header-height) - 40px);
        overflow-y: auto;
        z-index: 10;
        margin-top: 1rem;
    }
    
    #orderDetailsCard .card-body {
        max-height: calc(100vh - var(--header-height) - 200px);
        overflow-y: auto;
    }
    
    #orderSummaryCard .card-body {
        max-height: calc(100vh - var(--header-height) - 200px);
        overflow-y: auto;
    }
    
    #orderDetailsCard::-webkit-scrollbar,
    #orderSummaryCard::-webkit-scrollbar,
    #orderDetailsCard .card-body::-webkit-scrollbar,
    #orderSummaryCard .card-body::-webkit-scrollbar {
        width: 6px;
    }
    
    #orderDetailsCard::-webkit-scrollbar-track,
    #orderSummaryCard::-webkit-scrollbar-track,
    #orderDetailsCard .card-body::-webkit-scrollbar-track,
    #orderSummaryCard .card-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    #orderDetailsCard::-webkit-scrollbar-thumb,
    #orderSummaryCard::-webkit-scrollbar-thumb,
    #orderDetailsCard .card-body::-webkit-scrollbar-thumb,
    #orderSummaryCard .card-body::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    
    /* Responsive for order page */
    @media (max-width: 991px) {
        .row > .col-lg-8,
        .row > .col-lg-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        
        #orderDetailsCard,
        #orderSummaryCard {
            position: relative !important;
            top: auto !important;
            max-height: none !important;
            margin-bottom: 1rem;
        }
        
        #itemsList .col-md-6,
        #itemsList .col-lg-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
    
    @media (min-width: 768px) and (max-width: 991px) {
        #itemsList .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
    
    /* Fix text wrapping on low resolution screens */
    @media (max-width: 576px) {
        .item-card .card-title {
            font-size: 0.9rem;
            line-height: 1.3;
        }
        
        .item-card .card-body {
            padding: 0.75rem !important;
        }
    }
    
    /* Prevent single character line breaks */
    .item-card .card-title,
    .item-card .card-body {
        word-break: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
        -webkit-hyphens: auto;
        -ms-hyphens: auto;
    }
    
    .order-item-card {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
        background: #f8f9fa;
        transition: all 0.2s ease;
    }
    .order-item-card:hover {
        background-color: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    @media (max-width: 576px) {
        .order-item-card {
            padding: 10px;
        }
        
        .order-item-card .btn-group {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .order-item-card .btn-group .btn {
            flex: 1;
        }
        
        .order-item-card strong {
            width: 100%;
            text-align: left !important;
            margin-top: 0.5rem;
            margin-left: 0 !important;
        }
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
let shops = [];
let selectedShopId = null;
let selectedDiscount = null;
let flatDiscountAmount = 0;
let autoFlatDiscount = null; // Shop's automatic flat discount

waitForDependencies(function() {
    // Get user from API to ensure role relationship is loaded
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                
                if (isAdmin) {
                    loadShops();
                    $('#shopSelectContainer').show();
                    $('#shopSelect').attr('required', true);
                } else {
                    // Non-admin: use their shop_id (check both shop_id and shop.id)
                    selectedShopId = user?.shop_id || user?.shop?.id;
                    if (selectedShopId) {
                        loadItems();
                        loadCustomers();
                        loadTables();
                        loadShopSettings();
                    } else {
                        Toast.error('Shop ID is missing. Please contact administrator.');
                        console.error('User data:', user); // Debug log
                    }
                }
            } else {
                // Fallback to blade user
                const user = @json(auth()->user());
                const isAdmin = user && user.role && user.role.name === 'admin';
                
                if (isAdmin) {
                    loadShops();
                    $('#shopSelectContainer').show();
                    $('#shopSelect').attr('required', true);
                } else {
                    selectedShopId = user?.shop_id || user?.shop?.id;
                    if (selectedShopId) {
                        loadItems();
                        loadCustomers();
                        loadTables();
                        loadShopSettings();
                    } else {
                        Toast.error('Shop ID is missing. Please contact administrator.');
                        console.error('User data:', user); // Debug log
                    }
                }
            }
        },
        onError: function() {
            // Fallback to blade user if API fails
            const user = @json(auth()->user());
            const isAdmin = user && user.role && user.role.name === 'admin';
            
            if (isAdmin) {
                loadShops();
                $('#shopSelectContainer').show();
                $('#shopSelect').attr('required', true);
            } else {
                selectedShopId = user?.shop_id || user?.shop?.id;
                if (selectedShopId) {
                    loadItems();
                    loadCustomers();
                    loadTables();
                    loadShopSettings();
                } else {
                    Toast.error('Shop ID is missing. Please contact administrator.');
                    console.error('User data:', user); // Debug log
                }
            }
        }
    });
    
    // Listen for shop selection changes (for admins)
    $('#shopSelect').on('change', function() {
        selectedShopId = $(this).val();
        if (selectedShopId) {
            loadItems();
            loadCustomers();
            loadTables();
            loadShopSettings();
            // Reset discount fields when shop changes
            selectedDiscount = null;
            autoFlatDiscount = null;
            flatDiscountAmount = 0;
            $('#discountCode').val('');
            $('#discountMessage').text('').removeClass('text-success text-danger');
            $('#flatDiscountSelect').val('');
            enableDiscountCode();
        } else {
            items = [];
            customers = [];
            tables = [];
            renderItems([]);
            renderCustomers();
            renderTables();
        }
    });
    
    // Update summary when payment method changes
    $('#paymentMethod').on('change', function() {
        updateOrderSummary();
    });
    
    // Allow Enter key to apply discount code
    $('#discountCode').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            applyDiscountCode();
        }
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

function loadShops() {
    apiCall({
        url: '/api/shops?per_page=1000&status=active',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                shops = response.data.data || [];
                let html = '<option value="">Select Shop</option>';
                shops.forEach(function(shop) {
                    html += `<option value="${shop.id}">${shop.name}</option>`;
                });
                $('#shopSelect').html(html);
            }
        }
    });
}

function loadItems() {
    // For admins, load items from all shops if no shop selected
    // For non-admins, require shop_id
    const user = @json(auth()->user());
    const isAdmin = user && user.role && user.role.name === 'admin';
    
    if (!selectedShopId && !isAdmin) {
        Toast.warning('Please select a shop first');
        return;
    }
    
    // Build API URL - admins can see all items, non-admins see only their shop
    let apiUrl = '/api/items?per_page=1000';
    if (selectedShopId) {
        apiUrl += `&shop_id=${selectedShopId}`;
    }
    
    apiCall({
        url: apiUrl,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                items = response.data.data || [];
                
                // Initialize variants array for all items
                items.forEach(function(item) {
                    if (!item.variants) {
                        item.variants = [];
                    }
                });
                
                // Load variants only for items that have has_variants = true
                let variantLoadPromises = [];
                items.forEach(function(item) {
                    // Strictly check if has_variants is true
                    if (item.has_variants === true) {
                        variantLoadPromises.push(loadItemVariants(item));
                    } else {
                        // Ensure items without variants have empty array
                        item.variants = [];
                    }
                });
                
                // Wait for all variant loads to complete, then render
                Promise.all(variantLoadPromises).then(function() {
                    renderItems(items);
                }).catch(function() {
                    // If any fail, still render items
                    renderItems(items);
                });
            }
        }
    });
}

function loadItemVariants(item) {
    return new Promise(function(resolve, reject) {
        apiCall({
            url: `/api/items/${item.id}/variants`,
            method: 'GET',
            onSuccess: function(response) {
                if (response.success && response.data) {
                    item.variants = Array.isArray(response.data) ? response.data : [];
                } else {
                    item.variants = [];
                }
                resolve();
            },
            onError: function() {
                item.variants = [];
                resolve(); // Resolve anyway to not block rendering
            }
        });
    });
}

function loadCustomers() {
    if (!selectedShopId) {
        return;
    }
    
    apiCall({
        url: `/api/customers?per_page=1000&shop_id=${selectedShopId}`,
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
    if (!selectedShopId) {
        return;
    }
    
    apiCall({
        url: `/api/tables?per_page=1000&shop_id=${selectedShopId}`,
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
    
    // Get currently selected shop to show correct shop name
    const currentShopId = selectedShopId || getShopId();
    
    let html = '';
    itemsToRender.forEach(function(item) {
        // Strictly check: item must have has_variants=true AND have variants array with at least one variant
        const hasVariants = item.has_variants === true && 
                           Array.isArray(item.variants) && 
                           item.variants.length > 0;
        
        const displayPrice = hasVariants ? 'From ' + formatCurrency(item.variants[0]?.price || item.price || 0) : formatCurrency(item.price || 0);
        
        // Only pass variants if hasVariants is true, otherwise pass null
        const variantsParam = hasVariants ? JSON.stringify(item.variants).replace(/"/g, '&quot;') : 'null';
        
        // Get shop name - prioritize the currently selected shop if item belongs to it
        let shopName = 'N/A';
        let itemShopId = item.shop_id || item.shop?.id;
        
        // If item has multiple shops (shops array), find the one matching current selection
        if (item.shops && Array.isArray(item.shops) && item.shops.length > 0) {
            if (currentShopId) {
                // Find shop that matches currently selected shop
                const matchingShop = item.shops.find(s => s.id === currentShopId);
                if (matchingShop) {
                    shopName = matchingShop.name;
                    itemShopId = matchingShop.id;
                } else {
                    // If not found in shops array, use first shop or primary shop
                    shopName = item.shops[0]?.name || item.shop?.name || 'N/A';
                    itemShopId = item.shops[0]?.id || item.shop_id || item.shop?.id;
                }
            } else {
                // No shop selected, show first shop or primary shop
                shopName = item.shops[0]?.name || item.shop?.name || 'N/A';
                itemShopId = item.shops[0]?.id || item.shop_id || item.shop?.id;
            }
        } else {
            // Single shop (backward compatibility)
            shopName = item.shop?.name || 'N/A';
            itemShopId = item.shop_id || item.shop?.id;
        }
        
        // Escape item name and shop name for HTML
        const escapedItemName = item.name.replace(/'/g, "\\'");
        const escapedShopName = shopName.replace(/'/g, "\\'");
        
        html += `
            <div class="col-12 col-sm-6 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 item-card" style="transition: all 0.3s ease; cursor: pointer;" onclick="addToOrder('${item.id}', '${escapedItemName}', ${item.price || 0}, ${variantsParam}, '${itemShopId}', '${escapedShopName}')">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                            <h6 class="card-title mb-0 fw-bold" style="font-size: 1rem; color: #1e293b; flex: 1; min-width: 0; word-wrap: break-word; overflow-wrap: break-word; white-space: normal; line-height: 1.4;">${item.name}</h6>
                            <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 0.65rem; padding: 0.25rem 0.5rem; white-space: nowrap; flex-shrink: 0;">${shopName}</span>
                        </div>
                        ${item.description ? `<p class="text-muted small mb-2" style="font-size: 0.8rem; line-height: 1.4;">${item.description.substring(0, 60)}${item.description.length > 60 ? '...' : ''}</p>` : ''}
                        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                            <span class="fw-bold" style="font-size: 1.1rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">${displayPrice}</span>
                            <button class="btn btn-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; border-radius: 8px; padding: 0.4rem 1rem; font-weight: 600; white-space: nowrap;" onclick="event.stopPropagation(); addToOrder('${item.id}', '${escapedItemName}', ${item.price || 0}, ${variantsParam}, '${itemShopId}', '${escapedShopName}')">
                                <i class="bi bi-plus-circle me-1"></i> <span class="d-none d-sm-inline">Add</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    if (typeof $ !== 'undefined') {
        $('#itemsList').html(html);
    }
}

function filterItems(search) {
    const filtered = items.filter(item => 
        item.name.toLowerCase().includes(search.toLowerCase())
    );
    renderItems(filtered);
}

function addToOrder(itemId, itemName, price, variantsJson, itemShopId, shopName) {
    // Check if variantsJson is null, undefined, or empty string
    if (!variantsJson || variantsJson === 'null' || variantsJson === 'undefined') {
        // No variants, add directly
        addItemToOrder(itemId, itemName, price, null, itemShopId, shopName);
        return;
    }
    
    let variants = null;
    try {
        // Parse variants if it's a string
        if (typeof variantsJson === 'string') {
            variants = JSON.parse(variantsJson.replace(/&quot;/g, '"'));
        } else {
            variants = variantsJson;
        }
    } catch (e) {
        console.error('Error parsing variants:', e);
        // If parsing fails, treat as no variants
        addItemToOrder(itemId, itemName, price, null, itemShopId, shopName);
        return;
    }
    
    // Only show variant modal if we have valid variants array with at least one variant
    if (variants && Array.isArray(variants) && variants.length > 0) {
        showVariantSelectionModal(itemId, itemName, variants, itemShopId, shopName);
    } else {
        // No valid variants, add directly
        addItemToOrder(itemId, itemName, price, null, itemShopId, shopName);
    }
}

function showVariantSelectionModal(itemId, itemName, variants, itemShopId, shopName) {
    let html = '<option value="">Select Variant</option>';
    variants.forEach(function(variant) {
        html += `<option value="${variant.id}" data-price="${variant.price || 0}">${variant.name} - ${formatCurrency(variant.price || 0)}</option>`;
    });
    
    $('#variantSelect').html(html);
    $('#variantItemId').val(itemId);
    $('#variantItemName').val(itemName);
    $('#variantItemShopId').val(itemShopId || '');
    $('#variantItemShopName').val(shopName || '');
    $('#variantModal').modal('show');
}

function confirmVariantSelection() {
    const itemId = $('#variantItemId').val();
    const itemName = $('#variantItemName').val();
    const itemShopId = $('#variantItemShopId').val() || '';
    const shopName = $('#variantItemShopName').val() || '';
    const variantId = $('#variantSelect').val();
    const selectedOption = $('#variantSelect option:selected');
    const price = parseFloat(selectedOption.data('price')) || 0;
    const variantName = selectedOption.text().split(' - ')[0];
    
    if (!variantId) {
        Toast.warning('Please select a variant');
        return;
    }
    
    $('#variantModal').modal('hide');
    addItemToOrder(itemId, itemName + ' (' + variantName + ')', price, variantId, itemShopId, shopName);
}

function addItemToOrder(itemId, itemName, price, variantId, itemShopId, shopName) {
    // Check for existing item with same item_id, variant_id, and shop_id
    const existing = orderItems.find(item => 
        item.item_id === itemId && 
        item.variant_id === variantId &&
        item.shop_id === itemShopId
    );
    
    if (existing) {
        existing.quantity++;
    } else {
        orderItems.push({
            item_id: itemId,
            name: itemName,
            price: price,
            variant_id: variantId || null,
            shop_id: itemShopId || null,
            shop_name: shopName || null,
            quantity: 1
        });
    }
    updateOrderSummary();
}

// Store shop settings for tax calculation
let shopSettings = null;

function loadShopSettings() {
    const shopId = selectedShopId || getShopId();
    if (!shopId) return;
    
    apiCall({
        url: `/api/shop-settings?shop_id=${shopId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                shopSettings = response.data;
                // Update global currency
                if (shopSettings.currency) {
                    globalCurrency = shopSettings.currency;
                }
                // Load shop's active flat discount
                loadShopFlatDiscount(shopId);
                updateOrderSummary();
            }
        }
    });
}

function loadShopFlatDiscount(shopId) {
    // Get all active flat discounts (type="fixed") for this shop
    apiCall({
        url: `/api/discounts?shop_id=${shopId}&is_active=1&type=fixed&per_page=100`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data && response.data.data) {
                const discounts = response.data.data || [];
                const now = new Date();
                
                // Filter valid discounts
                const validDiscounts = discounts.filter(discount => {
                    const startDate = discount.start_date ? new Date(discount.start_date) : null;
                    const endDate = discount.end_date ? new Date(discount.end_date) : null;
                    
                    if (startDate && now < startDate) return false;
                    if (endDate && now > endDate) return false;
                    if (discount.usage_limit && discount.used_count >= discount.usage_limit) return false;
                    return discount.type === 'fixed';
                });
                
                // Populate dropdown
                let html = '<option value="">No Flat Discount</option>';
                validDiscounts.forEach(function(discount) {
                    const displayText = `${discount.name} - ${formatCurrency(discount.value)}`;
                    html += `<option value="${discount.id}" data-discount='${JSON.stringify(discount)}'>${displayText}</option>`;
                });
                $('#flatDiscountSelect').html(html);
                
                // If only one discount, auto-select it
                if (validDiscounts.length === 1) {
                    $('#flatDiscountSelect').val(validDiscounts[0].id);
                    applySelectedFlatDiscount();
                } else {
                    // Clear any previous selection
                    autoFlatDiscount = null;
                    flatDiscountAmount = 0;
                    enableDiscountCode();
                }
            } else {
                // No flat discounts found
                $('#flatDiscountSelect').html('<option value="">No Flat Discount</option>');
                autoFlatDiscount = null;
                flatDiscountAmount = 0;
                enableDiscountCode();
            }
            updateOrderSummary();
        },
        onError: function() {
            // On error, clear dropdown
            $('#flatDiscountSelect').html('<option value="">No Flat Discount</option>');
            autoFlatDiscount = null;
            flatDiscountAmount = 0;
            enableDiscountCode();
            updateOrderSummary();
        }
    });
}

function applySelectedFlatDiscount() {
    const selectedId = $('#flatDiscountSelect').val();
    
    if (!selectedId) {
        // No discount selected
        autoFlatDiscount = null;
        flatDiscountAmount = 0;
        enableDiscountCode();
        updateOrderSummary();
        return;
    }
    
    // Get discount data from selected option
    const selectedOption = $('#flatDiscountSelect option:selected');
    const discountData = selectedOption.data('discount');
    
    if (discountData) {
        autoFlatDiscount = discountData;
        flatDiscountAmount = parseFloat(discountData.value) || 0;
        
        // Disable discount code field
        $('#discountCode').prop('disabled', true);
        $('#applyDiscountBtn').prop('disabled', true);
        $('#discountCode').val('');
        selectedDiscount = null;
        $('#discountMessage').text('').removeClass('text-success text-danger');
        
        // Show message
        $('#autoFlatDiscountMessage').text(`Flat discount applied: ${formatCurrency(flatDiscountAmount)} (${discountData.name})`).removeClass('text-warning').addClass('text-success').show();
    } else {
        // Fallback: fetch discount from API
        apiCall({
            url: `/api/discounts/${selectedId}`,
            method: 'GET',
            onSuccess: function(response) {
                if (response.success && response.data) {
                    const discount = response.data;
                    autoFlatDiscount = discount;
                    flatDiscountAmount = parseFloat(discount.value) || 0;
                    
                    // Disable discount code field
                    $('#discountCode').prop('disabled', true);
                    $('#applyDiscountBtn').prop('disabled', true);
                    $('#discountCode').val('');
                    selectedDiscount = null;
                    $('#discountMessage').text('').removeClass('text-success text-danger');
                    
                    // Show message
                    $('#autoFlatDiscountMessage').text(`Flat discount applied: ${formatCurrency(flatDiscountAmount)} (${discount.name})`).removeClass('text-warning').addClass('text-success').show();
                    updateOrderSummary();
                }
            }
        });
        return;
    }
    
    updateOrderSummary();
}

function enableDiscountCode() {
    $('#discountCode').prop('disabled', false);
    $('#applyDiscountBtn').prop('disabled', false);
    $('#autoFlatDiscountMessage').hide();
}

function applyDiscountCode() {
    const code = $('#discountCode').val().trim().toUpperCase();
    if (!code) {
        Toast.warning('Please enter a discount code');
        return;
    }
    
    const shopId = selectedShopId || getShopId();
    if (!shopId) {
        Toast.error('Please select a shop first');
        return;
    }
    
    apiCall({
        url: `/api/discounts?search=${code}&shop_id=${shopId}&is_active=1`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data && response.data.data) {
                const discounts = Array.isArray(response.data.data) ? response.data.data : [];
                const discount = discounts.find(d => d.code.toUpperCase() === code);
                
                if (discount) {
                    // Validate discount
                    const now = new Date();
                    const startDate = discount.start_date ? new Date(discount.start_date) : null;
                    const endDate = discount.end_date ? new Date(discount.end_date) : null;
                    
                    if (discount.is_active === false) {
                        Toast.error('This discount code is not active');
                        selectedDiscount = null;
                        $('#discountMessage').text('').removeClass('text-success text-danger');
                        updateOrderSummary();
                        return;
                    }
                    
                    if (startDate && now < startDate) {
                        Toast.error('This discount code is not yet valid');
                        selectedDiscount = null;
                        $('#discountMessage').text('').removeClass('text-success text-danger');
                        updateOrderSummary();
                        return;
                    }
                    
                    if (endDate && now > endDate) {
                        Toast.error('This discount code has expired');
                        selectedDiscount = null;
                        $('#discountMessage').text('').removeClass('text-success text-danger');
                        updateOrderSummary();
                        return;
                    }
                    
                    if (discount.usage_limit && discount.used_count >= discount.usage_limit) {
                        Toast.error('This discount code has reached its usage limit');
                        selectedDiscount = null;
                        $('#discountMessage').text('').removeClass('text-success text-danger');
                        updateOrderSummary();
                        return;
                    }
                    
                    // Discount is valid
                    // But if auto flat discount is active, don't allow discount code
                    if (autoFlatDiscount && flatDiscountAmount > 0) {
                        Toast.warning('Cannot apply discount code when shop has automatic flat discount active');
                        selectedDiscount = null;
                        $('#discountCode').val('');
                        $('#discountMessage').text('').removeClass('text-success text-danger');
                        return;
                    }
                    
                    selectedDiscount = discount;
                    $('#discountMessage').text(`Discount applied: ${discount.name}`).removeClass('text-danger').addClass('text-success');
                    Toast.success('Discount code applied successfully');
                    updateOrderSummary();
                } else {
                    Toast.error('Invalid discount code');
                    selectedDiscount = null;
                    $('#discountMessage').text('Invalid discount code').removeClass('text-success').addClass('text-danger');
                    updateOrderSummary();
                }
            } else {
                Toast.error('Discount code not found');
                selectedDiscount = null;
                $('#discountMessage').text('Discount code not found').removeClass('text-success').addClass('text-danger');
                updateOrderSummary();
            }
        },
        onError: function(error) {
            Toast.error(error.message || 'Failed to validate discount code');
            selectedDiscount = null;
            $('#discountMessage').text('').removeClass('text-success text-danger');
            updateOrderSummary();
        }
    });
}

// Removed manual flat discount functions - now automatic based on shop

function updateOrderSummary() {
    let subtotal = orderItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    // Calculate discount
    let discountAmount = 0;
    
    // Priority: Auto flat discount (from shop) overrides discount code
    if (autoFlatDiscount && flatDiscountAmount > 0) {
        // Apply automatic flat discount (cannot exceed subtotal)
        discountAmount = Math.min(flatDiscountAmount, subtotal);
        // Check minimum purchase requirement if any
        if (autoFlatDiscount.min_purchase && subtotal < autoFlatDiscount.min_purchase) {
            discountAmount = 0;
            $('#autoFlatDiscountMessage').text(`Minimum purchase of ${formatCurrency(autoFlatDiscount.min_purchase)} required for flat discount`).removeClass('text-success').addClass('text-warning');
        }
    } else if (selectedDiscount && subtotal > 0) {
        // Check minimum purchase requirement
        if (selectedDiscount.min_purchase && subtotal < selectedDiscount.min_purchase) {
            Toast.warning(`Minimum purchase of ${formatCurrency(selectedDiscount.min_purchase)} required for this discount`);
            selectedDiscount = null;
            $('#discountCode').val('');
            $('#discountMessage').text('').removeClass('text-success text-danger');
        } else {
            if (selectedDiscount.type === 'percentage') {
                discountAmount = (subtotal * selectedDiscount.value) / 100;
                if (selectedDiscount.max_discount) {
                    discountAmount = Math.min(discountAmount, selectedDiscount.max_discount);
                }
            } else {
                discountAmount = Math.min(selectedDiscount.value, subtotal);
            }
        }
    }
    
    // Calculate tax based on payment method and shop settings (on subtotal after discount)
    const taxableAmount = subtotal - discountAmount;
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
        tax = taxableAmount * (taxRate / 100);
    }
    
    let total = taxableAmount + tax;
    
    $('#subtotal').text(formatCurrency(subtotal));
    if (discountAmount > 0) {
        $('#discountRow').show();
        $('#discount').text(`-${formatCurrency(discountAmount)}`);
    } else {
        $('#discountRow').hide();
    }
    $('#tax').text(formatCurrency(tax) + (taxRate > 0 ? ` (${taxRate}%)` : ''));
    $('#total').text(formatCurrency(total));
    
    // Enable/disable checkout button
    $('#checkoutBtn').prop('disabled', orderItems.length === 0);
    
    // Render order items
    let html = '';
    orderItems.forEach(function(item, index) {
        const shopBadge = item.shop_name ? `<span class="badge bg-info text-dark small ms-2">${item.shop_name}</span>` : '';
        html += `
            <div class="order-item-card mb-2">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div class="flex-grow-1" style="min-width: 150px;">
                        <div class="d-flex align-items-center flex-wrap gap-1 mb-1">
                            <small class="fw-bold">${item.name}</small>
                            ${shopBadge}
                        </div>
                        <small class="text-muted d-block">${formatCurrency(item.price)} each</small>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-secondary" onclick="decreaseQuantity(${index})" title="Decrease">
                                <i class="bi bi-dash"></i>
                            </button>
                            <span class="btn btn-outline-secondary disabled" style="min-width: 40px;">${item.quantity}</span>
                            <button class="btn btn-outline-secondary" onclick="increaseQuantity(${index})" title="Increase">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                        <strong class="ms-2" style="min-width: 60px; text-align: right; font-size: 0.95rem;">${formatCurrency(item.price * item.quantity)}</strong>
                        <button class="btn btn-sm btn-link text-danger p-1" onclick="removeFromOrder(${index})" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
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
    
    // Get shop_id: from selected shop (admin) or user's shop_id (non-admin)
    // If no shop selected but items have shop_id, use the first item's shop
    let shopId = selectedShopId || getShopId();
    
    // If still no shop_id and we have items, try to get from first item
    if (!shopId && orderItems.length > 0 && orderItems[0].shop_id) {
        shopId = orderItems[0].shop_id;
        Toast.info(`Order will be created for shop: ${orderItems[0].shop_name || 'Selected Shop'}`);
    }
    
    if (!shopId) {
        Toast.error('Please select a shop or ensure items have a shop assigned');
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
        discount_id: (autoFlatDiscount && flatDiscountAmount > 0) ? autoFlatDiscount.id : (selectedDiscount ? selectedDiscount.id : null),
        flat_discount_amount: (autoFlatDiscount && flatDiscountAmount > 0) ? flatDiscountAmount : null,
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

