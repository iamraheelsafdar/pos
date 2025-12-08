@extends('layouts.app')

@section('title', 'New Order - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">New Order</h1>
            <p class="text-muted mb-0">Create a new order</p>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Select Items</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <input type="text" class="form-control" id="searchItems" placeholder="Search items...">
                    </div>
                    <div id="itemsList" class="row g-3">
                        <div class="col-12 text-center text-muted py-4">Loading items...</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div id="orderItems" class="mb-3">
                        <p class="text-muted text-center">No items added</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong id="subtotal">$0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax:</span>
                        <strong id="tax">$0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total:</span>
                        <strong class="fs-5" id="total">$0.00</strong>
                    </div>
                    <button class="btn btn-primary w-100" id="checkoutBtn" disabled>
                        <i class="bi bi-check-circle me-2"></i>Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let orderItems = [];
let items = [];

$(document).ready(function() {
    loadItems();
    
    $('#searchItems').on('keyup', function() {
        filterItems($(this).val());
    });
    
    $('#checkoutBtn').on('click', function() {
        createOrder();
    });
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
                items = response.data.data || [];
                renderItems(items);
            }
        }
    });
}

function renderItems(itemsToRender) {
    if (itemsToRender.length === 0) {
        $('#itemsList').html('<div class="col-12 text-center text-muted py-4">No items found</div>');
        return;
    }
    
    let html = '';
    itemsToRender.forEach(function(item) {
        html += `
            <div class="col-md-6 col-lg-4">
                <div class="card border h-100">
                    <div class="card-body">
                        <h6 class="card-title">${item.name}</h6>
                        <p class="text-muted small mb-2">${item.description || ''}</p>
                        <p class="fw-bold text-primary mb-3">$${parseFloat(item.price || 0).toFixed(2)}</p>
                        <button class="btn btn-sm btn-primary w-100" onclick="addToOrder('${item.id}', '${item.name}', ${item.price})">
                            <i class="bi bi-plus"></i> Add
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    $('#itemsList').html(html);
}

function filterItems(search) {
    const filtered = items.filter(item => 
        item.name.toLowerCase().includes(search.toLowerCase())
    );
    renderItems(filtered);
}

function addToOrder(itemId, itemName, price) {
    const existing = orderItems.find(item => item.item_id === itemId);
    if (existing) {
        existing.quantity++;
    } else {
        orderItems.push({
            item_id: itemId,
            name: itemName,
            price: price,
            quantity: 1
        });
    }
    updateOrderSummary();
}

function updateOrderSummary() {
    let subtotal = orderItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let tax = subtotal * 0.1;
    let total = subtotal + tax;
    
    $('#subtotal').text('$' + subtotal.toFixed(2));
    $('#tax').text('$' + tax.toFixed(2));
    $('#total').text('$' + total.toFixed(2));
    
    let html = '';
    orderItems.forEach(function(item, index) {
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <small>${item.name}</small><br>
                    <small class="text-muted">$${item.price.toFixed(2)} x ${item.quantity}</small>
                </div>
                <div>
                    <strong>$${(item.price * item.quantity).toFixed(2)}</strong>
                    <button class="btn btn-sm btn-link text-danger" onclick="removeFromOrder(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    $('#orderItems').html(html || '<p class="text-muted text-center">No items added</p>');
    $('#checkoutBtn').prop('disabled', orderItems.length === 0);
}

function removeFromOrder(index) {
    orderItems.splice(index, 1);
    updateOrderSummary();
}

function createOrder() {
    // Implementation for creating order via API
    alert('Order creation functionality will be implemented');
}
</script>
@endpush
@endsection

