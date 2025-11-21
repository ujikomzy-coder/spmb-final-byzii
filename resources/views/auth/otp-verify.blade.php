@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/otp-galaxy.css') }}">
@endpush

@section('content')
<div class="otp-page">
<div class="galaxy-container">
    <!-- Galaxy Background -->
    <div class="galaxy-bg">
        <div class="stars"></div>
        <div class="stars2"></div>
        <div class="stars3"></div>
        <div class="nebula"></div>
    </div>

    <!-- Main Content -->
    <div class="otp-wrapper">
        <div class="otp-container">
            <!-- Header -->
            <div class="otp-header">
                <div class="icon-container">
                    <div class="icon-glow"></div>
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1 class="otp-title">Verifikasi OTP</h1>
                <p class="otp-subtitle">Masukkan kode OTP 6 digit yang telah dikirim ke email Anda</p>
            </div>

            <!-- Glass Card -->
            <div class="glass-card">
                <!-- Alerts -->
                @if(session('success'))
                    <div class="otp-alert success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="otp-alert error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="otp-alert error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- OTP Form -->
                <form method="POST" action="{{ route('auth.otp.verify.store') }}" id="otpForm" class="otp-form">
                    @csrf
                    <div class="otp-input-group">
                        <label for="otp_code" class="otp-input-label">Kode OTP</label>
                        <div class="otp-input-container">
                            <input type="text" 
                                   name="otp_code" 
                                   id="otp_code" 
                                   maxlength="6" 
                                   inputmode="numeric"
                                   class="otp-input @error('otp_code') error @enderror" 
                                   placeholder="000000"
                                   autocomplete="one-time-code"
                                   required>
                            <div class="input-glow"></div>
                        </div>
                        @error('otp_code')
                            <p class="otp-error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="otp-submit-btn">
                        <span class="btn-bg"></span>
                        <span class="btn-content">
                            <i class="fas fa-check"></i>
                            Verifikasi OTP
                        </span>
                    </button>
                </form>

                <!-- Footer Info -->
                <div class="otp-footer-info">
                    <div class="otp-info-item">
                        <i class="fas fa-clock"></i>
                        <span>Kode berlaku selama 10 menit</span>
                    </div>
                    <div class="otp-info-item">
                        <i class="fas fa-envelope"></i>
                        <span>Periksa folder spam jika tidak ditemukan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp_code');
    const submitBtn = document.querySelector('.otp-submit-btn');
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
        
        const btnContent = submitBtn.querySelector('.btn-content');
        btnContent.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...';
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
@endsection