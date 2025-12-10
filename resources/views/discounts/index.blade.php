@extends('layouts.app')

@section('title', 'Discounts - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Discounts</h1>
            <p class="text-muted mb-0">Manage discounts and promotions</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDiscountModal">
            <i class="bi bi-plus-circle me-2"></i>New Discount
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showShopFilter' => true,
        'showIsActiveFilter' => true,
        'showDateRange' => true,
        'showSearch' => true
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="discountsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Value</th>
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

<!-- Add Discount Modal -->
<div class="modal fade" id="addDiscountModal" tabindex="-1" aria-labelledby="addDiscountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDiscountModalLabel">New Discount</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="discountForm">
                <div class="modal-body">
                    <div class="mb-3" id="addDiscountShopSelectContainer" style="display: none;">
                        <label for="addDiscountShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="addDiscountShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="discountCode" class="form-label">Code *</label>
                            <input type="text" class="form-control" id="discountCode" name="code" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="discountName" class="form-label">Name *</label>
                            <input type="text" class="form-control" id="discountName" name="name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="discountType" class="form-label">Type *</label>
                            <select class="form-select" id="discountType" name="type" required>
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed Amount</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="discountValue" class="form-label">Value *</label>
                            <input type="number" step="0.01" class="form-control" id="discountValue" name="value" min="0" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="minPurchase" class="form-label">Min Purchase</label>
                            <input type="number" step="0.01" class="form-control" id="minPurchase" name="min_purchase" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="maxDiscount" class="form-label">Max Discount</label>
                            <input type="number" step="0.01" class="form-control" id="maxDiscount" name="max_discount" min="0">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="startDate" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="startDate" name="start_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="endDate" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="endDate" name="end_date">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="usageLimit" class="form-label">Usage Limit</label>
                        <input type="number" class="form-control" id="usageLimit" name="usage_limit" min="1">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="discountActive" name="is_active" checked>
                            <label class="form-check-label" for="discountActive">
                                Active
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Discount</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadDiscounts();
    loadDiscountShopOptions();
    
    $('#discountForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $(this).data('edit-id');
        if (editId) {
            updateDiscount(editId);
        } else {
            createDiscount();
        }
    });
    
    // Reset form when modal is closed
    $('#addDiscountModal').on('hidden.bs.modal', function() {
        $('#discountForm')[0].reset();
        $('#discountForm').removeData('edit-id');
        $('#addDiscountModalLabel').text('New Discount');
        $('#discountForm button[type="submit"]').text('Create Discount');
        // Reset discount type to default
        $('#discountType').val('percentage');
    });
    
    // Show/hide shop selector when modal is shown
    $('#addDiscountModal').on('show.bs.modal', function() {
        loadDiscountShopOptions();
        // Ensure discount type dropdown is visible and has options
        if ($('#discountType option').length < 2) {
            $('#discountType').html('<option value="percentage">Percentage</option><option value="fixed">Fixed Amount</option>');
        }
    });
});

function loadDiscountShopOptions(selectedShopId = null) {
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
                                $('#addDiscountShopId').html(html).prop('required', true);
                                $('#addDiscountShopSelectContainer').show();
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector, use their shop
                    $('#addDiscountShopSelectContainer').hide();
                }
            }
        }
    });
}

let currentPage = 1;

function loadDiscounts(page = 1, filters = {}) {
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
        url: `/api/discounts?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderDiscounts(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadDiscounts(p, filters);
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
    loadDiscounts(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadDiscounts(1, {});
    updateFilterBadge();
}

function renderDiscounts(discounts) {
    if (discounts.length === 0) {
        $('#discountsTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No discounts found</td></tr>');
        return;
    }
    
    let html = '';
    discounts.forEach(function(discount) {
        const valueText = discount.type === 'percentage' ? `${discount.value}%` : formatCurrency(discount.value);
        const statusClass = discount.is_active ? 'success' : 'secondary';
        html += `
            <tr>
                <td><strong>${discount.code}</strong></td>
                <td>${discount.name}</td>
                <td><span class="badge bg-info">${discount.type}</span></td>
                <td><strong>${valueText}</strong></td>
                <td><span class="badge bg-${statusClass}">${discount.is_active ? 'Active' : 'Inactive'}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewDiscount('${discount.id}')" title="View">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editDiscount('${discount.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteDiscount('${discount.id}')" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#discountsTable tbody').html(html);
}

function createDiscount() {
    // Get user info from API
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
                    shopId = $('#addDiscountShopId').val() || currentFilters?.shop_id;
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
                
                createDiscountWithShopId(shopId);
            }
        },
        onError: function() {
            const user = @json(auth()->user());
            const isAdmin = user && user.role && user.role.name === 'admin';
            let shopId = null;
            
            if (isAdmin) {
                shopId = $('#addDiscountShopId').val() || currentFilters?.shop_id;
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
            
            createDiscountWithShopId(shopId);
        }
    });
}

function createDiscountWithShopId(shopId) {
    const discountData = {
        code: $('#discountCode').val(),
        name: $('#discountName').val(),
        shop_id: shopId,
        type: $('#discountType').val(),
        value: parseFloat($('#discountValue').val()),
        min_purchase: $('#minPurchase').val() ? parseFloat($('#minPurchase').val()) : null,
        max_discount: $('#maxDiscount').val() ? parseFloat($('#maxDiscount').val()) : null,
        start_date: $('#startDate').val() || null,
        end_date: $('#endDate').val() || null,
        usage_limit: $('#usageLimit').val() ? parseInt($('#usageLimit').val()) : null,
        is_active: $('#discountActive').is(':checked') ? true : false
    };
    
    apiCall({
        url: '/api/discounts',
        method: 'POST',
        data: discountData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addDiscountModal').modal('hide');
                $('#discountForm')[0].reset();
                $('#discountActive').prop('checked', true);
                loadDiscounts();
            }
        }
    });
}

function viewDiscount(id) {
    window.location.href = '/dashboard/discounts/' + id;
}

function editDiscount(id) {
    // Load discount data
    apiCall({
        url: `/api/discounts/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const discount = response.data;
                // Ensure discount type dropdown has options
                if ($('#discountType option').length < 2) {
                    $('#discountType').html('<option value="percentage">Percentage</option><option value="fixed">Fixed Amount</option>');
                }
                
                // Populate form
                $('#discountCode').val(discount.code);
                $('#discountName').val(discount.name);
                $('#discountType').val(discount.type || 'percentage');
                $('#discountValue').val(discount.value);
                $('#minPurchase').val(discount.min_purchase || '');
                $('#maxDiscount').val(discount.max_discount || '');
                $('#startDate').val(discount.start_date || '');
                $('#endDate').val(discount.end_date || '');
                $('#usageLimit').val(discount.usage_limit || '');
                $('#discountActive').prop('checked', discount.is_active);
                
                // Load shop options and set current shop
                loadDiscountShopOptions(discount.shop_id);
                
                // Change modal title and button
                $('#addDiscountModalLabel').text('Edit Discount');
                $('#discountForm button[type="submit"]').text('Update Discount');
                
                // Store edit mode
                $('#discountForm').data('edit-id', id);
                
                // Show modal
                $('#addDiscountModal').modal('show');
            }
        }
    });
}

function updateDiscount(id) {
    // Get shop_id - from selector if admin, otherwise from existing discount
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#addDiscountShopId').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                    updateDiscountWithShopId(id, shopId);
                } else {
                    // Get shop_id from existing discount
                    apiCall({
                        url: `/api/discounts/${id}`,
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                shopId = response.data.shop_id;
                                if (!shopId) {
                                    Toast.error('Shop ID is missing. Please contact administrator.');
                                    return;
                                }
                                updateDiscountWithShopId(id, shopId);
                            }
                        }
                    });
                }
            }
        }
    });
}

function updateDiscountWithShopId(id, shopId) {
    const discountData = {
        code: $('#discountCode').val(),
        name: $('#discountName').val(),
        shop_id: shopId,
        type: $('#discountType').val(),
        value: parseFloat($('#discountValue').val()),
        min_purchase: $('#minPurchase').val() ? parseFloat($('#minPurchase').val()) : null,
        max_discount: $('#maxDiscount').val() ? parseFloat($('#maxDiscount').val()) : null,
        start_date: $('#startDate').val() || null,
        end_date: $('#endDate').val() || null,
        usage_limit: $('#usageLimit').val() ? parseInt($('#usageLimit').val()) : null,
        is_active: $('#discountActive').is(':checked') ? true : false
    };
    
    apiCall({
        url: `/api/discounts/${id}`,
        method: 'PUT',
        data: discountData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addDiscountModal').modal('hide');
                loadDiscounts();
            }
        }
    });
}

function deleteDiscount(id) {
    if (!confirm('Are you sure you want to delete this discount?')) {
        return;
    }
    
    apiCall({
        url: `/api/discounts/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadDiscounts();
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

