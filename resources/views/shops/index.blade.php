@extends('layouts.app')

@section('title', 'Shops - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Shops</h1>
            <p class="text-muted mb-0">Manage shops</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addShopModal">
            <i class="bi bi-plus-circle me-2"></i>New Shop
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showStatusFilter' => true,
        'showSearch' => true,
        'statusOptions' => [
            'active' => 'Active',
            'inactive' => 'Inactive'
        ]
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="shopsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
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

<!-- Add Shop Modal -->
<div class="modal fade" id="addShopModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Shop</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addShopForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="addShopName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Organizer *</label>
                        <select class="form-select" id="addShopOrganizer" required>
                            <option value="">Select Organizer</option>
                        </select>
                        <small class="text-muted">Select the user who will manage this shop</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" id="addShopAddress" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" id="addShopPhone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="addShopStatus">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Shop</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Shop Modal -->
<div class="modal fade" id="editShopModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Shop</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editShopForm">
                <input type="hidden" id="editShopId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="editShopName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" id="editShopAddress" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" id="editShopPhone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="editShopStatus">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Shop</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let organizers = [];

waitForDependencies(function() {
    loadShops();
    loadOrganizers();
    
    $('#addShopForm').on('submit', function(e) {
        e.preventDefault();
        createShop();
    });
    
    $('#addShopModal').on('hidden.bs.modal', function() {
        $('#addShopForm')[0].reset();
    });
    
    $('#editShopForm').on('submit', function(e) {
        e.preventDefault();
        updateShop();
    });
    
    $('#editShopModal').on('hidden.bs.modal', function() {
        $('#editShopForm')[0].reset();
    });
});

function loadOrganizers() {
    // First try to get current user from API to ensure role is loaded
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                organizers = [{
                    id: user.id,
                    name: user.name || 'Current User',
                    role: user.role?.name || user.role || 'admin'
                }];
                renderOrganizerOptions();
            } else {
                // Fallback to blade user
                const user = @json(auth()->user());
                if (user) {
                    organizers = [{
                        id: user.id,
                        name: user.name || 'Current User',
                        role: 'admin'
                    }];
                    renderOrganizerOptions();
                }
            }
        },
        onError: function() {
            // Fallback to blade user if API fails
            const user = @json(auth()->user());
            if (user) {
                organizers = [{
                    id: user.id,
                    name: user.name || 'Current User',
                    role: 'admin'
                }];
                renderOrganizerOptions();
            } else {
                Toast.error('Unable to load user information');
            }
        }
    });
}

function renderOrganizerOptions() {
    let html = '<option value="">Select Organizer</option>';
    organizers.forEach(function(organizer) {
        html += `<option value="${organizer.id}">${organizer.name}${organizer.role ? ' (' + organizer.role + ')' : ''}</option>`;
    });
    $('#addShopOrganizer').html(html);
    
    // Auto-select the current user as organizer
    if (organizers.length > 0) {
        $('#addShopOrganizer').val(organizers[0].id);
    }
}

let currentPage = 1;

function loadShops(page = 1, filters = {}) {
    currentPage = page;
    
    let queryParams = `page=${page}&per_page=15`;
    
    if (filters && Object.keys(filters).length > 0) {
        Object.keys(filters).forEach(key => {
            if (filters[key]) {
                queryParams += `&${key}=${encodeURIComponent(filters[key])}`;
            }
        });
    }
    
    apiCall({
        url: `/api/shops?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderShops(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadShops(p, filters);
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
    loadShops(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadShops(1, {});
    updateFilterBadge();
}

function renderShops(shops) {
    if (shops.length === 0) {
        $('#shopsTable tbody').html('<tr><td colspan="5" class="text-center text-muted py-4">No shops found</td></tr>');
        return;
    }
    
    let html = '';
    shops.forEach(function(shop) {
        const statusClass = shop.status === 'active' ? 'success' : 'secondary';
        const statusText = (shop.status || 'inactive').charAt(0).toUpperCase() + (shop.status || 'inactive').slice(1);
        html += '<tr>' +
            '<td><strong>' + shop.name + '</strong></td>' +
            '<td>' + (shop.address || 'N/A') + '</td>' +
            '<td>' + (shop.phone || 'N/A') + '</td>' +
            '<td><span class="badge bg-' + statusClass + '">' + statusText + '</span></td>' +
            '<td>' +
                '<button class="btn btn-sm btn-outline-primary me-1" onclick="viewShop(\'' + shop.id + '\')">' +
                    '<i class="bi bi-eye"></i>' +
                '</button>' +
                '<button class="btn btn-sm btn-outline-warning me-1" onclick="editShop(\'' + shop.id + '\')">' +
                    '<i class="bi bi-pencil"></i>' +
                '</button>' +
                '<button class="btn btn-sm btn-outline-danger" onclick="deleteShop(\'' + shop.id + '\')">' +
                    '<i class="bi bi-trash"></i>' +
                '</button>' +
            '</td>' +
        '</tr>';
    });
    $('#shopsTable tbody').html(html);
}

function viewShop(id) {
    window.location.href = '/dashboard/shops/' + id;
}

function editShop(id) {
    apiCall({
        url: `/api/shops/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const shop = response.data;
                $('#editShopId').val(shop.id);
                $('#editShopName').val(shop.name);
                $('#editShopAddress').val(shop.address || '');
                $('#editShopPhone').val(shop.phone || '');
                $('#editShopStatus').val(shop.status || 'active');
                $('#editShopModal').modal('show');
            }
        }
    });
}

function updateShop() {
    const shopId = $('#editShopId').val();
    
    const shopData = {
        name: $('#editShopName').val(),
        address: $('#editShopAddress').val() || null,
        phone: $('#editShopPhone').val() || null,
        status: $('#editShopStatus').val()
    };
    
    apiCall({
        url: `/api/shops/${shopId}`,
        method: 'PUT',
        data: shopData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#editShopModal').modal('hide');
                loadShops(currentPage);
            }
        }
    });
}

function createShop() {
    const shopData = {
        name: $('#addShopName').val(),
        organizer_id: $('#addShopOrganizer').val(),
        address: $('#addShopAddress').val() || null,
        phone: $('#addShopPhone').val() || null,
        status: $('#addShopStatus').val() || 'active'
    };
    
    if (!shopData.organizer_id) {
        Toast.error('Please select an organizer');
        return;
    }
    
    apiCall({
        url: '/api/shops',
        method: 'POST',
        data: shopData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addShopModal').modal('hide');
                loadShops(currentPage);
            }
        }
    });
}

function deleteShop(id) {
    if (!confirm('Are you sure you want to delete this shop?')) {
        return;
    }
    
    apiCall({
        url: `/api/shops/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadShops();
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

