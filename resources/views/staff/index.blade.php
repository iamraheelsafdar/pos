@extends('layouts.app')

@section('title', 'Staff - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Staff</h1>
            <p class="text-muted mb-0">Manage staff members</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
            <i class="bi bi-plus-circle me-2"></i>New Staff
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showSearch' => true,
        'customFilters' => [
            ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => [
                'waiter' => 'Waiter',
                'chef' => 'Chef',
                'manager' => 'Manager',
                'other' => 'Other'
            ]]
        ]
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="staffTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Salary Type</th>
                            <th>Salary Amount</th>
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

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStaffModalLabel">New Staff</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="staffForm">
                <input type="hidden" id="staffEditId">
                <div class="modal-body">
                    <div class="mb-3" id="addStaffShopSelectContainer" style="display: none;">
                        <label for="addStaffShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="addStaffShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3" id="editStaffShopSelectContainer" style="display: none;">
                        <label for="editStaffShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="editStaffShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="staffName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone *</label>
                        <input type="text" class="form-control" id="staffPhone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <input type="text" class="form-control" id="staffRole" placeholder="e.g., Waiter, Cook, Manager" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Salary Type *</label>
                        <select class="form-select" id="staffSalaryType" required>
                            <option value="monthly">Monthly</option>
                            <option value="hourly">Hourly</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Salary Amount *</label>
                        <input type="number" step="0.01" class="form-control" id="staffSalaryAmount" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="staffSubmitBtn">Create Staff</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadStaff();
    
    $('#staffForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $('#staffEditId').val();
        if (editId) {
            updateStaff();
        } else {
            createStaff();
        }
    });
    
    $('#addStaffModal').on('hidden.bs.modal', function() {
        $('#staffForm')[0].reset();
        $('#staffEditId').val('');
        $('#addStaffModalLabel').text('New Staff');
        $('#staffSubmitBtn').text('Create Staff');
    });
    
    // Show/hide shop selector when modal is shown
    $('#addStaffModal').on('show.bs.modal', function() {
        if (!$('#staffEditId').val()) {
            // Only load for create mode
            loadStaffShopOptions(null, true); // true = for add mode
        }
    });
});

let currentPage = 1;

function loadStaff(page = 1, filters = {}) {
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
        url: `/api/staff?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderStaff(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadStaff(p, filters);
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
    loadStaff(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadStaff(1, {});
    updateFilterBadge();
}

function renderStaff(staff) {
    if (staff.length === 0) {
        $('#staffTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No staff found</td></tr>');
        return;
    }
    
    let html = '';
    staff.forEach(function(member) {
        html += `
            <tr>
                <td><strong>${member.name}</strong></td>
                <td>${member.phone}</td>
                <td><span class="badge bg-info">${member.role}</span></td>
                <td>${member.salary_type}</td>
                <td><strong>${formatCurrency(member.salary_amount || 0)}</strong></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewStaff('${member.id}')" title="View">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editStaff('${member.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteStaff('${member.id}')" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#staffTable tbody').html(html);
}

function viewStaff(id) {
    window.location.href = '/dashboard/staff/' + id;
}

function editStaff(id) {
    apiCall({
        url: `/api/staff/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const member = response.data;
                $('#staffEditId').val(member.id);
                $('#staffName').val(member.name);
                $('#staffPhone').val(member.phone);
                $('#staffRole').val(member.role);
                $('#staffSalaryType').val(member.salary_type);
                $('#staffSalaryAmount').val(member.salary_amount);
                
                // Load shop options and set current shop
                loadStaffShopOptions(member.shop_id, false);
                
                $('#addStaffModalLabel').text('Edit Staff');
                $('#staffSubmitBtn').text('Update Staff');
                $('#addStaffModal').modal('show');
            }
        }
    });
}

function deleteStaff(id) {
    if (!confirm('Are you sure you want to delete this staff member?')) {
        return;
    }
    
    apiCall({
        url: `/api/staff/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadStaff(currentPage);
            }
        }
    });
}

function createStaff() {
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
                    shopId = $('#addStaffShopId').val() || currentFilters?.shop_id;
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
                
                createStaffWithShopId(shopId);
            }
        }
    });
}

function loadStaffShopOptions(selectedShopId = null, isAddMode = false) {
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
                                    $('#addStaffShopId').html(html).prop('required', true);
                                    $('#addStaffShopSelectContainer').show();
                                } else {
                                    $('#editStaffShopId').html(html).prop('required', true);
                                    $('#editStaffShopSelectContainer').show();
                                }
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector
                    $('#addStaffShopSelectContainer').hide();
                    $('#editStaffShopSelectContainer').hide();
                }
            }
        }
    });
}

function createStaffWithShopId(shopId) {
    
    const staffData = {
        shop_id: shopId,
        name: $('#staffName').val(),
        phone: $('#staffPhone').val(),
        role: $('#staffRole').val(),
        salary_type: $('#staffSalaryType').val(),
        salary_amount: parseFloat($('#staffSalaryAmount').val())
    };
    
    apiCall({
        url: '/api/staff',
        method: 'POST',
        data: staffData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addStaffModal').modal('hide');
                loadStaff(currentPage);
            }
        }
    });
}

function updateStaff() {
    const staffId = $('#staffEditId').val();
    
    // Get shop_id - from selector if admin, otherwise from existing staff
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#editStaffShopId').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                    updateStaffWithShopId(staffId, shopId);
                } else {
                    // Get shop_id from existing staff
                    apiCall({
                        url: `/api/staff/${staffId}`,
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                shopId = response.data.shop_id;
                                if (!shopId) {
                                    Toast.error('Shop ID is missing. Please contact administrator.');
                                    return;
                                }
                                updateStaffWithShopId(staffId, shopId);
                            }
                        }
                    });
                }
            }
        }
    });
}

function updateStaffWithShopId(staffId, shopId) {
    
    const staffData = {
        shop_id: shopId,
        name: $('#staffName').val(),
        phone: $('#staffPhone').val(),
        role: $('#staffRole').val(),
        salary_type: $('#staffSalaryType').val(),
        salary_amount: parseFloat($('#staffSalaryAmount').val())
    };
    
    apiCall({
        url: `/api/staff/${staffId}`,
        method: 'PUT',
        data: staffData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addStaffModal').modal('hide');
                loadStaff(currentPage);
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

