<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sistem Manajemen Apotek' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.8);
            padding: 1rem;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,.1);
            border-left-color: #fff;
            color: #fff;
        }
        .main-content {
            padding: 2rem;
        }
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .badge-status-active {
            background-color: #28a745;
        }
        .badge-status-inactive {
            background-color: #dc3545;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-hospital-user"></i> Apotek Management
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">{{ auth()->user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <nav class="sidebar">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>

                        @if(auth()->user()->isAdmin())
                            <!-- Admin Menu -->
                            <li class="nav-item mt-3">
                                <a class="nav-link" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#masterData">
                                    <i class="fas fa-database"></i> Master Data
                                </a>
                                <div class="collapse" id="masterData">
                                    <a class="nav-link ps-4" href="{{ route('admin.obat.index') }}">
                                        <i class="fas fa-pills"></i> Obat
                                    </a>
                                    <a class="nav-link ps-4" href="{{ route('admin.users.index') }}">
                                        <i class="fas fa-users"></i> User
                                    </a>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.penjualan.indexAdmin') }}">
                                    <i class="fas fa-shopping-cart"></i> Penjualan
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.mutasi.index') }}">
                                    <i class="fas fa-exchange-alt"></i> Mutasi
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.reports.index') }}">
                                    <i class="fas fa-file-pdf"></i> Laporan
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.backup.index') }}">
                                    <i class="fas fa-shield-alt"></i> Backup
                                </a>
                            </li>
                        @else
                            <!-- Kasir Menu -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('kasir.penjualan.index') }}">
                                    <i class="fas fa-shopping-cart"></i> Penjualan
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('kasir.obat.index') }}">
                                    <i class="fas fa-pills"></i> Cek Stok
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('kasir.reports.index') }}">
                                    <i class="fas fa-file-pdf"></i> Laporan
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>

            <div class="col-md-10">
                <div class="main-content">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    @stack('scripts')
</body>
</html>
