@extends('layouts.app')

@section('title', 'Shops - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Shops</h1>
            <p class="text-muted mb-0">Manage shops</p>
        </div>
    </div>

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

@push('scripts')
<script>
waitForDependencies(function() {
    loadShops();
});

let currentPage = 1;

function loadShops(page = 1) {
    currentPage = page;
    
    apiCall({
        url: `/api/shops?page=${page}&per_page=15`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderShops(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, loadShops);
                }
            }
        }
    });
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
    // Load shop data
    apiCall({
        url: `/api/shops/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const shop = response.data;
                // For now, just show a message - can implement edit modal later
                Toast.info('Edit shop functionality - redirecting to details page');
                setTimeout(() => {
                    window.location.href = '/dashboard/shops/' + id;
                }, 1000);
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

