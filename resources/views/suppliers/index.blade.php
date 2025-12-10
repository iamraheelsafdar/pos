@extends('layouts.app')

@section('title', 'Suppliers - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Suppliers</h1>
            <p class="text-muted mb-0">Manage suppliers</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
            <i class="bi bi-plus-circle me-2"></i>New Supplier
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showIsActiveFilter' => true,
        'showSearch' => true
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="suppliersTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Phone</th>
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

<!-- Add Supplier Modal -->
<div class="modal fade" id="addSupplierModal" tabindex="-1" aria-labelledby="addSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addSupplierModalLabel">New Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="supplierForm">
                <input type="hidden" id="supplierEditId">
                <div class="modal-body">
                    <div class="mb-3" id="addSupplierShopSelectContainer" style="display: none;">
                        <label for="addSupplierShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="addSupplierShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3" id="editSupplierShopSelectContainer" style="display: none;">
                        <label for="editSupplierShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="editSupplierShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="supplierName" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="supplierName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactPerson" class="form-label">Contact Person</label>
                        <input type="text" class="form-control" id="contactPerson" name="contact_person">
                    </div>
                    <div class="mb-3">
                        <label for="supplierEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="supplierEmail" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="supplierPhone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="supplierPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="supplierAddress" class="form-label">Address</label>
                        <textarea class="form-control" id="supplierAddress" name="address" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="supplierNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="supplierNotes" name="notes" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="supplierActive" name="is_active" checked>
                            <label class="form-check-label" for="supplierActive">
                                Active
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="supplierSubmitBtn">Create Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadSuppliers();
    
    $('#supplierForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $('#supplierEditId').val();
        if (editId) {
            updateSupplier();
        } else {
            createSupplier();
        }
    });
    
    $('#addSupplierModal').on('hidden.bs.modal', function() {
        $('#supplierForm')[0].reset();
        $('#supplierEditId').val('');
        $('#supplierActive').prop('checked', true);
        $('#addSupplierModalLabel').text('New Supplier');
        $('#supplierSubmitBtn').text('Create Supplier');
    });
    
    // Show/hide shop selector when modal is shown
    $('#addSupplierModal').on('show.bs.modal', function() {
        if (!$('#supplierEditId').val()) {
            loadSupplierShopOptions(null, true); // true = for add mode
        }
    });
});

let currentPage = 1;

function loadSuppliers(page = 1, filters = {}) {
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
        url: `/api/suppliers?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderSuppliers(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadSuppliers(p, filters);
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
    loadSuppliers(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadSuppliers(1, {});
    updateFilterBadge();
}

function renderSuppliers(suppliers) {
    if (suppliers.length === 0) {
        $('#suppliersTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No suppliers found</td></tr>');
        return;
    }
    
    let html = '';
    suppliers.forEach(function(supplier) {
        const statusClass = supplier.is_active ? 'success' : 'secondary';
        html += `
            <tr>
                <td><strong>${supplier.name}</strong></td>
                <td>${supplier.contact_person || 'N/A'}</td>
                <td>${supplier.email || 'N/A'}</td>
                <td>${supplier.phone || 'N/A'}</td>
                <td><span class="badge bg-${statusClass}">${supplier.is_active ? 'Active' : 'Inactive'}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewSupplier('${supplier.id}')" title="View">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editSupplier('${supplier.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSupplier('${supplier.id}')" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#suppliersTable tbody').html(html);
}

function viewSupplier(id) {
    window.location.href = '/dashboard/suppliers/' + id;
}

function editSupplier(id) {
    apiCall({
        url: `/api/suppliers/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const supplier = response.data;
                $('#supplierEditId').val(supplier.id);
                $('#supplierName').val(supplier.name);
                $('#contactPerson').val(supplier.contact_person || '');
                $('#supplierEmail').val(supplier.email || '');
                $('#supplierPhone').val(supplier.phone || '');
                $('#supplierAddress').val(supplier.address || '');
                $('#supplierNotes').val(supplier.notes || '');
                $('#supplierActive').prop('checked', supplier.is_active || false);
                
                // Load shop options and set current shop
                loadSupplierShopOptions(supplier.shop_id);
                
                $('#addSupplierModalLabel').text('Edit Supplier');
                $('#supplierSubmitBtn').text('Update Supplier');
                $('#addSupplierModal').modal('show');
            }
        }
    });
}

function loadSupplierShopOptions(selectedShopId = null, isAddMode = false) {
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
                                    $('#addSupplierShopId').html(html).prop('required', true);
                                    $('#addSupplierShopSelectContainer').show();
                                } else {
                                    $('#editSupplierShopId').html(html).prop('required', true);
                                    $('#editSupplierShopSelectContainer').show();
                                }
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector
                    $('#addSupplierShopSelectContainer').hide();
                    $('#editSupplierShopSelectContainer').hide();
                }
            }
        }
    });
}

function deleteSupplier(id) {
    if (!confirm('Are you sure you want to delete this supplier?')) {
        return;
    }
    
    apiCall({
        url: `/api/suppliers/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadSuppliers(currentPage);
            }
        }
    });
}

function createSupplier() {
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
                    shopId = $('#addSupplierShopId').val() || currentFilters?.shop_id;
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
                
                createSupplierWithShopId(shopId);
            }
        },
        onError: function() {
            const user = @json(auth()->user());
            const isAdmin = user && user.role && user.role.name === 'admin';
            let shopId = null;
            
            if (isAdmin) {
                const filterShopId = currentFilters?.shop_id;
                if (filterShopId) {
                    shopId = filterShopId;
                } else {
                    Toast.error('Please filter by a shop first, or contact administrator.');
                    return;
                }
            } else {
                shopId = user?.shop_id || user?.shop?.id;
                if (!shopId) {
                    Toast.error('Shop ID is missing. Please contact administrator.');
                    return;
                }
            }
            
            createSupplierWithShopId(shopId);
        }
    });
}

function createSupplierWithShopId(shopId) {
    const supplierData = {
        name: $('#supplierName').val(),
        shop_id: shopId,
        contact_person: $('#contactPerson').val() || null,
        email: $('#supplierEmail').val() || null,
        phone: $('#supplierPhone').val() || null,
        address: $('#supplierAddress').val() || null,
        notes: $('#supplierNotes').val() || null,
        is_active: $('#supplierActive').is(':checked') ? true : false
    };
    
    apiCall({
        url: '/api/suppliers',
        method: 'POST',
        data: supplierData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addSupplierModal').modal('hide');
                loadSuppliers(currentPage);
            }
        }
    });
}

function updateSupplier() {
    const supplierId = $('#supplierEditId').val();
    
    // Get shop_id - from selector if admin, otherwise from existing supplier
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#editSupplierShopId').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                    updateSupplierWithShopId(supplierId, shopId);
                } else {
                    // Get shop_id from existing supplier
                    apiCall({
                        url: `/api/suppliers/${supplierId}`,
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                shopId = response.data.shop_id;
                                if (!shopId) {
                                    Toast.error('Shop ID is missing. Please contact administrator.');
                                    return;
                                }
                                updateSupplierWithShopId(supplierId, shopId);
                            }
                        }
                    });
                }
            }
        }
    });
}

function updateSupplierWithShopId(supplierId, shopId) {
    const supplierData = {
        name: $('#supplierName').val(),
        shop_id: shopId,
        contact_person: $('#contactPerson').val() || null,
        email: $('#supplierEmail').val() || null,
        phone: $('#supplierPhone').val() || null,
        address: $('#supplierAddress').val() || null,
        notes: $('#supplierNotes').val() || null,
        is_active: $('#supplierActive').is(':checked') ? true : false
    };
    
    apiCall({
        url: `/api/suppliers/${supplierId}`,
        method: 'PUT',
        data: supplierData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addSupplierModal').modal('hide');
                loadSuppliers(currentPage);
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

