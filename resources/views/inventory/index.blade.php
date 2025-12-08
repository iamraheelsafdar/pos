@extends('layouts.app')

@section('title', 'Inventory - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Inventory</h1>
            <p class="text-muted mb-0">Manage inventory items</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInventoryModal">
            <i class="bi bi-plus-circle me-2"></i>New Item
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="inventoryTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Unit</th>
                            <th>Stock</th>
                            <th>Low Stock Alert</th>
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
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    loadInventory();
});

function loadInventory() {
    $.ajax({
        url: '/api/inventory',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderInventory(response.data.data || []);
            }
        }
    });
}

function renderInventory(items) {
    if (items.length === 0) {
        $('#inventoryTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No inventory items found</td></tr>');
        return;
    }
    
    let html = '';
    items.forEach(function(item) {
        const isLowStock = item.stock <= item.low_stock_alert;
        html += `
            <tr>
                <td><strong>${item.name}</strong></td>
                <td>${item.unit}</td>
                <td><strong>${item.stock}</strong></td>
                <td>${item.low_stock_alert || 'N/A'}</td>
                <td><span class="badge bg-${isLowStock ? 'warning' : 'success'}">${isLowStock ? 'Low Stock' : 'In Stock'}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="adjustStock('${item.id}')">
                        <i class="bi bi-pencil"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#inventoryTable tbody').html(html);
}

function adjustStock(id) {
    alert('Stock adjustment functionality will be implemented');
}
</script>
@endpush
@endsection

