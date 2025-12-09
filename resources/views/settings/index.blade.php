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

                <!-- Shop Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-shop me-2"></i>Shop Information (for Receipts)</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shop Name</label>
                                <input type="text" class="form-control" id="shopName" placeholder="Your Shop Name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shop Phone</label>
                                <input type="text" class="form-control" id="shopPhone" placeholder="+1234567890">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Shop Address</label>
                                <textarea class="form-control" id="shopAddress" rows="2" placeholder="Full address"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shop Email</label>
                                <input type="email" class="form-control" id="shopEmail" placeholder="shop@example.com">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Receipt Footer Message</label>
                                <textarea class="form-control" id="receiptFooterMessage" rows="2" placeholder="e.g., **SAVE PAPER SAVE NATURE !!**"></textarea>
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
waitForDependencies(function() {
    loadSettings();
    
    $('#settingsForm').on('submit', function(e) {
        e.preventDefault();
        saveSettings();
    });
});

function loadSettings() {
    const shopId = getShopId();
    if (!shopId) {
        Toast.error('Shop ID is missing');
        return;
    }
    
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
                $('#shopName').val(settings.shop_name || '');
                $('#shopAddress').val(settings.shop_address || '');
                $('#shopPhone').val(settings.shop_phone || '');
                $('#shopEmail').val(settings.shop_email || '');
                $('#receiptFooterMessage').val(settings.receipt_footer_message || '');
            } else {
                // Use defaults if no settings exist
                Toast.info('Using default settings. Configure and save to customize.');
            }
        }
    });
}

function saveSettings() {
    const shopId = getShopId();
    if (!shopId) {
        Toast.error('Shop ID is missing');
        return;
    }
    
    const data = {
        shop_id: shopId,
        tax_enabled: $('#taxEnabled').is(':checked'),
        tax_rate_cash: parseFloat($('#taxRateCash').val()) || 0,
        tax_rate_card: parseFloat($('#taxRateCard').val()) || 0,
        tax_rate_wallet: parseFloat($('#taxRateWallet').val()) || 0,
        currency: $('#currency').val() || '₹',
        shop_name: $('#shopName').val() || null,
        shop_address: $('#shopAddress').val() || null,
        shop_phone: $('#shopPhone').val() || null,
        shop_email: $('#shopEmail').val() || null,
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
