@extends('layouts.app')

@section('title', 'Customers - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Customers</h1>
            <p class="text-muted mb-0">Manage customers</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            <i class="bi bi-plus-circle me-2"></i>New Customer
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="customersTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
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

<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="customerForm">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Customer</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    loadCustomers();
    
    $('#customerForm').on('submit', function(e) {
        e.preventDefault();
        createCustomer();
    });
});

function loadCustomers() {
    $.ajax({
        url: '/api/customers',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderCustomers(response.data.data || []);
            }
        }
    });
}

function renderCustomers(customers) {
    if (customers.length === 0) {
        $('#customersTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No customers found</td></tr>');
        return;
    }
    
    let html = '';
    customers.forEach(function(customer) {
        html += `
            <tr>
                <td><strong>${customer.name}</strong></td>
                <td>${customer.email || 'N/A'}</td>
                <td>${customer.phone || 'N/A'}</td>
                <td>${customer.total_orders || 0}</td>
                <td><strong>$${parseFloat(customer.total_spent || 0).toFixed(2)}</strong></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#customersTable tbody').html(html);
}

function createCustomer() {
    const formData = {
        name: $('input[name="name"]').val(),
        email: $('input[name="email"]').val(),
        phone: $('input[name="phone"]').val(),
        shop_id: '{{ auth()->user()->shop_id }}'
    };
    
    $.ajax({
        url: '/api/customers',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        data: formData,
        success: function(response) {
            if (response.success) {
                $('#addCustomerModal').modal('hide');
                $('#customerForm')[0].reset();
                loadCustomers();
            }
        }
    });
}
</script>
@endpush
@endsection

