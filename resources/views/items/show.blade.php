@extends('layouts.app')

@section('title', 'Item Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Item Details</h1>
        </div>
        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div id="itemDetails" class="text-center text-muted py-4">
                <div class="spinner-border" role="status"></div>
                <p class="mt-2">Loading item details...</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    loadItemDetails('{{ $id }}');
});

function loadItemDetails(itemId) {
    $.ajax({
        url: `/api/items/${itemId}`,
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderItemDetails(response.data);
            }
        }
    });
}

function renderItemDetails(item) {
    const html = `
        <div class="text-start">
            <h4>${item.name}</h4>
            <p class="text-muted">${item.description || 'No description'}</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <p><strong>Category:</strong> ${item.category?.name || 'N/A'}</p>
                    <p><strong>Price:</strong> <span class="text-success fs-5">$${parseFloat(item.price || 0).toFixed(2)}</span></p>
                    <p><strong>Cost:</strong> $${parseFloat(item.cost || 0).toFixed(2)}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Has Variants:</strong> ${item.has_variants ? 'Yes' : 'No'}</p>
                </div>
            </div>
        </div>
    `;
    $('#itemDetails').html(html);
}
</script>
@endpush
@endsection

