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

    <div class="row g-3" id="tablesList">
        <div class="col-12 text-center text-muted py-4">
            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
            Loading...
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    loadTables();
});

function loadTables() {
    $.ajax({
        url: '/api/tables',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderTables(response.data.data || []);
            }
        }
    });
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
        html += `
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">${table.name}</h5>
                        <p class="text-muted small mb-2">Capacity: ${table.capacity} people</p>
                        <span class="badge bg-${statusClass}">${(table.status || 'available').charAt(0).toUpperCase() + (table.status || 'available').slice(1)}</span>
                    </div>
                </div>
            </div>
        `;
    });
    $('#tablesList').html(html);
}
</script>
@endpush
@endsection

