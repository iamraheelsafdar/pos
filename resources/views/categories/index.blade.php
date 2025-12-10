@extends('layouts.app')

@section('title', 'Categories - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Categories</h1>
            <p class="text-muted mb-0">Manage product categories</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-circle me-2"></i>New Category
        </button>
    </div>

    <div class="row g-3" id="categoriesList">
        <div class="col-12 text-center text-muted py-4">
            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
            Loading...
        </div>
    </div>
    <div id="paginationContainer" class="mt-3"></div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="categoryForm">
                    <div class="mb-3" id="addCategoryShopSelectContainer" style="display: none;">
                        <label class="form-label">Shop *</label>
                        <select class="form-select" id="addCategoryShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3" id="editCategoryShopSelectContainer" style="display: none;">
                        <label class="form-label">Shop *</label>
                        <select class="form-select" id="editCategoryShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Category</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadCategories();
    
    $('#categoryForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $(this).data('edit-id');
        if (editId) {
            updateCategory(editId);
        } else {
            createCategory();
        }
    });
    
    // Reset form when modal is closed
    $('#addCategoryModal').on('hidden.bs.modal', function() {
        $('#categoryForm')[0].reset();
        $('#categoryForm').removeData('edit-id');
        $('#addCategoryModal .modal-title').text('Add Category');
        $('#categoryForm button[type="submit"]').text('Create Category');
    });
    
    // Show/hide shop selector when modal is shown
    $('#addCategoryModal').on('show.bs.modal', function() {
        if (!$('#categoryForm').data('edit-id')) {
            // Only load for create mode
            loadCategoryShopOptions(null, true); // true = for add mode
        }
    });
});

let currentPage = 1;

function loadCategories(page = 1) {
    currentPage = page;
    
    apiCall({
        url: `/api/categories?page=${page}&per_page=15${getShopFilter()}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderCategories(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, loadCategories);
                }
            }
        }
    });
}

function renderCategories(categories) {
    if (categories.length === 0) {
        $('#categoriesList').html('<div class="col-12 text-center text-muted py-4">No categories found</div>');
        return;
    }
    
    let html = '';
    categories.forEach(function(category) {
        html += '<div class="col-md-4">' +
            '<div class="card border-0 shadow-sm">' +
                '<div class="card-body">' +
                    '<div class="d-flex justify-content-between align-items-start mb-2">' +
                        '<div>' +
                            '<h5 class="card-title mb-1">' + category.name + '</h5>' +
                            '<p class="text-muted small mb-0">' + (category.items_count || 0) + ' items</p>' +
                        '</div>' +
                        '<div class="btn-group">' +
                            '<button class="btn btn-sm btn-outline-primary" onclick="editCategory(\'' + category.id + '\', \'' + category.name.replace(/'/g, "\\'") + '\')" title="Edit">' +
                                '<i class="bi bi-pencil"></i>' +
                            '</button>' +
                            '<button class="btn btn-sm btn-outline-danger" onclick="deleteCategory(\'' + category.id + '\')" title="Delete">' +
                                '<i class="bi bi-trash"></i>' +
                            '</button>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</div>';
    });
    $('#categoriesList').html(html);
}

function createCategory() {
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
                    // For admin, get from shop selector or filter
                    shopId = $('#addCategoryShopId').val() || currentFilters?.shop_id;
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
                
                const formData = {
                    name: $('input[name="name"]').val(),
                    shop_id: shopId
                };
                
                apiCall({
                    url: '/api/categories',
                    method: 'POST',
                    data: formData,
                    showSuccessToast: true,
                    onSuccess: function(response) {
                        if (response.success) {
                            $('#addCategoryModal').modal('hide');
                            $('#categoryForm')[0].reset();
                            loadCategories();
                        }
                    }
                });
            }
        }
    });
}

function editCategory(id, name) {
    // Load category data
    apiCall({
        url: `/api/categories/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const category = response.data;
                // Populate form
                $('input[name="name"]').val(category.name);
                
                // Load shop options and set current shop
                loadCategoryShopOptions(category.shop_id);
                
                // Change modal title and button
                $('#addCategoryModal .modal-title').text('Edit Category');
                $('#categoryForm button[type="submit"]').text('Update Category');
                
                // Store edit mode
                $('#categoryForm').data('edit-id', id);
                
                // Show modal
                $('#addCategoryModal').modal('show');
            }
        }
    });
}

function loadCategoryShopOptions(selectedShopId = null, isAddMode = false) {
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
                                if (isAddMode) {
                                    $('#addCategoryShopId').html(html).prop('required', true);
                                    $('#addCategoryShopSelectContainer').show();
                                } else {
                                    $('#editCategoryShopId').html(html).prop('required', true);
                                    $('#editCategoryShopSelectContainer').show();
                                }
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector
                    $('#addCategoryShopSelectContainer').hide();
                    $('#editCategoryShopSelectContainer').hide();
                }
            }
        }
    });
}

function updateCategory(id) {
    // Get shop_id - from selector if admin, otherwise from existing category
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#editCategoryShopId').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                    updateCategoryWithShopId(id, shopId);
                } else {
                    // Get shop_id from existing category
                    apiCall({
                        url: `/api/categories/${id}`,
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                shopId = response.data.shop_id;
                                if (!shopId) {
                                    Toast.error('Shop ID is missing. Please contact administrator.');
                                    return;
                                }
                                updateCategoryWithShopId(id, shopId);
                            }
                        }
                    });
                }
            }
        }
    });
}

function updateCategoryWithShopId(id, shopId) {
    const categoryData = {
        name: $('input[name="name"]').val(),
        shop_id: shopId
    };
    
    apiCall({
        url: `/api/categories/${id}`,
        method: 'PUT',
        data: categoryData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addCategoryModal').modal('hide');
                loadCategories();
            }
        }
    });
}

function deleteCategory(id) {
    if (!confirm('Are you sure you want to delete this category? This action cannot be undone.')) {
        return;
    }
    
    apiCall({
        url: `/api/categories/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadCategories();
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

