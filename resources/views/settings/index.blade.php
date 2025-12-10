@extends('layouts.app')

@section('title', 'Settings - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Settings</h1>
            <p class="text-muted mb-0">Manage application and shop settings</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-10">
            <!-- Shop Selector for Admin -->
            <div class="card border-0 shadow-sm mb-4" id="shopSelectorCard" style="display: none;">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Select Shop</strong></label>
                        <select class="form-select" id="shopSelector" required>
                            <option value="">Select a shop to manage settings</option>
                        </select>
                        <small class="text-muted">Choose which shop's settings you want to view/edit</small>
                    </div>
                </div>
            </div>

            <form id="settingsForm">
                <!-- Tax Settings -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-percent me-2"></i>Tax Configuration</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="taxEnabled" checked>
                                <label class="form-check-label" for="taxEnabled">
                                    <strong>Enable Tax</strong>
                                </label>
                            </div>
                            <small class="text-muted">When disabled, no tax will be applied to orders</small>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tax Rate - Cash (%) *</label>
                                <input type="number" step="0.01" min="0" max="100" class="form-control" id="taxRateCash" value="23.00" required>
                                <small class="text-muted">Default: 23%</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tax Rate - Card (%) *</label>
                                <input type="number" step="0.01" min="0" max="100" class="form-control" id="taxRateCard" value="5.00" required>
                                <small class="text-muted">Default: 5%</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tax Rate - Wallet (%) *</label>
                                <input type="number" step="0.01" min="0" max="100" class="form-control" id="taxRateWallet" value="0.00" required>
                                <small class="text-muted">Default: 0%</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- General Settings -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-gear me-2"></i>General Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Currency Symbol *</label>
                                <input type="text" class="form-control" id="currency" value="₹" maxlength="10" required>
                                <small class="text-muted">Currency symbol to display (e.g., ₹, $, €)</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shop Information (Read-only) -->
                <div class="card border-0 shadow-sm mb-4" id="shopInfoCard" style="display: none;">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-shop me-2"></i>Shop Information</h5>
                        <small class="text-muted">These details are taken from the shop information and will appear on receipts</small>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small">Shop Name</label>
                                <div class="form-control-plaintext fw-bold" id="displayShopName">-</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small">Phone</label>
                                <div class="form-control-plaintext" id="displayShopPhone">-</div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label text-muted small">Address</label>
                                <div class="form-control-plaintext" id="displayShopAddress">-</div>
                            </div>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            <small>To update shop information, please go to <a href="/dashboard/shops" class="alert-link">Shops Management</a></small>
                        </div>
                    </div>
                </div>

                <!-- Receipt Settings -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Receipt Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Receipt Footer Message</label>
                                <textarea class="form-control" id="receiptFooterMessage" rows="3" placeholder="e.g., **SAVE PAPER SAVE NATURE !!**"></textarea>
                                <small class="text-muted">This message will appear at the bottom of receipts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentShopId = null;
let isAdmin = false;
let shops = [];

waitForDependencies(function() {
    // Get user info to determine if admin
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                isAdmin = user && user.role && user.role.name === 'admin';
                
                if (isAdmin) {
                    // Show shop selector and load shops
                    $('#shopSelectorCard').show();
                    // Disable form fields until shop is selected
                    $('#settingsForm input, #settingsForm select, #settingsForm textarea, #settingsForm button').prop('disabled', true);
                    loadShops();
                    
                    // Listen for shop selection changes
                    $('#shopSelector').on('change', function() {
                        currentShopId = $(this).val();
                        if (currentShopId) {
                            loadSettings(currentShopId);
                            // Enable form fields when shop is selected
                            $('#settingsForm input, #settingsForm select, #settingsForm textarea, #settingsForm button').prop('disabled', false);
                        } else {
                            // Clear form if no shop selected
                            $('#settingsForm')[0].reset();
                            $('#settingsForm input, #settingsForm select, #settingsForm textarea, #settingsForm button').prop('disabled', true);
                            $('#shopInfoCard').hide();
                        }
                    });
                } else {
                    // Non-admin: use their shop_id
                    currentShopId = user?.shop_id || user?.shop?.id;
                    if (currentShopId) {
                        // Load shop details for non-admin
                        loadShopDetails(currentShopId);
                        loadSettings(currentShopId);
                    } else {
                        Toast.error('Shop ID is missing. Please contact administrator.');
                    }
                }
            }
        },
        onError: function() {
            // Fallback to blade user
            const user = @json(auth()->user());
            isAdmin = user && user.role && user.role.name === 'admin';
            
            if (isAdmin) {
                $('#shopSelectorCard').show();
                // Disable form fields until shop is selected
                $('#settingsForm input, #settingsForm select, #settingsForm textarea, #settingsForm button').prop('disabled', true);
                loadShops();
                $('#shopSelector').on('change', function() {
                    currentShopId = $(this).val();
                    if (currentShopId) {
                        loadSettings(currentShopId);
                        // Enable form fields when shop is selected
                        $('#settingsForm input, #settingsForm select, #settingsForm textarea, #settingsForm button').prop('disabled', false);
                    } else {
                        $('#settingsForm')[0].reset();
                        $('#settingsForm input, #settingsForm select, #settingsForm textarea, #settingsForm button').prop('disabled', true);
                        $('#shopInfoCard').hide();
                    }
                });
            } else {
                currentShopId = user?.shop_id || user?.shop?.id;
                if (currentShopId) {
                    // Load shop details for non-admin
                    loadShopDetails(currentShopId);
                    loadSettings(currentShopId);
                } else {
                    Toast.error('Shop ID is missing. Please contact administrator.');
                }
            }
        }
    });
    
    $('#settingsForm').on('submit', function(e) {
        e.preventDefault();
        saveSettings();
    });
});

function loadShops() {
    apiCall({
        url: '/api/shops?per_page=1000&status=active',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                shops = response.data.data || [];
                let html = '<option value="">Select a shop to manage settings</option>';
                shops.forEach(function(shop) {
                    html += `<option value="${shop.id}">${shop.name}</option>`;
                });
                $('#shopSelector').html(html);
            }
        }
    });
}

function loadShopDetails(shopId) {
    if (!shopId) return;
    
    // Find shop from loaded shops array
    const shop = shops.find(s => s.id === shopId);
    if (shop) {
        // Display shop information
        $('#displayShopName').text(shop.name || '-');
        $('#displayShopPhone').text(shop.phone || '-');
        $('#displayShopAddress').text(shop.address || '-');
        $('#shopInfoCard').show();
    } else {
        // If shop not in array, fetch it
        apiCall({
            url: `/api/shops/${shopId}`,
            method: 'GET',
            onSuccess: function(response) {
                if (response.success && response.data) {
                    const shop = response.data;
                    $('#displayShopName').text(shop.name || '-');
                    $('#displayShopPhone').text(shop.phone || '-');
                    $('#displayShopAddress').text(shop.address || '-');
                    $('#shopInfoCard').show();
                }
            }
        });
    }
}

function loadSettings(shopId) {
    if (!shopId) {
        shopId = currentShopId;
    }
    
    if (!shopId) {
        Toast.error('Shop ID is missing');
        return;
    }
    
    currentShopId = shopId;
    
    // Load shop details first
    loadShopDetails(shopId);
    
    // Then load settings
    apiCall({
        url: `/api/shop-settings?shop_id=${shopId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const settings = response.data;
                $('#taxEnabled').prop('checked', settings.tax_enabled !== false);
                $('#taxRateCash').val(settings.tax_rate_cash || 23.00);
                $('#taxRateCard').val(settings.tax_rate_card || 5.00);
                $('#taxRateWallet').val(settings.tax_rate_wallet || 0.00);
                const currency = settings.currency || '₹';
                $('#currency').val(currency);
                // Update global currency
                globalCurrency = currency;
                $('#receiptFooterMessage').val(settings.receipt_footer_message || '');
            } else {
                // Use defaults if no settings exist
                Toast.info('Using default settings. Configure and save to customize.');
            }
        }
    });
}

function saveSettings() {
    const shopId = currentShopId;
    if (!shopId) {
        Toast.error('Please select a shop first');
        return;
    }
    
    const data = {
        shop_id: shopId,
        tax_enabled: $('#taxEnabled').is(':checked'),
        tax_rate_cash: parseFloat($('#taxRateCash').val()) || 0,
        tax_rate_card: parseFloat($('#taxRateCard').val()) || 0,
        tax_rate_wallet: parseFloat($('#taxRateWallet').val()) || 0,
        currency: $('#currency').val() || '₹',
        receipt_footer_message: $('#receiptFooterMessage').val() || null,
    };
    
    apiCall({
        url: '/api/shop-settings',
        method: 'POST',
        data: data,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                // Update global currency
                if (data.currency) {
                    globalCurrency = data.currency;
                }
                Toast.success('Settings saved successfully!');
            }
        }
    });
}

</script>
@endpush
@endsection
