<div class="card border-0 shadow-sm mb-4" id="filtersCard" style="display: none;">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="bi bi-funnel me-2"></i>Advanced Filters
        </h6>
        <button class="btn btn-sm btn-link text-muted" onclick="toggleFilters()">
            <i class="bi bi-chevron-up" id="filterToggleIcon"></i>
        </button>
    </div>
    <div class="card-body" id="filtersBody">
        <form id="filterForm" onsubmit="applyFilters(event)">
            <div class="row g-2 g-md-3">
                @if(isset($showShopFilter) && $showShopFilter)
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small">Shop</label>
                    <select class="form-select form-select-sm" name="shop_id" id="filterShopId">
                        <option value="">All Shops</option>
                    </select>
                </div>
                @endif
                
                @if(isset($showStatusFilter) && $showStatusFilter)
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small">Status</label>
                    <select class="form-select form-select-sm" name="status" id="filterStatus">
                        <option value="">All Status</option>
                        @if(isset($statusOptions))
                            @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                @endif
                
                @if(isset($showIsActiveFilter) && $showIsActiveFilter)
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small">Active Status</label>
                    <select class="form-select form-select-sm" name="is_active" id="filterIsActive">
                        <option value="">All</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                @endif
                
                @if(isset($showDateRange) && $showDateRange)
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small">Date From</label>
                    <input type="date" class="form-control form-control-sm" name="date_from" id="filterDateFrom">
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small">Date To</label>
                    <input type="date" class="form-control form-control-sm" name="date_to" id="filterDateTo">
                </div>
                @endif
                
                @if(isset($showSearch) && $showSearch)
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small">Search</label>
                    <input type="text" class="form-control form-control-sm" name="search" id="filterSearch" placeholder="Search...">
                </div>
                @endif
                
                @if(isset($customFilters))
                    @foreach($customFilters as $filter)
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label small">{{ $filter['label'] }}</label>
                        @if($filter['type'] === 'select')
                            <select class="form-select form-select-sm" name="{{ $filter['name'] }}" id="filter{{ ucfirst(str_replace('_', '', $filter['name'])) }}">
                                <option value="">All</option>
                                @if(isset($filter['options']) && is_array($filter['options']))
                                    @foreach($filter['options'] as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                @endif
                            </select>
                        @elseif($filter['type'] === 'date')
                            <input type="date" class="form-control form-control-sm" name="{{ $filter['name'] }}" id="filter{{ ucfirst(str_replace('_', '', $filter['name'])) }}">
                        @else
                            <input type="text" class="form-control form-control-sm" name="{{ $filter['name'] }}" id="filter{{ ucfirst(str_replace('_', '', $filter['name'])) }}" placeholder="{{ $filter['placeholder'] ?? '' }}">
                        @endif
                    </div>
                    @endforeach
                @endif
                
                <div class="col-md-12 d-flex gap-2 align-items-end flex-wrap">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill flex-md-grow-0">
                        <i class="bi bi-search me-1"></i>Apply Filters
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm flex-fill flex-md-grow-0" onclick="clearFilters()">
                        <i class="bi bi-x-circle me-1"></i>Clear
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let filtersExpanded = false;
let currentFilters = {};

// Helper function to safely use jQuery
function safeJQuery(callback) {
    if (typeof waitForDependencies === 'function') {
        waitForDependencies(callback);
    } else if (typeof $ !== 'undefined' && typeof jQuery !== 'undefined') {
        if (typeof callback === 'function') {
            callback();
        }
    } else {
        // Fallback: wait for jQuery to load
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    if (typeof $ !== 'undefined') {
                        callback();
                    }
                }, 100);
            });
        } else {
            setTimeout(function() {
                if (typeof $ !== 'undefined') {
                    callback();
                } else {
                    // Try again after a short delay
                    setTimeout(callback, 200);
                }
            }, 100);
        }
    }
}

function toggleFilters() {
    safeJQuery(function() {
        filtersExpanded = !filtersExpanded;
        $('#filtersBody').slideToggle();
        $('#filterToggleIcon').toggleClass('bi-chevron-up bi-chevron-down');
    });
}

function applyFilters(event) {
    if (event) event.preventDefault();
    
    // Collect all filter values
    const formData = new FormData(document.getElementById('filterForm'));
    currentFilters = {};
    
    for (let [key, value] of formData.entries()) {
        if (value && value.trim() !== '') {
            currentFilters[key] = value.trim();
        }
    }
    
    // Reload data with filters
    if (typeof loadData === 'function') {
        loadData(1, currentFilters);
    } else if (typeof loadItems === 'function') {
        loadItems(1);
    } else if (typeof loadCustomers === 'function') {
        loadCustomers(1);
    } else if (typeof loadOrders === 'function') {
        loadOrders(1);
    }
    // Add more fallbacks as needed
    
    // Show active filters badge
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    
    // Reload data without filters
    if (typeof loadData === 'function') {
        loadData(1, {});
    } else if (typeof loadItems === 'function') {
        loadItems(1);
    } else if (typeof loadCustomers === 'function') {
        loadCustomers(1);
    } else if (typeof loadOrders === 'function') {
        loadOrders(1);
    }
    
    updateFilterBadge();
}

function updateFilterBadge() {
    const activeCount = Object.keys(currentFilters).length;
    safeJQuery(function() {
        if (activeCount > 0) {
            $('#filtersCard').show();
            if (!$('#filterBadge').length) {
                $('.d-flex.justify-content-between.align-items-center.mb-4').first().prepend(
                    `<span class="badge bg-info" id="filterBadge">${activeCount} filter(s) active</span>`
                );
            } else {
                $('#filterBadge').text(`${activeCount} filter(s) active`);
            }
        } else {
            $('#filterBadge').remove();
        }
    });
}

// Load shops into filter dropdown if shop filter is enabled
@if(isset($showShopFilter) && $showShopFilter)
function loadShopFilterOptions() {
    // Get user info to determine if admin
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                const isAdmin = user && user.role && user.role.name === 'admin';
                
                if (isAdmin) {
                    // Load all shops for admin
                    apiCall({
                        url: '/api/shops?per_page=1000&status=active',
                        method: 'GET',
                        onSuccess: function(response) {
                            if (response.success && response.data) {
                                const shops = response.data.data || [];
                                let html = '<option value="">All Shops</option>';
                                shops.forEach(function(shop) {
                                    html += `<option value="${shop.id}">${shop.name}</option>`;
                                });
                                safeJQuery(function() {
                                    $('#filterShopId').html(html);
                                });
                            }
                        },
                        onError: function() {
                            console.error('Failed to load shops for filter');
                        }
                    });
                } else {
                    // Non-admin: only show their shop
                    const shopId = user?.shop_id || user?.shop?.id;
                    if (shopId) {
                        apiCall({
                            url: `/api/shops/${shopId}`,
                            method: 'GET',
                            onSuccess: function(response) {
                                if (response.success && response.data) {
                                    const shop = response.data;
                                    let html = '<option value="">All Shops</option>';
                                    html += `<option value="${shop.id}">${shop.name}</option>`;
                                    safeJQuery(function() {
                                        $('#filterShopId').html(html);
                                        // For non-admin, they can only see their shop, so disable the filter
                                        $('#filterShopId').prop('disabled', true);
                                    });
                                }
                            },
                            onError: function() {
                                console.error('Failed to load shop for filter');
                            }
                        });
                    } else {
                        // No shop_id, hide the filter
                        safeJQuery(function() {
                            $('#filterShopId').closest('.col-12').hide();
                        });
                    }
                }
            }
        },
        onError: function() {
            // Fallback to blade user
            const user = @json(auth()->user());
            const isAdmin = user && user.role && user.role.name === 'admin';
            
            if (isAdmin) {
                // Try to load shops
                apiCall({
                    url: '/api/shops?per_page=1000&status=active',
                    method: 'GET',
                    onSuccess: function(response) {
                        if (response.success && response.data) {
                            const shops = response.data.data || [];
                            let html = '<option value="">All Shops</option>';
                            shops.forEach(function(shop) {
                                html += `<option value="${shop.id}">${shop.name}</option>`;
                            });
                            safeJQuery(function() {
                                $('#filterShopId').html(html);
                            });
                        }
                    }
                });
            } else {
                const shopId = user?.shop_id || user?.shop?.id;
                if (shopId) {
                    let html = '<option value="">All Shops</option>';
                    html += `<option value="${shopId}">My Shop</option>`;
                    safeJQuery(function() {
                        $('#filterShopId').html(html);
                        $('#filterShopId').prop('disabled', true);
                    });
                } else {
                    safeJQuery(function() {
                        $('#filterShopId').closest('.col-12').hide();
                    });
                }
            }
        }
    });
}

// Load shop filter options when page loads
safeJQuery(function() {
    loadShopFilterOptions();
});
@endif

// Show filters card if any filters are defined
@if(isset($showShopFilter) || isset($showStatusFilter) || isset($showDateRange) || isset($showSearch) || isset($customFilters))
    safeJQuery(function() {
        $('#filtersCard').show();
    });
@endif
</script>

