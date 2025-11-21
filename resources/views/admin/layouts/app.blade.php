<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title') - Admin SPMB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/modern-theme.css') }}" rel="stylesheet">
    
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: var(--primary-color);
            z-index: 1000;
            transition: var(--transition);
            box-shadow: var(--shadow-lg);
        }
        
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            background: var(--secondary-light);
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 1.25rem;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            padding: 12px 20px !important;
            border-radius: 10px;
            margin: 4px 12px;
            transition: var(--transition);
            font-weight: 500;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: white !important;
            transform: translateX(5px);
        }
        
        .nav-link.active {
            background: var(--accent-color);
            color: white !important;
            box-shadow: var(--shadow-md);
        }
        
        .nav-link i {
            width: 20px;
            text-align: center;
        }
        
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
        
        .card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
        
        .border-left-primary {
            border-left: 4px solid var(--primary-color) !important;
        }
        
        .border-left-success {
            border-left: 4px solid #10b981 !important;
        }
        
        .border-left-warning {
            border-left: 4px solid #f59e0b !important;
        }
        
        .border-left-info {
            border-left: 4px solid #3b82f6 !important;
        }
        
        .topbar {
            border-radius: 0;
            box-shadow: var(--shadow-sm);
        }
        
        .badge {
            border-radius: 20px;
            padding: 4px 10px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="p-3">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <i class="ri-dashboard-3-fill me-2 fs-4"></i>
                <span>Admin SPMB</span>
            </a>
        </div>
        
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="ri-dashboard-line me-2"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item mt-2">
                <div class="text-uppercase text-muted" style="font-size: 12px; padding-left: 20px;">Manajemen</div>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.pendaftar.index') ? 'active' : '' }}" href="{{ route('admin.pendaftar.index') }}">
                    <i class="ri-group-line me-2"></i>
                    Data Pendaftar
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.pendaftar.verification') ? 'active' : '' }}" href="{{ route('admin.pendaftar.verification') }}">
                    <i class="ri-checkbox-line me-2"></i>
                    Verifikasi Pendaftar
                    @php $pendingCount = \App\Models\Pendaftar::where('status', 'SUBMIT')->count(); @endphp
                    @if($pendingCount > 0)
                    <span class="badge bg-warning text-dark ms-2">{{ $pendingCount }}</span>
                    @endif
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}" href="{{ route('admin.pembayaran.index') }}">
                    <i class="ri-money-dollar-circle-line me-2"></i>
                    Pembayaran
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.penerimaan.*') ? 'active' : '' }}" href="{{ route('admin.penerimaan.index') }}">
                    <i class="ri-user-star-line me-2"></i>
                    Penerimaan Siswa
                    @php $paidCount = \App\Models\Pendaftar::where('status', 'PAID')->count(); @endphp
                    @if($paidCount > 0)
                    <span class="badge bg-success text-white ms-2">{{ $paidCount }}</span>
                    @endif
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.berkas.*') ? 'active' : '' }}" href="{{ route('admin.berkas.index') }}">
                    <i class="ri-file-list-3-line me-2"></i>
                    Verifikasi Berkas
                </a>
            </li>

            <li class="nav-item mt-3">
                <a class="nav-link text-danger" href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="ri-logout-box-line me-2"></i>
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <div class="container-fluid">
                <h1 class="h3 mb-0 text-gray-800">@yield('title')</h1>
                
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="ri-user-3-fill me-2"></i>
                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#">
                                <i class="ri-user-line me-2"></i>
                                Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="ri-logout-box-line me-2"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="container-fluid">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/modern-animations.js') }}"></script>
    @stack('scripts')
</body>
</html>