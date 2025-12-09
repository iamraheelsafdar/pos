<script>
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
</script>

