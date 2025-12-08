@extends('layouts.app')

@section('title', 'Suppliers - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Suppliers</h1>
            <p class="text-muted mb-0">Manage suppliers</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
            <i class="bi bi-plus-circle me-2"></i>New Supplier
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="suppliersTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Phone</th>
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
    loadSuppliers();
});

function loadSuppliers() {
    $.ajax({
        url: '/api/suppliers',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderSuppliers(response.data.data || []);
            }
        }
    });
}

function renderSuppliers(suppliers) {
    if (suppliers.length === 0) {
        $('#suppliersTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No suppliers found</td></tr>');
        return;
    }
    
    let html = '';
    suppliers.forEach(function(supplier) {
        const statusClass = supplier.is_active ? 'success' : 'secondary';
        html += `
            <tr>
                <td><strong>${supplier.name}</strong></td>
                <td>${supplier.contact_person || 'N/A'}</td>
                <td>${supplier.email || 'N/A'}</td>
                <td>${supplier.phone || 'N/A'}</td>
                <td><span class="badge bg-${statusClass}">${supplier.is_active ? 'Active' : 'Inactive'}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#suppliersTable tbody').html(html);
}
</script>
@endpush
@endsection

