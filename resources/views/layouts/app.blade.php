<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPMB Bakti Nusantara 666') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Additional Styles -->
    @stack('styles')

    <style>
        /* Floating Animation */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            33% {
                transform: translateY(-10px) rotate(1deg);
            }

            66% {
                transform: translateY(-5px) rotate(-1deg);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        /* Fade In Animations */
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.6s ease-out forwards;
        }

        @keyframes scale-in {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-scale-in {
            animation: scale-in 0.5s ease-out forwards;
        }

        @keyframes slide-down {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-down {
            animation: slide-down 0.3s ease-out forwards;
        }
    </style>
</head>

<body class="font-sans antialiased {{ request()->routeIs(['auth.otp.verify', 'pendaftar.daftar']) ? '' : 'bg-gradient-to-br from-slate-50 to-blue-50' }} min-h-screen">
    <div class="min-h-screen">
        <!-- Navigation -->
        @unless(request()->routeIs(['auth.otp.verify', 'pendaftar.daftar']))
        <nav class="bg-white shadow-lg border-b sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="/" class="flex items-center hover:opacity-80 transition-opacity duration-200">
                            <div class="w-8 h-8 rounded-lg mr-2 shadow-lg">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="w-full h-full object-contain rounded-lg">
                            </div>
                            <span class="text-lg font-bold text-gray-900">SMK Bakti Nusantara 666</span>
                        </a>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="hidden sm:flex items-center space-x-6">
                        <a href="/" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-home mr-2"></i>Beranda
                        </a>

                        @auth
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.outside="open = false" id="user-menu"
                                    class="flex items-center space-x-1 text-gray-700 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50 transition-all duration-200">
                                    @if(Auth::user()->profile_photo)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                             alt="Profile" 
                                             class="w-6 h-6 rounded-full object-cover">
                                    @else
                                        <div class="w-6 h-6 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold text-xs">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="text-sm">{{ Auth::user()->name }}</span>
                                    <i class="fas fa-chevron-down text-xs" :class="{ 'rotate-180': open }"></i>
                                </button>

                                <div x-show="open" 
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50"
                                    style="display: none;">
                                    <div class="px-4 py-2 border-b border-gray-100">
                                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                    </div>

                                    @if(Auth::user()->role == 'pendaftar')
                                        <a href="{{ route('pendaftar.dashboard') }}"
                                            @click="open = false"
                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-tachometer-alt mr-3 w-4"></i>Dashboard
                                        </a>
                                    @else
                                        <a href="{{ route('admin.dashboard') }}"
                                            @click="open = false"
                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-tachometer-alt mr-3 w-4"></i>Dashboard Admin
                                        </a>
                                    @endif

                                    <div class="border-t border-gray-100 mt-2 pt-2">
                                        <button onclick="logoutUser()"
                                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt mr-3 w-4"></i>Logout
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}"
                                class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                                <i class="fas fa-sign-in-alt mr-1"></i>Masuk
                            </a>
                            <a href="{{ route('register') }}"
                                class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:shadow-lg transition-all duration-300">
                                <i class="fas fa-user-plus mr-1"></i>Daftar
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-toggle"
                        class="sm:hidden p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </nav>
        @endunless

        <!-- Main Content -->
        <main class="relative">
            @yield('content')
        </main>
    </div>

    <script>

        window.logoutUser = function () {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("logout") }}';

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';

                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        };

        // Password toggle function
        window.togglePassword = function (inputId, iconId) {
            const passwordField = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);

            if (passwordField && toggleIcon) {
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            }
        };
    </script>

    <!-- Additional Scripts -->
    @stack('scripts')
</body>

</html>