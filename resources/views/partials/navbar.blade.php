<nav class="navbar navbar-expand-lg navbar-light shadow-sm" style="height: 70px; background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-bottom: 2px solid #e9ecef;">
    <div class="container-fluid">
        <button class="btn btn-link text-dark d-lg-none me-2" id="mobileSidebarToggle" type="button" style="text-decoration: none;">
            <i class="bi bi-list fs-4"></i>
        </button>
        
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard.index') }}" style="font-weight: 800; font-size: 1.5rem;">
            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                <i class="bi bi-cart-check text-white"></i>
            </div>
            <span class="d-none d-sm-inline" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">POS System</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" style="color: #1e293b; font-weight: 600;">
                        <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; flex-shrink: 0;">
                            <i class="bi bi-person-fill text-white"></i>
                        </div>
                        <span class="d-none d-sm-inline text-truncate" style="max-width: 150px;">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="border-radius: 12px; border: none; margin-top: 10px;">
                        <li>
                            <a class="dropdown-item" href="{{ route('dashboard.profile') }}" style="padding: 0.75rem 1.25rem;">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('dashboard.settings') }}" style="padding: 0.75rem 1.25rem;">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="padding: 0.75rem 1.25rem; font-weight: 600;">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
