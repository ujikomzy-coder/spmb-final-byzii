<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPMB Bakti Nusantara 666') }} - Verifikasi OTP</title>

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
        }

        body {
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 50%, #3b7bc3 100%);
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ============= MAIN CONTAINER ============= */
        .otp-container {
            width: 100%;
            max-width: 480px;
            margin: 2rem;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============= HEADER ============= */
        .otp-header {
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 100%);
            color: white;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            position: relative;
        }

        .otp-header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-top: 20px solid #1e5a96;
        }

        .otp-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .otp-icon i {
            font-size: 2rem;
            color: white;
        }

        .otp-header h1 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .otp-header p {
            font-size: 0.95rem;
            opacity: 0.9;
            line-height: 1.5;
        }

        /* ============= CONTENT ============= */
        .otp-content {
            padding: 2.5rem 2rem 2rem;
        }

        /* ============= ALERTS ============= */
        .alert {
            padding: 1rem 1.2rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.9rem;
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

        .alert i {
            font-size: 1.1rem;
        }

        /* ============= FORM ============= */
        .otp-form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            color: #374151;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group label i {
            color: #1e5a96;
            width: 16px;
            text-align: center;
        }

        .otp-input {
            width: 100%;
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            color: #111827;
            padding: 1.2rem 1.5rem;
            border-radius: 12px;
            font-size: 1.5rem;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            text-align: center;
            letter-spacing: 0.5rem;
            transition: all 0.3s ease;
        }

        .otp-input:focus {
            outline: none;
            border-color: #1e5a96;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(30, 90, 150, 0.1);
            transform: translateY(-2px);
        }

        .otp-input::placeholder {
            color: #9ca3af;
            letter-spacing: 0.3rem;
        }

        .otp-input.error {
            border-color: #ef4444;
            background: rgba(239, 68, 68, 0.05);
        }

        .error-text {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.6rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-weight: 500;
        }

        /* ============= BUTTON ============= */
        .btn-submit {
            background: linear-gradient(135deg, #1e5a96 0%, #0d47a1 100%);
            color: white;
            padding: 1.1rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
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

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-submit.loading {
            pointer-events: none;
        }

        /* ============= INFO SECTION ============= */
        .otp-info {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            color: #6b7280;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-item i {
            color: #1e5a96;
            width: 16px;
            text-align: center;
        }

        /* ============= BACK LINK ============= */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #1e5a96;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 1.5rem;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            color: #0d47a1;
            transform: translateX(-3px);
        }

        .back-link i {
            transition: transform 0.2s ease;
        }

        .back-link:hover i {
            transform: translateX(-2px);
        }

        /* ============= RESPONSIVE ============= */
        @media (max-width: 768px) {
            .otp-container {
                margin: 1rem;
                border-radius: 12px;
            }

            .otp-header {
                padding: 2rem 1.5rem 1.5rem;
            }

            .otp-header h1 {
                font-size: 1.5rem;
            }

            .otp-header p {
                font-size: 0.9rem;
            }

            .otp-content {
                padding: 2rem 1.5rem;
            }

            .otp-input {
                padding: 1rem 1.2rem;
                font-size: 1.3rem;
                letter-spacing: 0.4rem;
            }

            .btn-submit {
                padding: 1rem 1.2rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .otp-container {
                margin: 0.5rem;
            }

            .otp-header {
                padding: 1.5rem 1rem 1.2rem;
            }

            .otp-icon {
                width: 60px;
                height: 60px;
            }

            .otp-icon i {
                font-size: 1.5rem;
            }

            .otp-header h1 {
                font-size: 1.3rem;
            }

            .otp-content {
                padding: 1.5rem 1rem;
            }

            .otp-input {
                padding: 0.9rem 1rem;
                font-size: 1.2rem;
                letter-spacing: 0.3rem;
            }
        }
    </style>
</head>

<body>
    <div class="otp-container">
        <!-- Header -->
        <div class="otp-header">
            <div class="otp-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1>🔐 Verifikasi OTP</h1>
            <p>Masukkan kode OTP 6 digit yang telah dikirim ke email Anda</p>
        </div>

        <!-- Content -->
        <div class="otp-content">
            <!-- Alerts -->
            @if(session('success'))
                <div class="alert success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- OTP Form -->
            <form method="POST" action="{{ route('auth.otp.verify.store') }}" id="otpForm" class="otp-form">
                @csrf
                <div class="form-group">
                    <label for="otp_code">
                        <i class="fas fa-key"></i> Kode OTP
                    </label>
                    <input type="text" 
                           name="otp_code" 
                           id="otp_code" 
                           maxlength="6" 
                           inputmode="numeric"
                           class="otp-input @error('otp_code') error @enderror" 
                           placeholder="000000"
                           autocomplete="one-time-code"
                           required>
                    @error('otp_code')
                        <div class="error-text">
                            <i class="fas fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-check"></i>
                    <span>Verifikasi OTP</span>
                </button>
            </form>

            <!-- Info Section -->
            <div class="otp-info">
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span>Kode berlaku selama 10 menit</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span>Periksa folder spam jika tidak ditemukan</span>
                </div>
            </div>

            <!-- Back Link -->
            <a href="{{ route('login') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Login</span>
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const otpInput = document.getElementById('otp_code');
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('otpForm');
            let isSubmitting = false;
            
            // Function to update CSRF token from meta tag
            function updateCsrfToken() {
                const metaToken = document.querySelector('meta[name="csrf-token"]');
                const tokenInput = form.querySelector('input[name="_token"]');
                if (metaToken && tokenInput) {
                    tokenInput.value = metaToken.content;
                }
            }
            
            // OTP Input Formatting
            otpInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/[^0-9]/g, '');
                if (value.length > 6) {
                    value = value.slice(0, 6);
                }
                e.target.value = value;
                
                // Auto submit when 6 digits entered
                if (value.length === 6 && !isSubmitting) {
                    setTimeout(() => {
                        updateCsrfToken();
                        form.submit();
                    }, 500);
                }
            });
            
            // Prevent non-numeric input
            otpInput.addEventListener('keypress', function(e) {
                if (!/[0-9]/.test(e.key) && !['Backspace', 'Delete', 'Tab', 'Enter'].includes(e.key)) {
                    e.preventDefault();
                }
            });
            
            // Form submission with loading state
            form.addEventListener('submit', function(e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return;
                }
                
                isSubmitting = true;
                updateCsrfToken();
                
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Memverifikasi...</span>';
            });
            
            // Auto focus on load
            setTimeout(() => {
                otpInput.focus();
            }, 500);
            
            // Paste handling
            otpInput.addEventListener('paste', function(e) {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text');
                const numbers = paste.replace(/[^0-9]/g, '').slice(0, 6);
                this.value = numbers;
                
                if (numbers.length === 6 && !isSubmitting) {
                    setTimeout(() => {
                        updateCsrfToken();
                        form.submit();
                    }, 500);
                }
            });
        });
    </script>
</body>
</html>