@extends('layouts.app')

@section('title', 'Tables - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Tables</h1>
            <p class="text-muted mb-0">Manage restaurant tables</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTableModal">
            <i class="bi bi-plus-circle me-2"></i>New Table
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showStatusFilter' => true,
        'showSearch' => true,
        'statusOptions' => [
            'available' => 'Available',
            'occupied' => 'Occupied',
            'reserved' => 'Reserved',
            'maintenance' => 'Maintenance'
        ]
    ])

    <div class="row g-3" id="tablesList">
        <div class="col-12 text-center text-muted py-4">
            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
            Loading...
        </div>
    </div>
    <div id="paginationContainer" class="mt-3"></div>
</div>

<!-- Add Table Modal -->
<div class="modal fade" id="addTableModal" tabindex="-1" aria-labelledby="addTableModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addTableModalLabel">New Table</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tableForm">
                <div class="modal-body">
                    <div class="mb-3" id="addTableShopSelectContainer" style="display: none;">
                        <label for="addTableShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="addTableShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3" id="editTableShopSelectContainer" style="display: none;">
                        <label for="editTableShopId" class="form-label">Shop *</label>
                        <select class="form-select" id="editTableShopId" name="shop_id">
                            <option value="">Select Shop</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tableName" class="form-label">Table Name *</label>
                        <input type="text" class="form-control" id="tableName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="tableCapacity" class="form-label">Capacity *</label>
                        <input type="number" class="form-control" id="tableCapacity" name="capacity" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="tableStatus" class="form-label">Status</label>
                        <select class="form-select" id="tableStatus" name="status">
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="reserved">Reserved</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tableNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="tableNotes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Table</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadTables();
    
    $('#tableForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $(this).data('edit-id');
        if (editId) {
            updateTable(editId);
        } else {
            createTable();
        }
    });
    
    // Reset form when modal is closed
    $('#addTableModal').on('hidden.bs.modal', function() {
        $('#tableForm')[0].reset();
        $('#tableForm').removeData('edit-id');
        $('#addTableModalLabel').text('New Table');
        $('#tableForm button[type="submit"]').text('Create Table');
    });
    
    // Show/hide shop selector when modal is shown
    $('#addTableModal').on('show.bs.modal', function() {
        if (!$('#tableForm').data('edit-id')) {
            // Only load for create mode
            loadTableShopOptions(null, true); // true = for add mode
        }
    });
});

let currentPage = 1;

function loadTables(page = 1, filters = {}) {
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
        url: `/api/tables?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderTables(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadTables(p, filters);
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
    loadTables(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadTables(1, {});
    updateFilterBadge();
}

function renderTables(tables) {
    if (tables.length === 0) {
        $('#tablesList').html('<div class="col-12 text-center text-muted py-4">No tables found</div>');
        return;
    }
    
    let html = '';
    tables.forEach(function(table) {
        const statusClass = table.status === 'available' ? 'success' : 
                          table.status === 'occupied' ? 'danger' : 
                          table.status === 'reserved' ? 'warning' : 'secondary';
        const statusText = (table.status || 'available').charAt(0).toUpperCase() + (table.status || 'available').slice(1);
        html += '<div class="col-md-3">' +
            '<div class="card border-0 shadow-sm">' +
                '<div class="card-body text-center">' +
                    '<div class="d-flex justify-content-between align-items-start mb-2">' +
                        '<h5 class="card-title mb-0">' + table.name + '</h5>' +
                        '<div class="btn-group btn-group-sm">' +
                            '<button class="btn btn-outline-primary" onclick="editTable(\'' + table.id + '\')" title="Edit">' +
                                '<i class="bi bi-pencil"></i>' +
                            '</button>' +
                            '<button class="btn btn-outline-danger" onclick="deleteTable(\'' + table.id + '\')" title="Delete">' +
                                '<i class="bi bi-trash"></i>' +
                            '</button>' +
                        '</div>' +
                    '</div>' +
                    '<p class="text-muted small mb-2">Capacity: ' + table.capacity + ' people</p>' +
                    '<span class="badge bg-' + statusClass + '">' + statusText + '</span>' +
                '</div>' +
            '</div>' +
        '</div>';
    });
    $('#tablesList').html(html);
}

function createTable() {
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
                    shopId = $('#addTableShopId').val() || currentFilters?.shop_id;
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
                
                createTableWithShopId(shopId);
            }
        },
        onError: function() {
            const user = @json(auth()->user());
            const isAdmin = user && user.role && user.role.name === 'admin';
            let shopId = null;
            
            if (isAdmin) {
                shopId = $('#addTableShopId').val() || currentFilters?.shop_id;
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
            createTableWithShopId(shopId);
        }
    });
}

function createTableWithShopId(shopId) {
    const tableData = {
        name: $('#tableName').val(),
        shop_id: shopId,
        capacity: parseInt($('#tableCapacity').val()),
        status: $('#tableStatus').val() || 'available',
        notes: $('#tableNotes').val() || null
    };
    
    apiCall({
        url: '/api/tables',
        method: 'POST',
        data: tableData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addTableModal').modal('hide');
                $('#tableForm')[0].reset();
                loadTables();
            }
        }
    });
}

function editTable(id) {
    // Load table data
    apiCall({
        url: `/api/tables/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const table = response.data;
                // Populate form
                $('#tableName').val(table.name);
                $('#tableCapacity').val(table.capacity);
                $('#tableStatus').val(table.status || 'available');
                $('#tableNotes').val(table.notes || '');
                
                // Load shop options and set current shop
                loadTableShopOptions(table.shop_id);
                
                // Change modal title and button
                $('#addTableModalLabel').text('Edit Table');
                $('#tableForm button[type="submit"]').text('Update Table');
                
                // Store edit mode
                $('#tableForm').data('edit-id', id);
                
                // Show modal
                $('#addTableModal').modal('show');
            }
        }
    });
}

function loadTableShopOptions(selectedShopId = null, isAddMode = false) {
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
                                    $('#addTableShopId').html(html).prop('required', true);
                                    $('#addTableShopSelectContainer').show();
                                } else {
                                    $('#editTableShopId').html(html).prop('required', true);
                                    $('#editTableShopSelectContainer').show();
                                }
                            }
                        }
                    });
                } else {
                    // Non-admin: hide shop selector
                    $('#addTableShopSelectContainer').hide();
                    $('#editTableShopSelectContainer').hide();
                }
            }
        }
    });
}

function updateTable(id) {
    // Get shop_id - from selector if admin, otherwise from existing table
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                let shopId = null;
                
                if (isAdmin) {
                    shopId = $('#editTableShopId').val();
                    if (!shopId) {
                        Toast.error('Please select a shop');
                        return;
                    }
                    updateTableWithShopId(id, shopId);
                } else {
                    // Get shop_id from existing table
                    apiCall({
                        url: `/api/tables/${id}`,
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                shopId = response.data.shop_id;
                                if (!shopId) {
                                    Toast.error('Shop ID is missing. Please contact administrator.');
                                    return;
                                }
                                updateTableWithShopId(id, shopId);
                            }
                        }
                    });
                }
            }
        }
    });
}

function updateTableWithShopId(id, shopId) {
    
    const tableData = {
        name: $('#tableName').val(),
        shop_id: shopId,
        capacity: parseInt($('#tableCapacity').val()),
        status: $('#tableStatus').val() || 'available',
        notes: $('#tableNotes').val() || null
    };
    
    apiCall({
        url: `/api/tables/${id}`,
        method: 'PUT',
        data: tableData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addTableModal').modal('hide');
                loadTables();
            }
        }
    });
}

function deleteTable(id) {
    if (!confirm('Are you sure you want to delete this table?')) {
        return;
    }
    
    apiCall({
        url: `/api/tables/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadTables();
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

