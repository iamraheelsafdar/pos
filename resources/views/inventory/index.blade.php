@extends('layouts.app')

@section('title', 'Inventory - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Inventory</h1>
            <p class="text-muted mb-0">Manage inventory items</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInventoryModal">
            <i class="bi bi-plus-circle me-2"></i>New Item
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showSearch' => true,
        'customFilters' => [
            ['name' => 'low_stock', 'label' => 'Low Stock Only', 'type' => 'select', 'options' => ['1' => 'Yes', '0' => 'No']]
        ]
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="inventoryTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Unit</th>
                            <th>Stock</th>
                            <th>Low Stock Alert</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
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

<!-- Add Inventory Item Modal -->
<div class="modal fade" id="addInventoryModal" tabindex="-1" aria-labelledby="addInventoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addInventoryModalLabel">New Inventory Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="inventoryForm">
                <div class="modal-body">
                    <div class="mb-3" id="inventoryShopSelectContainer" style="display: none;">
                        <label for="inventoryShopSelect" class="form-label">Shop *</label>
                        <select class="form-select" id="inventoryShopSelect" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="inventoryName" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="inventoryName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="inventoryUnit" class="form-label">Unit *</label>
                        <input type="text" class="form-control" id="inventoryUnit" name="unit" placeholder="e.g., kg, liter, piece" required>
                    </div>
                    <div class="mb-3">
                        <label for="inventoryStock" class="form-label">Initial Stock *</label>
                        <input type="number" step="0.01" class="form-control" id="inventoryStock" name="stock" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="lowStockAlert" class="form-label">Low Stock Alert</label>
                        <input type="number" step="0.01" class="form-control" id="lowStockAlert" name="low_stock_alert" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Inventory Item Modal -->
<div class="modal fade" id="editInventoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Inventory Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editInventoryForm">
                <input type="hidden" id="editInventoryId">
                <div class="modal-body">
                    <div class="mb-3" id="editInventoryShopSelectContainer" style="display: none;">
                        <label class="form-label">Shop *</label>
                        <select class="form-select" id="editInventoryShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="editInventoryName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unit *</label>
                        <input type="text" class="form-control" id="editInventoryUnit" placeholder="e.g., kg, liter, piece" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Low Stock Alert</label>
                        <input type="number" step="0.01" class="form-control" id="editLowStockAlert" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Adjust Stock Modal -->
<div class="modal fade" id="adjustStockModal" tabindex="-1" aria-labelledby="adjustStockModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adjustStockModalLabel">Adjust Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="adjustStockForm">
                <input type="hidden" id="adjustStockItemId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="adjustmentType" class="form-label">Type *</label>
                        <select class="form-select" id="adjustmentType" name="type" required>
                            <option value="add">Add Stock</option>
                            <option value="subtract">Subtract Stock</option>
                            <option value="set">Set Stock</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="adjustmentQuantity" class="form-label">Quantity *</label>
                        <input type="number" step="0.01" class="form-control" id="adjustmentQuantity" name="quantity" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="adjustmentReason" class="form-label">Reason</label>
                        <textarea class="form-control" id="adjustmentReason" name="reason" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Adjust Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let isAdmin = false;
let shops = [];
let selectedShopId = null;

waitForDependencies(function() {
    // Get user info to determine if admin
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                isAdmin = user && user.role && user.role.name === 'admin';
                
                if (isAdmin) {
                    // Load shops for admin
                    loadShops();
                    $('#inventoryShopSelectContainer').show();
                    $('#inventoryShopSelect').attr('required', true);
                } else {
                    // Non-admin: use their shop_id
                    selectedShopId = user?.shop_id || user?.shop?.id;
                }
                
                loadInventory();
            }
        },
        onError: function() {
            // Fallback to blade user
            const user = @json(auth()->user());
            isAdmin = user && user.role && user.role.name === 'admin';
            
            if (isAdmin) {
                loadShops();
                $('#inventoryShopSelectContainer').show();
                $('#inventoryShopSelect').prop('required', true);
            } else {
                selectedShopId = user?.shop_id || user?.shop?.id;
            }
            
            loadInventory();
        }
    });
    
    $('#inventoryForm').on('submit', function(e) {
        e.preventDefault();
        createInventoryItem();
    });
    
    $('#editInventoryForm').on('submit', function(e) {
        e.preventDefault();
        updateInventoryItem();
    });
    
    $('#adjustStockForm').on('submit', function(e) {
        e.preventDefault();
        submitStockAdjustment();
    });
    
    $('#editInventoryModal').on('hidden.bs.modal', function() {
        $('#editInventoryForm')[0].reset();
    });
});

let currentPage = 1;

function loadInventory(page = 1, filters = {}) {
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
        url: `/api/inventory?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderInventory(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadInventory(p, filters);
                    });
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
    loadInventory(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadInventory(1, {});
    updateFilterBadge();
}

function renderInventory(items) {
    if (items.length === 0) {
        $('#inventoryTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No inventory items found</td></tr>');
        return;
    }
    
    let html = '';
    items.forEach(function(item) {
        const isLowStock = item.stock <= item.low_stock_alert;
        html += `
            <tr>
                <td><strong>${item.name}</strong></td>
                <td>${item.unit}</td>
                <td><strong>${item.stock}</strong></td>
                <td>${item.low_stock_alert || 'N/A'}</td>
                <td><span class="badge bg-${isLowStock ? 'warning' : 'success'}">${isLowStock ? 'Low Stock' : 'In Stock'}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editInventoryItem('${item.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-primary" onclick="adjustStock('${item.id}')" title="Adjust Stock">
                        <i class="bi bi-box-arrow-in-up"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#inventoryTable tbody').html(html);
}

function editInventoryItem(id) {
    apiCall({
        url: `/api/inventory/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const item = response.data;
                // Load shop options and set current shop
                loadInventoryShopOptions(item.shop_id);
                $('#editInventoryId').val(item.id);
                $('#editInventoryName').val(item.name);
                $('#editInventoryUnit').val(item.unit);
                $('#editLowStockAlert').val(item.low_stock_alert || '');
                $('#editInventoryModal').modal('show');
            }
        }
    });
}

function loadInventoryShopOptions(selectedShopId = null) {
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                
                if (isAdmin) {
                    // Load all shops for admin
                    apiCall({
                        url: '/api/shops?per_page=1000&status=active',
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                let html = '<option value="">Select Shop</option>';
                                response.data.data.forEach(function(shop) {
                                    const selected = shop.id === selectedShopId ? 'selected' : '';
                                    html += `<option value="${shop.id}" ${selected}>${shop.name}</option>`;
                                });
                                $('#editInventoryShopId').html(html).prop('required', true);
                                $('#editInventoryShopSelectContainer').show();
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector
                    $('#editInventoryShopSelectContainer').hide();
                }
            }
        }
    });
}

function updateInventoryItem() {
    const itemId = $('#editInventoryId').val();
    
    // Get shop_id - from selector if admin, otherwise from existing item
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#editInventoryShopId').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                    updateInventoryItemWithShopId(itemId, shopId);
                } else {
                    // Get shop_id from existing item
                    apiCall({
                        url: `/api/inventory/${itemId}`,
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                shopId = response.data.shop_id;
                                if (!shopId) {
                                    Toast.error('Shop ID is missing. Please contact administrator.');
                                    return;
                                }
                                updateInventoryItemWithShopId(itemId, shopId);
                            }
                        }
                    });
                }
            }
        }
    });
}

function updateInventoryItemWithShopId(itemId, shopId) {
    const itemData = {
        name: $('#editInventoryName').val(),
        shop_id: shopId,
        unit: $('#editInventoryUnit').val(),
        low_stock_alert: $('#editLowStockAlert').val() ? parseFloat($('#editLowStockAlert').val()) : null
    };
    
    apiCall({
        url: `/api/inventory/${itemId}`,
        method: 'PUT',
        data: itemData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#editInventoryModal').modal('hide');
                loadInventory(currentPage);
            }
        }
    });
}

function adjustStock(id) {
    $('#adjustStockItemId').val(id);
    $('#adjustStockModal').modal('show');
}

function submitStockAdjustment() {
    const itemId = $('#adjustStockItemId').val();
    const adjustmentData = {
        type: $('#adjustmentType').val(),
        quantity: parseFloat($('#adjustmentQuantity').val()),
        reason: $('#adjustmentReason').val() || null
    };
    
    apiCall({
        url: `/api/inventory/${itemId}/adjust-stock`,
        method: 'POST',
        data: adjustmentData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#adjustStockModal').modal('hide');
                $('#adjustStockForm')[0].reset();
                loadInventory(currentPage);
            }
        }
    });
}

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
                $('#inventoryShopSelect').html(html);
            }
        }
    });
}

function createInventoryItem() {
    // Get user info
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#inventoryShopSelect').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                } else {
                    shopId = user?.shop_id || user?.shop?.id;
                    if (!shopId) {
                        Toast.error('Shop ID is missing. Please contact administrator.');
                        return;
                    }
                }
                
                createInventoryItemWithShopId(shopId);
            }
        }
    });
}

function createInventoryItemWithShopId(shopId) {
    
    const inventoryData = {
        name: $('#inventoryName').val(),
        shop_id: shopId,
        unit: $('#inventoryUnit').val(),
        stock: parseFloat($('#inventoryStock').val()),
        low_stock_alert: $('#lowStockAlert').val() ? parseFloat($('#lowStockAlert').val()) : null
    };
    
    apiCall({
        url: '/api/inventory',
        method: 'POST',
        data: inventoryData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addInventoryModal').modal('hide');
                $('#inventoryForm')[0].reset();
                loadInventory();
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

