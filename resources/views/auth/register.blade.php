<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPMB Bakti Nusantara 666') }} - Register</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* ============ GLOBAL ANIMATIONS ============ */
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }

        @keyframes float-star {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            25% { transform: translateY(-20px) translateX(5px); }
            50% { transform: translateY(-10px) translateX(-5px); }
            75% { transform: translateY(-15px) translateX(8px); }
        }

        @keyframes particle-burst {
            0% {
                opacity: 1;
                transform: translate(var(--x), var(--y)) scale(1);
            }
            100% {
                opacity: 0;
                transform: translate(calc(var(--x) * 2), calc(var(--y) * 2)) scale(0);
            }
        }

        @keyframes turn-away {
            0%, 100% { transform: rotateY(0deg); }
            50% { transform: rotateY(25deg); }
        }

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

        @keyframes scale-in {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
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

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-30px); }
        }

        /* Utility Classes */
        .twinkle-star { animation: twinkle 3s ease-in-out infinite; }
        .float-star { animation: float-star 8s ease-in-out infinite; }
        .animate-fade-in-up { animation: fade-in-up 0.6s ease-out forwards; }
        .animate-scale-in { animation: scale-in 0.5s ease-out forwards; }
        .animate-slide-down { animation: slide-down 0.3s ease-out forwards; }
        .animate-float { animation: float 6s ease-in-out infinite; }

        /* ============ CHARACTER STYLING ============ */
        .character-container {
            perspective: 1000px;
            width: 120px;
            height: 140px;
            margin: 0 auto 20px;
        }

        .character-svg {
            filter: drop-shadow(0 10px 30px rgba(139, 92, 246, 0.3));
            transition: filter 0.3s ease, opacity 0.3s ease;
            width: 100%;
            height: 100%;
        }

        .character-eyes {
            transition: transform 0.1s ease-out;
        }

        .character-eye {
            transform-origin: 50% 50%;
            transition: transform 0.1s ease-out;
        }

        /* ============ PREMIUM CARD STYLING ============ */
        .premium-card {
            background: rgba(20, 20, 40, 0.4);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.3),
                0 0 60px rgba(139, 92, 246, 0.15),
                inset 0 1px 1px rgba(255, 255, 255, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .premium-card:hover {
            box-shadow: 
                0 12px 40px rgba(0, 0, 0, 0.4),
                0 0 80px rgba(139, 92, 246, 0.2),
                inset 0 1px 1px rgba(255, 255, 255, 0.15);
        }

        /* ============ INPUT STYLING ============ */
        .input-field {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(139, 92, 246, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-field:focus {
            background: rgba(139, 92, 246, 0.15);
            border-color: rgba(139, 92, 246, 0.8);
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.3), inset 0 1px 2px rgba(139, 92, 246, 0.1);
            outline: none;
        }

        .input-field::placeholder {
            color: rgba(186, 176, 232, 0.5);
        }

        /* ============ BUTTON STYLING ============ */
        .btn-premium {
            background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%);
            box-shadow: 0 10px 40px rgba(16, 185, 129, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
        }

        .btn-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-premium:hover::before {
            left: 100%;
        }

        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(16, 185, 129, 0.4);
        }

        .btn-premium:active {
            transform: translateY(-1px);
        }

        /* ============ LABEL STYLING ============ */
        .label-text {
            background: linear-gradient(135deg, #a78bfa 0%, #f472b6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 640px) {
            .premium-card {
                padding: 24px !important;
            }
            
            .character-container {
                width: 100px;
                height: 120px;
            }

            .title-text {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
            }

            .character-container {
                width: 80px;
                height: 100px;
                margin-bottom: 12px;
            }

            .premium-card {
                padding: 20px !important;
            }

            .title-text {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-purple-900 to-slate-900">
    <!-- Galaxy Background Container -->
    <div id="galaxyBg" class="fixed inset-0 overflow-hidden z-0">
        <!-- Cosmic Gradient Layers -->
        <div class="absolute inset-0">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"></div>
            <div class="absolute top-1/3 right-0 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-15 animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-15 animate-float" style="animation-delay: 4s;"></div>
        </div>

        <!-- Stars Container -->
        <div id="starsContainer" class="absolute inset-0"></div>

        <!-- Particle Container for Click Effects -->
        <div id="particleContainer" class="absolute inset-0 pointer-events-none"></div>
    </div>

    <!-- Register Content -->
    <div class="min-h-screen flex items-center justify-center relative z-10 py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-lg">
            <!-- Premium Register Card -->
            <div class="premium-card rounded-3xl p-8 md:p-10 animate-scale-in">
                <!-- Top Section with Character -->
                <div class="text-center mb-8">
                    <!-- Animated Character -->
                    <div class="character-container">
                        <svg class="character-svg" viewBox="0 0 120 140" xmlns="http://www.w3.org/2000/svg">
                            <!-- Head -->
                            <circle cx="60" cy="40" r="25" fill="url(#skinGradient)" stroke="rgba(139, 92, 246, 0.5)" stroke-width="1.5"/>
                            
                            <!-- Eyes Container -->
                            <g class="character-eyes" id="eyes">
                                <!-- Left Eye -->
                                <ellipse cx="48" cy="35" rx="6" ry="8" fill="white" opacity="0.9"/>
                                <circle class="character-eye" cx="48" cy="35" r="3.5" fill="#1f2937" id="leftEye"/>
                                
                                <!-- Right Eye -->
                                <ellipse cx="72" cy="35" rx="6" ry="8" fill="white" opacity="0.9"/>
                                <circle class="character-eye" cx="72" cy="35" r="3.5" fill="#1f2937" id="rightEye"/>
                            </g>
                            
                            <!-- Mouth -->
                            <path d="M 55 50 Q 60 53 65 50" stroke="rgba(139, 92, 246, 0.6)" stroke-width="2" fill="none" stroke-linecap="round"/>
                            
                            <!-- Body -->
                            <rect x="40" y="65" width="40" height="50" rx="10" fill="url(#bodyGradient)" stroke="rgba(139, 92, 246, 0.3)" stroke-width="1"/>
                            
                            <!-- Arms -->
                            <line x1="40" y1="75" x2="20" y2="85" stroke="url(#skinGradient)" stroke-width="6" stroke-linecap="round"/>
                            <line x1="80" y1="75" x2="100" y2="85" stroke="url(#skinGradient)" stroke-width="6" stroke-linecap="round"/>
                            
                            <!-- Gradients -->
                            <defs>
                                <linearGradient id="skinGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#fecaca;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#fb923c;stop-opacity:1" />
                                </linearGradient>
                                <linearGradient id="bodyGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#a78bfa;stop-opacity:0.8" />
                                    <stop offset="100%" style="stop-color:#8b5cf6;stop-opacity:0.6" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>

                    <!-- Title -->
                    <h2 class="title-text text-3xl md:text-4xl font-bold text-white mb-2 animate-fade-in-up">
                        Daftar Sekarang
                    </h2>
                    <p class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 via-purple-300 to-pink-300 mb-1 animate-fade-in-up" style="animation-delay: 0.1s;">
                        Bergabung dengan SPMB
                    </p>
                    <p class="text-purple-200 text-sm animate-fade-in-up" style="animation-delay: 0.2s;">
                        <span class="font-semibold text-amber-300">SMK Bakti Nusantara 666</span>
                    </p>
                </div>

                <!-- Register Form -->
                <form class="space-y-4" method="POST" action="{{ route('register.store') }}" id="registerForm">
                    @csrf

                    <!-- Name Field -->
                    <div class="animate-fade-in-up" style="animation-delay: 0.3s;">
                        <label for="name" class="label-text text-xs uppercase tracking-wider mb-2 block">
                            <i class="fas fa-user mr-2 text-purple-400"></i>Nama Lengkap
                        </label>
                        <input id="name" 
                               name="name" 
                               type="text" 
                               autocomplete="name" 
                               required 
                               value="{{ old('name') }}"
                               class="input-field w-full px-4 py-3 rounded-xl text-white @error('name') border-red-500 @enderror"
                               placeholder="Nama lengkap Anda">
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="animate-fade-in-up" style="animation-delay: 0.35s;">
                        <label for="email" class="label-text text-xs uppercase tracking-wider mb-2 block">
                            <i class="fas fa-envelope mr-2 text-purple-400"></i>Email Address
                        </label>
                        <input id="email" 
                               name="email" 
                               type="email" 
                               autocomplete="email" 
                               required 
                               value="{{ old('email') }}"
                               class="input-field w-full px-4 py-3 rounded-xl text-white @error('email') border-red-500 @enderror"
                               placeholder="nama@sekolah.com">
                        @error('email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="animate-fade-in-up" style="animation-delay: 0.4s;">
                        <label for="password" class="label-text text-xs uppercase tracking-wider mb-2 block">
                            <i class="fas fa-lock mr-2 text-purple-400"></i>Password
                        </label>
                        <div class="relative">
                            <input id="password" 
                                   name="password" 
                                   type="password" 
                                   autocomplete="new-password" 
                                   required 
                                   class="input-field w-full px-4 py-3 rounded-xl text-white @error('password') border-red-500 @enderror"
                                   placeholder="••••••••">
                            <button type="button" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-purple-400 hover:text-purple-300 transition-colors"
                                    onclick="togglePassword('password', 'toggleIcon')">
                                <i class="fas fa-eye text-lg" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="animate-fade-in-up" style="animation-delay: 0.45s;">
                        <label for="password_confirmation" class="label-text text-xs uppercase tracking-wider mb-2 block">
                            <i class="fas fa-lock mr-2 text-purple-400"></i>Konfirmasi Password
                        </label>
                        <input id="password_confirmation" 
                               name="password_confirmation" 
                               type="password" 
                               autocomplete="new-password" 
                               required 
                               class="input-field w-full px-4 py-3 rounded-xl text-white"
                               placeholder="••••••••">
                    </div>

                    <!-- Terms -->
                    <div class="flex items-center animate-fade-in-up" style="animation-delay: 0.5s;">
                        <input type="checkbox" required class="w-4 h-4 rounded accent-purple-500 bg-purple-400/20 border-purple-400/50">
                        <label class="ml-2 text-sm text-purple-300">
                            Saya setuju dengan <a href="#" class="text-pink-400 hover:text-pink-300">syarat dan ketentuan</a>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-premium w-full py-3 px-4 rounded-xl text-white font-semibold uppercase tracking-wider text-sm animate-fade-in-up" style="animation-delay: 0.55s;">
                        <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                    </button>

                    <!-- Login Link -->
                    <div class="text-center animate-fade-in-up" style="animation-delay: 0.6s;">
                        <p class="text-purple-300 text-sm">
                            Sudah punya akun? 
                            <a href="{{ route('login') }}" class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-pink-400 font-semibold hover:opacity-80 transition-opacity">
                                Masuk di sini
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ============ GALAXY BACKGROUND STARS ============
        function createStars() {
            const container = document.getElementById('starsContainer');
            const starCount = Math.max(50, Math.floor(window.innerWidth / 15));
            
            for (let i = 0; i < starCount; i++) {
                const star = document.createElement('div');
                const x = Math.random() * 100;
                const y = Math.random() * 100;
                const size = Math.random() * 3 + 0.5;
                const duration = Math.random() * 3 + 2;
                const delay = Math.random() * 2;
                
                star.className = 'absolute twinkle-star float-star';
                star.style.cssText = `
                    left: ${x}%;
                    top: ${y}%;
                    width: ${size}px;
                    height: ${size}px;
                    background: #ffffff;
                    border-radius: 50%;
                    box-shadow: 0 0 ${size * 3}px rgba(139, 92, 246, 0.8);
                    animation-duration: ${duration}s;
                    animation-delay: ${delay}s;
                `;
                
                container.appendChild(star);
            }
        }

        // ============ INTERACTIVE PARTICLES ON CLICK ============
        function createParticles(x, y) {
            const container = document.getElementById('particleContainer');
            const particleCount = 12;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                const angle = (360 / particleCount) * i;
                const distance = 60;
                const vx = Math.cos((angle * Math.PI) / 180) * distance;
                const vy = Math.sin((angle * Math.PI) / 180) * distance;
                
                particle.className = 'absolute rounded-full pointer-events-none';
                particle.style.cssText = `
                    left: ${x}px;
                    top: ${y}px;
                    width: 8px;
                    height: 8px;
                    background: radial-gradient(circle, #ec4899, #8b5cf6);
                    box-shadow: 0 0 20px rgba(139, 92, 246, 0.8);
                    --x: ${vx}px;
                    --y: ${vy}px;
                    animation: particle-burst 1s ease-out forwards;
                `;
                
                container.appendChild(particle);
                setTimeout(() => particle.remove(), 1000);
            }
        }

        // ============ CHARACTER EYE TRACKING ============
        function initCharacterInteraction() {
            const leftEye = document.getElementById('leftEye');
            const rightEye = document.getElementById('rightEye');
            const eyesContainer = document.getElementById('eyes');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const characterSvg = document.querySelector('.character-svg');
            
            let isPrivacyMode = false;
            
            // Eye tracking on mouse move
            document.addEventListener('mousemove', (e) => {
                if (isPrivacyMode) return;
                
                const characterRect = eyesContainer.getBoundingClientRect();
                const characterCenterX = characterRect.left + characterRect.width / 2;
                const characterCenterY = characterRect.top + characterRect.height / 2;
                
                const angle = Math.atan2(e.clientY - characterCenterY, e.clientX - characterCenterX);
                const distance = 2.5;
                
                const leftPupilX = 48 + Math.cos(angle) * distance;
                const leftPupilY = 35 + Math.sin(angle) * distance;
                const rightPupilX = 72 + Math.cos(angle) * distance;
                const rightPupilY = 35 + Math.sin(angle) * distance;
                
                leftEye.setAttribute('cx', leftPupilX);
                leftEye.setAttribute('cy', leftPupilY);
                rightEye.setAttribute('cx', rightPupilX);
                rightEye.setAttribute('cy', rightPupilY);
            });
            
            // Focus on email = character looks attentive
            emailInput.addEventListener('focus', () => {
                isPrivacyMode = false;
                characterSvg.style.filter = 'drop-shadow(0 10px 30px rgba(139, 92, 246, 0.5))';
            });
            
            emailInput.addEventListener('blur', () => {
                characterSvg.style.filter = 'drop-shadow(0 10px 30px rgba(139, 92, 246, 0.3))';
            });
            
            // Focus on password = character enters privacy mode
            passwordInput.addEventListener('focus', () => {
                isPrivacyMode = true;
                eyesContainer.style.animation = 'turn-away 0.6s ease-in-out forwards';
                characterSvg.style.filter = 'drop-shadow(0 10px 30px rgba(139, 92, 246, 0.2))';
                characterSvg.style.opacity = '0.7';
            });
            
            passwordInput.addEventListener('blur', () => {
                isPrivacyMode = false;
                eyesContainer.style.animation = 'none';
                eyesContainer.style.transform = 'rotateY(0deg)';
                characterSvg.style.filter = 'drop-shadow(0 10px 30px rgba(139, 92, 246, 0.3))';
                characterSvg.style.opacity = '1';
            });
        }

        // ============ CLICK TO SPAWN PARTICLES ============
        document.getElementById('galaxyBg').addEventListener('click', (e) => {
            createParticles(e.clientX, e.clientY);
        });

        // ============ PASSWORD TOGGLE ============
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // ============ INITIALIZE ============
        document.addEventListener('DOMContentLoaded', () => {
            createStars();
            initCharacterInteraction();
        });

        // ============ RESPONSIVE STARS ON RESIZE ============
        window.addEventListener('resize', () => {
            const container = document.getElementById('starsContainer');
            container.innerHTML = '';
            createStars();
        });
    </script>
</body>
</html>