<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPMB Bakti Nusantara 666') }} - Login & Register</title>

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
            width: 100%;
            height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        body {
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 50%, #3b7bc3 100%);
            background-attachment: fixed;
        }

        /* ============= MAIN CONTAINER ============= */
        .auth-container-wrapper {
            width: 100%;
            height: 100vh;
            display: flex;
            position: relative;
            overflow: hidden;
        }

        .auth-container {
            width: 100%;
            height: 100%;
            display: flex;
            transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
        }

        .auth-container.show-register {
            transform: translateX(-100%);
        }

        /* Enhanced slide animations for panels */
        .auth-panel {
            transform: translateX(0);
            transition: all 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .auth-container.show-register .auth-panel:first-child {
            transform: translateX(-20px);
            opacity: 0.8;
        }

        .auth-container:not(.show-register) .auth-panel:last-child {
            transform: translateX(20px);
            opacity: 0.8;
        }

        /* ============= FORM PANEL ============= */
        .auth-panel {
            width: 100%;
            height: 100%;
            min-width: 100%;
            display: flex;
            position: relative;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
        }

        .auth-panel-content {
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            position: relative;
            z-index: 2;
        }

        .auth-panel-content.form-section {
            flex: 1;
            background: rgba(255, 255, 255, 0.98);
        }

        .auth-panel-content.info-section {
            flex: 1;
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 50%, #3b7bc3 100%);
            color: white;
            justify-content: space-between;
            padding: 3rem 2rem;
            transform: translateX(0);
            transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        /* Info section slide animations */
        .auth-container.show-register .auth-panel:first-child .info-section {
            transform: translateX(-30px);
            opacity: 0.7;
        }

        .auth-container:not(.show-register) .auth-panel:last-child .info-section {
            transform: translateX(30px);
            opacity: 0.7;
        }

        .form-wrapper {
            width: 100%;
            max-width: 420px;
            display: flex;
            flex-direction: column;
            transform: translateX(0);
            opacity: 1;
            transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        /* Form wrapper slide animations */
        .auth-container.sliding .form-wrapper {
            transform: translateX(0);
            opacity: 0.9;
        }

        .auth-container.show-register .auth-panel:first-child .form-wrapper {
            transform: translateX(-15px);
            opacity: 0.8;
        }

        .auth-container:not(.show-register) .auth-panel:last-child .form-wrapper {
            transform: translateX(15px);
            opacity: 0.8;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h1 {
            font-size: 2rem;
            font-weight: 800;
            color: #0a1a2f;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .form-header p {
            font-size: 0.95rem;
            color: #6b7280;
            font-weight: 400;
        }

        /* ============= FORM STYLING ============= */
        .form {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 1.3rem;
        }

        .form-group label {
            color: #374151;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group label i {
            color: #1e5a96;
            width: 16px;
            text-align: center;
        }

        .form-group input {
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            color: #111827;
            padding: 0.9rem 1.1rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 400;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #1e5a96;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(30, 90, 150, 0.1);
        }

        .form-group input::placeholder {
            color: #9ca3af;
        }

        .form-group.password-group {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 1.1rem;
            top: 2.5rem;
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            font-size: 1rem;
            padding: 0.5rem;
            transition: color 0.2s ease;
        }

        .toggle-password:hover {
            color: #1e5a96;
        }

        .form-group input.error {
            border-color: #ef4444;
            background: rgba(239, 68, 68, 0.05);
        }

        .error-text {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-weight: 500;
        }

        /* ============= FORM CONTROLS ============= */
        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.8rem;
            gap: 1rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #1e5a96;
            cursor: pointer;
            border-radius: 4px;
        }

        .checkbox-group label {
            cursor: pointer;
            margin: 0;
            text-transform: none;
            font-weight: 400;
            color: #4b5563;
        }

        .forgot-password {
            color: #1e5a96;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .forgot-password:hover {
            color: #0d47a1;
        }

        /* ============= BUTTONS ============= */
        .btn-submit {
            background: linear-gradient(135deg, #1e5a96 0%, #0d47a1 100%);
            color: white;
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: left 0.6s ease;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(30, 90, 150, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* ============= TOGGLE BUTTONS ============= */
        .toggle-btn-section {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }

        .btn-toggle {
            background: rgba(30, 90, 150, 0.1);
            color: #1e5a96;
            padding: 0.8rem 1.8rem;
            border: 2px solid #1e5a96;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-toggle:hover {
            background: #1e5a96;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 90, 150, 0.25);
        }

        .btn-toggle i {
            transition: transform 0.3s ease;
        }

        .btn-toggle:hover i {
            transform: translateX(3px);
        }

        /* Toggle button animation states */
        .btn-toggle.sliding {
            transform: scale(0.95);
            opacity: 0.8;
        }

        .btn-toggle {
            position: relative;
            overflow: hidden;
        }

        .btn-toggle::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: left 0.5s ease;
        }

        .btn-toggle:hover::before {
            left: 100%;
        }

        /* ============= INFO SECTION ============= */
        .info-header {
            text-align: center;
        }

        .info-header h2 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .info-header p {
            font-size: 1rem;
            opacity: 0.9;
            line-height: 1.6;
            letter-spacing: 0.2px;
        }

        .info-footer {
            text-align: center;
        }

        .info-footer .btn-toggle {
            background: rgba(255, 255, 255, 0.15);
            border-color: white;
            color: white;
            backdrop-filter: blur(10px);
        }

        .info-footer .btn-toggle:hover {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .toggle-btn-section.info-buttons {
            margin-top: 0;
            display: flex;
            gap: 1rem;
        }

        /* ============= RESPONSIVE ============= */
        @media (max-width: 1024px) {
            .auth-panel-content.info-section {
                display: none;
            }

            .auth-panel-content.form-section {
                flex: none;
            }

            .form-wrapper {
                max-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .auth-panel-content {
                padding: 2rem 1.5rem;
            }

            .form-header h1 {
                font-size: 1.6rem;
            }

            .form-header p {
                font-size: 0.9rem;
            }

            .form-wrapper {
                max-width: 100%;
            }

            .form-group input {
                padding: 0.85rem 1rem;
                font-size: 0.9rem;
            }

            .form-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.8rem;
                margin-bottom: 1.5rem;
            }

            .toggle-btn-section {
                flex-direction: column;
                gap: 0.8rem;
                margin-top: 1.5rem;
            }

            .btn-toggle {
                width: 100%;
                justify-content: center;
                padding: 0.9rem 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .auth-container-wrapper {
                height: auto;
                min-height: 100vh;
            }

            .auth-panel-content {
                padding: 1.5rem 1rem;
            }

            .form-header h1 {
                font-size: 1.4rem;
            }

            .form-group {
                margin-bottom: 1rem;
            }

            .form-group input {
                padding: 0.8rem 0.9rem;
                font-size: 0.9rem;
            }

            .btn-submit {
                padding: 0.9rem 1.2rem;
                font-size: 0.9rem;
            }

            .btn-toggle {
                font-size: 0.8rem;
                padding: 0.75rem 1.2rem;
            }

            .toggle-password {
                right: 1rem;
                top: 2.4rem;
            }
        }

        /* ============= ANIMATIONS ============= */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOutLeft {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0.7;
                transform: translateX(-20px);
            }
        }

        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0.7;
                transform: translateX(20px);
            }
        }

        .form-wrapper {
            animation: slideInLeft 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .auth-container.show-register .auth-panel:last-child .form-wrapper {
            animation: slideInRight 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .auth-container.sliding .auth-panel:first-child .form-wrapper {
            animation: slideOutLeft 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .auth-container.sliding .auth-panel:last-child .form-wrapper {
            animation: slideOutRight 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        /* Info section animations */
        .info-section {
            animation: slideInRight 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.1s both;
        }

        .auth-container.show-register .auth-panel:last-child .info-section {
            animation: slideInLeft 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.1s both;
        }
    </style>
</head>

<body>
    <div class="auth-container-wrapper">
        <div class="auth-container" id="authContainer">
            <!-- LOGIN PANEL -->
            <div class="auth-panel">
                <div class="auth-panel-content form-section">
                    <div class="form-wrapper">
                        <div class="form-header">
                            <h1>👋 Selamat Datang</h1>
                            <p>Masuk ke akun Anda untuk melanjutkan</p>
                        </div>

                        <form method="POST" action="{{ route('login.store') }}" class="form" id="loginForm">
                            @csrf
                            
                            <!-- Email -->
                            <div class="form-group">
                                <label for="login-email">
                                    <i class="fas fa-envelope"></i> Email
                                </label>
                                <input 
                                    id="login-email" 
                                    type="email"
                                    name="email" 
                                    placeholder="nama@sekolah.com"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                    class="@error('email') error @enderror">
                                @error('email')
                                    <div class="error-text">
                                        <i class="fas fa-circle-exclamation"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="form-group password-group">
                                <label for="login-password">
                                    <i class="fas fa-lock"></i> Password
                                </label>
                                <input 
                                    id="login-password" 
                                    type="password"
                                    name="password" 
                                    placeholder="••••••••"
                                    autocomplete="current-password"
                                    required
                                    class="@error('password') error @enderror">
                                <button type="button" class="toggle-password" onclick="togglePassword('login-password', this)" tabindex="-1">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @error('password')
                                    <div class="error-text">
                                        <i class="fas fa-circle-exclamation"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="form-row">
                                <label class="checkbox-group">
                                    <input type="checkbox" name="remember">
                                    <span>Ingat saya</span>
                                </label>
                                <a href="#" class="forgot-password">Lupa password?</a>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-sign-in-alt" style="margin-right: 0.5rem;"></i>Masuk
                            </button>
                        </form>

                        <!-- Toggle to Register -->
                        <div class="toggle-btn-section">
                            <button type="button" class="btn-toggle" onclick="toggleAuthPanel()">
                                <i class="fas fa-arrow-right"></i> Belum punya akun? Daftar sekarang
                            </button>
                        </div>
                    </div>
                </div>

                <div class="auth-panel-content info-section">
                    <div class="info-header">
                        <h2>💪🏻 Bergabunglah dengan Kami</h2>
                        <p>Mulai perjalanan pendidikan Anda bersama SPMB Bakti Nusantara</p>
                    </div>
                    <div class="info-footer">
                        <button type="button" class="btn-toggle" onclick="toggleAuthPanel()">
                            <i class="fas fa-arrow-right"></i> Buat Akun Baru
                        </button>
                    </div>
                </div>
            </div>

            <!-- REGISTER PANEL -->
            <div class="auth-panel">
                <div class="auth-panel-content form-section">
                    <div class="form-wrapper">
                        <div class="form-header">
                            <h1>✨ Daftar Sekarang</h1>
                            <p>Buat akun baru untuk melanjutkan</p>
                        </div>

                        <form method="POST" action="{{ route('register.store') }}" class="form" id="registerForm">
                            @csrf
                            
                            <!-- Full Name -->
                            <div class="form-group">
                                <label for="register-name">
                                    <i class="fas fa-user"></i> Nama Lengkap
                                </label>
                                <input 
                                    id="register-name" 
                                    type="text"
                                    name="name" 
                                    placeholder="Nama lengkap Anda"
                                    value="{{ old('name') }}"
                                    required
                                    class="@error('name') error @enderror">
                                @error('name')
                                    <div class="error-text">
                                        <i class="fas fa-circle-exclamation"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label for="register-email">
                                    <i class="fas fa-envelope"></i> Email
                                </label>
                                <input 
                                    id="register-email" 
                                    type="email"
                                    name="email" 
                                    placeholder="nama@sekolah.com"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                    class="@error('email') error @enderror">
                                @error('email')
                                    <div class="error-text">
                                        <i class="fas fa-circle-exclamation"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="form-group password-group">
                                <label for="register-password">
                                    <i class="fas fa-lock"></i> Password
                                </label>
                                <input 
                                    id="register-password" 
                                    type="password"
                                    name="password" 
                                    placeholder="••••••••"
                                    autocomplete="new-password"
                                    required
                                    class="@error('password') error @enderror">
                                <button type="button" class="toggle-password" onclick="togglePassword('register-password', this)" tabindex="-1">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @error('password')
                                    <div class="error-text">
                                        <i class="fas fa-circle-exclamation"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-group password-group">
                                <label for="register-password-confirm">
                                    <i class="fas fa-lock"></i> Konfirmasi Password
                                </label>
                                <input 
                                    id="register-password-confirm" 
                                    type="password"
                                    name="password_confirmation" 
                                    placeholder="••••••••"
                                    required>
                                <button type="button" class="toggle-password" onclick="togglePassword('register-password-confirm', this)" tabindex="-1">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>

                            <!-- Terms -->
                            <label class="checkbox-group" style="margin-bottom: 1.5rem; gap: 0.6rem;">
                                <input type="checkbox" name="terms" required>
                                <span>Saya setuju dengan <a href="#" style="color: #1e5a96; text-decoration: underline; font-weight: 600;">Syarat & Ketentuan</a></span>
                            </label>

                            <!-- Submit Button -->
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-user-plus" style="margin-right: 0.5rem;"></i>Daftar Sekarang
                            </button>
                        </form>

                        <!-- Toggle to Login -->
                        <div class="toggle-btn-section">
                            <button type="button" class="btn-toggle" onclick="toggleAuthPanel()">
                                <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Kembali ke Login
                            </button>
                        </div>
                    </div>
                </div>

                <div class="auth-panel-content info-section">
                    <div class="info-header">
                        <h2>👨‍🎓 Raih Kesuksesan</h2>
                        <p>Daftar sekarang dan mulai perjalanan pendidikan yang luar biasa</p>
                    </div>
                    <div class="info-footer">
                        <button type="button" class="btn-toggle" onclick="toggleAuthPanel()">
                            <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Sudah punya akun?
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const authContainer = document.getElementById('authContainer');
        let isAnimating = false;

        function toggleAuthPanel() {
            if (isAnimating) return;
            
            isAnimating = true;
            
            // Add sliding class for smooth transition
            authContainer.classList.add('sliding');
            
            // Add button animation
            const toggleButtons = document.querySelectorAll('.btn-toggle');
            toggleButtons.forEach(btn => btn.classList.add('sliding'));
            
            // Perform the main toggle after a brief delay
            setTimeout(() => {
                authContainer.classList.toggle('show-register');
            }, 50);
            
            // Remove sliding classes after animation completes
            setTimeout(() => {
                authContainer.classList.remove('sliding');
                toggleButtons.forEach(btn => btn.classList.remove('sliding'));
                isAnimating = false;
            }, 750);
        }

        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Check URL parameter to show register on load
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('tab') === 'register') {
                authContainer.classList.add('show-register');
            }
        });
    </script>
</body>
</html>
