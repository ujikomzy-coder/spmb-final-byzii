@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pendaftar-galaxy.css') }}">
@endpush

@push('scripts')
    <script defer src="{{ asset('js/pendaftar-galaxy.js') }}"></script>
@endpush

@section('content')
<div class="pendaftar-galaxy-scope">
    <canvas id="galaxy-canvas" aria-hidden="true"></canvas>
    <div class="aurora-layer aurora-1" aria-hidden="true"></div>
    <div class="aurora-layer aurora-2" aria-hidden="true"></div>
    <div class="aurora-layer aurora-3" aria-hidden="true"></div>

<div class="min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Pembayaran</h1>
                    <p class="text-gray-600 mt-1">Nomor Pendaftaran: {{ $pendaftar->nomor_pendaftaran }}</p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">Status Pembayaran</div>
                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium
                        @if($pembayaran->status_pembayaran === 'PENDING') bg-yellow-100 text-yellow-800
                        @elseif($pembayaran->status_pembayaran === 'MENUNGGU_VERIFIKASI') bg-blue-100 text-blue-800
                        @elseif($pembayaran->status_pembayaran === 'VERIFIED') bg-green-100 text-green-800
                        @elseif($pembayaran->status_pembayaran === 'REJECTED') bg-red-100 text-red-800
                        @endif">
                        @if($pembayaran->status_pembayaran === 'PENDING') Belum Bayar
                        @elseif($pembayaran->status_pembayaran === 'MENUNGGU_VERIFIKASI') Menunggu Verifikasi
                        @elseif($pembayaran->status_pembayaran === 'VERIFIED') Terverifikasi
                        @elseif($pembayaran->status_pembayaran === 'REJECTED') Ditolak
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Rincian Biaya -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Rincian Biaya</h2>
                
                <div class="space-y-4">
                    <div class="flex justify-between py-2 border-b border-gray-200">
                        <span class="text-gray-600">Biaya Pendaftaran</span>
                        <span class="font-medium">Rp 150.000</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-200">
                        <span class="text-gray-600">SPP Pertama</span>
                        <span class="font-medium">Rp 350.000</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-200">
                        <span class="text-gray-600">Seragam & Buku</span>
                        <span class="font-medium">Rp 500.000</span>
                    </div>
                    <div class="flex justify-between py-3 border-t-2 border-gray-300 font-bold text-lg">
                        <span class="text-gray-900">Total</span>
                        <span class="text-blue-600">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Informasi Rekening -->
                <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                    <h3 class="font-semibold text-blue-900 mb-3"><i class="fas fa-university mr-2"></i>Transfer Bank</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-blue-700">Bank BCA</span>
                            <span class="font-mono font-medium">1234567890</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-blue-700">Bank Mandiri</span>
                            <span class="font-mono font-medium">0987654321</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-blue-700">Atas Nama</span>
                            <span class="font-medium">SMK Bakti Nusantara 666</span>
                        </div>
                    </div>
                </div>

                <!-- Informasi E-Wallet -->
                <div class="mt-6 p-4 bg-cyan-50 rounded-lg">
                    <h3 class="font-semibold text-cyan-900 mb-3"><i class="fas fa-wallet mr-2"></i>E-Wallet</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-cyan-700 flex items-center">
                                <i class="fab fa-cc-visa text-blue-600 mr-2"></i>OVO
                            </span>
                            <span class="font-mono font-medium">0812-3456-7890</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-cyan-700 flex items-center">
                                <i class="fas fa-motorcycle text-green-600 mr-2"></i>GoPay
                            </span>
                            <span class="font-mono font-medium">0812-3456-7890</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-cyan-700 flex items-center">
                                <i class="fas fa-mobile-alt text-blue-500 mr-2"></i>DANA
                            </span>
                            <span class="font-mono font-medium">0812-3456-7890</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-cyan-700 flex items-center">
                                <i class="fas fa-shopping-bag text-orange-600 mr-2"></i>ShopeePay
                            </span>
                            <span class="font-mono font-medium">0812-3456-7890</span>
                        </div>
                        <div class="flex justify-between mt-3 pt-2 border-t border-cyan-200">
                            <span class="text-cyan-700">Atas Nama</span>
                            <span class="font-medium">SMK Bakti Nusantara 666</span>
                        </div>
                    </div>
                </div>

                <!-- Informasi Pembayaran Tunai -->
                <div class="mt-6 p-4 bg-green-50 rounded-lg">
                    <h3 class="font-semibold text-green-900 mb-3"><i class="fas fa-money-bill-wave mr-2"></i>Pembayaran Tunai</h3>
                    <div class="space-y-2 text-sm text-green-700">
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Datang langsung ke sekolah</p>
                        <p><i class="fas fa-clock mr-2"></i>Senin - Jumat: 08:00 - 15:00 WIB</p>
                        <p><i class="fas fa-calendar-alt mr-2"></i>Sabtu: 08:00 - 12:00 WIB</p>
                        <p class="text-xs mt-2 text-green-600">* Bawa nomor pendaftaran Anda</p>
                    </div>
                </div>

                <!-- Invoice Info -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="text-sm text-gray-500">Kode Invoice</div>
                            <div class="font-mono font-medium">{{ $pembayaran->kode_invoice }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500">Batas Waktu</div>
                            <div class="font-medium text-red-600">{{ $pembayaran->tanggal_expired->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Bukti Pembayaran -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Upload Bukti Pembayaran</h2>

                @if($pembayaran->status_pembayaran === 'VERIFIED')
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-green-800 mb-2">Pembayaran Terverifikasi</h3>
                        <p class="text-green-600">Pembayaran Anda telah diverifikasi oleh admin.</p>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'REJECTED')
                    <div class="text-center py-8 mb-6">
                        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-times-circle text-red-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-red-800 mb-2">Pembayaran Ditolak</h3>
                        <p class="text-red-600 mb-4">{{ $pembayaran->keterangan ?? 'Silakan upload ulang bukti pembayaran yang valid.' }}</p>
                    </div>
                @endif

                @if(in_array($pembayaran->status_pembayaran, ['PENDING', 'REJECTED']))
                    <form action="{{ route('pendaftar.pembayaran.upload') }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="BANK_TRANSFER" {{ $pembayaran->metode_pembayaran === 'BANK_TRANSFER' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="E_WALLET" {{ $pembayaran->metode_pembayaran === 'E_WALLET' ? 'selected' : '' }}>E-Wallet (OVO, GoPay, DANA, ShopeePay)</option>
                                <option value="CASH" {{ $pembayaran->metode_pembayaran === 'CASH' ? 'selected' : '' }}>Tunai (Bayar di Sekolah)</option>
                            </select>
                        </div>

                        <!-- Upload Bukti (Hidden for CASH) -->
                        <div class="mb-6" id="uploadSection">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Pembayaran</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                                <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" class="hidden" id="bukti_pembayaran">
                                <label for="bukti_pembayaran" class="cursor-pointer">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <i class="fas fa-cloud-upload-alt text-blue-600 text-xl"></i>
                                    </div>
                                    <p class="text-gray-600 mb-1" id="uploadText">Klik untuk upload bukti pembayaran</p>
                                    <p class="text-sm text-gray-500">JPG, PNG, atau PDF (Max. 5MB)</p>
                                </label>
                            </div>
                        </div>

                        <!-- Cash Payment Info (Hidden by default) -->
                        <div class="mb-6 hidden" id="cashInfo">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <h4 class="font-semibold text-green-900 mb-2">
                                    <i class="fas fa-info-circle mr-2"></i>Instruksi Pembayaran Tunai
                                </h4>
                                <ul class="text-sm text-green-700 space-y-2">
                                    <li><i class="fas fa-check mr-2"></i>Datang ke sekolah pada jam operasional</li>
                                    <li><i class="fas fa-check mr-2"></i>Bawa nomor pendaftaran: <strong>{{ $pendaftar->nomor_pendaftaran }}</strong></li>
                                    <li><i class="fas fa-check mr-2"></i>Bayar di bagian keuangan/TU</li>
                                    <li><i class="fas fa-check mr-2"></i>Simpan bukti pembayaran yang diberikan</li>
                                </ul>
                                <p class="text-xs text-green-600 mt-3">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    Setelah submit, status akan berubah menjadi "Menunggu Verifikasi". Admin akan memverifikasi setelah Anda melakukan pembayaran di sekolah.
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium" id="submitBtn">
                            <i class="fas fa-upload mr-2"></i>
                            <span id="submitText">Upload Bukti Pembayaran</span>
                        </button>
                    </form>
                @elseif($pembayaran->status_pembayaran === 'MENUNGGU_VERIFIKASI')
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-clock text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-blue-800 mb-2">Menunggu Verifikasi</h3>
                        <p class="text-blue-600 mb-4">Bukti pembayaran Anda sedang diverifikasi oleh admin.</p>
                        
                        @if($pembayaran->bukti_pembayaran)
                            <div class="mt-4">
                                <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye mr-2"></i>
                                    Lihat Bukti Pembayaran
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-8 text-center">
            <a href="{{ route('pendaftar.dashboard') }}" class="inline-flex items-center px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
</div>

<script>
// Handle file upload display
const buktiInput = document.getElementById('bukti_pembayaran');
if (buktiInput) {
    buktiInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const uploadText = document.getElementById('uploadText');
            if (uploadText) {
                uploadText.textContent = file.name;
            }
        }
    });
}

// Handle payment method change
const metodeSelect = document.getElementById('metode_pembayaran');
const uploadSection = document.getElementById('uploadSection');
const cashInfo = document.getElementById('cashInfo');
const submitBtn = document.getElementById('submitBtn');
const submitText = document.getElementById('submitText');

if (metodeSelect) {
    // Check initial state
    togglePaymentMethod(metodeSelect.value);
    
    metodeSelect.addEventListener('change', function() {
        togglePaymentMethod(this.value);
    });
}

function togglePaymentMethod(method) {
    if (method === 'CASH') {
        // Hide upload section
        if (uploadSection) uploadSection.classList.add('hidden');
        // Show cash info
        if (cashInfo) cashInfo.classList.remove('hidden');
        // Change button text
        if (submitText) submitText.textContent = 'Konfirmasi Pembayaran Tunai';
        // Make file upload optional
        if (buktiInput) buktiInput.removeAttribute('required');
    } else {
        // Show upload section
        if (uploadSection) uploadSection.classList.remove('hidden');
        // Hide cash info
        if (cashInfo) cashInfo.classList.add('hidden');
        // Change button text
        if (submitText) submitText.textContent = 'Upload Bukti Pembayaran';
        // Make file upload required
        if (buktiInput) buktiInput.setAttribute('required', 'required');
    }
}

// Form validation
const paymentForm = document.getElementById('paymentForm');
if (paymentForm) {
    paymentForm.addEventListener('submit', function(e) {
        const metode = metodeSelect ? metodeSelect.value : '';
        const file = buktiInput ? buktiInput.files[0] : null;
        
        if (metode !== 'CASH' && !file) {
            e.preventDefault();
            alert('Silakan upload bukti pembayaran terlebih dahulu!');
            return false;
        }
        
        if (metode === 'CASH') {
            const confirm = window.confirm('Apakah Anda yakin akan melakukan pembayaran tunai di sekolah?');
            if (!confirm) {
                e.preventDefault();
                return false;
            }
        }
    });
}
</script>
@endsection