<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPMB Bakti Nusantara 666') }} - Dashboard</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8f1f8 100%);
            min-height: 100vh;
        }

        /* ============= NAVBAR ============= */
        .navbar {
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }

        /* ============= MAIN CONTENT ============= */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* ============= CARDS ============= */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 100%);
            color: white;
            padding: 1.5rem 2rem;
            position: relative;
        }

        .card-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .card-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .card-content {
            padding: 2rem;
        }

        /* ============= ALERTS ============= */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 500;
        }

        .alert.success {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .alert.error {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .alert.warning {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        /* ============= STATUS BADGES ============= */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.submit {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .status-badge.approved {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .status-badge.rejected {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .status-badge.paid {
            background: rgba(59, 130, 246, 0.1);
            color: #2563eb;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        /* ============= BUTTONS ============= */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e5a96 0%, #0d47a1 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 90, 150, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(22, 163, 74, 0.3);
        }

        /* ============= GRID ============= */
        .grid {
            display: grid;
            gap: 1.5rem;
        }

        .grid-cols-1 {
            grid-template-columns: 1fr;
        }

        .grid-cols-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-cols-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        /* ============= RESPONSIVE ============= */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }

            .card-content {
                padding: 1.5rem;
            }

            .grid-cols-2,
            .grid-cols-3 {
                grid-template-columns: 1fr;
            }

            .navbar-content {
                padding: 0 1rem;
            }

            .navbar-user {
                flex-direction: column;
                align-items: flex-end;
                gap: 0.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <a href="{{ route('dashboard') }}" class="navbar-brand" style="display: flex; align-items: center; gap: 0.75rem;">
                <img src="{{ asset('assets/img/logo-website/logo.png') }}" alt="Logo" style="width: 32px; height: 32px; border-radius: 6px;">
                SMK Bakti Nusantara 666
            </a>
            <div class="navbar-user">
                <div class="user-info">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Pendaftar</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        
        @if(session('warning'))
            <div class="alert warning">
                <i class="fas fa-exclamation-triangle"></i>
                <span>{{ session('warning') }}</span>
            </div>
        @endif
        <!-- Header Card -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-home" style="margin-right: 0.5rem;"></i>Dashboard Pendaftar</h2>
                <p>Selamat datang, {{ Auth::user()->name }}</p>
            </div>
            <div class="card-content">
                <div class="grid grid-cols-1">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            @if($notifications && $notifications->count() > 0)
                                <div style="margin-bottom: 0.5rem;">
                                    <span class="status-badge" style="background: rgba(239, 68, 68, 0.1); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.2);">
                                        <i class="fas fa-bell"></i>
                                        {{ $notifications->count() }} notifikasi baru
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div style="text-align: right;">
                            <p style="color: #6b7280; font-size: 0.9rem;">{{ now()->format('d F Y') }}</p>
                            <p style="color: #6b7280; font-size: 0.9rem;">{{ now()->format('H:i') }} WIB</p>
                            @if($pendaftar)
                                <div style="margin-top: 0.5rem;">
                                    <span class="status-badge
                                        @if($pendaftar->status === 'SUBMIT') submit
                                        @elseif($pendaftar->status === 'ADM_APPROVE') approved
                                        @elseif($pendaftar->status === 'PAID') paid
                                        @elseif($pendaftar->status === 'LULUS') approved
                                        @elseif($pendaftar->status === 'TIDAK_LULUS') rejected
                                        @else submit
                                        @endif">
                                        {{ $pendaftar->nomor_pendaftaran }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Card -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-chart-line" style="margin-right: 0.5rem;"></i>Status Pendaftaran</h2>
                <p>Pantau progress pendaftaran Anda</p>
            </div>
            <div class="card-content">
                @if(!$pendaftar)
                    <div style="text-align: center; padding: 3rem 1rem;">
                        <div style="width: 80px; height: 80px; background: rgba(30, 90, 150, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; border: 2px solid rgba(30, 90, 150, 0.2);">
                            <i class="fas fa-edit" style="color: #1e5a96; font-size: 2rem;"></i>
                        </div>
                        <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Belum Mendaftar</h3>
                        <p style="color: #6b7280; margin-bottom: 1.5rem;">Silakan lengkapi formulir pendaftaran untuk memulai</p>
                        <a href="{{ route('pendaftar.daftar') }}" class="btn btn-primary">
                            <i class="fas fa-rocket"></i>
                            Mulai Pendaftaran
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-3" style="margin-bottom: 2rem;">
                        <div style="text-align: center;">
                            <div style="color: #6b7280; font-size: 0.85rem; margin-bottom: 0.5rem;">Nomor Pendaftaran</div>
                            <div style="font-size: 1.1rem; font-weight: 600; color: #111827;">{{ $pendaftar->nomor_pendaftaran }}</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="color: #6b7280; font-size: 0.85rem; margin-bottom: 0.5rem;">Jurusan</div>
                            <div style="font-size: 1.1rem; font-weight: 600; color: #111827;">
                                {{ $pendaftar->jurusan ? $pendaftar->jurusan->nama_jurusan : '-' }}
                            </div>
                        </div>
                        <div style="text-align: center;">
                            <div style="color: #6b7280; font-size: 0.85rem; margin-bottom: 0.5rem;">Status</div>
                            <div style="font-size: 1.1rem; font-weight: 600;">
                                @switch($pendaftar->status)
                                    @case('SUBMIT')
                                        <span class="status-badge submit">Menunggu Verifikasi</span>
                                        @break
                                    @case('ADM_APPROVE')
                                        <span class="status-badge approved">Disetujui</span>
                                        @break
                                    @case('ADM_REJECT')
                                        <span class="status-badge rejected">Ditolak</span>
                                        @break
                                    @case('PAID')
                                        <span class="status-badge paid">Pembayaran Lunas</span>
                                        @break
                                    @case('LULUS')
                                        <span class="status-badge approved">Diterima</span>
                                        @break
                                    @case('TIDAK_LULUS')
                                        <span class="status-badge rejected">Tidak Diterima</span>
                                        @break
                                    @default
                                        <span class="status-badge submit">{{ $pendaftar->status }}</span>
                                @endswitch
                            </div>
                        </div>
                    </div>

                <!-- Progress Steps -->
                @php
                    $isPaymentVerified = $pembayaran && $pembayaran->status_pembayaran === 'VERIFIED';
                @endphp
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ in_array($pendaftar->status, ['SUBMIT', 'ADM_APPROVE', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-sm font-medium">
                            1
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-900">Submit</div>
                    </div>
                    <div class="flex-1 h-1 mx-4 {{ in_array($pendaftar->status, ['ADM_APPROVE', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ in_array($pendaftar->status, ['ADM_APPROVE', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-sm font-medium">
                            2
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-900">Verifikasi</div>
                    </div>
                    <div class="flex-1 h-1 mx-4 {{ ($isPaymentVerified || in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS'])) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ ($isPaymentVerified || in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS'])) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-sm font-medium">
                            3
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-900">Pembayaran</div>
                    </div>
                    <div class="flex-1 h-1 mx-4 {{ in_array($pendaftar->status, ['LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ in_array($pendaftar->status, ['LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-sm font-medium">
                            4
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-900">Hasil</div>
                    </div>
                </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 1rem;">
                        @if($pendaftar->status == 'ADM_REJECT')
                            <a href="{{ route('pendaftar.daftar') }}" class="btn btn-primary">
                                <i class="fas fa-redo"></i>
                                Daftar Ulang
                            </a>
                        @endif
                        
                        @if($pendaftar->status == 'ADM_APPROVE')
                            @if(!$pembayaran || $pembayaran->status_pembayaran === 'PENDING')
                                <a href="{{ route('pendaftar.pembayaran.index') }}" class="btn btn-success">
                                    <i class="fas fa-credit-card"></i>
                                    Lanjut ke Pembayaran
                                </a>
                            @elseif($pembayaran->status_pembayaran === 'REJECTED')
                                <a href="{{ route('pendaftar.pembayaran.index') }}" class="btn" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white;">
                                    <i class="fas fa-upload"></i>
                                    Upload Ulang Bukti
                                </a>
                            @elseif($pembayaran->status_pembayaran === 'VERIFIED')
                                <div class="status-badge approved">
                                    <i class="fas fa-check-circle"></i>
                                    Pembayaran Disetujui
                                </div>
                            @endif
                        @endif
                        
                        @if($pendaftar->status == 'PAID')
                            <div class="status-badge paid">
                                <i class="fas fa-check-double"></i>
                                Pembayaran Lunas - Menunggu Pengumuman
                            </div>
                        @endif
                        
                        @if($pendaftar->status == 'LULUS')
                            <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.2); border-radius: 12px; padding: 1.5rem; width: 100%; margin-top: 1rem;">
                                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                                    <div style="display: flex; align-items: flex-start; gap: 1rem;">
                                        <i class="fas fa-trophy" style="color: #16a34a; font-size: 1.5rem; margin-top: 0.25rem;"></i>
                                        <div>
                                            <h4 style="font-weight: 600; color: #16a34a; margin-bottom: 0.5rem;">🎉 Selamat! Anda Diterima Sebagai Siswa Baru</h4>
                                            <p style="color: #16a34a; font-size: 0.9rem; margin-bottom: 0.5rem;">
                                                {{ $pendaftar->keterangan_penerimaan ?? 'Selamat! Anda telah diterima sebagai siswa baru SMK Bakti Nusantara 666.' }}
                                            </p>
                                            <p style="color: #16a34a; font-size: 0.8rem; font-weight: 500;">
                                                <i class="fas fa-calendar" style="margin-right: 0.25rem;"></i>
                                                Silakan tunggu informasi selanjutnya mengenai daftar ulang
                                            </p>
                                        </div>
                                    </div>
                                    <a href="{{ route('pendaftar.download-hasil') }}" class="btn btn-primary">
                                        <i class="fas fa-download"></i>
                                        Download PDF
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        @if($pendaftar->status == 'TIDAK_LULUS')
                            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 12px; padding: 1.5rem; width: 100%; margin-top: 1rem;">
                                <div style="display: flex; align-items: flex-start; gap: 1rem;">
                                    <i class="fas fa-times-circle" style="color: #dc2626; font-size: 1.5rem; margin-top: 0.25rem;"></i>
                                    <div>
                                        <h4 style="font-weight: 600; color: #dc2626; margin-bottom: 0.5rem;">Pemberitahuan Hasil Seleksi</h4>
                                        <p style="color: #dc2626; font-size: 0.9rem; margin-bottom: 0.5rem;">
                                            {{ $pendaftar->keterangan_penerimaan ?? 'Mohon maaf, Anda belum dapat diterima pada periode ini.' }}
                                        </p>
                                        <p style="color: #dc2626; font-size: 0.8rem; font-weight: 500;">
                                            <i class="fas fa-info-circle" style="margin-right: 0.25rem;"></i>
                                            Terima kasih atas partisipasi Anda
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Payment Status -->
        @if($pendaftar && (in_array($pendaftar->status, ['ADM_APPROVE', 'PAID']) || ($pembayaran && in_array($pembayaran->status_pembayaran, ['PENDING', 'MENUNGGU_VERIFIKASI', 'VERIFIED', 'REJECTED']))))
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-credit-card" style="margin-right: 0.5rem;"></i>Status Pembayaran</h2>
                <p>Informasi pembayaran dan verifikasi</p>
            </div>
            <div class="card-content">
            
            @if($pembayaran)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Kode Invoice</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $pembayaran->kode_invoice }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Jumlah</div>
                        <div class="text-lg font-semibold text-green-600">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Status Pembayaran</div>
                        <div class="text-lg font-semibold">
                            @switch($pembayaran->status_pembayaran)
                                @case('PENDING')
                                    <span class="text-yellow-600">Belum Bayar</span>
                                    @break
                                @case('MENUNGGU_VERIFIKASI')
                                    <span class="text-blue-600">Menunggu Verifikasi</span>
                                    @break
                                @case('VERIFIED')
                                    <span class="text-green-600">ADM_APPROVE</span>
                                    @break
                                @case('REJECTED')
                                    <span class="text-red-600">Ditolak</span>
                                    @break
                                @default
                                    <span class="text-gray-600">{{ $pembayaran->status_pembayaran }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>
                
                @if($pembayaran->status_pembayaran === 'VERIFIED')
                    <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-2"></i>
                            <span class="text-green-800 font-medium">Pembayaran telah diverifikasi. Menunggu pengumuman hasil seleksi.</span>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'REJECTED')
                    <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-times-circle text-red-600 mr-2"></i>
                                <span class="text-red-800 font-medium">Pembayaran ditolak. Silakan upload ulang bukti pembayaran.</span>
                            </div>
                            <a href="{{ route('pendaftar.pembayaran.index') }}" class="text-red-600 hover:text-red-800 font-medium">
                                Upload Ulang
                            </a>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'MENUNGGU_VERIFIKASI')
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-blue-600 mr-2"></i>
                            <span class="text-blue-800 font-medium">Bukti pembayaran sedang diverifikasi admin.</span>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'PENDING')
                    <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                                <span class="text-yellow-800 font-medium">Silakan upload bukti pembayaran Anda.</span>
                            </div>
                            <a href="{{ route('pendaftar.pembayaran.index') }}" class="text-yellow-600 hover:text-yellow-800 font-medium">
                                Upload Sekarang
                            </a>
                        </div>
                    </div>
                @endif
                
                @if($pendaftar->status === 'PAID')
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-double text-blue-600 mr-2"></i>
                            <span class="text-blue-800 font-medium">Pembayaran telah lunas. Menunggu pengumuman hasil seleksi.</span>
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-6">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-credit-card text-blue-600 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Siap untuk Pembayaran</h4>
                    <p class="text-gray-600 mb-4">Pendaftaran Anda telah diverifikasi. Silakan lanjutkan ke pembayaran.</p>
                    <a href="{{ route('pendaftar.pembayaran.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-credit-card mr-2"></i>
                        Lanjut ke Pembayaran
                    </a>
                </div>
            @endif
            </div>
        </div>
        @endif

        <!-- Notifications -->
        @if($notifications && $notifications->count() > 0)
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-bell" style="margin-right: 0.5rem;"></i>Notifikasi Terbaru</h2>
                <p>Pemberitahuan penting untuk Anda</p>
            </div>
            <div class="card-content">
            <div class="space-y-3">
                @foreach($notifications as $notif)
                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0 mr-3">
                            @if($notif->tipe_notifikasi === 'PAYMENT')
                                <i class="fas fa-credit-card text-green-600"></i>
                            @elseif($notif->tipe_notifikasi === 'VERIFICATION')
                                <i class="fas fa-check-circle text-blue-600"></i>
                            @elseif($notif->tipe_notifikasi === 'SUCCESS')
                                <i class="fas fa-check-circle text-green-600"></i>
                            @elseif($notif->tipe_notifikasi === 'WARNING')
                                <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                            @else
                                <i class="fas fa-info-circle text-gray-600"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900">{{ $notif->judul ?? 'Notifikasi' }}</h4>
                            <p class="text-sm text-gray-600 mt-1">{{ $notif->pesan ?? 'Tidak ada pesan' }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                @if($notif->created_at)
                                    {{ $notif->created_at->diffForHumans() }}
                                @else
                                    Waktu tidak diketahui
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('pendaftar.notification.list') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Lihat Semua Notifikasi
                </a>
            </div>
            </div>
        </div>
        @endif

        <!-- Data Summary -->
        @if($pendaftar)
        <div class="grid grid-cols-2">
            <!-- Personal Data -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-user" style="margin-right: 0.5rem;"></i>Data Pribadi</h2>
                    <p>Informasi personal Anda</p>
                </div>
                <div class="card-content">
                @if($dataSiswa)
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama Lengkap</span>
                            <span class="font-medium">{{ $dataSiswa->nama_lengkap }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">NISN</span>
                            <span class="font-medium">{{ $dataSiswa->nisn }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jenis Kelamin</span>
                            <span class="font-medium">{{ $dataSiswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Lahir</span>
                            <span class="font-medium">
                                @if($dataSiswa->tanggal_lahir)
                                    {{ \Carbon\Carbon::parse($dataSiswa->tanggal_lahir)->format('d F Y') }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500">Data belum lengkap</p>
                @endif
            </div>

            </div>

            <!-- School Data -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-school" style="margin-right: 0.5rem;"></i>Asal Sekolah</h2>
                    <p>Data sekolah asal Anda</p>
                </div>
                <div class="card-content">
                @if($asalSekolah)
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama Sekolah</span>
                            <span class="font-medium">{{ $asalSekolah->nama_sekolah ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">NPSN</span>
                            <span class="font-medium">{{ $asalSekolah->npsn ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tahun Lulus</span>
                            <span class="font-medium">{{ $asalSekolah->tahun_lulus ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nilai UN</span>
                            <span class="font-medium">{{ $asalSekolah->nilai_un ?? '-' }}</span>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500">Data belum lengkap</p>
                @endif
            </div>
                </div>
            </div>
        </div>

        <!-- Documents with Verification Status -->
        @include('pendaftar.partials.berkas-section')
        @endif
    </div>

    <script>
        // View Document
        function viewDocument(id) {
            if (!id) {
                alert('ID dokumen tidak valid');
                return;
            }
            
            const url = '{{ route("pendaftar.document.view", ":id") }}'.replace(':id', id);
            const newWindow = window.open(url, '_blank');
            
            if (!newWindow) {
                alert('Popup diblokir. Silakan izinkan popup untuk melihat dokumen.');
            }
        }

        // Setup CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // Auto refresh status every 30 seconds
        let refreshInterval = setInterval(function() {
            fetch('/api/refresh-data', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.pendaftar && data.pendaftar.status) {
                    const currentStatus = '{{ $pendaftar->status ?? "" }}';
                    if (data.pendaftar.status !== currentStatus) {
                        location.reload();
                    }
                }
                
                // Update notification count if changed
                if (data.unread_notifications !== undefined) {
                    const currentCount = {{ $notifications ? $notifications->count() : 0 }};
                    if (data.unread_notifications !== currentCount) {
                        location.reload();
                    }
                }
            })
            .catch(error => {
                console.log('Status check failed:', error);
                // Don't spam console, reduce frequency on error
                clearInterval(refreshInterval);
                setTimeout(() => {
                    refreshInterval = setInterval(arguments.callee, 60000); // Retry every minute
                }, 30000);
            });
        }, 30000);

        // Handle page visibility change to pause/resume refresh
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                clearInterval(refreshInterval);
            } else {
                refreshInterval = setInterval(function() {
                    // Same refresh logic as above
                    fetch('/api/refresh-data', {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || ''
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.pendaftar && data.pendaftar.status) {
                            const currentStatus = '{{ $pendaftar->status ?? "" }}';
                            if (data.pendaftar.status !== currentStatus) {
                                location.reload();
                            }
                        }
                    })
                    .catch(error => console.log('Status check failed:', error));
                }, 30000);
            }
        });
    </script>
</body>
</html>