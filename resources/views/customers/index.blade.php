@extends('layouts.app')

@section('title', 'Customers - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Customers</h1>
            <p class="text-muted mb-0">Manage customers</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            <i class="bi bi-plus-circle me-2"></i>New Customer
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showSearch' => true
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="customersTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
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

<!-- Add/Edit Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerModalTitle">Add Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="customerForm">
                    <div class="mb-3" id="addCustomerShopSelectContainer" style="display: none;">
                        <label for="addCustomerShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="addCustomerShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3" id="editCustomerShopSelectContainer" style="display: none;">
                        <label for="editCustomerShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="editCustomerShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="customerName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" id="customerPhone" name="phone">
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="customerSubmitBtn">Create Customer</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadCustomers();
    
    $('#customerForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $(this).data('edit-id');
        if (editId) {
            updateCustomer(editId);
        } else {
            createCustomer();
        }
    });
    
    // Reset form when modal is closed
    $('#addCustomerModal').on('hidden.bs.modal', function() {
        $('#customerForm')[0].reset();
        $('#customerForm').removeData('edit-id');
        $('#customerModalTitle').text('Add Customer');
        $('#customerSubmitBtn').text('Create Customer');
    });
    
    // Show/hide shop selector when modal is shown
    $('#addCustomerModal').on('show.bs.modal', function() {
        if (!$('#customerForm').data('edit-id')) {
            // Only load for create mode
            loadCustomerShopOptions(null, true); // true = for add mode
        }
    });
});

let currentPage = 1;

function loadCustomers(page = 1, filters = {}) {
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
        url: `/api/customers?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderCustomers(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadCustomers(p, filters);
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
    loadCustomers(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadCustomers(1, {});
    updateFilterBadge();
}

function renderCustomers(customers) {
    if (customers.length === 0) {
        $('#customersTable tbody').html('<tr><td colspan="5" class="text-center text-muted py-4">No customers found</td></tr>');
        return;
    }
    
    let html = '';
    customers.forEach(function(customer) {
        html += '<tr>' +
            '<td><strong>' + customer.name + '</strong></td>' +
            '<td>' + (customer.phone || 'N/A') + '</td>' +
            '<td>' + (customer.total_orders || 0) + '</td>' +
            '<td><strong>' + formatCurrency(customer.total_spent || 0) + '</strong></td>' +
            '<td>' +
                '<button class="btn btn-sm btn-outline-primary me-1" onclick="viewCustomer(\'' + customer.id + '\')">' +
                    '<i class="bi bi-eye"></i>' +
                '</button>' +
                '<button class="btn btn-sm btn-outline-warning me-1" onclick="editCustomer(\'' + customer.id + '\')">' +
                    '<i class="bi bi-pencil"></i>' +
                '</button>' +
                '<button class="btn btn-sm btn-outline-danger" onclick="deleteCustomer(\'' + customer.id + '\')">' +
                    '<i class="bi bi-trash"></i>' +
                '</button>' +
            '</td>' +
        '</tr>';
    });
    $('#customersTable tbody').html(html);
}

function createCustomer() {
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
                    shopId = $('#addCustomerShopId').val() || currentFilters?.shop_id;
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
                    name: $('#customerName').val(),
                    phone: $('#customerPhone').val() || null,
                    shop_id: shopId
                };
                
                apiCall({
                    url: '/api/customers',
                    method: 'POST',
                    data: formData,
                    showSuccessToast: true,
                    onSuccess: function(response) {
                        if (response.success) {
                            $('#addCustomerModal').modal('hide');
                            $('#customerForm')[0].reset();
                            loadCustomers();
                        }
                    }
                });
            }
        }
    });
}

function loadCustomerShopOptions(selectedShopId = null, isAddMode = false) {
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
                                    $('#addCustomerShopId').html(html).prop('required', true);
                                    $('#addCustomerShopSelectContainer').show();
                                } else {
                                    $('#editCustomerShopId').html(html).prop('required', true);
                                    $('#editCustomerShopSelectContainer').show();
                                }
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector
                    $('#addCustomerShopSelectContainer').hide();
                    $('#editCustomerShopSelectContainer').hide();
                }
            }
        }
    });
}

function viewCustomer(id) {
    window.location.href = '/dashboard/customers/' + id;
}

function editCustomer(id) {
    // Load customer data
    apiCall({
        url: `/api/customers/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const customer = response.data;
                // Populate form
                $('#customerName').val(customer.name);
                $('#customerPhone').val(customer.phone || '');
                
                // Load shop options and set current shop
                loadCustomerShopOptions(customer.shop_id, false);
                
                // Change modal title and button
                $('#customerModalTitle').text('Edit Customer');
                $('#customerSubmitBtn').text('Update Customer');
                
                // Store edit mode
                $('#customerForm').data('edit-id', id);
                
                // Show modal
                $('#addCustomerModal').modal('show');
            }
        }
    });
}

function updateCustomer(id) {
    // Get shop_id - from selector if admin, otherwise from existing customer
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#editCustomerShopId').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                    updateCustomerWithShopId(id, shopId);
                } else {
                    // Get shop_id from existing customer
                    apiCall({
                        url: `/api/customers/${id}`,
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                shopId = response.data.shop_id;
                                if (!shopId) {
                                    Toast.error('Shop ID is missing. Please contact administrator.');
                                    return;
                                }
                                updateCustomerWithShopId(id, shopId);
                            }
                        }
                    });
                }
            }
        }
    });
}

function updateCustomerWithShopId(id, shopId) {
    
    const customerData = {
        name: $('#customerName').val(),
        shop_id: shopId,
        phone: $('#customerPhone').val() || null
    };
    
    apiCall({
        url: `/api/customers/${id}`,
        method: 'PUT',
        data: customerData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addCustomerModal').modal('hide');
                loadCustomers();
            }
        }
    });
}

function deleteCustomer(id) {
    if (!confirm('Are you sure you want to delete this customer?')) {
        return;
    }
    
    apiCall({
        url: `/api/customers/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadCustomers();
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

