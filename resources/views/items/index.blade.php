@extends('layouts.app')

@section('title', 'Items - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Items</h1>
            <p class="text-muted mb-0">Manage products and items</p>
        </div>
        <a href="{{ route('dashboard.items.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>New Item
        </a>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showSearch' => true,
        'customFilters' => [
            ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'options' => []]
        ]
    ])
    

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Cost</th>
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
        </div>
    </div>
    <div id="paginationContainer"></div>
    @include('partials.pagination')
</div>

<!-- Edit Item Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editItemForm">
                <div class="modal-body">
                    <input type="hidden" id="editItemId">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="editItemName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" id="editItemCategory" required>
                            <option value="">Select Category</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="editItemDescription" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price *</label>
                            <input type="number" step="0.01" class="form-control" id="editItemPrice" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cost</label>
                            <input type="number" step="0.01" class="form-control" id="editItemCost">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="editItemHasVariants">
                            <label class="form-check-label" for="editItemHasVariants">
                                Has Variants
                            </label>
                        </div>
                    </div>
                    <div class="mb-3" id="editShopsSelectContainer">
                        <label class="form-label">Shops *</label>
                        <select class="form-select" id="editShopIdsSelect" multiple required>
                            <option value="">Select Shops</option>
                        </select>
                        <small class="text-muted">Hold Ctrl/Cmd to select multiple shops. This item will be available in all selected shops.</small>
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
</div>

@push('scripts')
<script>
let currentPage = 1;
let categories = [];
let shops = [];

waitForDependencies(function() {
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }
    
    loadCategories();
    loadShops();
    loadItems(1);
    
    $('#editItemForm').on('submit', function(e) {
        e.preventDefault();
        updateItem();
    });
    
    $('#editItemModal').on('hidden.bs.modal', function() {
        $('#editItemForm')[0].reset();
        if ($('#editShopIdsSelect').length) {
            $('#editShopIdsSelect').val([]);
        }
    });
});

function loadShops() {
    // Get user to check if admin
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
                                shops = response.data.data || [];
                                renderShopOptions('#editShopIdsSelect', shops);
                            }
                        }
                    });
                } else {
                    // Non-admin: only show their shop
                    const shopId = user.shop_id || user.shop?.id;
                    if (shopId) {
                        apiCall({
                            url: `/api/shops/${shopId}`,
                            method: 'GET',
                            onSuccess: function(response) {
                                if (response.success && response.data) {
                                    const shop = response.data;
                                    shops = [shop];
                                    renderShopOptions('#editShopIdsSelect', shops);
                                    $('#editShopIdsSelect').prop('disabled', true); // Disable for non-admin
                                }
                            }
                        });
                    }
                }
            }
        },
        onError: function() {
            // Fallback: use current user's shop
            const user = @json(auth()->user());
            const shopId = user?.shop_id;
            if (shopId) {
                shops = [{id: shopId, name: 'My Shop'}];
                renderShopOptions('#editShopIdsSelect', shops);
                $('#editShopIdsSelect').prop('disabled', true);
            }
        }
    });
}

function renderShopOptions(selector, shopsList) {
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }
    let html = '';
    shopsList.forEach(function(shop) {
        html += `<option value="${shop.id}">${shop.name}</option>`;
    });
    $(selector).html(html);
}

function loadCategories() {
    apiCall({
        url: '/api/categories',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                categories = response.data.data || [];
                renderCategoryOptions('#editItemCategory', categories);
                // Also populate filter dropdown
                renderCategoryOptions('#filterCategoryid', categories);
            }
        }
    });
}

function renderCategoryOptions(selector, cats) {
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }
    let html = '<option value="">Select Category</option>';
    cats.forEach(function(cat) {
        html += `<option value="${cat.id}">${cat.name}</option>`;
    });
    $(selector).html(html);
}

function loadItems(page = 1, filters = {}) {
    currentPage = page;
    
    // Build query string with filters
    let queryParams = `page=${page}&per_page=15`;
    
    // Add shop filter if user is not admin
    const shopFilter = getShopFilter();
    if (shopFilter) {
        queryParams += shopFilter;
    }
    
    // Add custom filters
    if (filters && Object.keys(filters).length > 0) {
        Object.keys(filters).forEach(key => {
            if (filters[key]) {
                queryParams += `&${key}=${encodeURIComponent(filters[key])}`;
            }
        });
    }
    
    apiCall({
        url: `/api/items?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderItems(response.data.data || []);
                // Pagination can be in meta or pagination key
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadItems(p, filters);
                    });
                }
            }
        },
        onError: function() {
            if (typeof $ !== 'undefined') {
                $('#itemsTable tbody').html('<tr><td colspan="6" class="text-center text-danger py-4">Error loading items</td></tr>');
            }
        }
    });
}

// Override applyFilters to use loadItems
function applyFilters(event) {
    if (event) event.preventDefault();
    
    const formData = new FormData(document.getElementById('filterForm'));
    currentFilters = {};
    
    for (let [key, value] of formData.entries()) {
        if (value && value.trim() !== '') {
            currentFilters[key] = value.trim();
        }
    }
    
    loadItems(1, currentFilters);
    updateFilterBadge();
}

// Override clearFilters
function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadItems(1, {});
    updateFilterBadge();
}

function renderItems(items) {
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }
    if (items.length === 0) {
        $('#itemsTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No items found</td></tr>');
        return;
    }
    
    let html = '';
    items.forEach(function(item) {
        html += `
            <tr>
                <td><strong>${item.name}</strong></td>
                <td>${item.category?.name || 'N/A'}</td>
                <td><strong class="text-success">${formatCurrency(item.price || 0)}</strong></td>
                <td>${formatCurrency(item.cost || 0)}</td>
                <td><span class="badge bg-success">Active</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewItem('${item.id}')" title="View">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editItem('${item.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteItem('${item.id}')" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#itemsTable tbody').html(html);
}

function viewItem(id) {
    window.location.href = '/dashboard/items/' + id;
}

function editItem(id) {
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }
    apiCall({
        url: `/api/items/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const item = response.data;
                $('#editItemId').val(item.id);
                $('#editItemName').val(item.name);
                $('#editItemDescription').val(item.description || '');
                $('#editItemPrice').val(item.price);
                $('#editItemCost').val(item.cost || '');
                $('#editItemHasVariants').prop('checked', item.has_variants || false);
                
                // Set category
                renderCategoryOptions('#editItemCategory', categories);
                $('#editItemCategory').val(item.category_id || '');
                
                // Set shops - use shops array if available, otherwise use shop_id
                const shopIds = item.shops && item.shops.length > 0 
                    ? item.shops.map(s => s.id) 
                    : (item.shop_id ? [item.shop_id] : []);
                $('#editShopIdsSelect').val(shopIds);
                
                $('#editItemModal').modal('show');
            }
        }
    });
}

function updateItem() {
    const itemId = $('#editItemId').val();
    const selectedShopIds = $('#editShopIdsSelect').val() || [];
    
    if (selectedShopIds.length === 0) {
        Toast.error('Please select at least one shop');
        return;
    }
    
    const itemData = {
        name: $('#editItemName').val(),
        shop_id: selectedShopIds[0], // Primary shop (first selected)
        shop_ids: selectedShopIds, // All selected shops
        category_id: $('#editItemCategory').val(),
        description: $('#editItemDescription').val() || null,
        price: parseFloat($('#editItemPrice').val()),
        cost: $('#editItemCost').val() ? parseFloat($('#editItemCost').val()) : null,
        has_variants: $('#editItemHasVariants').is(':checked') ? true : false
    };
    
    apiCall({
        url: `/api/items/${itemId}`,
        method: 'PUT',
        data: itemData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#editItemModal').modal('hide');
                loadItems(currentPage);
            }
        }
    });
}

function deleteItem(id) {
    if (!confirm('Are you sure you want to delete this item?')) {
        return;
    }
    
    apiCall({
        url: `/api/items/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadItems(currentPage);
            }
        }
    });
}
</script>
@endpush

@push('styles')
<style>
    #paginationContainer {
        position: relative;
        z-index: 1;
    }
</style>
@endpush
@endsection

