@extends('layouts.app')

@section('title', 'Item Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Item Details</h1>
        </div>
        <a href="{{ route('dashboard.items.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" id="itemTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">
                <i class="bi bi-info-circle me-2"></i>Details
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="variants-tab" data-bs-toggle="tab" data-bs-target="#variants" type="button" role="tab">
                <i class="bi bi-collection me-2"></i>Variants
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="ingredients-tab" data-bs-toggle="tab" data-bs-target="#ingredients" type="button" role="tab">
                <i class="bi bi-list-ul me-2"></i>Ingredients
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="itemTabContent">
        <!-- Details Tab -->
        <div class="tab-pane fade show active" id="details" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div id="itemDetails" class="text-center text-muted py-4">
                        <div class="spinner-border" role="status"></div>
                        <p class="mt-2">Loading item details...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variants Tab -->
        <div class="tab-pane fade" id="variants" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Item Variants</h5>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addVariantModal">
                        <i class="bi bi-plus-circle me-1"></i>Add Variant
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="variantsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Cost</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                        Loading variants...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ingredients Tab -->
        <div class="tab-pane fade" id="ingredients" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Item Ingredients</h5>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addIngredientModal">
                        <i class="bi bi-plus-circle me-1"></i>Add Ingredient
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="ingredientsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Inventory Item</th>
                                    <th>Quantity Used</th>
                                    <th>Unit</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                        Loading ingredients...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Variant Modal -->
<div class="modal fade" id="addVariantModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="variantModalTitle">Add Variant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="variantForm">
                <input type="hidden" id="variantId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Variant Name *</label>
                        <input type="text" class="form-control" id="variantName" placeholder="e.g., Small, Medium, Large" required>
                        <small class="text-muted">Name of this variant (e.g., Small, Medium, Large, Regular, Double)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="variantPrice" placeholder="0.00">
                        <small class="text-muted">Selling price for this variant (optional)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cost</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="variantCost" placeholder="0.00">
                        <small class="text-muted">Cost price for this variant (optional)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add/Edit Ingredient Modal -->
<div class="modal fade" id="addIngredientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ingredientModalTitle">Add Ingredient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="ingredientForm">
                <input type="hidden" id="ingredientId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Inventory Item *</label>
                        <select class="form-select" id="inventoryItemSelect" required>
                            <option value="">Select Inventory Item</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity Used *</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="quantityUsed" required>
                        <small class="text-muted">Amount of this inventory item needed per unit of menu item</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentItemId = '{{ $id }}';
let inventoryItems = [];
let itemIngredients = [];
let itemVariants = [];

waitForDependencies(function() {
    loadItemDetails(currentItemId);
    loadInventoryItems();
    loadItemIngredients();
    loadItemVariants();
    
    $('#variantForm').on('submit', function(e) {
        e.preventDefault();
        const variantId = $('#variantId').val();
        if (variantId) {
            updateVariant(variantId);
        } else {
            createVariant();
        }
    });
    
    $('#addVariantModal').on('hidden.bs.modal', function() {
        $('#variantForm')[0].reset();
        $('#variantId').val('');
        $('#variantModalTitle').text('Add Variant');
    });
    
    $('#ingredientForm').on('submit', function(e) {
        e.preventDefault();
        const ingredientId = $('#ingredientId').val();
        if (ingredientId) {
            updateIngredient(ingredientId);
        } else {
            createIngredient();
        }
    });
    
    $('#addIngredientModal').on('hidden.bs.modal', function() {
        $('#ingredientForm')[0].reset();
        $('#ingredientId').val('');
        $('#ingredientModalTitle').text('Add Ingredient');
    });
});

function loadItemDetails(itemId) {
    apiCall({
        url: `/api/items/${itemId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderItemDetails(response.data);
            }
        }
    });
}

function renderItemDetails(item) {
    const html = `
        <div class="text-start">
            <h4>${item.name}</h4>
            <p class="text-muted">${item.description || 'No description'}</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <p><strong>Category:</strong> ${item.category?.name || 'N/A'}</p>
                    <p><strong>Price:</strong> <span class="text-success fs-5">${formatCurrency(item.price || 0)}</span></p>
                    <p><strong>Cost:</strong> ${formatCurrency(item.cost || 0)}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Has Variants:</strong> ${item.has_variants ? 'Yes' : 'No'}</p>
                </div>
            </div>
        </div>
    `;
    $('#itemDetails').html(html);
}

function loadInventoryItems() {
    apiCall({
        url: '/api/inventory?per_page=1000',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                inventoryItems = response.data.data || [];
                renderInventoryOptions();
            }
        }
    });
}

function renderInventoryOptions() {
    let html = '<option value="">Select Inventory Item</option>';
    inventoryItems.forEach(function(item) {
        html += `<option value="${item.id}">${item.name} (${item.unit})</option>`;
    });
    $('#inventoryItemSelect').html(html);
}

function loadItemVariants() {
    apiCall({
        url: `/api/items/${currentItemId}/variants`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                itemVariants = response.data || [];
                renderVariants();
            }
        }
    });
}

function renderVariants() {
    if (itemVariants.length === 0) {
        $('#variantsTable tbody').html('<tr><td colspan="4" class="text-center text-muted py-4">No variants added. Click "Add Variant" to create variants for this item.</td></tr>');
        return;
    }
    
    let html = '';
    itemVariants.forEach(function(variant) {
        html += `
            <tr>
                <td><strong>${variant.name}</strong></td>
                <td>${formatCurrency(variant.price || 0)}</td>
                <td>${formatCurrency(variant.cost || 0)}</td>
                <td>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editVariant('${variant.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteVariant('${variant.id}')" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#variantsTable tbody').html(html);
}

function createVariant() {
    const data = {
        item_id: currentItemId,
        name: $('#variantName').val(),
        price: $('#variantPrice').val() ? parseFloat($('#variantPrice').val()) : null,
        cost: $('#variantCost').val() ? parseFloat($('#variantCost').val()) : null
    };
    
    apiCall({
        url: '/api/item-variants',
        method: 'POST',
        data: data,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addVariantModal').modal('hide');
                loadItemVariants();
            }
        }
    });
}

function editVariant(id) {
    const variant = itemVariants.find(v => v.id === id);
    if (!variant) return;
    
    $('#variantId').val(variant.id);
    $('#variantName').val(variant.name);
    $('#variantPrice').val(variant.price || '');
    $('#variantCost').val(variant.cost || '');
    $('#variantModalTitle').text('Edit Variant');
    $('#addVariantModal').modal('show');
}

function updateVariant(id) {
    const data = {
        name: $('#variantName').val(),
        price: $('#variantPrice').val() ? parseFloat($('#variantPrice').val()) : null,
        cost: $('#variantCost').val() ? parseFloat($('#variantCost').val()) : null
    };
    
    apiCall({
        url: `/api/item-variants/${id}`,
        method: 'PUT',
        data: data,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addVariantModal').modal('hide');
                loadItemVariants();
            }
        }
    });
}

function deleteVariant(id) {
    if (!confirm('Are you sure you want to delete this variant?')) {
        return;
    }
    
    apiCall({
        url: `/api/item-variants/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadItemVariants();
            }
        }
    });
}

function loadItemIngredients() {
    apiCall({
        url: `/api/item-ingredients?item_id=${currentItemId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                itemIngredients = response.data.data || [];
                renderIngredients();
            }
        }
    });
}

function renderIngredients() {
    if (itemIngredients.length === 0) {
        $('#ingredientsTable tbody').html('<tr><td colspan="4" class="text-center text-muted py-4">No ingredients added. Click "Add Ingredient" to link inventory items.</td></tr>');
        return;
    }
    
    let html = '';
    itemIngredients.forEach(function(ingredient) {
        // Try to get inventory item from loaded relationship first, then fallback to local array
        const inventoryItem = ingredient.inventory_item || inventoryItems.find(i => i.id === ingredient.inventory_item_id);
        html += `
            <tr>
                <td><strong>${inventoryItem?.name || 'N/A'}</strong></td>
                <td>${parseFloat(ingredient.quantity_used || 0).toFixed(2)}</td>
                <td>${inventoryItem?.unit || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editIngredient('${ingredient.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteIngredient('${ingredient.id}')" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#ingredientsTable tbody').html(html);
}

function createIngredient() {
    const data = {
        item_id: currentItemId,
        inventory_item_id: $('#inventoryItemSelect').val(),
        quantity_used: parseFloat($('#quantityUsed').val())
    };
    
    apiCall({
        url: '/api/item-ingredients',
        method: 'POST',
        data: data,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addIngredientModal').modal('hide');
                loadItemIngredients();
            }
        }
    });
}

function editIngredient(id) {
    const ingredient = itemIngredients.find(i => i.id === id);
    if (!ingredient) return;
    
    $('#ingredientId').val(ingredient.id);
    $('#inventoryItemSelect').val(ingredient.inventory_item_id);
    $('#quantityUsed').val(ingredient.quantity_used);
    $('#ingredientModalTitle').text('Edit Ingredient');
    $('#addIngredientModal').modal('show');
}

function updateIngredient(id) {
    const data = {
        inventory_item_id: $('#inventoryItemSelect').val(),
        quantity_used: parseFloat($('#quantityUsed').val())
    };
    
    apiCall({
        url: `/api/item-ingredients/${id}`,
        method: 'PUT',
        data: data,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addIngredientModal').modal('hide');
                loadItemIngredients();
            }
        }
    });
}

function deleteIngredient(id) {
    if (!confirm('Are you sure you want to remove this ingredient?')) {
        return;
    }
    
    apiCall({
        url: `/api/item-ingredients/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadItemIngredients();
            }
        }
    });
}
</script>
@endpush
@endsection

