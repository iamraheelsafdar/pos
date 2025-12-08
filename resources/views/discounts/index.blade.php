@extends('layouts.app')

@section('title', 'Discounts - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Discounts</h1>
            <p class="text-muted mb-0">Manage discounts and promotions</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDiscountModal">
            <i class="bi bi-plus-circle me-2"></i>New Discount
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="discountsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Value</th>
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
    loadDiscounts();
});

function loadDiscounts() {
    $.ajax({
        url: '/api/discounts',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderDiscounts(response.data.data || []);
            }
        }
    });
}

function renderDiscounts(discounts) {
    if (discounts.length === 0) {
        $('#discountsTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No discounts found</td></tr>');
        return;
    }
    
    let html = '';
    discounts.forEach(function(discount) {
        const valueText = discount.type === 'percentage' ? `${discount.value}%` : `$${discount.value}`;
        const statusClass = discount.is_active ? 'success' : 'secondary';
        html += `
            <tr>
                <td><strong>${discount.code}</strong></td>
                <td>${discount.name}</td>
                <td><span class="badge bg-info">${discount.type}</span></td>
                <td><strong>${valueText}</strong></td>
                <td><span class="badge bg-${statusClass}">${discount.is_active ? 'Active' : 'Inactive'}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#discountsTable tbody').html(html);
}
</script>
@endpush
@endsection

