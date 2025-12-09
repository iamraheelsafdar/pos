<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS System')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;
            --header-height: 60px;
        }

        body {
            overflow-x: hidden;
        }

        .sidebar {
            position: fixed;
            top: var(--header-height);
            left: 0;
            height: calc(100vh - var(--header-height));
            width: var(--sidebar-width);
            background: #1e293b;
            color: #fff;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #1e293b;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 3px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu-item {
            margin: 0;
        }

        .sidebar-menu-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-menu-link:hover {
            background: #334155;
            color: #fff;
            border-left-color: #3b82f6;
        }

        .sidebar-menu-link.active {
            background: #334155;
            color: #fff;
            border-left-color: #3b82f6;
        }

        .sidebar-menu-icon {
            width: 24px;
            height: 24px;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar.collapsed .sidebar-menu-text {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu-icon {
            margin-right: 0;
        }

        .sidebar-menu-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 20px;
            color: #64748b;
            font-weight: 600;
            margin-top: 8px;
        }

        .sidebar.collapsed .sidebar-menu-label {
            display: none;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            min-height: calc(100vh - var(--header-height));
            padding: 20px;
        }

        .main-content.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }

        .navbar {
            height: var(--header-height);
            z-index: 1001;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .main-content.sidebar-collapsed {
                margin-left: 0;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @if(auth()->check())
        @include('partials.navbar')
        @include('partials.sidebar')
        @include('partials.toast')
    @endif

    <main class="main-content @if(session('sidebar_collapsed')) sidebar-collapsed @endif" id="mainContent">
        @yield('content')
    </main>
    
    @if(session('jwt_token'))
    <script>
        // Store JWT token in localStorage for API calls
        localStorage.setItem('jwt_token', '{{ session('jwt_token') }}');
    </script>
    @endif

    <!-- jQuery (for AJAX) - Must load first -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Helper function to wait for dependencies - Available globally
        window.waitForDependencies = function(callback) {
            function checkDependencies() {
                // For authenticated pages, wait for apiCall and Toast
                // For non-authenticated pages, just wait for jQuery
                if (typeof $ === 'undefined') {
                    setTimeout(checkDependencies, 50);
                    return;
                }
                
                // If apiCall is expected (authenticated pages), wait for it
                if (typeof window.requiresApiCall !== 'undefined' && window.requiresApiCall) {
                    if (typeof apiCall === 'undefined' || typeof Toast === 'undefined') {
                        setTimeout(checkDependencies, 50);
                        return;
                    }
                }
                
                callback();
            }
            checkDependencies();
        };
    </script>
    
    @if(auth()->check())
        <script>
        // Mark that this page requires apiCall
        window.requiresApiCall = true;
        
        // Toast Notification System - Must load after Bootstrap
        window.Toast = {
            show: function(message, type = 'info', duration = 5000) {
                if (typeof bootstrap === 'undefined') {
                    console.error('Bootstrap is not loaded');
                    return;
                }
                
                const toastId = 'toast-' + Date.now();
                const bgClass = {
                    'success': 'bg-success',
                    'error': 'bg-danger',
                    'warning': 'bg-warning',
                    'info': 'bg-info'
                }[type] || 'bg-info';
                
                const icon = {
                    'success': 'bi-check-circle',
                    'error': 'bi-exclamation-triangle',
                    'warning': 'bi-exclamation-triangle',
                    'info': 'bi-info-circle'
                }[type] || 'bi-info-circle';
                
                const toastHtml = `
                    <div id="${toastId}" class="toast ${bgClass} text-white" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header ${bgClass} text-white border-0">
                            <i class="bi ${icon} me-2"></i>
                            <strong class="me-auto">${type.charAt(0).toUpperCase() + type.slice(1)}</strong>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">
                            ${message}
                        </div>
                    </div>
                `;
                
                const container = document.getElementById('toastContainer');
                if (!container) {
                    console.error('Toast container not found');
                    return;
                }
                
                container.insertAdjacentHTML('beforeend', toastHtml);
                
                const toastElement = document.getElementById(toastId);
                const toast = new bootstrap.Toast(toastElement, {
                    autohide: true,
                    delay: duration
                });
                
                toast.show();
                
                toastElement.addEventListener('hidden.bs.toast', function() {
                    toastElement.remove();
                });
            },
            success: function(message, duration = 5000) {
                this.show(message, 'success', duration);
            },
            error: function(message, duration = 5000) {
                this.show(message, 'error', duration);
            },
            warning: function(message, duration = 5000) {
                this.show(message, 'warning', duration);
            },
            info: function(message, duration = 5000) {
                this.show(message, 'info', duration);
            }
        };
        </script>
        
        @include('partials.api-handler')
        @include('partials.role-helper')
    @endif
    
    <script>
        // Sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const toggleBtn = document.getElementById('sidebarToggle');
            const mobileToggleBtn = document.getElementById('mobileSidebarToggle');

            function toggleSidebar() {
                if (!sidebar || !mainContent) return;
                
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('sidebar-collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebar_collapsed', isCollapsed);
                
                // Update toggle icon
                const toggleIcon = document.getElementById('toggleIcon');
                const toggleText = document.getElementById('toggleText');
                if (toggleIcon) {
                    toggleIcon.className = isCollapsed ? 'bi bi-chevron-right' : 'bi bi-chevron-left';
                }
                if (toggleText) {
                    toggleText.textContent = isCollapsed ? 'Expand Menu' : 'Collapse Menu';
                }
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', toggleSidebar);
            }

            if (mobileToggleBtn) {
                mobileToggleBtn.addEventListener('click', function() {
                    if (sidebar) {
                        sidebar.classList.toggle('show');
                    }
                });
            }

            // Restore sidebar state
            if (sidebar && mainContent && localStorage.getItem('sidebar_collapsed') === 'true') {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('sidebar-collapsed');
            }

            // Close sidebar on mobile when clicking outside
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 && sidebar && mobileToggleBtn) {
                    if (!sidebar.contains(e.target) && !mobileToggleBtn.contains(e.target) && sidebar.classList.contains('show')) {
                        sidebar.classList.remove('show');
                    }
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
