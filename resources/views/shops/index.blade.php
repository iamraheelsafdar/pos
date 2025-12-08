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
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    loadShops();
});

function loadShops() {
    $.ajax({
        url: '/api/shops',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderShops(response.data.data || []);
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
        html += `
            <tr>
                <td><strong>${shop.name}</strong></td>
                <td>${shop.address || 'N/A'}</td>
                <td>${shop.phone || 'N/A'}</td>
                <td><span class="badge bg-${statusClass}">${(shop.status || 'inactive').charAt(0).toUpperCase() + (shop.status || 'inactive').slice(1)}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#shopsTable tbody').html(html);
}
</script>
@endpush
@endsection

