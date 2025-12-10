@extends('layouts.app')

@section('title', 'Salaries - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Salaries</h1>
            <p class="text-muted mb-0">Manage staff salaries</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSalaryModal">
            <i class="bi bi-plus-circle me-2"></i>New Salary
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showStatusFilter' => true,
        'statusOptions' => [
            'pending' => 'Pending',
            'paid' => 'Paid'
        ],
        'customFilters' => [
            ['name' => 'month', 'label' => 'Month', 'type' => 'date']
        ]
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="salariesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Staff</th>
                            <th>Month</th>
                            <th>Base Salary</th>
                            <th>Bonus</th>
                            <th>Deduction</th>
                            <th>Paid Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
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

<!-- Add Salary Modal -->
<div class="modal fade" id="addSalaryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addSalaryModalLabel">New Salary</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="salaryForm">
                <input type="hidden" id="salaryEditId">
                <div class="modal-body">
                    <div class="mb-3" id="addSalaryShopSelectContainer" style="display: none;">
                        <label for="addSalaryShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="addSalaryShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3" id="editSalaryShopSelectContainer" style="display: none;">
                        <label for="editSalaryShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="editSalaryShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Staff *</label>
                            <select class="form-select" id="salaryStaff" required>
                                <option value="">Select Staff</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Month *</label>
                            <input type="month" class="form-control" id="salaryMonth" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Base Salary *</label>
                            <input type="number" step="0.01" class="form-control" id="salaryBase" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Paid Amount *</label>
                            <input type="number" step="0.01" class="form-control" id="salaryPaid" min="0" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bonus</label>
                            <input type="number" step="0.01" class="form-control" id="salaryBonus" min="0" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Deduction</label>
                            <input type="number" step="0.01" class="form-control" id="salaryDeduction" min="0" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status *</label>
                        <select class="form-select" id="salaryStatus" required>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="salarySubmitBtn">Create Salary</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentPage = 1;
let staffList = [];

waitForDependencies(function() {
    loadSalaries();
    loadStaff();
    
    $('#salaryForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $('#salaryEditId').val();
        if (editId) {
            updateSalary();
        } else {
            createSalary();
        }
    });
    
    $('#addSalaryModal').on('hidden.bs.modal', function() {
        $('#salaryForm')[0].reset();
        $('#salaryEditId').val('');
        $('#addSalaryModalLabel').text('New Salary');
        $('#salarySubmitBtn').text('Create Salary');
        $('#salaryMonth').val(new Date().toISOString().slice(0, 7));
    });
    
    // Show/hide shop selector when modal is shown
    $('#addSalaryModal').on('show.bs.modal', function() {
        if (!$('#salaryEditId').val()) {
            // Only load for create mode
            loadSalaryShopOptions(null, true); // true = for add mode
        }
    });
    
    // Set default month to current month
    $('#salaryMonth').val(new Date().toISOString().slice(0, 7));
});

function loadStaff() {
    const user = @json(auth()->user());
    const shopId = user.shop_id;
    
    apiCall({
        url: `/api/staff${shopId ? '?shop_id=' + shopId : ''}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                staffList = response.data.data || [];
                renderStaffOptions();
            }
        }
    });
}

function renderStaffOptions() {
    let options = '<option value="">Select Staff</option>';
    staffList.forEach(function(staff) {
        options += `<option value="${staff.id}">${staff.name} (${staff.role})</option>`;
    });
    $('#salaryStaff').html(options);
}

function loadSalaries(page = 1, filters = {}) {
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
        url: `/api/salaries?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderSalaries(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadSalaries(p, filters);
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
    loadSalaries(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadSalaries(1, {});
    updateFilterBadge();
}

function renderSalaries(salaries) {
    if (salaries.length === 0) {
        $('#salariesTable tbody').html('<tr><td colspan="8" class="text-center text-muted py-4">No salaries found</td></tr>');
        return;
    }
    
    let html = '';
    salaries.forEach(function(salary) {
        const statusClass = salary.status === 'paid' ? 'success' : 'warning';
        html += `
            <tr>
                <td><strong>${salary.staff?.name || 'N/A'}</strong></td>
                <td>${salary.month}</td>
                <td>${formatCurrency(salary.base_salary || 0)}</td>
                <td>${formatCurrency(salary.bonus || 0)}</td>
                <td>${formatCurrency(salary.deduction || 0)}</td>
                <td><strong>${formatCurrency(salary.paid_amount || 0)}</strong></td>
                <td><span class="badge bg-${statusClass}">${salary.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewSalary('${salary.id}')" title="View">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editSalary('${salary.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSalary('${salary.id}')" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#salariesTable tbody').html(html);
}

function viewSalary(id) {
    window.location.href = '/dashboard/salaries/' + id;
}

function editSalary(id) {
    apiCall({
        url: `/api/salaries/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const salary = response.data;
                $('#salaryEditId').val(salary.id);
                $('#salaryStaff').val(salary.staff_id);
                $('#salaryMonth').val(salary.month);
                $('#salaryBase').val(salary.base_salary);
                $('#salaryBonus').val(salary.bonus || 0);
                $('#salaryDeduction').val(salary.deduction || 0);
                $('#salaryPaid').val(salary.paid_amount);
                $('#salaryStatus').val(salary.status);
                
                // Load shop options and set current shop
                loadSalaryShopOptions(salary.shop_id, false);
                
                $('#addSalaryModalLabel').text('Edit Salary');
                $('#salarySubmitBtn').text('Update Salary');
                $('#addSalaryModal').modal('show');
            }
        }
    });
}

function deleteSalary(id) {
    if (!confirm('Are you sure you want to delete this salary record?')) {
        return;
    }
    
    apiCall({
        url: `/api/salaries/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadSalaries(currentPage);
            }
        }
    });
}

function createSalary() {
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
                    shopId = $('#addSalaryShopId').val() || currentFilters?.shop_id;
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
                
                createSalaryWithShopId(shopId);
            }
        }
    });
}

function loadSalaryShopOptions(selectedShopId = null, isAddMode = false) {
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
                                    $('#addSalaryShopId').html(html).prop('required', true);
                                    $('#addSalaryShopSelectContainer').show();
                                } else {
                                    $('#editSalaryShopId').html(html).prop('required', true);
                                    $('#editSalaryShopSelectContainer').show();
                                }
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector
                    $('#addSalaryShopSelectContainer').hide();
                    $('#editSalaryShopSelectContainer').hide();
                }
            }
        }
    });
}

function createSalaryWithShopId(shopId) {
    
    const salaryData = {
        staff_id: $('#salaryStaff').val(),
        shop_id: shopId,
        month: $('#salaryMonth').val(),
        base_salary: parseFloat($('#salaryBase').val()),
        bonus: parseFloat($('#salaryBonus').val()) || 0,
        deduction: parseFloat($('#salaryDeduction').val()) || 0,
        paid_amount: parseFloat($('#salaryPaid').val()),
        status: $('#salaryStatus').val()
    };
    
    apiCall({
        url: '/api/salaries',
        method: 'POST',
        data: salaryData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addSalaryModal').modal('hide');
                loadSalaries(currentPage);
            }
        }
    });
}

function updateSalary() {
    const salaryId = $('#salaryEditId').val();
    
    // Get shop_id - from selector if admin, otherwise from existing salary
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#editSalaryShopId').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                    updateSalaryWithShopId(salaryId, shopId);
                } else {
                    // Get shop_id from existing salary
                    apiCall({
                        url: `/api/salaries/${salaryId}`,
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                shopId = response.data.shop_id;
                                if (!shopId) {
                                    Toast.error('Shop ID is missing. Please contact administrator.');
                                    return;
                                }
                                updateSalaryWithShopId(salaryId, shopId);
                            }
                        }
                    });
                }
            }
        }
    });
}

function updateSalaryWithShopId(salaryId, shopId) {
    
    const salaryData = {
        staff_id: $('#salaryStaff').val(),
        shop_id: shopId,
        month: $('#salaryMonth').val(),
        base_salary: parseFloat($('#salaryBase').val()),
        bonus: parseFloat($('#salaryBonus').val()) || 0,
        deduction: parseFloat($('#salaryDeduction').val()) || 0,
        paid_amount: parseFloat($('#salaryPaid').val()),
        status: $('#salaryStatus').val()
    };
    
    apiCall({
        url: `/api/salaries/${salaryId}`,
        method: 'PUT',
        data: salaryData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addSalaryModal').modal('hide');
                loadSalaries(currentPage);
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

