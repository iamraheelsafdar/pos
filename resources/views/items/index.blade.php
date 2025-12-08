@extends('layouts.app')

@section('title', 'Items - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Items</h1>
            <p class="text-muted mb-0">Manage products and items</p>
        </div>
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>New Item
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Cost</th>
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
    loadItems();
});

function loadItems() {
    $.ajax({
        url: '/api/items',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderItems(response.data.data || []);
            }
        },
        error: function() {
            $('#itemsTable tbody').html('<tr><td colspan="6" class="text-center text-danger py-4">Error loading items</td></tr>');
        }
    });
}

function renderItems(items) {
    if (items.length === 0) {
        $('#itemsTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No items found</td></tr>');
        return;
    }
    
    let html = '';
    items.forEach(function(item) {
        html += `
            <tr>
                <td><strong>${item.name}</strong></td>
                <td>${item.category?.name || 'N/A'}</td>
                <td><strong class="text-success">$${parseFloat(item.price || 0).toFixed(2)}</strong></td>
                <td>$${parseFloat(item.cost || 0).toFixed(2)}</td>
                <td><span class="badge bg-success">Active</span></td>
                <td>
                    <a href="/items/${item.id}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>
        `;
    });
    $('#itemsTable tbody').html(html);
}
</script>
@endpush
@endsection

