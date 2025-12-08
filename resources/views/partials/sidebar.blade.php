<aside class="sidebar" id="sidebar">
    <ul class="sidebar-menu">
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-speedometer2"></i>
                </span>
                <span class="sidebar-menu-text">Dashboard</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <span class="sidebar-menu-label">Sales</span>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('orders.create') }}" class="sidebar-menu-link {{ request()->routeIs('orders.create') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-cart-plus"></i>
                </span>
                <span class="sidebar-menu-text">New Order</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('orders.index') }}" class="sidebar-menu-link {{ request()->routeIs('orders.*') && !request()->routeIs('orders.create') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-receipt"></i>
                </span>
                <span class="sidebar-menu-text">Orders</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('shifts.index') }}" class="sidebar-menu-link {{ request()->routeIs('shifts.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-clock-history"></i>
                </span>
                <span class="sidebar-menu-text">Shifts</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <span class="sidebar-menu-label">Products</span>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('items.index') }}" class="sidebar-menu-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-box-seam"></i>
                </span>
                <span class="sidebar-menu-text">Items</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('categories.index') }}" class="sidebar-menu-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-tags"></i>
                </span>
                <span class="sidebar-menu-text">Categories</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('inventory.index') }}" class="sidebar-menu-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-boxes"></i>
                </span>
                <span class="sidebar-menu-text">Inventory</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <span class="sidebar-menu-label">Customers</span>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('customers.index') }}" class="sidebar-menu-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-people"></i>
                </span>
                <span class="sidebar-menu-text">Customers</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <span class="sidebar-menu-label">Settings</span>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('shops.index') }}" class="sidebar-menu-link {{ request()->routeIs('shops.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-shop"></i>
                </span>
                <span class="sidebar-menu-text">Shops</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('suppliers.index') }}" class="sidebar-menu-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-truck"></i>
                </span>
                <span class="sidebar-menu-text">Suppliers</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('discounts.index') }}" class="sidebar-menu-link {{ request()->routeIs('discounts.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-percent"></i>
                </span>
                <span class="sidebar-menu-text">Discounts</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('tables.index') }}" class="sidebar-menu-link {{ request()->routeIs('tables.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-table"></i>
                </span>
                <span class="sidebar-menu-text">Tables</span>
            </a>
        </li>

        <li class="sidebar-menu-item mt-auto">
            <button class="sidebar-menu-link w-100 text-start border-0 bg-transparent" id="sidebarToggle" style="cursor: pointer;">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-chevron-left" id="toggleIcon"></i>
                </span>
                <span class="sidebar-menu-text" id="toggleText">Collapse Menu</span>
            </button>
        </li>
    </ul>
</aside>

