@extends('layouts.app')

@section('title', 'New Item - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">New Item</h1>
            <p class="text-muted mb-0">Create a new product item</p>
        </div>
        <a href="{{ route('dashboard.items.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form id="itemForm">
                        <div class="mb-3">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select class="form-select" name="category_id" required>
                                <option value="">Select Category</option>
                            </select>
                        </div>
                        <div class="mb-3" id="shopsSelectContainer">
                            <label class="form-label">Shops *</label>
                            <select class="form-select" name="shop_ids[]" id="shopIdsSelect" multiple required>
                                <option value="">Select Shops</option>
                            </select>
                            <small class="text-muted">Hold Ctrl/Cmd to select multiple shops. This item will be available in all selected shops.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price *</label>
                                <input type="number" step="0.01" class="form-control" name="price" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cost</label>
                                <input type="number" step="0.01" class="form-control" name="cost">
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="has_variants" id="hasVariants">
                                <label class="form-check-label" for="hasVariants">
                                    Has Variants
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Create Item
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadCategories();
    loadShops();
    
    $('#itemForm').on('submit', function(e) {
        e.preventDefault();
        createItem();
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
                                const shops = response.data.data || [];
                                let html = '';
                                shops.forEach(function(shop) {
                                    html += `<option value="${shop.id}">${shop.name}</option>`;
                                });
                                $('#shopIdsSelect').html(html);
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
                                    $('#shopIdsSelect').html(`<option value="${shop.id}" selected>${shop.name}</option>`);
                                    $('#shopIdsSelect').prop('disabled', true); // Disable for non-admin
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
                $('#shopIdsSelect').html(`<option value="${shopId}" selected>My Shop</option>`);
                $('#shopIdsSelect').prop('disabled', true);
            }
        }
    });
}

function loadCategories() {
    apiCall({
        url: '/api/categories',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const categories = response.data.data || [];
                let html = '<option value="">Select Category</option>';
                categories.forEach(function(category) {
                    html += `<option value="${category.id}">${category.name}</option>`;
                });
                $('select[name="category_id"]').html(html);
            }
        }
    });
}

function createItem() {
    const selectedShopIds = $('#shopIdsSelect').val() || [];
    
    if (selectedShopIds.length === 0) {
        Toast.error('Please select at least one shop');
        return;
    }
    
    const formData = {
        name: $('input[name="name"]').val(),
        category_id: $('select[name="category_id"]').val(),
        description: $('textarea[name="description"]').val(),
        price: $('input[name="price"]').val(),
        cost: $('input[name="cost"]').val(),
        has_variants: $('#hasVariants').is(':checked'),
        shop_id: selectedShopIds[0], // Primary shop (first selected)
        shop_ids: selectedShopIds // All selected shops
    };
    
    apiCall({
        url: '/api/items',
        method: 'POST',
        data: formData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                window.location.href = '/dashboard/items';
            }
        }
    });
}
</script>
@endpush
@endsection

