<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Penjemputan') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- FontAwesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <style>
            :root {
                --primary-color: #007bff;
                --sidebar-bg: #2c3e50;
                --sidebar-hover: #34495e;
                --text-light: #f8f9fa;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Figtree', sans-serif;
                background-color: #f5f7fa;
            }

            .app-wrapper {
                display: flex;
                min-height: 100vh;
            }

            /* Sidebar */
            .sidebar {
                width: 260px;
                background-color: var(--sidebar-bg);
                color: var(--text-light);
                padding: 20px 0;
                position: fixed;
                left: 0;
                top: 0;
                height: 100vh;
                overflow-y: auto;
                box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            }

            .sidebar-brand {
                padding: 20px;
                text-align: center;
                border-bottom: 1px solid rgba(255,255,255,0.1);
                margin-bottom: 20px;
            }

            .sidebar-brand h4 {
                margin: 0;
                font-size: 1.3rem;
                color: var(--text-light);
            }

            .sidebar-brand small {
                color: rgba(255,255,255,0.7);
                display: block;
                margin-top: 5px;
            }

            .sidebar-nav {
                list-style: none;
            }

            .sidebar-nav .nav-item {
                margin: 0;
            }

            .sidebar-nav .nav-link {
                color: rgba(255,255,255,0.8);
                padding: 12px 20px;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 10px;
                transition: all 0.3s ease;
                border-left: 3px solid transparent;
            }

            .sidebar-nav .nav-link:hover,
            .sidebar-nav .nav-link.active {
                background-color: var(--sidebar-hover);
                color: var(--text-light);
                border-left-color: var(--primary-color);
            }

            .sidebar-nav .nav-link i {
                width: 20px;
                text-align: center;
            }

            /* Main Content */
            .main-content {
                flex: 1;
                margin-left: 260px;
                padding: 20px;
            }

            /* Top Navigation */
            .top-navbar {
                background: white;
                border-bottom: 1px solid #dee2e6;
                padding: 15px 20px;
                margin-bottom: 25px;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .top-navbar-user {
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .user-avatar {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: var(--primary-color);
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
            }

            /* Page Header */
            .page-header {
                margin-bottom: 30px;
                padding-bottom: 20px;
                border-bottom: 2px solid #dee2e6;
            }

            .page-header h1 {
                color: #2c3e50;
                font-size: 2rem;
                font-weight: 600;
                margin-bottom: 5px;
            }

            .page-header .breadcrumb {
                margin-bottom: 0;
            }

            /* Cards */
            .stat-card {
                background: white;
                border-radius: 10px;
                padding: 25px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                transition: all 0.3s ease;
                border-left: 4px solid var(--primary-color);
            }

            .stat-card:hover {
                box-shadow: 0 4px 12px rgba(0,0,0,0.12);
                transform: translateY(-2px);
            }

            .stat-card.primary { border-left-color: #007bff; }
            .stat-card.success { border-left-color: #28a745; }
            .stat-card.warning { border-left-color: #ffc107; }
            .stat-card.danger { border-left-color: #dc3545; }

            .stat-card-title {
                font-size: 0.9rem;
                color: #6c757d;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 10px;
            }

            .stat-card-number {
                font-size: 2.5rem;
                font-weight: 700;
                color: #2c3e50;
            }

            .stat-card-icon {
                font-size: 2.5rem;
                opacity: 0.15;
                float: right;
            }

            /* Tables */
            .table-card {
                background: white;
                border-radius: 10px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                overflow: hidden;
            }

            .table-card-header {
                background: #f8f9fa;
                padding: 20px;
                border-bottom: 1px solid #dee2e6;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .table-card-header h5 {
                margin: 0;
                color: #2c3e50;
            }

            .table-responsive {
                overflow: auto;
            }

            .table {
                margin-bottom: 0;
            }

            .table thead {
                background-color: #f8f9fa;
                border-bottom: 2px solid #dee2e6;
            }

            .table thead th {
                color: #2c3e50;
                font-weight: 600;
                padding: 15px;
                border: none;
            }

            .table tbody td {
                padding: 15px;
                vertical-align: middle;
            }

            .table tbody tr:hover {
                background-color: #f8f9fa;
            }

            /* Buttons */
            .btn {
                border-radius: 6px;
                font-weight: 500;
                padding: 8px 16px;
                transition: all 0.3s ease;
            }

            .btn-primary {
                background: var(--primary-color);
                border-color: var(--primary-color);
            }

            .btn-primary:hover {
                background: #0056b3;
                border-color: #0056b3;
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(0,123,255,0.25);
            }

            /* Status Badge */
            .badge {
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 0.85rem;
                font-weight: 500;
            }

            /* Alert */
            .alert {
                border-radius: 8px;
                border: none;
                margin-bottom: 20px;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .sidebar {
                    transform: translateX(-100%);
                    transition: transform 0.3s ease;
                    z-index: 1000;
                }

                .main-content {
                    margin-left: 0;
                }

                .page-header h1 {
                    font-size: 1.5rem;
                }
            }
        </style>
    </head>
    <body>
        @auth
            <div class="app-wrapper">
                <!-- Sidebar -->
                <aside class="sidebar">
                    <div class="sidebar-brand">
                        <h4><i class="fas fa-trash"></i> Penjemputan</h4>
                        <small>Sistem Manajemen Sampah</small>
                    </div>

                    <ul class="sidebar-nav">
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    <i class="fas fa-chart-line"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.penjemputan.index') }}" class="nav-link {{ request()->routeIs('admin.penjemputan.*') ? 'active' : '' }}">
                                    <i class="fas fa-list"></i> Permintaan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.penugasan.index') }}" class="nav-link {{ request()->routeIs('admin.penugasan.*') ? 'active' : '' }}">
                                    <i class="fas fa-tasks"></i> Penugasan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                    <i class="fas fa-users"></i> Manajemen User
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.wilayah.index') }}" class="nav-link {{ request()->routeIs('admin.wilayah.*') ? 'active' : '' }}">
                                    <i class="fas fa-map-marker-alt"></i> Wilayah
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.jenis_sampah.index') }}" class="nav-link {{ request()->routeIs('admin.jenis_sampah.*') ? 'active' : '' }}">
                                    <i class="fas fa-recycle"></i> Jenis Sampah
                                </a>
                            </li>
                        @elseif(auth()->user()->role === 'petugas')
                            <li class="nav-item">
                                <a href="{{ route('petugas.dashboard') }}" class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                                    <i class="fas fa-chart-line"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('petugas.history') }}" class="nav-link {{ request()->routeIs('petugas.history') ? 'active' : '' }}">
                                    <i class="fas fa-history"></i> Riwayat
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a href="{{ route('penjemputan.index') }}" class="nav-link {{ request()->routeIs('penjemputan.*') ? 'active' : '' }}">
                                    <i class="fas fa-list"></i> Permintaan Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('warga.profile.edit') }}" class="nav-link {{ request()->routeIs('warga.profile.*') ? 'active' : '' }}">
                                    <i class="fas fa-user"></i> Profil
                                </a>
                            </li>
                        @endif
                    </ul>
                </aside>

                <!-- Main Content -->
                <main class="main-content">
                    <!-- Top Navbar -->
                    <div class="top-navbar">
                        <div>
                            <h6 class="mb-0" style="color: #6c757d;">
                                <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
                            </h6>
                        </div>
                        <div class="top-navbar-user">
                            <span style="color: #6c757d; font-size: 0.9rem;">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> 
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        @else
            <div style="background: white; padding: 20px;">
                @yield('content')
            </div>
        @endauth

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

