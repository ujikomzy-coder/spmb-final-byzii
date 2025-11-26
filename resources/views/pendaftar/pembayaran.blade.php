<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - SPMB SMK Bakti Nusantara 666</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #1e5a96;
            font-weight: 700;
            font-size: 1.25rem;
        }
        
        .navbar-nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-link {
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-link:hover, .nav-link.active {
            color: #1e5a96;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: #64748b;
            font-size: 1rem;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-align: center;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
        }
        
        .status-waiting {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e40af;
        }
        
        .status-verified {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
        }
        
        .status-rejected {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
        }
        
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1.5rem;
        }
        
        .cost-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .cost-item:last-child {
            border-bottom: 2px solid #1e5a96;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 0.5rem;
            padding-top: 1rem;
        }
        
        .cost-label {
            color: #64748b;
        }
        
        .cost-value {
            font-weight: 600;
            color: #1e293b;
        }
        
        .cost-total {
            color: #1e5a96;
        }
        
        .payment-method {
            margin-top: 2rem;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        
        .payment-method.bank {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }
        
        .payment-method.ewallet {
            background: linear-gradient(135deg, #ecfeff 0%, #cffafe 100%);
        }
        
        .payment-method.cash {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        }
        
        .method-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .method-details {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            font-size: 0.875rem;
        }
        
        .method-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .form-select, .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: #1e5a96;
            box-shadow: 0 0 0 3px rgba(30, 90, 150, 0.1);
        }
        
        .upload-area {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .upload-area:hover {
            border-color: #1e5a96;
            background: #f8fafc;
        }
        
        .upload-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: #1e5a96;
            font-size: 1.5rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e5a96 0%, #3b82f6 100%);
            color: white;
            width: 100%;
        }
        
        .btn-secondary {
            background: #f1f5f9;
            color: #64748b;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .status-card {
            text-align: center;
            padding: 2rem;
        }
        
        .status-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
        }
        
        .status-icon.success {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #16a34a;
        }
        
        .status-icon.warning {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e5a96;
        }
        
        .status-icon.error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
        }
        
        .info-box {
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        
        .info-box.success {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 1px solid #bbf7d0;
        }
        
        .actions-section {
            margin-top: 2rem;
            text-align: center;
        }
        
        .hidden {
            display: none !important;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .navbar-container {
                padding: 0 1rem;
            }
            
            .grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .page-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('pendaftar.dashboard') }}" class="navbar-brand">
                <i class="fas fa-graduation-cap"></i>
                SPMB SMK Bakti Nusantara 666
            </a>
            <div class="navbar-nav">
                <a href="{{ route('pendaftar.dashboard') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Pembayaran</h1>
                <p class="page-subtitle">Nomor Pendaftaran: {{ $pendaftar->nomor_pendaftaran }}</p>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Status Pembayaran</div>
                <span class="status-badge 
                    @if($pembayaran->status_pembayaran === 'PENDING') status-pending
                    @elseif($pembayaran->status_pembayaran === 'MENUNGGU_VERIFIKASI') status-waiting
                    @elseif($pembayaran->status_pembayaran === 'VERIFIED') status-verified
                    @elseif($pembayaran->status_pembayaran === 'REJECTED') status-rejected
                    @endif">
                    @if($pembayaran->status_pembayaran === 'PENDING') Belum Bayar
                    @elseif($pembayaran->status_pembayaran === 'MENUNGGU_VERIFIKASI') Menunggu Verifikasi
                    @elseif($pembayaran->status_pembayaran === 'VERIFIED') Terverifikasi
                    @elseif($pembayaran->status_pembayaran === 'REJECTED') Ditolak
                    @endif
                </span>
            </div>
        </div>

        <div class="grid">

            <!-- Rincian Biaya -->
            <div class="card">
                <h2 class="card-title">Rincian Biaya</h2>
                
                <div>
                    <div class="cost-item">
                        <span class="cost-label">Biaya Pendaftaran</span>
                        <span class="cost-value">Rp 150.000</span>
                    </div>
                    <div class="cost-item">
                        <span class="cost-label">SPP Pertama</span>
                        <span class="cost-value">Rp 350.000</span>
                    </div>
                    <div class="cost-item">
                        <span class="cost-label">Seragam & Buku</span>
                        <span class="cost-value">Rp 500.000</span>
                    </div>
                    <div class="cost-item">
                        <span class="cost-label">Total</span>
                        <span class="cost-value cost-total">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Informasi Rekening -->
                <div class="payment-method bank">
                    <h3 class="method-title">
                        <i class="fas fa-university"></i>
                        Transfer Bank
                    </h3>
                    <div class="method-details">
                        <div class="method-item">
                            <span>Bank BCA</span>
                            <span style="font-family: monospace; font-weight: 600;">1234567890</span>
                        </div>
                        <div class="method-item">
                            <span>Bank Mandiri</span>
                            <span style="font-family: monospace; font-weight: 600;">0987654321</span>
                        </div>
                        <div class="method-item">
                            <span>Atas Nama</span>
                            <span style="font-weight: 600;">SMK Bakti Nusantara 666</span>
                        </div>
                    </div>
                </div>

                <!-- Informasi E-Wallet -->
                <div class="payment-method ewallet">
                    <h3 class="method-title">
                        <i class="fas fa-wallet"></i>
                        E-Wallet
                    </h3>
                    <div class="method-details">
                        <div class="method-item">
                            <span><i class="fab fa-cc-visa" style="color: #1e40af;"></i> OVO</span>
                            <span style="font-family: monospace; font-weight: 600;">0812-3456-7890</span>
                        </div>
                        <div class="method-item">
                            <span><i class="fas fa-motorcycle" style="color: #16a34a;"></i> GoPay</span>
                            <span style="font-family: monospace; font-weight: 600;">0812-3456-7890</span>
                        </div>
                        <div class="method-item">
                            <span><i class="fas fa-mobile-alt" style="color: #0ea5e9;"></i> DANA</span>
                            <span style="font-family: monospace; font-weight: 600;">0812-3456-7890</span>
                        </div>
                        <div class="method-item">
                            <span><i class="fas fa-shopping-bag" style="color: #ea580c;"></i> ShopeePay</span>
                            <span style="font-family: monospace; font-weight: 600;">0812-3456-7890</span>
                        </div>
                        <div class="method-item" style="border-top: 1px solid #a5f3fc; padding-top: 0.5rem; margin-top: 0.5rem;">
                            <span>Atas Nama</span>
                            <span style="font-weight: 600;">SMK Bakti Nusantara 666</span>
                        </div>
                    </div>
                </div>

                <!-- Informasi Pembayaran Tunai -->
                <div class="payment-method cash">
                    <h3 class="method-title">
                        <i class="fas fa-money-bill-wave"></i>
                        Pembayaran Tunai
                    </h3>
                    <div class="method-details">
                        <div style="margin-bottom: 0.5rem;"><i class="fas fa-map-marker-alt"></i> Datang langsung ke sekolah</div>
                        <div style="margin-bottom: 0.5rem;"><i class="fas fa-clock"></i> Senin - Jumat: 08:00 - 15:00 WIB</div>
                        <div style="margin-bottom: 0.5rem;"><i class="fas fa-calendar-alt"></i> Sabtu: 08:00 - 12:00 WIB</div>
                        <div style="font-size: 0.75rem; color: #16a34a; margin-top: 0.75rem;">* Bawa nomor pendaftaran Anda</div>
                    </div>
                </div>

                <!-- Invoice Info -->
                <div style="margin-top: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 0.875rem; color: #64748b;">Kode Invoice</div>
                            <div style="font-family: monospace; font-weight: 600; color: #1e293b;">{{ $pembayaran->kode_invoice }}</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 0.875rem; color: #64748b;">Batas Waktu</div>
                            <div style="font-weight: 600; color: #dc2626;">{{ $pembayaran->tanggal_expired->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Bukti Pembayaran -->
            <div class="card">
                <h2 class="card-title">Upload Bukti Pembayaran</h2>

                @if($pembayaran->status_pembayaran === 'VERIFIED')
                    <div class="status-card">
                        <div class="status-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3 style="font-size: 1.25rem; font-weight: 600; color: #16a34a; margin-bottom: 0.5rem;">Pembayaran Terverifikasi</h3>
                        <p style="color: #16a34a;">Pembayaran Anda telah diverifikasi oleh admin.</p>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'REJECTED')
                    <div class="status-card">
                        <div class="status-icon error">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h3 style="font-size: 1.25rem; font-weight: 600; color: #dc2626; margin-bottom: 0.5rem;">Pembayaran Ditolak</h3>
                        <p style="color: #dc2626; margin-bottom: 1rem;">{{ $pembayaran->keterangan ?? 'Silakan upload ulang bukti pembayaran yang valid.' }}</p>
                    </div>
                @endif

                @if(in_array($pembayaran->status_pembayaran, ['PENDING', 'REJECTED']))
                    <form action="{{ route('pendaftar.pembayaran.upload') }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                        @csrf
                        
                        <div class="form-group">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="form-select" required>
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="BANK_TRANSFER" {{ $pembayaran->metode_pembayaran === 'BANK_TRANSFER' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="E_WALLET" {{ $pembayaran->metode_pembayaran === 'E_WALLET' ? 'selected' : '' }}>E-Wallet (OVO, GoPay, DANA, ShopeePay)</option>
                                <option value="CASH" {{ $pembayaran->metode_pembayaran === 'CASH' ? 'selected' : '' }}>Tunai (Bayar di Sekolah)</option>
                            </select>
                        </div>

                        <!-- Upload Bukti (Hidden for CASH) -->
                        <div class="form-group" id="uploadSection">
                            <label class="form-label">Bukti Pembayaran</label>
                            <div class="upload-area">
                                <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" style="display: none;" id="bukti_pembayaran">
                                <label for="bukti_pembayaran" style="cursor: pointer; display: block;">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <p style="color: #64748b; margin-bottom: 0.5rem;" id="uploadText">Klik untuk upload bukti pembayaran</p>
                                    <p style="font-size: 0.875rem; color: #94a3b8;">JPG, PNG, atau PDF (Max. 5MB)</p>
                                </label>
                            </div>
                        </div>

                        <!-- Cash Payment Info (Hidden by default) -->
                        <div class="form-group hidden" id="cashInfo">
                            <div class="info-box success">
                                <h4 style="font-weight: 600; color: #16a34a; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <i class="fas fa-info-circle"></i>
                                    Instruksi Pembayaran Tunai
                                </h4>
                                <div style="color: #16a34a; font-size: 0.875rem; line-height: 1.6;">
                                    <div style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="margin-right: 0.5rem;"></i>Datang ke sekolah pada jam operasional</div>
                                    <div style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="margin-right: 0.5rem;"></i>Bawa nomor pendaftaran: <strong>{{ $pendaftar->nomor_pendaftaran }}</strong></div>
                                    <div style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="margin-right: 0.5rem;"></i>Bayar di bagian keuangan/TU</div>
                                    <div style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="margin-right: 0.5rem;"></i>Simpan bukti pembayaran yang diberikan</div>
                                    <p style="font-size: 0.75rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #bbf7d0;">
                                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.25rem;"></i>
                                        Setelah submit, status akan berubah menjadi "Menunggu Verifikasi". Admin akan memverifikasi setelah Anda melakukan pembayaran di sekolah.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-upload"></i>
                            <span id="submitText">Upload Bukti Pembayaran</span>
                        </button>
                    </form>
                @elseif($pembayaran->status_pembayaran === 'MENUNGGU_VERIFIKASI')
                    <div class="status-card">
                        <div class="status-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 style="font-size: 1.25rem; font-weight: 600; color: #1e5a96; margin-bottom: 0.5rem;">Menunggu Verifikasi</h3>
                        <p style="color: #1e5a96; margin-bottom: 1rem;">Bukti pembayaran Anda sedang diverifikasi oleh admin.</p>
                        
                        @if($pembayaran->bukti_pembayaran)
                            <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-secondary">
                                <i class="fas fa-eye"></i>
                                Lihat Bukti Pembayaran
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Back Button -->
        <div class="actions-section">
            <a href="{{ route('pendaftar.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Dashboard
            </a>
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
</body>
</html>