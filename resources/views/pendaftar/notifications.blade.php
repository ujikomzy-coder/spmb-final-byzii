<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - SPMB SMK Bakti Nusantara 666</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #1e5a96;
            font-weight: 700;
            font-size: 1.25rem;
        }
        
        .navbar-nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-link {
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-link:hover, .nav-link.active {
            color: #1e5a96;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: #64748b;
            font-size: 1.1rem;
        }
        
        .filter-tabs {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .filter-tab {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .filter-tab.active {
            background: #1e5a96;
            color: white;
        }
        
        .filter-tab:not(.active) {
            background: #f1f5f9;
            color: #64748b;
        }
        
        .filter-tab:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 90, 150, 0.2);
        }
        
        .notifications-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        
        .notification-item {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .notification-item:last-child {
            border-bottom: none;
        }
        
        .notification-item.unread {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-left: 4px solid #1e5a96;
        }
        
        .notification-item:hover {
            background: #f8fafc;
        }
        
        .notification-content {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .notification-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .notification-icon.payment {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #16a34a;
        }
        
        .notification-icon.verification {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e5a96;
        }
        
        .notification-icon.info {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            color: #64748b;
        }
        
        .notification-body {
            flex: 1;
        }
        
        .notification-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .notification-message {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 0.75rem;
        }
        
        .notification-time {
            font-size: 0.875rem;
            color: #94a3b8;
        }
        
        .notification-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            background: linear-gradient(135deg, #1e5a96 0%, #3b82f6 100%);
            color: white;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e5a96 0%, #3b82f6 100%);
            color: white;
        }
        
        .btn-secondary {
            background: #f1f5f9;
            color: #64748b;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: #94a3b8;
            font-size: 2rem;
        }
        
        .empty-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .empty-message {
            color: #64748b;
        }
        
        .actions-section {
            margin-top: 2rem;
            text-align: center;
        }
        
        .pagination {
            padding: 1.5rem;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .navbar-container {
                padding: 0 1rem;
            }
            
            .navbar-nav {
                gap: 1rem;
            }
            
            .page-header {
                padding: 1.5rem;
            }
            
            .filter-tabs {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .notification-content {
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .notification-actions {
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('pendaftar.dashboard') }}" class="navbar-brand">
                <i class="fas fa-graduation-cap"></i>
                SPMB SMK Bakti Nusantara 666
            </a>
            <div class="navbar-nav">
                <a href="{{ route('pendaftar.dashboard') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <a href="{{ route('pendaftar.notification.list') }}" class="nav-link active">
                    <i class="fas fa-bell"></i>
                    Notifikasi
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Notifikasi</h1>
            <p class="page-subtitle">Semua notifikasi dan pemberitahuan</p>
            
            <div class="filter-tabs">
                <a href="{{ route('pendaftar.notification.list', ['filter' => 'unread']) }}" 
                   class="filter-tab {{ request('filter') === 'unread' ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i>
                    Belum Dibaca
                </a>
                <a href="{{ route('pendaftar.notification.list') }}" 
                   class="filter-tab {{ !request('filter') ? 'active' : '' }}">
                    <i class="fas fa-list"></i>
                    Semua
                </a>
            </div>
        </div>

        <!-- Notifications -->
        <div class="notifications-card">
            @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                    <div class="notification-item {{ $notification->status_baca === 'BELUM_DIBACA' ? 'unread' : '' }}">
                        <div class="notification-content">
                            <div class="notification-icon {{ $notification->tipe_notifikasi === 'PAYMENT' ? 'payment' : ($notification->tipe_notifikasi === 'VERIFICATION' ? 'verification' : 'info') }}">
                                @if($notification->tipe_notifikasi === 'PAYMENT')
                                    <i class="fas fa-credit-card"></i>
                                @elseif($notification->tipe_notifikasi === 'VERIFICATION')
                                    <i class="fas fa-check-circle"></i>
                                @else
                                    <i class="fas fa-info-circle"></i>
                                @endif
                            </div>
                            <div class="notification-body">
                                <h3 class="notification-title">{{ $notification->judul }}</h3>
                                <p class="notification-message">{{ $notification->pesan }}</p>
                                <p class="notification-time">
                                    <i class="fas fa-clock"></i>
                                    {{ $notification->created_at->format('d F Y, H:i') }}
                                </p>
                            </div>
                            <div class="notification-actions">
                                @if($notification->status_baca === 'BELUM_DIBACA')
                                    <span class="badge">Baru</span>
                                    <form action="{{ route('pendaftar.notification.mark-read', $notification) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary">
                                            <i class="fas fa-check"></i>
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                @if($notifications->hasPages())
                    <div class="pagination">
                        {{ $notifications->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-bell-slash"></i>
                    </div>
                    <h3 class="empty-title">Tidak Ada Notifikasi</h3>
                    <p class="empty-message">
                        @if(request('filter') === 'unread')
                            Semua notifikasi sudah dibaca.
                        @else
                            Belum ada notifikasi untuk Anda.
                        @endif
                    </p>
                </div>
            @endif
        </div>


        <!-- Actions -->
        <div class="actions-section">
            @if($notifications->where('status_baca', 'BELUM_DIBACA')->count() > 0)
                <form action="{{ route('pendaftar.notification.mark-all-read') }}" method="POST" style="display: inline; margin-right: 1rem;">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check-double"></i>
                        Tandai Semua Sudah Dibaca
                    </button>
                </form>
            @endif
            
            <a href="{{ route('pendaftar.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>