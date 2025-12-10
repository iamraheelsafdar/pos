<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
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
            --header-height: 70px;
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --primary-gradient-hover: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --card-shadow: 0 2px 15px rgba(0,0,0,0.08);
            --card-shadow-hover: 0 8px 30px rgba(0,0,0,0.12);
        }

        body {
            overflow-x: hidden;
            background-color: #f8f9fa;
        }
        
        /* Enhanced Card Styles */
        .card {
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        
        .card:hover {
            box-shadow: var(--card-shadow-hover) !important;
            transform: translateY(-2px);
        }
        
        .card-header {
            border-radius: 16px 16px 0 0 !important;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            font-weight: 600;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 1.25rem 1.5rem;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-shadow-hover);
        }
        
        .stat-card.primary { border-left-color: #667eea; }
        .stat-card.success { border-left-color: #11998e; }
        .stat-card.warning { border-left-color: #f5576c; }
        .stat-card.info { border-left-color: #4facfe; }
        
        /* Enhanced Button Styles */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.625rem 1.5rem;
        }
        
        .btn-primary:hover {
            background: var(--primary-gradient-hover);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success {
            background: var(--success-gradient);
            border: none;
            color: white;
        }
        
        .btn-warning {
            background: var(--warning-gradient);
            border: none;
            color: white;
        }
        
        .btn-info {
            background: var(--info-gradient);
            border: none;
            color: white;
        }
        
        .btn-danger {
            background: var(--danger-gradient);
            border: none;
            color: white;
        }
        
        .btn-outline-primary {
            border: 2px solid #667eea;
            color: #667eea;
            font-weight: 600;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-gradient);
            border-color: transparent;
            color: white;
        }
        
        /* Enhanced Table Styles */
        .table {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table thead th {
            background: var(--primary-gradient);
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
            border: none;
            padding: 1.25rem 1rem;
            position: relative;
        }
        
        .table thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255,255,255,0.3);
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .table tbody tr:hover {
            background: linear-gradient(90deg, #f8f9fa 0%, #ffffff 100%);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        /* Enhanced Badge Styles */
        .badge {
            padding: 0.5em 0.9em;
            font-weight: 600;
            border-radius: 8px;
            font-size: 0.75rem;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        
        .badge.bg-success {
            background: var(--success-gradient) !important;
        }
        
        .badge.bg-warning {
            background: var(--warning-gradient) !important;
        }
        
        .badge.bg-info {
            background: var(--info-gradient) !important;
        }
        
        .badge.bg-danger {
            background: var(--danger-gradient) !important;
        }
        
        .badge.bg-primary {
            background: var(--primary-gradient) !important;
        }
        
        /* Enhanced Form Styles */
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
            transform: translateY(-1px);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .input-group-text {
            border-radius: 10px 0 0 10px;
            border: 2px solid #e9ecef;
            background: #f8f9fa;
        }
        
        /* Enhanced Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .modal-header {
            border-bottom: 2px solid #f0f0f0;
            border-radius: 20px 20px 0 0;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 1.5rem 2rem;
        }
        
        .modal-title {
            font-weight: 700;
            font-size: 1.25rem;
            color: #1e293b;
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .modal-footer {
            border-top: 2px solid #f0f0f0;
            padding: 1.5rem 2rem;
            background: #f8f9fa;
        }
        
        /* Enhanced Pagination */
        #paginationContainer {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border: 1px solid #e9ecef;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .pagination {
            margin: 0;
        }
        
        .pagination .page-link {
            border-radius: 8px;
            margin: 0 3px;
            border: 1px solid #dee2e6;
            color: #667eea;
            padding: 0.5rem 0.75rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .pagination .page-link:hover {
            background: #f0f0f0;
            border-color: #667eea;
            transform: translateY(-1px);
        }
        
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            color: white;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }
        
        .pagination .page-item.disabled .page-link {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .pagination .page-item.disabled .page-link:hover {
            transform: none;
        }
        
        /* Enhanced Filter Card */
        #filtersCard {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: 1px solid #e9ecef;
        }
        
        #filtersCard .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        #filtersCard .card-header h6 {
            color: white;
            font-weight: 700;
        }
        
        #filtersCard .card-header .btn-link {
            color: white;
        }
        
        /* Page Headers */
        .page-header h1 {
            font-weight: 800;
            font-size: 2rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }
        
        .page-header p {
            color: #6c757d;
            font-size: 1rem;
        }
        
        /* Loading States */
        .spinner-border {
            width: 2rem;
            height: 2rem;
            border-width: 0.2em;
        }
        
        /* Smooth Animations */
        * {
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        
        /* Container Improvements */
        .container-fluid {
            padding: 2rem;
        }
        
        /* Header Improvements */
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background: white !important;
        }
        
        /* Sidebar Enhancements */
        .sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-menu-link.active {
            background: linear-gradient(90deg, rgba(102, 126, 234, 0.2) 0%, transparent 100%);
            border-left-color: #667eea;
        }
        
        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            opacity: 0.3;
            margin-bottom: 1rem;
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
        
        @media (max-width: 767px) {
            .navbar {
                z-index: 1002;
            }
            .sidebar {
                z-index: 1001;
            }
            
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1000;
                display: none;
                transition: opacity 0.3s ease;
            }
            
            .sidebar-overlay.show {
                display: block;
            }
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
            padding: 20px;
            margin-top: var(--header-height);
            width: calc(100% - var(--sidebar-width));
        }

        .main-content.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width);
            width: calc(100% - var(--sidebar-collapsed-width));
        }
        
        .content-wrapper {
            max-height: calc(100vh - var(--header-height));
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 20px;
        }
        
        /* Ensure proper spacing on all devices */
        @media (min-width: 1200px) {
            .container-fluid {
                padding: 2rem;
            }
        }
        
        @media (min-width: 992px) and (max-width: 1199px) {
            .container-fluid {
                padding: 1.5rem;
            }
        }
        
        @media (min-width: 768px) and (max-width: 991px) {
            .container-fluid {
                padding: 1.25rem;
            }
        }
        
        .content-wrapper::-webkit-scrollbar {
            width: 8px;
        }
        
        .content-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .content-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        
        .content-wrapper::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        

        .navbar {
            height: var(--header-height);
            z-index: 999;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
        }
        
        .sidebar {
            z-index: 1000;
        }

        /* Tablet Styles (768px - 1024px) */
        @media (min-width: 768px) and (max-width: 1024px) {
            .sidebar {
                width: 220px;
            }
            
            .main-content {
                margin-left: 220px;
                width: calc(100% - 220px);
            }
            
            .main-content.sidebar-collapsed {
                margin-left: var(--sidebar-collapsed-width);
                width: calc(100% - var(--sidebar-collapsed-width));
            }
            
            .container-fluid {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .table {
                font-size: 0.9rem;
            }
            
            .table thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.7rem;
            }
            
            .table tbody td {
                padding: 0.75rem 0.5rem;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
        }
        
        /* Mobile Styles (max-width: 767px) */
        @media (max-width: 767px) {
            :root {
                --header-height: 60px;
            }
            
            .navbar {
                height: 60px;
                padding: 0.5rem 1rem;
            }
            
            .navbar-brand {
                font-size: 1.1rem !important;
            }
            
            .navbar-brand > div {
                width: 32px !important;
                height: 32px !important;
                margin-right: 8px !important;
            }
            
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
                z-index: 1001;
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            }
            
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1000;
            }
            
            .sidebar.show + .sidebar-overlay,
            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0 !important;
                margin-top: 60px !important;
                width: 100% !important;
                padding: 1rem !important;
            }

            .main-content.sidebar-collapsed {
                margin-left: 0 !important;
                width: 100% !important;
            }
            
            .content-wrapper {
                max-height: none;
                overflow-y: visible;
            }
            
            .container-fluid {
                padding: 0.5rem;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1rem;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .page-header .btn {
                width: 100%;
            }
            
            .card {
                border-radius: 12px;
                margin-bottom: 1rem;
            }
            
            .card-header {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .table-responsive {
                font-size: 0.85rem;
            }
            
            .table thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.65rem;
            }
            
            .table tbody td {
                padding: 0.75rem 0.5rem;
                font-size: 0.85rem;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
            
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
            
            .badge {
                font-size: 0.7rem;
                padding: 0.35em 0.6em;
            }
            
            .form-control, .form-select {
                font-size: 0.9rem;
                padding: 0.625rem 0.75rem;
            }
            
            .form-label {
                font-size: 0.8rem;
            }
            
            .modal-dialog {
                margin: 0.5rem;
            }
            
            .modal-content {
                border-radius: 16px;
            }
            
            .modal-header {
                padding: 1rem 1.25rem;
            }
            
            .modal-body {
                padding: 1.25rem;
            }
            
            .modal-footer {
                padding: 1rem 1.25rem;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-card h2 {
                font-size: 1.75rem;
            }
            
            .stat-card h3 {
                font-size: 1.5rem;
            }
            
            #filtersCard {
                margin-bottom: 1rem;
            }
            
            #filtersCard .card-body {
                padding: 1rem;
            }
            
            #filtersCard .row > div {
                margin-bottom: 0.75rem;
            }
            
            #paginationContainer {
                flex-direction: column;
                gap: 1rem;
                align-items: center;
                text-align: center;
            }
            
            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .pagination .page-link {
                padding: 0.375rem 0.5rem;
                font-size: 0.8rem;
            }
            
            /* Dashboard specific */
            .row.g-4 {
                --bs-gutter-y: 1rem;
                --bs-gutter-x: 1rem;
            }
            
            .row.g-4 > * {
                padding-right: calc(var(--bs-gutter-x) * 0.5);
                padding-left: calc(var(--bs-gutter-x) * 0.5);
                margin-top: var(--bs-gutter-y);
            }
            
            /* Order creation page */
            .row > .col-lg-8,
            .row > .col-lg-4 {
                margin-bottom: 1rem;
            }
            
            #orderDetailsCard,
            #orderSummaryCard {
                position: relative !important;
                top: auto !important;
                max-height: none !important;
            }
            
            /* Item cards */
            .item-card {
                margin-bottom: 1rem;
            }
            
            /* Tables - make horizontal scroll on mobile */
            .table-responsive {
                -webkit-overflow-scrolling: touch;
                overflow-x: auto;
                display: block;
                width: 100%;
            }
            
            .table {
                width: 100%;
                min-width: 600px;
            }
            
            /* Action buttons - keep inline but smaller on mobile */
            td .btn-sm {
                padding: 0.25rem 0.5rem;
                margin: 0.125rem;
                font-size: 0.7rem;
            }
            
            /* Stack buttons vertically in action column on very small screens */
            @media (max-width: 400px) {
                td .btn-sm {
                    display: block;
                    width: 100%;
                    margin: 0.25rem 0;
                }
            }
            
            /* Navbar adjustments */
            .navbar-brand span {
                font-size: 1rem !important;
            }
            
            .nav-link {
                padding: 0.5rem 0.75rem;
            }
            
            /* Dropdown adjustments */
            .dropdown-menu {
                width: 100%;
                max-width: 200px;
            }
            
            /* Card adjustments */
            .card-header h5,
            .card-header h6 {
                font-size: 1rem;
            }
            
            /* Form adjustments */
            .input-group {
                flex-wrap: wrap;
            }
            
            .input-group .btn {
                width: 100%;
                margin-top: 0.5rem;
            }
            
            @media (min-width: 576px) {
                .input-group .btn {
                    width: auto;
                    margin-top: 0;
                }
            }
            
            /* Stat card icons smaller on mobile */
            .stat-card > div > div:last-child {
                width: 50px !important;
                height: 50px !important;
            }
            
            .stat-card > div > div:last-child i {
                font-size: 1.5rem !important;
            }
            
            .stat-card h2 {
                font-size: 1.75rem !important;
            }
            
            .stat-card h3 {
                font-size: 1.5rem !important;
            }
        }
        
        /* Medium devices (tablets in portrait, 576px - 767px) */
        @media (min-width: 576px) and (max-width: 767px) {
            .container-fluid {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1.25rem;
            }
            
            .table {
                font-size: 0.9rem;
            }
            
            .btn {
                padding: 0.5rem 1rem;
            }
        }
        
        /* Touch-friendly targets for mobile */
        @media (max-width: 767px) {
            .btn, .btn-sm {
                min-height: 44px;
                min-width: 44px;
            }
            
            .sidebar-menu-link {
                min-height: 48px;
            }
            
            .pagination .page-link {
                min-width: 44px;
                min-height: 44px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }
        
        /* Extra small devices (max-width: 576px) */
        @media (max-width: 576px) {
            .container-fluid {
                padding: 0.5rem;
            }
            
            .card-body {
                padding: 0.75rem;
            }
            
            .page-header h1 {
                font-size: 1.25rem;
            }
            
            .btn {
                padding: 0.5rem 0.75rem;
                font-size: 0.8rem;
            }
            
            .table {
                font-size: 0.8rem;
            }
            
            .modal-dialog {
                margin: 0.25rem;
            }
            
            .stat-card h2 {
                font-size: 1.5rem;
            }
            
            .stat-card h3 {
                font-size: 1.25rem;
            }
        }
        
        /* Large screens (min-width: 1200px) */
        @media (min-width: 1200px) {
            .container-fluid {
                max-width: 1400px;
                margin: 0 auto;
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
        <div class="content-wrapper">
            @yield('content')
        </div>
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
                        const overlay = document.getElementById('sidebarOverlay');
                        if (overlay) {
                            overlay.classList.toggle('show');
                        }
                    }
                });
            }
            
            // Close sidebar when clicking overlay
            const overlay = document.getElementById('sidebarOverlay');
            if (overlay) {
                overlay.addEventListener('click', function() {
                    if (sidebar) {
                        sidebar.classList.remove('show');
                        overlay.classList.remove('show');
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
                        const overlay = document.getElementById('sidebarOverlay');
                        if (overlay) {
                            overlay.classList.remove('show');
                        }
                    }
                }
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768 && sidebar) {
                    sidebar.classList.remove('show');
                    const overlay = document.getElementById('sidebarOverlay');
                    if (overlay) {
                        overlay.classList.remove('show');
                    }
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
