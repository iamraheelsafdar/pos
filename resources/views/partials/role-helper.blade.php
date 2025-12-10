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
// For non-admin users (cashier/manager), this should always return their shop_id
// For admin users, returns null (they need to select shop)
function getShopId() {
    const user = @json(auth()->user());
    if (!user) {
        console.error('User not found in getShopId()');
        return null;
    }
    
    // Admin can specify shop_id in form, non-admin uses their shop_id
    const isAdmin = user.role && user.role.name === 'admin';
    
    if (isAdmin) {
        return null; // Admin needs to select shop
    }
    
    // For non-admin users, ensure shop_id exists
    const shopId = user.shop_id || user.shop?.id;
    
    if (!shopId) {
        console.error('Non-admin user missing shop_id:', user);
        // Don't show error here, let the calling function handle it
    }
    
    return shopId;
}

// Enhanced function to get shop ID with API fallback (for non-admin users)
// This ensures we always get the shop_id even if blade data is stale
function getShopIdWithFallback(callback) {
    if (typeof callback !== 'function') {
        // Synchronous fallback
        const shopId = getShopId();
        if (shopId) return shopId;
        
        // If no shop_id, try to get from API (async, so return null)
        console.warn('getShopIdWithFallback called without callback - shop_id may be missing');
        return null;
    }
    
    // Async version with callback
    const user = @json(auth()->user());
    if (!user) {
        callback(null);
        return;
    }
    
    const isAdmin = user.role && user.role.name === 'admin';
    if (isAdmin) {
        callback(null);
        return;
    }
    
    // Check if we have shop_id from blade
    const shopId = user.shop_id || user.shop?.id;
    if (shopId) {
        callback(shopId);
        return;
    }
    
    // If no shop_id, fetch from API
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const apiUser = response.data;
                const apiShopId = apiUser?.shop_id || apiUser?.shop?.id;
                if (apiShopId) {
                    callback(apiShopId);
                } else {
                    console.error('User missing shop_id from API:', apiUser);
                    callback(null);
                }
            } else {
                callback(null);
            }
        },
        onError: function() {
            callback(null);
        }
    });
}

// Load currency when page loads
if (typeof waitForDependencies === 'function') {
    waitForDependencies(function() {
        loadCurrency();
    });
} else if (typeof $ !== 'undefined') {
    $(document).ready(function() {
        loadCurrency();
    });
} else {
    // Fallback: wait for jQuery
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                if (typeof $ !== 'undefined') {
                    $(document).ready(function() {
                        loadCurrency();
                    });
                }
            }, 100);
        });
    } else {
        setTimeout(function() {
            if (typeof $ !== 'undefined') {
                $(document).ready(function() {
                    loadCurrency();
                });
            }
        }, 100);
    }
}
</script>

