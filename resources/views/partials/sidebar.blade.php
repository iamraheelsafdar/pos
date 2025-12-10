<div class="sidebar-overlay" id="sidebarOverlay"></div>
<aside class="sidebar" id="sidebar">
    <ul class="sidebar-menu">
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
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
            <a href="{{ route('dashboard.orders.create') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.orders.create') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-cart-plus"></i>
                </span>
                <span class="sidebar-menu-text">New Order</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.orders.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.orders.*') && !request()->routeIs('dashboard.orders.create') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-receipt"></i>
                </span>
                <span class="sidebar-menu-text">Orders</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.shifts.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.shifts.*') ? 'active' : '' }}">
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
            <a href="{{ route('dashboard.items.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.items.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-box-seam"></i>
                </span>
                <span class="sidebar-menu-text">Items</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.categories.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.categories.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-tags"></i>
                </span>
                <span class="sidebar-menu-text">Categories</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.inventory.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.inventory.*') ? 'active' : '' }}">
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
            <a href="{{ route('dashboard.customers.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.customers.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-people"></i>
                </span>
                <span class="sidebar-menu-text">Customers</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <span class="sidebar-menu-label">HR & Finance</span>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.staff.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.staff.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-people-fill"></i>
                </span>
                <span class="sidebar-menu-text">Staff</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.salaries.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.salaries.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-cash-coin"></i>
                </span>
                <span class="sidebar-menu-text">Salaries</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.expenses.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.expenses.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-receipt-cutoff"></i>
                </span>
                <span class="sidebar-menu-text">Expenses</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <span class="sidebar-menu-label">Settings</span>
        </li>
        @php
            $user = auth()->user();
            $isAdmin = $user && $user->role && $user->role->name === 'admin';
        @endphp
        @if($isAdmin)
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.users.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-people"></i>
                </span>
                <span class="sidebar-menu-text">Users</span>
            </a>
        </li>
        @endif
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.shops.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.shops.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-shop"></i>
                </span>
                <span class="sidebar-menu-text">Shops</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.suppliers.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.suppliers.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-truck"></i>
                </span>
                <span class="sidebar-menu-text">Suppliers</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.discounts.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.discounts.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-percent"></i>
                </span>
                <span class="sidebar-menu-text">Discounts</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.tables.index') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.tables.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-table"></i>
                </span>
                <span class="sidebar-menu-text">Tables</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <span class="sidebar-menu-label">Account</span>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.profile') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.profile') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-person-circle"></i>
                </span>
                <span class="sidebar-menu-text">Profile</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="{{ route('dashboard.settings') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard.settings') ? 'active' : '' }}">
                <span class="sidebar-menu-icon">
                    <i class="bi bi-gear"></i>
                </span>
                <span class="sidebar-menu-text">Settings</span>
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

