<script>
// Global currency variable - will be loaded from settings
let globalCurrency = '₹'; // Default currency

// Load currency from shop settings
function loadCurrency() {
    const user = @json(auth()->user());
    let shopId = null;
    
    if (user && user.role && user.role.name === 'admin') {
        // Admin can see all, but we need a shop_id for settings
        // Try to get from first shop or use default
        // For now, we'll use the user's shop_id if available
        shopId = user.shop_id;
    } else {
        shopId = user ? user.shop_id : null;
    }
    
    if (shopId) {
        apiCall({
            url: `/api/shop-settings?shop_id=${shopId}`,
            method: 'GET',
            onSuccess: function(response) {
                if (response.success && response.data && response.data.currency) {
                    globalCurrency = response.data.currency;
                }
            },
            onError: function() {
                // Keep default currency
            }
        });
    }
}

// Format currency helper function
function formatCurrency(amount, showDecimals = true) {
    const num = parseFloat(amount) || 0;
    if (showDecimals) {
        return globalCurrency + num.toFixed(2);
    }
    return globalCurrency + Math.round(num).toString();
}

// Format currency with thousands separator
function formatCurrencyWithCommas(amount) {
    const num = parseFloat(amount) || 0;
    return globalCurrency + num.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

// Helper function to get shop filter for API calls
function getShopFilter() {
    const user = @json(auth()->user());
    const isAdmin = user && user.role && user.role.name === 'admin';
    // Admin can see all, so don't filter by shop_id
    // Non-admin users will be filtered automatically by the service
    return isAdmin ? '' : (user.shop_id ? '&shop_id=' + user.shop_id : '');
}

// Helper function to get shop ID for create operations
function getShopId() {
    const user = @json(auth()->user());
    if (!user) return null;
    // Admin can specify shop_id in form, non-admin uses their shop_id
    const isAdmin = user.role && user.role.name === 'admin';
    return isAdmin ? null : user.shop_id;
}

// Load currency when page loads
$(document).ready(function() {
    loadCurrency();
});
</script>

