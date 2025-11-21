@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-100 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-4 shadow-2xl">
                <i class="fas fa-credit-card text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Payment Gateway</h1>
            <p class="text-gray-600">Simulasi Gateway Pembayaran - SMK Bakti Nusantara 666</p>
        </div>

        <!-- Payment Form -->
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-blue-600 p-6 text-white">
                <h2 class="text-2xl font-bold mb-2">Pembayaran Pendaftaran</h2>
                <p class="text-green-100">Invoice: {{ $invoice }}</p>
            </div>
            
            <div class="p-8">
                <!-- Payment Details -->
                <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Detail Pembayaran</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Pendaftaran</span>
                            <span class="font-semibold">Rp 150.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Administrasi</span>
                            <span class="font-semibold">Rp 50.000</span>
                        </div>
                        <div class="border-t pt-3">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total Pembayaran</span>
                                <span class="text-green-600">Rp 200.000</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="payment-method border-2 border-gray-200 rounded-2xl p-6 cursor-pointer hover:border-blue-500 transition-colors" data-method="bank">
                        <div class="text-center">
                            <i class="fas fa-university text-3xl text-blue-600 mb-3"></i>
                            <h4 class="font-bold text-gray-900">Bank Transfer</h4>
                            <p class="text-sm text-gray-600 mt-2">Transfer ke rekening bank</p>
                        </div>
                    </div>
                    
                    <div class="payment-method border-2 border-gray-200 rounded-2xl p-6 cursor-pointer hover:border-green-500 transition-colors" data-method="ewallet">
                        <div class="text-center">
                            <i class="fas fa-mobile-alt text-3xl text-green-600 mb-3"></i>
                            <h4 class="font-bold text-gray-900">E-Wallet</h4>
                            <p class="text-sm text-gray-600 mt-2">OVO, GoPay, DANA</p>
                        </div>
                    </div>
                    
                    <div class="payment-method border-2 border-gray-200 rounded-2xl p-6 cursor-pointer hover:border-purple-500 transition-colors" data-method="qris">
                        <div class="text-center">
                            <i class="fas fa-qrcode text-3xl text-purple-600 mb-3"></i>
                            <h4 class="font-bold text-gray-900">QRIS</h4>
                            <p class="text-sm text-gray-600 mt-2">Scan QR untuk bayar</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Form -->
                <div id="payment-form" class="hidden">
                    <div class="bg-blue-50 rounded-2xl p-6 mb-6">
                        <h4 class="font-bold text-blue-900 mb-3">Informasi Pembayaran</h4>
                        <div id="payment-info">
                            <!-- Payment info will be loaded here -->
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <button id="process-payment" class="bg-gradient-to-r from-green-500 to-blue-600 text-white px-12 py-4 rounded-2xl font-bold text-xl hover:shadow-2xl transition-all transform hover:scale-105">
                            <i class="fas fa-lock mr-3"></i>
                            Bayar Sekarang
                        </button>
                        
                        <p class="text-sm text-gray-600 mt-4">
                            <i class="fas fa-shield-alt text-green-500 mr-1"></i>
                            Pembayaran aman dan terenkripsi
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="text-center mt-8">
            <a href="{{ route('pendaftar.dashboard') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="success-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full transform transition-all">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 text-white rounded-t-3xl text-center">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold">Pembayaran Berhasil!</h3>
        </div>
        <div class="p-6 text-center">
            <p class="text-gray-600 mb-6">Pembayaran Anda telah berhasil diproses. Status pendaftaran akan diperbarui dalam beberapa menit.</p>
            <button onclick="redirectToDashboard()" class="bg-green-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-700 transition-colors">
                Kembali ke Dashboard
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    const paymentForm = document.getElementById('payment-form');
    const paymentInfo = document.getElementById('payment-info');
    const processButton = document.getElementById('process-payment');
    
    let selectedMethod = null;
    
    // Payment method selection
    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            // Remove active class from all methods
            paymentMethods.forEach(m => {
                m.classList.remove('border-blue-500', 'bg-blue-50');
                m.classList.add('border-gray-200');
            });
            
            // Add active class to selected method
            this.classList.remove('border-gray-200');
            this.classList.add('border-blue-500', 'bg-blue-50');
            
            selectedMethod = this.dataset.method;
            showPaymentForm(selectedMethod);
        });
    });
    
    // Show payment form based on method
    function showPaymentForm(method) {
        const paymentInfos = {
            bank: `
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Bank</span>
                        <span class="font-semibold">BCA</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">No. Rekening</span>
                        <span class="font-semibold font-mono">1234567890</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Atas Nama</span>
                        <span class="font-semibold">SMK Bakti Nusantara 666</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kode Unik</span>
                        <span class="font-semibold font-mono">{{ $invoice }}</span>
                    </div>
                </div>
            `,
            ewallet: `
                <div class="text-center">
                    <p class="text-gray-600 mb-4">Pilih e-wallet yang ingin digunakan:</p>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3 border rounded-xl cursor-pointer hover:bg-gray-50">
                            <div class="w-8 h-8 bg-purple-500 rounded mx-auto mb-2"></div>
                            <p class="text-sm font-medium">OVO</p>
                        </div>
                        <div class="p-3 border rounded-xl cursor-pointer hover:bg-gray-50">
                            <div class="w-8 h-8 bg-green-500 rounded mx-auto mb-2"></div>
                            <p class="text-sm font-medium">GoPay</p>
                        </div>
                        <div class="p-3 border rounded-xl cursor-pointer hover:bg-gray-50">
                            <div class="w-8 h-8 bg-blue-500 rounded mx-auto mb-2"></div>
                            <p class="text-sm font-medium">DANA</p>
                        </div>
                    </div>
                </div>
            `,
            qris: `
                <div class="text-center">
                    <p class="text-gray-600 mb-4">Scan QR Code di bawah ini:</p>
                    <div class="w-48 h-48 bg-gray-200 rounded-2xl mx-auto flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-qrcode text-6xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-500">QR Code</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-4">Gunakan aplikasi pembayaran favorit Anda</p>
                </div>
            `
        };
        
        paymentInfo.innerHTML = paymentInfos[method];
        paymentForm.classList.remove('hidden');
        paymentForm.scrollIntoView({ behavior: 'smooth' });
    }
    
    // Process payment
    processButton.addEventListener('click', function() {
        if (!selectedMethod) {
            alert('Silakan pilih metode pembayaran terlebih dahulu');
            return;
        }
        
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="fas fa-spinner animate-spin mr-3"></i>Memproses Pembayaran...';
        this.disabled = true;
        
        // Simulate payment processing
        setTimeout(() => {
            this.innerHTML = originalText;
            this.disabled = false;
            
            // Show success modal
            document.getElementById('success-modal').classList.remove('hidden');
        }, 3000);
    });
});

function redirectToDashboard() {
    window.location.href = '{{ route("pendaftar.dashboard") }}';
}

// Close modal when clicking outside
document.getElementById('success-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        redirectToDashboard();
    }
});
</script>

<style>
.payment-method {
    transition: all 0.3s ease;
}

.payment-method:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.payment-method.active {
    border-color: #3B82F6 !important;
    background-color: #EFF6FF !important;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

#payment-form {
    animation: fadeInUp 0.5s ease-out;
}
</style>
@endsection