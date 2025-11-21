<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPMB Admin') }} - Admin Panel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(34, 197, 238, 0.2); }
            50% { box-shadow: 0 0 30px rgba(34, 197, 238, 0.4); }
        }
        
        @keyframes slide-in {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }
        .animate-slide-in { animation: slide-in 0.5s ease-out; }
        
        .sidebar-link {
            @apply relative flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 text-white/80 hover:text-white group overflow-hidden;
        }
        
        .sidebar-link::before {
            content: '';
            @apply absolute inset-0 bg-gradient-to-r from-cyan-600/10 to-purple-700/10 rounded-xl opacity-0 transition-all duration-300;
        }
        
        .sidebar-link:hover::before {
            @apply opacity-100;
        }
        
        .sidebar-link:hover {
            @apply transform translate-x-2 shadow-lg;
        }
        
        .sidebar-link.active {
            @apply bg-gradient-to-r from-blue-700 to-purple-800 text-white shadow-xl;
        }
        
        .sidebar-link.active::after {
            content: '';
            @apply absolute right-0 top-1/2 transform -translate-y-1/2 w-1 h-8 bg-white rounded-l-full;
        }
        
        .sidebar-link i {
            @apply text-white/60 group-hover:text-white transition-all duration-300 z-10 relative;
        }
        
        .sidebar-link.active i {
            @apply text-white;
        }
        
        .glass-effect {
            @apply backdrop-blur-lg bg-slate-900/40 border border-cyan-500/20;
        }
        
        .btn-primary {
            @apply bg-gradient-to-r from-blue-700 to-purple-800 hover:from-blue-800 hover:to-purple-900 text-white px-6 py-3 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 hover:shadow-xl;
        }
        
        .card-hover {
            @apply transition-all duration-300 hover:transform hover:scale-105 hover:shadow-2xl;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-900 via-indigo-900 to-purple-900 min-h-screen">
    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-15 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-15 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-40 left-1/2 w-60 h-60 bg-indigo-500 rounded-full mix-blend-multiply filter blur-xl opacity-15 animate-float" style="animation-delay: 4s;"></div>
    </div>
    
    <div class="min-h-screen flex relative z-10" x-data="{ sidebarOpen: true, notifications: 3 }">
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/50 z-20 lg:hidden" @click="sidebarOpen = false"></div>
        
        <!-- Sidebar -->
        <div class="w-72 bg-gradient-to-b from-blue-800/95 to-purple-900/95 backdrop-blur-xl border-r border-blue-400/30 shadow-2xl animate-slide-in">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-center h-20 px-6 border-b border-blue-400/30">
                    <div class="flex items-center group cursor-pointer">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="w-full h-full object-contain rounded-2xl">
                        </div>
                        <div>
                            <span class="text-xl font-bold text-white">Admin Panel</span>
                            <p class="text-xs text-blue-300">SMK Bakti Nusantara</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-6 py-8">
                    <div class="space-y-3">
                        <div class="mb-8">
                            <p class="text-xs font-semibold text-cyan-300 uppercase tracking-wider mb-4 px-4">Menu Utama</p>
                            
                            <a href="{{ route('admin.dashboard') }}" class="sidebar-link group {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt mr-4 w-5 group-hover:scale-125 group-hover:rotate-12 transition-all duration-300"></i>
                                <span class="font-medium">Dashboard</span>
                                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </div>
                            </a>

                            <a href="{{ route('admin.pendaftar.verification') }}" class="sidebar-link group {{ request()->routeIs('admin.pendaftar.verification') ? 'active' : '' }}">
                                <i class="fas fa-check-circle mr-4 w-5 group-hover:scale-125 group-hover:rotate-12 transition-all duration-300"></i>
                                <span class="font-medium">Verifikasi</span>
                                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </div>
                            </a>
                        </div>
                        
                        <div class="mb-8">
                            <p class="text-xs font-semibold text-purple-300 uppercase tracking-wider mb-4 px-4">Manajemen</p>
                            
                            <a href="{{ route('admin.pendaftar.index') }}" class="sidebar-link group {{ request()->routeIs('admin.pendaftar*') ? 'active' : '' }}">
                                <i class="fas fa-users mr-4 w-5 group-hover:scale-125 group-hover:rotate-12 transition-all duration-300"></i>
                                <span class="font-medium">Data Siswa</span>
                                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </div>
                            </a>

                            <a href="{{ route('admin.pembayaran.index') }}" class="sidebar-link group {{ request()->routeIs('admin.pembayaran*') ? 'active' : '' }}">
                                <i class="fas fa-money-bill-wave mr-4 w-5 group-hover:scale-125 group-hover:rotate-12 transition-all duration-300"></i>
                                <span class="font-medium">Pembayaran</span>
                                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </div>
                            </a>

                            <a href="{{ route('admin.pembayaran.verification') }}" class="sidebar-link group {{ request()->routeIs('admin.pembayaran.verification') ? 'active' : '' }}">
                                <i class="fas fa-user-check mr-4 w-5 group-hover:scale-125 group-hover:rotate-12 transition-all duration-300"></i>
                                <span class="font-medium">Verifikasi Pembayaran</span>
                                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </div>
                            </a>
                        </div>
                        
                        <div>
                            <p class="text-xs font-semibold text-indigo-300 uppercase tracking-wider mb-4 px-4">Sistem</p>
                            
                            <a href="#" class="sidebar-link group">
                                <i class="fas fa-chart-bar mr-4 w-5 group-hover:scale-125 group-hover:rotate-12 transition-all duration-300"></i>
                                <span class="font-medium">Laporan</span>
                                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </div>
                            </a>

                            <a href="#" class="sidebar-link group">
                                <i class="fas fa-cog mr-4 w-5 group-hover:scale-125 group-hover:rotate-180 transition-all duration-300"></i>
                                <span class="font-medium">Pengaturan</span>
                                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </nav>

                <!-- User Info -->
                <div class="border-t border-cyan-400/30 p-6">
                    <div class="glass-effect rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-r from-cyan-400 to-blue-500 rounded-2xl flex items-center justify-center text-white font-bold text-lg mr-4 group-hover:scale-110 transition-transform duration-300 animate-pulse-glow">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-cyan-300 truncate">{{ Auth::user()->role }}</p>
                                <p class="text-xs text-white/60 truncate">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-3 text-sm font-medium text-white bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-xl group">
                                <i class="fas fa-sign-out-alt mr-2 group-hover:rotate-12 transition-transform duration-300"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="glass-effect border-b border-cyan-400/30 shadow-2xl">
                <div class="px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 text-white hover:bg-slate-700/30 rounded-xl transition-all duration-300">
                                <i class="fas fa-bars"></i>
                            </button>
                            <div>
                                <h2 class="text-3xl font-bold bg-gradient-to-r from-blue-300 to-cyan-300 bg-clip-text text-transparent">{{ $title ?? 'Admin Panel' }}</h2>
                                <p class="text-white/60 text-sm mt-1">Selamat datang kembali, {{ Auth::user()->name }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-6">
                            <!-- Quick Actions -->
                            <div class="hidden md:flex items-center space-x-3">
                                <button class="btn-primary text-sm py-2 px-4" onclick="showQuickAdd()">
                                    <i class="fas fa-plus mr-2"></i>Quick Add
                                </button>
                                <button class="glass-effect text-white px-4 py-2 rounded-xl hover:bg-slate-700/50 transition-all duration-300" onclick="refreshData()">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            
                            <!-- Notifications -->
                            <div class="relative" x-data="{ 
                                open: false, 
                                notifications: [], 
                                count: 0,
                                async loadData() {
                                    try {
                                        // Mock data for now
                                        this.notifications = [
                                            { message: 'Pendaftar baru menunggu verifikasi', time: '5 menit lalu' },
                                            { message: 'Pembayaran berhasil diverifikasi', time: '10 menit lalu' }
                                        ];
                                        this.count = this.notifications.length;
                                    } catch (error) {
                                        console.error('Error loading notifications:', error);
                                    }
                                }
                            }" x-init="loadData()">
                                <button @click="open = !open; loadData()" class="relative p-3 text-white hover:bg-slate-700/30 rounded-xl transition-all duration-300 group">
                                    <i class="fas fa-bell group-hover:animate-bounce"></i>
                                    <span x-show="count > 0" class="absolute -top-1 -right-1 h-5 w-5 bg-gradient-to-r from-blue-600 to-purple-700 text-white text-xs rounded-full flex items-center justify-center animate-pulse" x-text="count"></span>
                                </button>
                                
                                <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-80 glass-effect rounded-2xl shadow-2xl border border-cyan-400/30 py-4 z-50">
                                    <div class="px-4 pb-2 border-b border-white/10">
                                        <h3 class="text-white font-semibold">Notifikasi</h3>
                                    </div>
                                    <div class="max-h-64 overflow-y-auto" id="notificationList">
                                        <template x-for="notification in notifications" :key="notification.message">
                                            <div class="p-4 hover:bg-slate-700/30 transition-colors duration-200 cursor-pointer">
                                                <p class="text-white text-sm" x-text="notification.message"></p>
                                                <p class="text-white/60 text-xs mt-1" x-text="notification.time"></p>
                                            </div>
                                        </template>
                                        <div x-show="notifications.length === 0" class="p-4 text-center">
                                            <p class="text-white/60 text-sm">Tidak ada notifikasi baru</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Profile Dropdown -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center space-x-3 glass-effect px-4 py-2 rounded-xl hover:bg-slate-700/50 transition-all duration-300 group">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-700 rounded-xl flex items-center justify-center text-white font-bold group-hover:scale-110 transition-transform duration-300">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <div class="hidden md:block text-left">
                                        <p class="text-white font-medium text-sm">{{ Auth::user()->name }}</p>
                                        <p class="text-white/60 text-xs">{{ Auth::user()->role }}</p>
                                    </div>
                                    <i class="fas fa-chevron-down text-white/60 text-sm group-hover:rotate-180 transition-transform duration-300"></i>
                                </button>

                                <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-56 glass-effect rounded-2xl shadow-2xl border border-cyan-400/30 py-2 z-50">
                                    <a href="#" class="flex items-center px-4 py-3 text-sm text-white hover:bg-slate-700/30 transition-colors duration-200" onclick="showProfile()">
                                        <i class="fas fa-user mr-3"></i>Profile Saya
                                    </a>
                                    <a href="#" class="flex items-center px-4 py-3 text-sm text-white hover:bg-slate-700/30 transition-colors duration-200" onclick="showSettings()">
                                        <i class="fas fa-cog mr-3"></i>Pengaturan
                                    </a>
                                    <hr class="my-2 border-white/10">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center px-4 py-3 text-sm text-red-400 hover:bg-red-500/20 transition-colors duration-200">
                                            <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gradient-to-br from-blue-800/80 to-purple-900/80 backdrop-blur-sm">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Profile Modal -->
    <div id="profileModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="glass-effect rounded-3xl p-8 max-w-lg w-full mx-4">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-white">Profile Saya</h3>
                <button onclick="hideProfile()" class="text-white/60 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-4">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-700 rounded-xl flex items-center justify-center text-white font-bold text-2xl">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="text-white font-semibold text-lg">{{ Auth::user()->name }}</h4>
                        <p class="text-white/60">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-white/60 text-sm mb-1">Nama</label>
                        <input type="text" value="{{ Auth::user()->name }}" class="w-full bg-white/10 border border-white/20 rounded-lg px-3 py-2 text-white" readonly>
                    </div>
                    <div>
                        <label class="block text-white/60 text-sm mb-1">Email</label>
                        <input type="email" value="{{ Auth::user()->email }}" class="w-full bg-white/10 border border-white/20 rounded-lg px-3 py-2 text-white" readonly>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button onclick="hideProfile()" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Modal -->
    <div id="settingsModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="glass-effect rounded-3xl p-8 max-w-lg w-full mx-4">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-white">Pengaturan</h3>
                <button onclick="hideSettings()" class="text-white/60 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-white font-medium">Notifikasi Email</h4>
                        <p class="text-white/60 text-sm">Terima notifikasi melalui email</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-white font-medium">Mode Gelap</h4>
                        <p class="text-white/60 text-sm">Gunakan tema gelap</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-white font-medium">Auto Refresh</h4>
                        <p class="text-white/60 text-sm">Refresh data otomatis setiap 30 detik</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button onclick="hideSettings()" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                        Batal
                    </button>
                    <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Help Modal -->
    <div id="helpModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="glass-effect rounded-3xl p-8 max-w-2xl w-full mx-4">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-white">Bantuan</h3>
                <button onclick="hideHelp()" class="text-white/60 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-users text-blue-400 text-xl mr-3"></i>
                            <h4 class="text-white font-semibold">Manajemen Siswa</h4>
                        </div>
                        <p class="text-white/80 text-sm">Kelola data siswa, verifikasi pendaftaran, dan pantau status pembayaran.</p>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-money-bill text-green-400 text-xl mr-3"></i>
                            <h4 class="text-white font-semibold">Pembayaran</h4>
                        </div>
                        <p class="text-white/80 text-sm">Monitor pembayaran siswa dan kelola laporan keuangan.</p>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-chart-bar text-purple-400 text-xl mr-3"></i>
                            <h4 class="text-white font-semibold">Laporan</h4>
                        </div>
                        <p class="text-white/80 text-sm">Buat dan unduh laporan pendaftaran dan keuangan.</p>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-cog text-orange-400 text-xl mr-3"></i>
                            <h4 class="text-white font-semibold">Pengaturan</h4>
                        </div>
                        <p class="text-white/80 text-sm">Konfigurasi sistem dan preferensi aplikasi.</p>
                    </div>
                </div>
                <div class="bg-blue-500/20 border border-blue-400/30 rounded-lg p-4">
                    <h4 class="text-white font-semibold mb-2">Butuh Bantuan Lebih Lanjut?</h4>
                    <p class="text-white/80 text-sm mb-3">Hubungi tim support kami untuk bantuan teknis.</p>
                    <div class="flex space-x-3">
                        <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-sm">
                            <i class="fas fa-envelope mr-2"></i>Email Support
                        </button>
                        <button class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors text-sm">
                            <i class="fas fa-phone mr-2"></i>Telepon
                        </button>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button onclick="hideHelp()" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showProfile() {
            document.getElementById('profileModal').classList.remove('hidden');
            document.getElementById('profileModal').classList.add('flex');
        }
        
        function hideProfile() {
            document.getElementById('profileModal').classList.add('hidden');
            document.getElementById('profileModal').classList.remove('flex');
        }
        
        function showSettings() {
            document.getElementById('settingsModal').classList.remove('hidden');
            document.getElementById('settingsModal').classList.add('flex');
        }
        
        function hideSettings() {
            document.getElementById('settingsModal').classList.add('hidden');
            document.getElementById('settingsModal').classList.remove('flex');
        }
        
        function showHelp() {
            document.getElementById('helpModal').classList.remove('hidden');
            document.getElementById('helpModal').classList.add('flex');
        }
        
        function hideHelp() {
            document.getElementById('helpModal').classList.add('hidden');
            document.getElementById('helpModal').classList.remove('flex');
        }
        
        function showQuickAdd() {
            alert('Quick Add feature - Add new student or payment record');
        }
        
        function refreshData() {
            const btn = event.target.closest('button');
            const icon = btn.querySelector('i');
            icon.classList.add('animate-spin');
            setTimeout(() => {
                icon.classList.remove('animate-spin');
                location.reload();
            }, 1000);
        }
        
        function loadNotifications() {
            // Use mock data since admin.notifications route doesn't exist
            const mockData = {
                success: true,
                notifications: [
                    { message: 'Pendaftar baru menunggu verifikasi', time: '5 menit lalu' },
                    { message: 'Pembayaran berhasil diverifikasi', time: '10 menit lalu' }
                ],
                count: 2
            };
            
            // Find the Alpine component and update data
            const element = document.querySelector('[x-data*="notifications"]');
            if (element && element._x_dataStack) {
                const component = element._x_dataStack[0];
                component.notifications = mockData.notifications;
                component.count = mockData.count;
            }
        }
        
        // Global function for Alpine.js
        window.loadNotifications = function() {
            return Promise.resolve({
                success: true,
                notifications: [
                    { message: 'Pendaftar baru menunggu verifikasi', time: '5 menit lalu' },
                    { message: 'Pembayaran berhasil diverifikasi', time: '10 menit lalu' }
                ],
                count: 2
            });
        };
        
        // Auto-refresh notifications every 30 seconds
        setInterval(() => {
            const element = document.querySelector('[x-data*="notifications"]');
            if (element && element._x_dataStack) {
                const component = element._x_dataStack[0];
                if (component.loadData) {
                    component.loadData();
                }
            }
        }, 30000);
    </script>

    @stack('scripts')
</body>
</html>