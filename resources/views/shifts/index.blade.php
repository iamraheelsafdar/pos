@extends('layouts.app')

@section('title', 'Shifts - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Shifts</h1>
            <p class="text-muted mb-0">Manage cashier shifts</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addShiftModal">
            <i class="bi bi-plus-circle me-2"></i>New Shift
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showStatusFilter' => true,
        'showDateRange' => true,
        'statusOptions' => [
            'open' => 'Open',
            'closed' => 'Closed'
        ]
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="shiftsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Cashier</th>
                            <th>Start Time</th>
                            <th>End Time</th>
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

<!-- Add Shift Modal -->
<div class="modal fade" id="addShiftModal" tabindex="-1" aria-labelledby="addShiftModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addShiftModalLabel">New Shift</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="shiftForm">
                <div class="modal-body">
                    <div class="mb-3" id="addShiftShopSelectContainer" style="display: none;">
                        <label for="addShiftShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="addShiftShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3" id="editShiftShopSelectContainer" style="display: none;">
                        <label for="editShiftShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="editShiftShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="shiftDate" class="form-label">Date *</label>
                        <input type="date" class="form-control" id="shiftDate" name="date" required>
                    </div>
                    <div class="mb-3">
                        <label for="openingBalance" class="form-label">Opening Balance *</label>
                        <input type="number" step="0.01" class="form-control" id="openingBalance" name="opening_balance" required>
                    </div>
                    <div class="mb-3">
                        <label for="shiftNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="shiftNotes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Shift</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadShifts();
    
    // Set today's date as default
    const today = new Date().toISOString().split('T')[0];
    $('#shiftDate').val(today);
    
    $('#shiftForm').on('submit', function(e) {
        e.preventDefault();
        createShift();
    });
    
    // Show/hide shop selector when modal is shown
    $('#addShiftModal').on('show.bs.modal', function() {
        if (!$('#shiftForm').data('edit-id')) {
            // Only load for create mode
            loadShiftShopOptions(null, true); // true = for add mode
        }
    });
});

let currentPage = 1;

function loadShifts(page = 1, filters = {}) {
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
        url: `/api/shifts?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderShifts(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadShifts(p, filters);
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
    loadShifts(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadShifts(1, {});
    updateFilterBadge();
}

function renderShifts(shifts) {
    if (shifts.length === 0) {
        $('#shiftsTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No shifts found</td></tr>');
        return;
    }
    
    let html = '';
    shifts.forEach(function(shift) {
        const statusClass = shift.status === 'open' ? 'success' : 'secondary';
        html += `
            <tr>
                <td>${new Date(shift.date).toLocaleDateString()}</td>
                <td>${shift.cashier?.name || 'N/A'}</td>
                <td>${shift.start_time || 'N/A'}</td>
                <td>${shift.end_time || 'N/A'}</td>
                <td><span class="badge bg-${statusClass}">${(shift.status || 'closed').charAt(0).toUpperCase() + (shift.status || 'closed').slice(1)}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#shiftsTable tbody').html(html);
}

function createShift() {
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
                    shopId = $('#addShiftShopId').val() || currentFilters?.shop_id;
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
                
                createShiftWithData(shopId, user.id);
            }
        },
        onError: function() {
            const user = @json(auth()->user());
            const isAdmin = user && user.role && user.role.name === 'admin';
            let shopId = null;
            
            if (isAdmin) {
                shopId = $('#addShiftShopId').val() || currentFilters?.shop_id;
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
            createShiftWithData(shopId, user ? user.id : null);
        }
    });
}

function loadShiftShopOptions(selectedShopId = null, isAddMode = false) {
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
                                    $('#addShiftShopId').html(html).prop('required', true);
                                    $('#addShiftShopSelectContainer').show();
                                } else {
                                    $('#editShiftShopId').html(html).prop('required', true);
                                    $('#editShiftShopSelectContainer').show();
                                }
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector
                    $('#addShiftShopSelectContainer').hide();
                    $('#editShiftShopSelectContainer').hide();
                }
            }
        }
    });
}

function createShiftWithData(shopId, cashierId) {
    
    const shiftData = {
        shop_id: shopId,
        cashier_id: cashierId,
        date: $('#shiftDate').val(),
        opening_balance: parseFloat($('#openingBalance').val()),
        notes: $('#shiftNotes').val() || null,
        status: 'open'
    };
    
    apiCall({
        url: '/api/shifts',
        method: 'POST',
        data: shiftData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addShiftModal').modal('hide');
                $('#shiftForm')[0].reset();
                // Reset date to today
                const today = new Date().toISOString().split('T')[0];
                $('#shiftDate').val(today);
                loadShifts();
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

