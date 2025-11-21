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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBFw0Qbyq9zTFTd-tUY6dZWTgaQzuU17R8"></script>

    <style>
        /* Custom Cursor */
        * {
            cursor: none;
        }

        .cursor {
            position: fixed;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.5);
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.1s ease;
            mix-blend-mode: difference;
        }

        .cursor-follower {
            position: fixed;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.8);
            pointer-events: none;
            z-index: 9998;
            transition: transform 0.3s ease;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Interactive Elements */
        .interactive-element {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .interactive-element:hover {
            transform: translateY(-8px) scale(1.02);
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-10px) rotate(1deg); }
            66% { transform: translateY(-5px) rotate(-1deg); }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        /* 3D Floating Animation for PPDB Images */
        @keyframes float3d {
            0%, 100% { 
                transform: translateY(0px) rotateX(0deg) rotateY(0deg) scale(1);
                box-shadow: 0 15px 35px rgba(59, 130, 246, 0.15);
            }
            25% { 
                transform: translateY(-6px) rotateX(2deg) rotateY(-2deg) scale(1.01);
                box-shadow: 0 20px 45px rgba(59, 130, 246, 0.2);
            }
            50% { 
                transform: translateY(-10px) rotateX(-1deg) rotateY(3deg) scale(1.02);
                box-shadow: 0 25px 55px rgba(59, 130, 246, 0.25);
            }
            75% { 
                transform: translateY(-4px) rotateX(1deg) rotateY(-1deg) scale(1.01);
                box-shadow: 0 20px 45px rgba(59, 130, 246, 0.2);
            }
        }

        /* Pulse Animation */
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.6); }
        }

        .animate-pulse-glow {
            animation: pulse-glow 3s ease-in-out infinite;
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 4s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* Hamburger Menu */
        .hamburger {
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            width: 30px;
            height: 30px;
            cursor: pointer;
        }

        .hamburger span {
            width: 100%;
            height: 3px;
            background: white;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(8px, 8px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(8px, -8px);
        }

        /* Mobile Menu */
        .mobile-menu {
            position: fixed;
            top: 64px;
            right: 0;
            width: 280px;
            height: calc(100vh - 64px);
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            overflow-y: auto;
            z-index: 60;
        }

        .mobile-menu.active {
            transform: translateX(0);
        }

        /* Mobile Menu Overlay */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
            z-index: 40;
        }

        .mobile-menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Map Container */
        .map-container {
            position: relative;
            width: 100%;
            max-width: 800px;
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin: 0 auto;
        }

        /* Scroll Animations */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* Button Hover Effects */
        .btn-interactive {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-interactive::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-interactive:hover::before {
            left: 100%;
        }

        /* Card Hover Effects */
        .card-interactive {
            transition: all 0.3s ease;
            transform-style: preserve-3d;
        }

        .card-interactive:hover {
            transform: translateY(-10px) rotateX(5deg);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            transform: scale(0.9) translateY(20px);
            transition: all 0.3s ease;
        }

        .modal-overlay.active .modal-content {
            transform: scale(1) translateY(0);
        }

        /* Slideshow Styles */
        .slideshow-container {
            position: relative;
        }
        
        .slide {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }
        
        .slide.active {
            display: flex;
            opacity: 1;
        }
        
        .dot.active {
            background-color: white !important;
        }

        /* Section Layout & Spacing */
        section {
            position: relative;
            padding: 6rem 0;
            margin: 0;
            overflow: hidden;
        }

        @media (max-width: 768px) {
            section {
                padding: 4rem 0;
            }
        }

        @media (max-width: 480px) {
            section {
                padding: 3rem 0;
            }
        }

        /* Container Consistency */
        section .max-w-7xl {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (min-width: 640px) {
            section .max-w-7xl {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            section .max-w-7xl {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        /* Gradient Transition Overlays */
        section::before {
            content: '';
            position: absolute;
            top: -3rem;
            left: 0;
            right: 0;
            height: 6rem;
            pointer-events: none;
            z-index: 1;
            opacity: 0.6;
        }

        section::after {
            content: '';
            position: absolute;
            bottom: -3rem;
            left: 0;
            right: 0;
            height: 6rem;
            pointer-events: none;
            z-index: 1;
            opacity: 0.4;
        }

        /* Hero Section */
        #home {
            padding-top: 4rem;
        }

        #home::after {
            background: linear-gradient(to bottom, 
                transparent 0%, 
                rgba(255, 255, 255, 0.1) 50%, 
                rgba(255, 255, 255, 0.3) 100%);
        }

        /* Jurusan Section */
        #jurusan::before {
            background: linear-gradient(to bottom, 
                rgba(30, 58, 138, 0.2) 0%, 
                rgba(30, 58, 138, 0.1) 50%, 
                transparent 100%);
        }

        #jurusan::after {
            background: linear-gradient(to bottom, 
                transparent 0%, 
                rgba(30, 58, 138, 0.1) 50%, 
                rgba(30, 58, 138, 0.2) 100%);
        }

        /* Statistics Section */
        section[class*="from-blue-900"]::before {
            background: linear-gradient(to bottom, 
                rgba(255, 255, 255, 0.2) 0%, 
                rgba(255, 255, 255, 0.1) 50%, 
                transparent 100%);
        }

        section[class*="from-blue-900"]::after {
            background: linear-gradient(to bottom, 
                transparent 0%, 
                rgba(249, 250, 251, 0.1) 50%, 
                rgba(249, 250, 251, 0.2) 100%);
        }

        /* Features Section */
        #features::before {
            background: linear-gradient(to bottom, 
                rgba(30, 58, 138, 0.2) 0%, 
                rgba(30, 58, 138, 0.1) 50%, 
                transparent 100%);
        }

        #features::after {
            background: linear-gradient(to bottom, 
                transparent 0%, 
                rgba(249, 250, 251, 0.1) 50%, 
                rgba(249, 250, 251, 0.2) 100%);
        }

        /* Biaya Section */
        #biaya::before {
            background: linear-gradient(to bottom, 
                rgba(30, 58, 138, 0.2) 0%, 
                rgba(30, 58, 138, 0.1) 50%, 
                transparent 100%);
        }

        #biaya::after {
            background: linear-gradient(to bottom, 
                transparent 0%, 
                rgba(255, 255, 255, 0.1) 50%, 
                rgba(255, 255, 255, 0.2) 100%);
        }

        /* Tentang Section */
        #tentang::before {
            background: linear-gradient(to bottom, 
                rgba(249, 250, 251, 0.2) 0%, 
                rgba(249, 250, 251, 0.1) 50%, 
                transparent 100%);
        }

        #tentang::after {
            background: linear-gradient(to bottom, 
                transparent 0%, 
                rgba(249, 250, 251, 0.1) 50%, 
                rgba(249, 250, 251, 0.2) 100%);
        }

        /* Map Section */
        section[class*="from-gray-50"]::before {
            background: linear-gradient(to bottom, 
                rgba(255, 255, 255, 0.2) 0%, 
                rgba(255, 255, 255, 0.1) 50%, 
                transparent 100%);
        }

        section[class*="from-gray-50"]::after {
            background: linear-gradient(to bottom, 
                transparent 0%, 
                rgba(17, 24, 39, 0.1) 50%, 
                rgba(17, 24, 39, 0.2) 100%);
        }

        /* Footer */
        footer {
            position: relative;
            margin-top: 0;
        }

        footer::before {
            background: linear-gradient(to bottom, 
                rgba(249, 250, 251, 0.2) 0%, 
                rgba(249, 250, 251, 0.1) 50%, 
                transparent 100%);
        }

        /* Responsive Grid Improvements */
        .grid {
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .grid {
                gap: 2rem;
            }
        }

        @media (min-width: 1024px) {
            .grid {
                gap: 2.5rem;
            }
        }

        /* Text Alignment Consistency */
        .text-center h2 {
            margin-bottom: 1rem;
        }

        .text-center p {
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .text-center h2 {
                font-size: 2.5rem;
                line-height: 1.2;
            }
        }

        @media (max-width: 480px) {
            .text-center h2 {
                font-size: 2rem;
                line-height: 1.3;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-blue-900 via-purple-900 to-blue-900 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="#home" class="flex items-center hover:opacity-80 transition-opacity duration-300">
                        <div class="w-8 h-8 rounded-lg mr-2 shadow-lg animate-pulse-glow">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="w-full h-full object-contain rounded-lg">
                        </div>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-white leading-tight">SMK Bakti Nusantara 666</span>
                            <span class="text-xs text-blue-200">SPMB Online</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-white hover:text-yellow-300 transition-colors duration-300 font-medium">Beranda</a>
                    <a href="#features" class="text-white hover:text-yellow-300 transition-colors duration-300 font-medium">Jurusan</a>
                    <a href="#biaya" class="text-white hover:text-yellow-300 transition-colors duration-300 font-medium">Biaya</a>
                    <a href="#tentang" class="text-white hover:text-yellow-300 transition-colors duration-300 font-medium">Tentang</a>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-white hover:text-yellow-300 transition-colors duration-300 font-medium">
                            <i class="fas fa-sign-in-alt mr-1"></i>Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-2 bg-gradient-to-r from-yellow-400 to-orange-500 text-gray-900 font-bold rounded-lg hover:from-yellow-500 hover:to-orange-600 transform hover:scale-105 transition-all duration-300 shadow-lg btn-interactive">
                            <i class="fas fa-user-plus mr-1"></i>Daftar
                        </a>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div id="mobile-menu-overlay" class="mobile-menu-overlay md:hidden"></div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mobile-menu md:hidden bg-gradient-to-br from-blue-800 to-purple-800">
            <div class="px-6 py-8 space-y-6">
                <div class="space-y-4">
                    <a href="#home" class="mobile-menu-item flex items-center text-white hover:text-yellow-300 transition-all duration-300 font-medium py-3 px-4 rounded-lg hover:bg-white/10">
                        <i class="fas fa-home mr-3 w-5"></i>Beranda
                    </a>
                    <a href="#features" class="mobile-menu-item flex items-center text-white hover:text-yellow-300 transition-all duration-300 font-medium py-3 px-4 rounded-lg hover:bg-white/10">
                        <i class="fas fa-graduation-cap mr-3 w-5"></i>Jurusan
                    </a>
                    <a href="#biaya" class="mobile-menu-item flex items-center text-white hover:text-yellow-300 transition-all duration-300 font-medium py-3 px-4 rounded-lg hover:bg-white/10">
                        <i class="fas fa-money-bill-wave mr-3 w-5"></i>Biaya
                    </a>
                    <a href="#tentang" class="mobile-menu-item flex items-center text-white hover:text-yellow-300 transition-all duration-300 font-medium py-3 px-4 rounded-lg hover:bg-white/10">
                        <i class="fas fa-info-circle mr-3 w-5"></i>Tentang
                    </a>
                </div>
                <div class="border-t border-white/20 pt-6 space-y-4">
                    <a href="{{ route('login') }}" class="mobile-menu-item flex items-center text-white hover:text-yellow-300 transition-all duration-300 font-medium py-3 px-4 rounded-lg hover:bg-white/10">
                        <i class="fas fa-sign-in-alt mr-3 w-5"></i>Masuk
                    </a>
                    <a href="{{ route('register') }}" class="mobile-menu-item block px-6 py-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-gray-900 font-bold rounded-xl text-center btn-interactive shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center pt-16 overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900">
            <!-- Floating Shapes -->
            <div class="absolute top-20 left-20 w-32 h-32 bg-blue-400/20 rounded-full animate-float"></div>
            <div class="absolute top-40 right-32 w-24 h-24 bg-purple-400/20 rounded-full animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-32 left-40 w-40 h-40 bg-indigo-400/20 rounded-full animate-float" style="animation-delay: 4s;"></div>
            <div class="absolute bottom-20 right-20 w-28 h-28 bg-pink-400/20 rounded-full animate-float" style="animation-delay: 1s;"></div>

            <!-- Particles -->
            @for($i = 0; $i < 20; $i++)
            <div class="absolute w-2 h-2 bg-white/20 rounded-full animate-float"
                 style="left: {{ rand(0, 100) }}%; top: {{ rand(0, 100) }}%; animation-delay: {{ rand(0, 5) }}s; animation-duration: {{ rand(3, 8) }}s;"></div>
            @endfor
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-white space-y-8">
                    <div class="space-y-4">
                        <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight">
                            <span class="block animate-fade-in gradient-text">Sistem</span>
                            <span class="block animate-fade-in" style="animation-delay: 0.2s;">Penerimaan</span>
                            <span class="block animate-fade-in gradient-text" style="animation-delay: 0.4s;">Murid Baru</span>
                        </h1>

                        <p class="text-xl md:text-2xl text-blue-100 leading-relaxed animate-fade-in" style="animation-delay: 0.6s;">
                            SMK Bakti Nusantara 666 menyediakan sistem pendaftaran online yang
                            <span class="text-yellow-300 font-semibold animate-pulse">cepat</span>,
                            <span class="text-green-300 font-semibold animate-pulse" style="animation-delay: 0.5s;">aman</span>, dan
                            <span class="text-pink-300 font-semibold animate-pulse" style="animation-delay: 1s;">mudah digunakan</span>.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 animate-fade-in" style="animation-delay: 0.8s;">
                        <button onclick="showRegisterModal()" class="group px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-bold rounded-xl shadow-2xl hover:shadow-blue-500/25 transform hover:scale-105 transition-all duration-300 btn-interactive card-interactive">
                            <span class="relative z-10 flex items-center justify-center">
                                <i class="fas fa-rocket mr-2 animate-bounce"></i>
                                Daftar Sekarang
                            </span>
                        </button>

                        <button onclick="showLoginModal()" class="px-8 py-4 bg-white/10 backdrop-blur-lg text-white font-bold rounded-xl border-2 border-white/30 hover:bg-white/20 transform hover:scale-105 transition-all duration-300 btn-interactive">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Masuk
                        </button>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 animate-fade-in" style="animation-delay: 1s;">
                        <div class="text-center p-4 bg-white/10 backdrop-blur-sm rounded-xl card-interactive">
                            <div class="text-3xl font-bold text-yellow-300 mb-1 counter" data-target="98">0</div>
                            <div class="text-sm text-blue-200">Alumni Berprestasi</div>
                        </div>
                        <div class="text-center p-4 bg-white/10 backdrop-blur-sm rounded-xl card-interactive">
                            <div class="text-3xl font-bold text-green-300 mb-1 counter" data-target="95">0</div>
                            <div class="text-sm text-blue-200">Lulusan Terserap</div>
                        </div>
                        <div class="text-center p-4 bg-white/10 backdrop-blur-sm rounded-xl card-interactive">
                            <div class="text-3xl font-bold text-pink-300 mb-1 counter" data-target="5">0</div>
                            <div class="text-sm text-blue-200">Jurusan Tersedia</div>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Interactive Demo -->
                <div class="relative animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-8 shadow-2xl border border-white/20 card-interactive">
                        <div class="text-center mb-6">
                            <div class="w-20 h-20 bg-gradient-to-r from-blue-400 to-purple-400 rounded-full flex items-center justify-center mx-auto mb-4 animate-pulse-glow">
                                <i class="fas fa-laptop-code text-white text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Platform Modern</h3>
                            <p class="text-blue-100">Akses dari mana saja, kapan saja</p>
                        </div>

                        <!-- Interactive Elements -->
                        <div class="space-y-4">
                            <div class="flex items-center p-3 bg-white/10 rounded-lg card-interactive cursor-pointer" onclick="showFeatureModal('mobile')">
                                <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-mobile-alt text-white"></i>
                                </div>
                                <div>
                                    <div class="text-white font-medium">Mobile Friendly</div>
                                    <div class="text-blue-200 text-sm">Responsive di semua device</div>
                                </div>
                            </div>

                            <div class="flex items-center p-3 bg-white/10 rounded-lg card-interactive cursor-pointer" onclick="showFeatureModal('security')">
                                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-shield-alt text-white"></i>
                                </div>
                                <div>
                                    <div class="text-white font-medium">Keamanan Terjamin</div>
                                    <div class="text-blue-200 text-sm">Data terlindungi dengan enkripsi</div>
                                </div>
                            </div>

                            <div class="flex items-center p-3 bg-white/10 rounded-lg card-interactive cursor-pointer" onclick="showFeatureModal('speed')">
                                <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-bolt text-white"></i>
                                </div>
                                <div>
                                    <div class="text-white font-medium">Proses Cepat</div>
                                    <div class="text-blue-200 text-sm">Pendaftaran dalam hitungan menit</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce cursor-pointer" onclick="scrollToNext()">
            <div class="w-8 h-12 border-2 border-white/50 rounded-full flex justify-center p-2">
                <div class="w-1 h-3 bg-white rounded-full animate-pulse"></div>
            </div>
        </div>
    </section>

    <!-- Jurusan Section -->
    <section id="jurusan" class="py-24 bg-white scroll-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    Program Keahlian <span class="gradient-text">SMK Bakti Nusantara 666</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Pilih jurusan yang sesuai dengan minat dan bakat Anda untuk masa depan yang cerah.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                <!-- Jurusan 1: Desain Komunikasi Visual -->
                <div class="group bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-2xl shadow-lg card-interactive border border-blue-200/50 hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float">
                        <i class="fas fa-palette text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Desain Komunikasi Visual</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Mempelajari desain grafis, branding, ilustrasi, dan komunikasi visual modern.
                    </p>
                    <div class="text-xs text-blue-600 font-medium mb-3">
                        <i class="fas fa-users mr-1"></i> Kuota: 36 siswa
                    </div>
                    <button onclick="showJurusanModal('dkv')" class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-300 text-sm">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Jurusan 2: Rekayasa Perangkat Lunak -->
                <div class="group bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-2xl shadow-lg card-interactive border border-green-200/50 hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 1s;">
                        <i class="fas fa-code text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Rekayasa Perangkat Lunak</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Mengembangkan aplikasi web, mobile, dan desktop dengan teknologi terkini.
                    </p>
                    <div class="text-xs text-green-600 font-medium mb-3">
                        <i class="fas fa-users mr-1"></i> Kuota: 36 siswa
                    </div>
                    <button onclick="showJurusanModal('rpl')" class="text-green-600 hover:text-green-800 font-medium transition-colors duration-300 text-sm">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Jurusan 3: Animasi 2D dan 3D -->
                <div class="group bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl shadow-lg card-interactive border border-purple-200/50 hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 2s;">
                        <i class="fas fa-video text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Animasi 2D dan 3D</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Membuat animasi 2D/3D, motion graphics, dan efek visual untuk media digital.
                    </p>
                    <div class="text-xs text-purple-600 font-medium mb-3">
                        <i class="fas fa-users mr-1"></i> Kuota: 36 siswa
                    </div>
                    <button onclick="showJurusanModal('animasi')" class="text-purple-600 hover:text-purple-800 font-medium transition-colors duration-300 text-sm">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Jurusan 4: Akuntansi dan Keuangan Lembaga -->
                <div class="group bg-gradient-to-br from-yellow-50 to-yellow-100 p-6 rounded-2xl shadow-lg card-interactive border border-yellow-200/50 hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 3s;">
                        <i class="fas fa-calculator text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Akuntansi & Keuangan Lembaga</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Mengelola keuangan, pembukuan, dan administrasi keuangan lembaga.
                    </p>
                    <div class="text-xs text-yellow-600 font-medium mb-3">
                        <i class="fas fa-users mr-1"></i> Kuota: 36 siswa
                    </div>
                    <button onclick="showJurusanModal('akl')" class="text-yellow-600 hover:text-yellow-800 font-medium transition-colors duration-300 text-sm">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Jurusan 5: Bisnis Daring dan Pemasaran -->
                <div class="group bg-gradient-to-br from-pink-50 to-pink-100 p-6 rounded-2xl shadow-lg card-interactive border border-pink-200/50 hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 4s;">
                        <i class="fas fa-shopping-cart text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Bisnis Daring & Pemasaran</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Strategi pemasaran digital, e-commerce, dan manajemen bisnis online.
                    </p>
                    <div class="text-xs text-pink-600 font-medium mb-3">
                        <i class="fas fa-users mr-1"></i> Kuota: 36 siswa
                    </div>
                    <button onclick="showJurusanModal('bdp')" class="text-pink-600 hover:text-pink-800 font-medium transition-colors duration-300 text-sm">
                        Pelajari lebih lanjut →
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-24 bg-gradient-to-r from-blue-900 via-purple-900 to-blue-900 scroll-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Bergabung dengan <span class="gradient-text">Ribuan Siswa</span> Berprestasi
            </h2>
            <p class="text-xl text-blue-100 mb-16 max-w-3xl mx-auto">
                Ribuan siswa telah mempercayai masa depan mereka kepada SMK Bakti Nusantara 666 dan berhasil meraih prestasi gemilang.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 card-interactive">
                    <div class="text-5xl md:text-6xl font-bold text-yellow-400 mb-2 counter" data-target="98">0</div>
                    <div class="text-lg text-blue-200 font-medium">% Alumni Berprestasi</div>
                    <div class="text-sm text-blue-300 mt-1">Meraih prestasi gemilang</div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 card-interactive">
                    <div class="text-5xl md:text-6xl font-bold text-green-400 mb-2 counter" data-target="95">0</div>
                    <div class="text-lg text-blue-200 font-medium">% Lulusan Terserap</div>
                    <div class="text-sm text-blue-300 mt-1">Langsung bekerja atau kuliah</div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 card-interactive">
                    <div class="text-5xl md:text-6xl font-bold text-pink-400 mb-2 counter" data-target="5">0</div>
                    <div class="text-lg text-blue-200 font-medium">Jurusan Tersedia</div>
                    <div class="text-sm text-blue-300 mt-1">Sesuai minat dan bakat</div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 card-interactive">
                    <div class="text-5xl md:text-6xl font-bold text-purple-400 mb-2 counter" data-target="1500">0</div>
                    <div class="text-lg text-blue-200 font-medium">+ Siswa Aktif</div>
                    <div class="text-sm text-blue-300 mt-1">Belajar dengan semangat</div>
                </div>
            </div>
        </div>


        <!-- Features Section -->
    <section id="features" class="py-24 bg-gradient-to-r from-blue-900 via-purple-900 to-blue-900 scroll-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    Mengapa Memilih <span class="gradient-text">SMK Bakti Nusantara 666?</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Kami berkomitmen memberikan pengalaman pendidikan terbaik dengan teknologi modern dan fasilitas lengkap.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl shadow-lg card-interactive border border-blue-200/50">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float">
                        <i class="fas fa-rocket text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Proses Super Cepat</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Pendaftaran online yang dapat diselesaikan dalam hitungan menit tanpa perlu antri di sekolah.
                    </p>
                    <button onclick="showFeatureModal('speed')" class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-300">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl shadow-lg card-interactive border border-green-200/50">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 1s;">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Keamanan Terjamin</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Data pribadi dilindungi dengan enkripsi SSL 256-bit dan protokol keamanan tinggi.
                    </p>
                    <button onclick="showFeatureModal('security')" class="text-green-600 hover:text-green-800 font-medium transition-colors duration-300">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-2xl shadow-lg card-interactive border border-purple-200/50">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 2s;">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Monitoring Real-time</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Pantau status pendaftaran secara real-time dengan dashboard interaktif dan notifikasi instant.
                    </p>
                    <button onclick="showFeatureModal('monitoring')" class="text-purple-600 hover:text-purple-800 font-medium transition-colors duration-300">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Feature 4 -->
                <div class="group bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-2xl shadow-lg card-interactive border border-yellow-200/50">
                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 3s;">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Mobile Friendly</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Akses penuh dari smartphone, tablet, atau desktop dengan tampilan yang responsive.
                    </p>
                    <button onclick="showFeatureModal('mobile')" class="text-yellow-600 hover:text-yellow-800 font-medium transition-colors duration-300">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Feature 5 -->
                <div class="group bg-gradient-to-br from-pink-50 to-pink-100 p-8 rounded-2xl shadow-lg card-interactive border border-pink-200/50">
                    <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 4s;">
                        <i class="fas fa-headset text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Support 24/7</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Tim support profesional siap membantu Anda kapan saja melalui berbagai channel komunikasi.
                    </p>
                    <button onclick="showFeatureModal('support')" class="text-pink-600 hover:text-pink-800 font-medium transition-colors duration-300">
                        Pelajari lebih lanjut →
                    </button>
                </div>

                <!-- Feature 6 -->
                <div class="group bg-gradient-to-br from-indigo-50 to-indigo-100 p-8 rounded-2xl shadow-lg card-interactive border border-indigo-200/50">
                    <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 animate-float" style="animation-delay: 5s;">
                        <i class="fas fa-cloud text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Cloud Storage</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Semua dokumen tersimpan aman di cloud dengan backup otomatis dan akses mudah.
                    </p>
                    <button onclick="showFeatureModal('cloud')" class="text-indigo-600 hover:text-indigo-800 font-medium transition-colors duration-300">
                        Pelajari lebih lanjut →
                    </button>
                </div>
            </div>
        </div>
    </section>
    
    </section>



    <!-- Biaya Section -->
    <section id="biaya" class="py-24 bg-gray-50 scroll-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    Informasi <span class="gradient-text">Biaya Pendidikan</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Biaya pendidikan yang transparan dan terjangkau dengan berbagai kemudahan pembayaran.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Biaya Pendaftaran -->
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center card-interactive">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 animate-float">
                        <i class="fas fa-file-invoice-dollar text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Biaya Pendaftaran</h3>
                    <div class="text-4xl font-bold text-green-600 mb-2">Rp 150.000</div>
                    <p class="text-gray-600 mb-4">Biaya satu kali untuk proses pendaftaran</p>
                    <button onclick="showBiayaModal('pendaftaran')" class="text-green-600 hover:text-green-800 font-medium transition-colors duration-300">
                        Lihat Detail →
                    </button>
                </div>

                <!-- SPP Bulanan -->
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center card-interactive">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 animate-float" style="animation-delay: 1s;">
                        <i class="fas fa-calendar-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">SPP Bulanan</h3>
                    <div class="text-4xl font-bold text-blue-600 mb-2">Rp 350.000</div>
                    <p class="text-gray-600 mb-4">Biaya bulanan untuk kegiatan belajar mengajar</p>
                    <button onclick="showBiayaModal('spp')" class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-300">
                        Lihat Detail →
                    </button>
                </div>

                <!-- Biaya Lainnya -->
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center card-interactive">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 animate-float" style="animation-delay: 2s;">
                        <i class="fas fa-list-ul text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Biaya Lainnya</h3>
                    <div class="text-4xl font-bold text-purple-600 mb-2">Rp 500.000</div>
                    <p class="text-gray-600 mb-4">Seragam, buku, dan kegiatan ekstrakurikuler</p>
                    <button onclick="showBiayaModal('lainnya')" class="text-purple-600 hover:text-purple-800 font-medium transition-colors duration-300">
                        Lihat Detail →
                    </button>
                </div>
            </div>

            <!-- Total Biaya -->
            <div class="mt-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-3xl p-8 text-center text-white">
                <h3 class="text-3xl font-bold mb-4">Total Biaya Pertama Kali Masuk</h3>
                <div class="text-6xl font-bold mb-4">Rp 1.000.000</div>
                <p class="text-blue-100 mb-6">Biaya dapat dicicil dengan berbagai pilihan pembayaran</p>
                <button onclick="showBiayaModal('total')" class="px-8 py-3 bg-white text-blue-600 font-bold rounded-xl hover:bg-gray-100 transition-all duration-300 btn-interactive">
                    Lihat Rincian Lengkap
                </button>
            </div>
        </div>
    </section>

    <!-- Tentang Sekolah Section -->
    <section id="tentang" class="py-24 bg-white scroll-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Content -->
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                        Tentang <span class="gradient-text">SMK Bakti Nusantara 666</span>
                    </h2>
                    <div class="space-y-6 text-gray-600 leading-relaxed">
                        <p>
                            SMK Bakti Nusantara 666 adalah sekolah menengah kejuruan unggulan yang berkomitmen
                            mencetak generasi muda yang siap menghadapi tantangan dunia kerja modern.
                        </p>
                        <p>
                            Dengan kurikulum berbasis kompetensi dan fasilitas modern, kami menyediakan pendidikan
                            vokasi berkualitas tinggi dalam berbagai bidang keahlian.
                        </p>
                        <p>
                            Didukung oleh tenaga pengajar profesional dan berpengalaman, serta sarana prasarana
                            yang lengkap, SMK Bakti Nusantara 666 siap membawa siswa menuju kesuksesan karir.
                        </p>
                    </div>

                    <div class="mt-8">
                        <button onclick="showTentangModal()" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 btn-interactive">
                            <i class="fas fa-info-circle mr-2"></i>
                            Selengkapnya
                        </button>
                    </div>
                </div>

                <!-- Image/Visual -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-blue-100 to-purple-100 rounded-3xl p-6 card-interactive">
                        <div class="relative w-full h-96 rounded-2xl overflow-hidden shadow-xl border-4 border-white/50">
                            <div class="slideshow-container w-full h-full">
                                <div class="slide active w-full h-full flex items-center justify-center">
                                    <img src="{{ asset('assets/img/ppdb1.jpeg') }}" alt="PPDB 1" class="max-w-full max-h-full object-contain">
                                </div>
                                <div class="slide w-full h-full flex items-center justify-center">
                                    <img src="{{ asset('assets/img/ppdb2.jpeg') }}" alt="PPDB 2" class="max-w-full max-h-full object-contain">
                                </div>
                                <div class="slide w-full h-full flex items-center justify-center">
                                    <img src="{{ asset('assets/img/ppdb3.jpeg') }}" alt="PPDB 3" class="max-w-full max-h-full object-contain">
                                </div>
                            </div>
                            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                                <div class="dot w-3 h-3 rounded-full bg-white/50 cursor-pointer transition-all duration-300" onclick="currentSlide(1)"></div>
                                <div class="dot w-3 h-3 rounded-full bg-white/50 cursor-pointer transition-all duration-300" onclick="currentSlide(2)"></div>
                                <div class="dot w-3 h-3 rounded-full bg-white/50 cursor-pointer transition-all duration-300" onclick="currentSlide(3)"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GPS Map Section - Center Position Above Footer -->
    <section class="py-24 bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    <span class="gradient-text">Peta Lokasi</span> SMK Bakti Nusantara 666
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Visualisasi geografis titik lokasi SMK Bakti Nusantara 666 Bandung.
                </p>
            </div>

            <!-- Map Container - Centered -->
            <div class="flex justify-center">
                <div class="map-container card-interactive">
                    <div id="mainMap" class="w-full h-full"></div>



                    <!-- Stats Overlay -->
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-lg p-4 shadow-lg">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900 mb-1">490+</div>
                            <div class="text-sm text-gray-600">Total Pendaftar</div>
                        </div>
                    </div>

                    <!-- Zoom Controls -->
                    <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur-sm rounded-lg p-2 shadow-lg">
                        <button onclick="zoomInMap()" class="block w-8 h-8 flex items-center justify-center text-gray-700 hover:text-blue-600 transition-colors">
                            <i class="fas fa-plus"></i>
                        </button>
                        <button onclick="zoomOutMap()" class="block w-8 h-8 flex items-center justify-center text-gray-700 hover:text-blue-600 transition-colors">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Map Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-12">
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">15+</div>
                    <div class="text-gray-600">Kota/Kabupaten</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-green-600 mb-2">5</div>
                    <div class="text-gray-600">Provinsi</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-purple-600 mb-2">25km</div>
                    <div class="text-gray-600">Radius Terjauh</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-orange-600 mb-2">490+</div>
                    <div class="text-gray-600">Total Pendaftar</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-900 to-blue-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-lg mr-3">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="w-full h-full object-contain rounded-lg">
                        </div>
                        <span class="text-xl font-bold">SMK Bakti Nusantara 666</span>
                    </div>
                    <p class="text-gray-300 mb-6 leading-relaxed">
                        Sistem Penerimaan Murid Baru yang modern, aman, dan mudah digunakan untuk membangun generasi unggul Indonesia.
                    </p>

                    <!-- Social Media Icons (No Duplicates) -->
                    <div class="flex space-x-4">
                        <a href="https://www.instagram.com/smkbaktinusantara666" target="_blank" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center hover:bg-pink-700 transition-colors duration-300 hover:scale-110">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.facebook.com/smkbaktinusantara666" target="_blank" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors duration-300 hover:scale-110">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://youtube.com/@baknustv9545" target="_blank" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700 transition-colors duration-300 hover:scale-110">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://x.com/smkbaktinusantara666" target="_blank" class="w-10 h-10 bg-black rounded-full flex items-center justify-center hover:bg-gray-800 transition-colors duration-300 hover:scale-110">
                            <i class="fab fa-x-twitter text-white"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Navigasi</h3>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center"><i class="fas fa-home mr-2 w-4"></i>Beranda</a></li>
                        <li><a href="#features" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center"><i class="fas fa-graduation-cap mr-2 w-4"></i>Jurusan</a></li>
                        <li><a href="#biaya" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center"><i class="fas fa-money-bill-wave mr-2 w-4"></i>Biaya</a></li>
                        <li><a href="{{ route('register') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center"><i class="fas fa-user-plus mr-2 w-4"></i>Pendaftaran</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-3 text-blue-400"></i>
                            <span class="text-gray-300 text-sm">Jl. Raya Percobaan No.65, Cileunyi Kulon</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone mr-3 text-blue-400"></i>
                            <span class="text-gray-300 text-sm">(022) 1234-5678</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-blue-400"></i>
                            <span class="text-gray-300 text-sm">info@smkbn666.sch.id</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-400 text-sm">
                    © {{ date('Y') }} Fijan Fauzi (Rexca). Sistem Penerimaan Murid Baru.
                </p>
            </div>
        </div>
    </footer>

    <!-- Modals -->
    <!-- Register Modal -->
    <div id="registerModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Daftar Sekarang</h3>
                <button onclick="closeRegisterModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="text-gray-600 leading-relaxed space-y-4">
                <p>Siap bergabung dengan SMK Bakti Nusantara 666? Daftar sekarang dan mulailah perjalanan pendidikan Anda!</p>
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-blue-800 mb-2">Keuntungan Mendaftar:</h4>
                    <ul class="text-sm space-y-1">
                        <li>• Proses pendaftaran cepat dan mudah</li>
                        <li>• Monitoring status real-time</li>
                        <li>• Dukungan penuh dari tim kami</li>
                        <li>• Akses ke semua fasilitas sekolah</li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 flex justify-end space-x-3">
                <button onclick="closeRegisterModal()" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-colors duration-300">
                    Batal
                </button>
                <a href="{{ route('register') }}" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 btn-interactive">
                    Lanjutkan Pendaftaran
                </a>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Masuk ke Akun</h3>
                <button onclick="closeLoginModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="text-gray-600 leading-relaxed space-y-4">
                <p>Sudah memiliki akun? Masuk untuk melanjutkan proses pendaftaran atau melihat status Anda.</p>
                <div class="bg-green-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-green-800 mb-2">Fitur yang Tersedia:</h4>
                    <ul class="text-sm space-y-1">
                        <li>• Pantau status pendaftaran</li>
                        <li>• Upload dokumen</li>
                        <li>• Pembayaran online</li>
                        <li>• Komunikasi dengan admin</li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 flex justify-end space-x-3">
                <button onclick="closeLoginModal()" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-colors duration-300">
                    Batal
                </button>
                <a href="{{ route('login') }}" class="px-6 py-3 bg-gradient-to-r from-green-600 to-blue-600 text-white font-bold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 btn-interactive">
                    Masuk Sekarang
                </a>
            </div>
        </div>
    </div>

    <!-- Feature Modals -->
    <div id="featureModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 id="featureTitle" class="text-2xl font-bold text-gray-900">Fitur</h3>
                <button onclick="closeFeatureModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="featureContent" class="text-gray-600 leading-relaxed">
                Konten fitur akan dimuat di sini.
            </div>
            <div class="mt-8 flex justify-end">
                <button onclick="closeFeatureModal()" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-300">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Biaya Modal -->
    <div id="biayaModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 id="biayaTitle" class="text-2xl font-bold text-gray-900">Detail Biaya</h3>
                <button onclick="closeBiayaModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="biayaContent" class="text-gray-600 leading-relaxed">
                Detail biaya akan dimuat di sini.
            </div>
            <div class="mt-8 flex justify-end">
                <button onclick="closeBiayaModal()" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-300">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Tentang Modal -->
    <div id="tentangModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Tentang SMK Bakti Nusantara 666</h3>
                <button onclick="closeTentangModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="text-gray-600 leading-relaxed space-y-4">
                <p><strong>Visi:</strong> Menjadi SMK unggulan yang menghasilkan lulusan berkualitas, berkarakter, dan siap kerja.</p>
                <p><strong>Misi:</strong> Menyelenggarakan pendidikan kejuruan yang berkualitas dengan teknologi terdepan.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-blue-800 mb-2">Jurusan Tersedia:</h4>
                        <ul class="text-sm space-y-1">
                            <li>• Teknik Komputer & Jaringan</li>
                            <li>• Multimedia</li>
                            <li>• Teknik & Bisnis Sepeda Motor</li>
                            <li>• Otomatisasi & Tata Kelola Perkantoran</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-green-800 mb-2">Fasilitas:</h4>
                        <ul class="text-sm space-y-1">
                            <li>• Lab Komputer Modern</li>
                            <li>• Workshop Praktik</li>
                            <li>• Perpustakaan Digital</li>
                            <li>• Aula Serbaguna</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="mt-8 flex justify-end">
                <button onclick="closeTentangModal()" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-300">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        // Custom Cursor
        document.addEventListener('DOMContentLoaded', function() {
            const cursor = document.querySelector('.cursor');
            const cursorFollower = document.querySelector('.cursor-follower');

            document.addEventListener('mousemove', function(e) {
                cursor.style.left = e.clientX + 'px';
                cursor.style.top = e.clientY + 'px';

                setTimeout(() => {
                    cursorFollower.style.left = e.clientX + 'px';
                    cursorFollower.style.top = e.clientY + 'px';
                }, 100);
            });

            // Hover effects for interactive elements
            document.querySelectorAll('.interactive-element, .card-interactive, .btn-interactive').forEach(el => {
                el.addEventListener('mouseenter', function() {
                    cursor.style.transform = 'scale(1.5)';
                    cursorFollower.style.transform = 'scale(1.5)';
                });

                el.addEventListener('mouseleave', function() {
                    cursor.style.transform = 'scale(1)';
                    cursorFollower.style.transform = 'scale(1)';
                });
            });
        });

        // Mobile Menu Toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            this.classList.toggle('active');
            document.getElementById('mobile-menu').classList.toggle('active');
            document.getElementById('mobile-menu-overlay').classList.toggle('active');
            document.body.style.overflow = this.classList.contains('active') ? 'hidden' : 'auto';
        });

        // Close mobile menu when clicking overlay
        document.getElementById('mobile-menu-overlay').addEventListener('click', function() {
            document.getElementById('mobile-menu-btn').classList.remove('active');
            document.getElementById('mobile-menu').classList.remove('active');
            this.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        // Close mobile menu when clicking menu items
        document.querySelectorAll('.mobile-menu-item').forEach(item => {
            item.addEventListener('click', function() {
                document.getElementById('mobile-menu-btn').classList.remove('active');
                document.getElementById('mobile-menu').classList.remove('active');
                document.getElementById('mobile-menu-overlay').classList.remove('active');
                document.body.style.overflow = 'auto';
            });
        });

        // Smooth Scroll for Navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Scroll to Next Section
        function scrollToNext() {
            const featuresSection = document.getElementById('features');
            if (featuresSection) {
                featuresSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }

        // Counter Animation
        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;

                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 16);
            });
        }

        // Scroll Reveal Animation
        function handleScrollReveal() {
            const reveals = document.querySelectorAll('.scroll-reveal');
            reveals.forEach(reveal => {
                const elementTop = reveal.getBoundingClientRect().top;
                const elementVisible = 150;

                if (elementTop < window.innerHeight - elementVisible) {
                    reveal.classList.add('revealed');
                }
            });
        }

        // Initialize Google Map
        function initMap() {
            if (typeof google === 'undefined') {
                console.error('Google Maps not loaded');
                return;
            }

            try {
                // School location
                const schoolLocation = { lat: -6.941335027791342, lng: 107.74030256519555 };

                // Create map
                const map = new google.maps.Map(document.getElementById('mainMap'), {
                    center: schoolLocation,
                    zoom: 13,
                    mapTypeControl: true,
                    streetViewControl: false,
                    fullscreenControl: false,
                    zoomControl: false,
                    disableDefaultUI: true,
                    styles: [
                        {
                            featureType: "all",
                            elementType: "labels.text",
                            stylers: [{ visibility: "on" }]
                        }
                    ]
                });

                // School marker with custom icon
                const schoolMarker = new google.maps.Marker({
                    position: schoolLocation,
                    map: map,
                    title: 'SMK Bakti Nusantara 666',
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 15,
                        fillColor: '#3b82f6',
                        fillOpacity: 1,
                        strokeColor: '#ffffff',
                        strokeWeight: 3
                    }
                });

                // Info window for school
                const schoolInfo = new google.maps.InfoWindow({
                    content: '<div style="padding: 10px;"><b>SMK Bakti Nusantara 666</b><br>Jl. Raya Percobaan No.65, Cileunyi Kulon<br>Kec. Cileunyi, Kabupaten Bandung, Jawa Barat 40622</div>'
                });

                schoolMarker.addListener('click', () => {
                    schoolInfo.open(map, schoolMarker);
                });



                // Store map reference for zoom functions
                window.mainMap = map;

            } catch (error) {
                console.error('Map initialization failed:', error);
                document.getElementById('mainMap').innerHTML = '<div class="flex items-center justify-center h-full text-gray-500"><i class="fas fa-exclamation-triangle text-4xl mb-2"></i><br>Map tidak dapat dimuat</div>';
            }
        }

        // Map Zoom Functions
        function zoomInMap() {
            if (window.mainMap) {
                const currentZoom = window.mainMap.getZoom();
                window.mainMap.setZoom(currentZoom + 1);
            }
        }

        function zoomOutMap() {
            if (window.mainMap) {
                const currentZoom = window.mainMap.getZoom();
                window.mainMap.setZoom(currentZoom - 1);
            }
        }

        // Modal Functions
        function showRegisterModal() {
            document.getElementById('registerModal').classList.add('active');
        }

        function closeRegisterModal() {
            document.getElementById('registerModal').classList.remove('active');
        }

        function showLoginModal() {
            document.getElementById('loginModal').classList.add('active');
        }

        function closeLoginModal() {
            document.getElementById('loginModal').classList.remove('active');
        }

        function showFeatureModal(feature) {
            const title = document.getElementById('featureTitle');
            const content = document.getElementById('featureContent');

            const features = {
                'speed': {
                    title: 'Proses Super Cepat',
                    content: `
                        <div class="space-y-4">
                            <p>Sistem pendaftaran online kami dirancang untuk efisiensi maksimal:</p>
                            <ul class="list-disc list-inside space-y-2 ml-4">
                                <li>Formulir pendaftaran dapat diselesaikan dalam 10-15 menit</li>
                                <li>Upload berkas dengan drag & drop yang mudah</li>
                                <li>Validasi data real-time untuk menghindari kesalahan</li>
                                <li>Konfirmasi pendaftaran langsung via email dan SMS</li>
                            </ul>
                        </div>
                    `
                },
                'security': {
                    title: 'Keamanan Terjamin',
                    content: `
                        <div class="space-y-4">
                            <p>Data pribadi Anda adalah prioritas utama kami:</p>
                            <ul class="list-disc list-inside space-y-2 ml-4">
                                <li>Enkripsi SSL 256-bit untuk semua transmisi data</li>
                                <li>Server tersertifikasi untuk keamanan informasi</li>
                                <li>Backup data otomatis setiap hari</li>
                                <li>Akses data dibatasi hanya untuk staff yang berwenang</li>
                            </ul>
                        </div>
                    `
                },
                'mobile': {
                    title: 'Mobile Friendly',
                    content: `
                        <div class="space-y-4">
                            <p>Akses dari perangkat apapun dengan mudah:</p>
                            <ul class="list-disc list-inside space-y-2 ml-4">
                                <li>Responsive design untuk semua ukuran layar</li>
                                <li>Touch-friendly interface untuk smartphone</li>
                                <li>Progressive Web App (PWA) support</li>
                                <li>Kompatibel dengan semua browser modern</li>
                            </ul>
                        </div>
                    `
                },
                'monitoring': {
                    title: 'Monitoring Real-time',
                    content: `
                        <div class="space-y-4">
                            <p>Pantau status pendaftaran Anda kapan saja:</p>
                            <ul class="list-disc list-inside space-y-2 ml-4">
                                <li>Dashboard interaktif dengan timeline status</li>
                                <li>Notifikasi push untuk setiap update status</li>
                                <li>Tracking berkas yang sudah diverifikasi</li>
                                <li>Chat support langsung dengan admin sekolah</li>
                            </ul>
                        </div>
                    `
                },
                'support': {
                    title: 'Support 24/7',
                    content: `
                        <div class="space-y-4">
                            <p>Tim support kami siap membantu Anda:</p>
                            <ul class="list-disc list-inside space-y-2 ml-4">
                                <li>Live chat 24 jam setiap hari</li>
                                <li>Hotline telepon untuk bantuan urgent</li>
                                <li>Email support dengan respon maksimal 2 jam</li>
                            </ul>
                        </div>
                    `
                },
                'cloud': {
                    title: 'Cloud Storage',
                    content: `
                        <div class="space-y-4">
                            <p>Dokumen Anda tersimpan aman di cloud:</p>
                            <ul class="list-disc list-inside space-y-2 ml-4">
                                <li>Storage unlimited untuk semua berkas pendaftaran</li>
                                <li>Backup otomatis ke multiple server</li>
                                <li>Akses dokumen dari mana saja, kapan saja</li>
                            </ul>
                        </div>
                    `
                }
            };

            if (features[feature]) {
                title.textContent = features[feature].title;
                content.innerHTML = features[feature].content;
                document.getElementById('featureModal').classList.add('active');
            }
        }

        function closeFeatureModal() {
            document.getElementById('featureModal').classList.remove('active');
        }

        function showBiayaModal(type) {
            const title = document.getElementById('biayaTitle');
            const content = document.getElementById('biayaContent');

            const biayaData = {
                'pendaftaran': {
                    title: 'Biaya Pendaftaran',
                    content: `
                        <div class="space-y-4">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-green-600 mb-2">Rp 150.000</div>
                                <p class="text-gray-600">Biaya satu kali</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-green-800 mb-2">Yang Termasuk:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Biaya administrasi pendaftaran</li>
                                    <li>• Biaya verifikasi dokumen</li>
                                    <li>• Biaya sistem online</li>
                                    <li>• Sertifikat pendaftaran</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'spp': {
                    title: 'SPP Bulanan',
                    content: `
                        <div class="space-y-4">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-blue-600 mb-2">Rp 350.000</div>
                                <p class="text-gray-600">Per bulan</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-blue-800 mb-2">Yang Termasuk:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Biaya pengajaran dan materi</li>
                                    <li>• Biaya praktikum dan lab</li>
                                    <li>• Biaya pengembangan siswa</li>
                                    <li>• Biaya kegiatan ekstrakurikuler</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'lainnya': {
                    title: 'Biaya Lainnya',
                    content: `
                        <div class="space-y-4">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-purple-600 mb-2">Rp 500.000</div>
                                <p class="text-gray-600">Biaya satu kali</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-purple-800 mb-2">Rincian:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Seragam sekolah: Rp 300.000</li>
                                    <li>• Buku dan materi: Rp 150.000</li>
                                    <li>• Kegiatan ekstrakurikuler: Rp 50.000</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'total': {
                    title: 'Total Biaya Pertama Kali Masuk',
                    content: `
                        <div class="space-y-6">
                            <div class="text-center">
                                <div class="text-6xl font-bold text-orange-600 mb-2">Rp 1.000.000</div>
                                <p class="text-gray-600">Total biaya untuk tahun pertama</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-green-50 p-4 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-green-600">Rp 150.000</div>
                                    <div class="text-sm text-green-800">Pendaftaran</div>
                                </div>
                                <div class="bg-blue-50 p-4 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-blue-600">Rp 350.000</div>
                                    <div class="text-sm text-blue-800">SPP Pertama</div>
                                </div>
                                <div class="bg-purple-50 p-4 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-purple-600">Rp 500.000</div>
                                    <div class="text-sm text-purple-800">Seragam & Buku</div>
                                </div>
                            </div>

                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-yellow-800 mb-2">💡 Kemudahan Pembayaran:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Cicilan hingga 12 bulan</li>
                                    <li>• Transfer bank</li>
                                    <li>• E-wallet (GoPay, OVO, Dana)</li>
                                    <li>• Pembayaran di tempat</li>
                                </ul>
                            </div>
                        </div>
                    `
                }
            };

            if (biayaData[type]) {
                title.textContent = biayaData[type].title;
                content.innerHTML = biayaData[type].content;
                document.getElementById('biayaModal').classList.add('active');
            }
        }

        function closeBiayaModal() {
            document.getElementById('biayaModal').classList.remove('active');
        }

        function showTentangModal() {
            document.getElementById('tentangModal').classList.add('active');
        }

        function closeTentangModal() {
            document.getElementById('tentangModal').classList.remove('active');
        }

        function showJurusanModal(jurusan) {
            const title = document.getElementById('featureTitle');
            const content = document.getElementById('featureContent');

            const jurusanData = {
                'dkv': {
                    title: 'Desain Komunikasi Visual',
                    content: `
                        <div class="space-y-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-blue-800 mb-2">📚 Mata Pelajaran:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Desain Grafis & Layout</li>
                                    <li>• Ilustrasi Digital</li>
                                    <li>• Fotografi & Editing</li>
                                    <li>• Branding & Identity</li>
                                    <li>• Typography & Color Theory</li>
                                </ul>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-green-800 mb-2">💼 Prospek Karir:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Graphic Designer</li>
                                    <li>• UI/UX Designer</li>
                                    <li>• Creative Director</li>
                                    <li>• Freelance Designer</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'rpl': {
                    title: 'Rekayasa Perangkat Lunak',
                    content: `
                        <div class="space-y-4">
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-green-800 mb-2">📚 Mata Pelajaran:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Pemrograman Web (HTML, CSS, JavaScript)</li>
                                    <li>• Database Management</li>
                                    <li>• Mobile App Development</li>
                                    <li>• Software Engineering</li>
                                    <li>• UI/UX Design</li>
                                </ul>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-blue-800 mb-2">💼 Prospek Karir:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Web Developer</li>
                                    <li>• Mobile App Developer</li>
                                    <li>• Software Engineer</li>
                                    <li>• System Analyst</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'animasi': {
                    title: 'Animasi 2D dan 3D',
                    content: `
                        <div class="space-y-4">
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-purple-800 mb-2">📚 Mata Pelajaran:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Animasi 2D & 3D</li>
                                    <li>• Motion Graphics</li>
                                    <li>• Video Editing</li>
                                    <li>• Character Design</li>
                                    <li>• Visual Effects (VFX)</li>
                                </ul>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-yellow-800 mb-2">💼 Prospek Karir:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Animator</li>
                                    <li>• Motion Graphics Designer</li>
                                    <li>• Video Editor</li>
                                    <li>• VFX Artist</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'akl': {
                    title: 'Akuntansi & Keuangan Lembaga',
                    content: `
                        <div class="space-y-4">
                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-yellow-800 mb-2">📚 Mata Pelajaran:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Akuntansi Dasar & Lanjutan</li>
                                    <li>• Perpajakan</li>
                                    <li>• Audit & Pemeriksaan</li>
                                    <li>• Sistem Informasi Akuntansi</li>
                                    <li>• Manajemen Keuangan</li>
                                </ul>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-green-800 mb-2">💼 Prospek Karir:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Staff Accounting</li>
                                    <li>• Tax Consultant</li>
                                    <li>• Financial Analyst</li>
                                    <li>• Auditor</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'bdp': {
                    title: 'Bisnis Daring & Pemasaran',
                    content: `
                        <div class="space-y-4">
                            <div class="bg-pink-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-pink-800 mb-2">📚 Mata Pelajaran:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Digital Marketing</li>
                                    <li>• E-Commerce Management</li>
                                    <li>• Social Media Marketing</li>
                                    <li>• Content Marketing</li>
                                    <li>• Business Analytics</li>
                                </ul>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-blue-800 mb-2">💼 Prospek Karir:</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Digital Marketing Specialist</li>
                                    <li>• E-Commerce Manager</li>
                                    <li>• Social Media Manager</li>
                                    <li>• Online Business Owner</li>
                                </ul>
                            </div>
                        </div>
                    `
                }
            };

            if (jurusanData[jurusan]) {
                title.textContent = jurusanData[jurusan].title;
                content.innerHTML = jurusanData[jurusan].content;
                document.getElementById('featureModal').classList.add('active');
            }
        }

        // Close modals when clicking outside
        document.querySelectorAll('.modal-overlay').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        // Slideshow functionality
        let slideIndex = 1;
        let slideInterval;

        function showSlides(n) {
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.dot');
            
            if (n > slides.length) { slideIndex = 1; }
            if (n < 1) { slideIndex = slides.length; }
            
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            if (slides[slideIndex - 1]) {
                slides[slideIndex - 1].classList.add('active');
            }
            if (dots[slideIndex - 1]) {
                dots[slideIndex - 1].classList.add('active');
            }
        }

        function currentSlide(n) {
            clearInterval(slideInterval);
            showSlides(slideIndex = n);
            startSlideshow();
        }

        function nextSlide() {
            showSlides(slideIndex += 1);
        }

        function startSlideshow() {
            slideInterval = setInterval(nextSlide, 3000); // 3 seconds
        }

        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize slideshow
            showSlides(slideIndex);
            startSlideshow();

            // Initialize scroll reveal
            handleScrollReveal();
            window.addEventListener('scroll', handleScrollReveal);

            // Initialize counters when stats section is visible
            const statsObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        statsObserver.unobserve(entry.target);
                    }
                });
            });

            const statsSection = document.querySelector('.counter')?.closest('section');
            if (statsSection) {
                statsObserver.observe(statsSection);
            }

            // Initialize map when map section is visible
            const mapObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        setTimeout(initMap, 500);
                        mapObserver.unobserve(entry.target);
                    }
                });
            });

            const mapSection = document.getElementById('mainMap')?.closest('section');
            if (mapSection) {
                mapObserver.observe(mapSection);
            }
        });
    </script>
</body>
</html>