<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPMB Bakti Nusantara 666') }} - Formulir Pendaftaran</title>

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
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8f1f8 100%);
            min-height: 100vh;
        }

        /* ============= NAVBAR ============= */
        .navbar {
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }

        /* ============= MAIN CONTENT ============= */
        .main-content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* ============= FORM CONTAINER ============= */
        .form-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.1);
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

        /* ============= FORM HEADER ============= */
        .form-header {
            background: linear-gradient(135deg, #0a1a2f 0%, #1e5a96 100%);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
        }

        .form-header h1 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        /* ============= PROGRESS STEPS ============= */
        .progress-container {
            padding: 2rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #1e5a96 0%, #0d47a1 100%);
            border-radius: 2px;
            transition: width 0.5s ease;
            width: 0%;
        }

        .steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .step.active .step-circle {
            background: linear-gradient(135deg, #1e5a96 0%, #0d47a1 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(30, 90, 150, 0.3);
        }

        .step-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
        }

        .step.active .step-label {
            color: #1e5a96;
        }

        /* ============= FORM STEPS ============= */
        .form-step {
            display: none;
            padding: 2rem;
        }

        .form-step.active {
            display: block;
        }

        .step-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2rem;
            text-align: center;
        }

        /* ============= FORM GRID ============= */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            color: #374151;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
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

        .form-input:focus {
            outline: none;
            border-color: #1e5a96;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(30, 90, 150, 0.1);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        /* ============= ALERTS ============= */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .alert ul {
            margin: 0;
            padding-left: 1rem;
        }

        /* ============= UPLOAD GRID ============= */
        .upload-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .upload-item {
            position: relative;
        }

        .upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            background: #f9fafb;
            cursor: pointer;
            transition: all 0.3s ease;
            min-height: 180px;
        }

        .upload-label:hover {
            border-color: #1e5a96;
            background: rgba(30, 90, 150, 0.05);
        }

        .upload-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(30, 90, 150, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .upload-icon i {
            font-size: 1.5rem;
            color: #1e5a96;
        }

        .upload-text {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .upload-required {
            font-size: 0.75rem;
            color: #dc2626;
            font-weight: 500;
        }

        .upload-optional {
            font-size: 0.75rem;
            color: #059669;
            font-weight: 500;
        }

        .upload-label input[type="file"] {
            display: none;
        }

        /* ============= FORM ACTIONS ============= */
        .form-actions {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.9rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-prev {
            background: rgba(107, 114, 128, 0.1);
            color: #6b7280;
            border: 2px solid #d1d5db;
        }

        .btn-prev:hover {
            background: #6b7280;
            color: white;
            transform: translateY(-2px);
        }

        .btn-next, .btn-submit {
            background: linear-gradient(135deg, #1e5a96 0%, #0d47a1 100%);
            color: white;
        }

        .btn-next:hover, .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 90, 150, 0.3);
        }

        /* ============= CONFIRMATION ============= */
        .confirmation-content {
            margin-bottom: 2rem;
        }

        .data-section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e5a96;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .data-grid, .files-grid {
            display: grid;
            gap: 0.75rem;
        }

        .data-item, .file-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem;
            background: #f8fafc;
            border-radius: 6px;
            border-left: 4px solid #1e5a96;
        }

        .data-label, .file-label {
            font-weight: 600;
            color: #374151;
        }

        .data-value, .file-name {
            color: #6b7280;
        }

        /* ============= RESPONSIVE ============= */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }

            .form-header {
                padding: 2rem 1.5rem;
            }

            .form-step {
                padding: 1.5rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .upload-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .steps {
                gap: 1rem;
            }

            .step {
                flex: 1;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <a href="{{ route('dashboard') }}" class="navbar-brand">
                🎓 SMK Bakti Nusantara 666
            </a>
            <a href="{{ route('pendaftar.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="form-container">
            <!-- Header -->
            <div class="form-header">
                <h1>📝 Formulir Pendaftaran</h1>
                <p>SMK Bakti Nusantara 666 - Tahun Ajaran 2025/2026</p>
            </div>

            <!-- Progress Steps -->
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
                <div class="steps">
                    <div class="step active" data-step="1">
                        <div class="step-circle">1</div>
                        <span class="step-label">Identitas</span>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-circle">2</div>
                        <span class="step-label">Berkas</span>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-circle">3</div>
                        <span class="step-label">Konfirmasi</span>
                    </div>
                </div>
            </div>

            <!-- Form Steps -->
            <form id="registrationForm" method="POST" action="{{ url('/pendaftar/daftar') }}" enctype="multipart/form-data">
                @csrf
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

    <script>
let currentStep = 1;
const totalSteps = 3;

function showStep(step) {
    console.log('Showing step:', step);
    
    // Hide all steps
    document.querySelectorAll('.form-step').forEach(s => {
        s.style.display = 'none';
        s.classList.remove('active');
    });
    
    // Remove active from all step indicators
    document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
    
    // Show current step
    const stepElement = document.getElementById('step' + step);
    const stepIndicator = document.querySelector('[data-step="' + step + '"]');
    
    if (stepElement) {
        stepElement.style.display = 'block';
        stepElement.classList.add('active');
    }
    if (stepIndicator) {
        stepIndicator.classList.add('active');
    }
    
    // Update progress
    const progress = ((step - 1) / (totalSteps - 1)) * 100;
    const progressFill = document.getElementById('progressFill');
    if (progressFill) {
        progressFill.style.width = progress + '%';
    }
}

function nextStep() {
    console.log('Next step clicked, current:', currentStep);
    if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
        
        // Update confirmation data if moving to step 3
        if (currentStep === 3) {
            updateConfirmationData();
        }
    }
}

function prevStep() {
    console.log('Previous step clicked, current:', currentStep);
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
}

function updateConfirmationData() {
    // Update identity data
    const identityData = document.getElementById('identityData');
    if (identityData) {
        const formData = new FormData(document.getElementById('registrationForm'));
        let html = '';
        
        const fields = [
            {key: 'nama_lengkap', label: 'Nama Lengkap'},
            {key: 'nik', label: 'NIK'},
            {key: 'nisn', label: 'NISN'},
            {key: 'tempat_lahir', label: 'Tempat Lahir'},
            {key: 'tanggal_lahir', label: 'Tanggal Lahir'},
            {key: 'jenis_kelamin', label: 'Jenis Kelamin'},
            {key: 'alamat', label: 'Alamat'},
            {key: 'nomor_hp', label: 'Nomor HP'}
        ];
        
        fields.forEach(field => {
            const value = formData.get(field.key) || '-';
            html += `<div class="data-item"><span class="data-label">${field.label}:</span><span class="data-value">${value}</span></div>`;
        });
        
        identityData.innerHTML = html;
    }
    
    // Update files data
    const filesData = document.getElementById('filesData');
    if (filesData) {
        const fileInputs = document.querySelectorAll('input[type="file"]');
        let html = '';
        
        fileInputs.forEach(input => {
            const fileName = input.files.length > 0 ? input.files[0].name : 'Belum dipilih';
            const label = input.closest('label').querySelector('.upload-text').textContent;
            html += `<div class="file-item"><span class="file-label">${label}:</span><span class="file-name">${fileName}</span></div>`;
        });
        
        filesData.innerHTML = html;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing form');
    showStep(1);
    
    // Dependent dropdown for wilayah
    const kabupatenSelect = document.getElementById('kabupaten_id');
    const kecamatanSelect = document.getElementById('kecamatan_id');
    const kelurahanSelect = document.getElementById('kelurahan_id');
    
    if (kabupatenSelect) {
        kabupatenSelect.addEventListener('change', function() {
            const kabupatenId = this.value;
            
            kecamatanSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
            kelurahanSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
            kecamatanSelect.disabled = true;
            kelurahanSelect.disabled = true;
            
            if (kabupatenId) {
                fetch(`/pendaftar/wilayah/kecamatan/${kabupatenId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(kec => {
                            const option = document.createElement('option');
                            option.value = kec.id;
                            option.textContent = kec.nama_kecamatan;
                            kecamatanSelect.appendChild(option);
                        });
                        kecamatanSelect.disabled = false;
                    });
            }
        });
    }
    
    if (kecamatanSelect) {
        kecamatanSelect.addEventListener('change', function() {
            const kecamatanId = this.value;
            
            kelurahanSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
            kelurahanSelect.disabled = true;
            
            if (kecamatanId) {
                fetch(`/pendaftar/wilayah/kelurahan/${kecamatanId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(kel => {
                            const option = document.createElement('option');
                            option.value = kel.id;
                            option.textContent = kel.nama_kelurahan;
                            kelurahanSelect.appendChild(option);
                        });
                        kelurahanSelect.disabled = false;
                    });
            }
        });
    }
        });
    </script>
</body>
</html>

                <!-- Step 1: Identitas Siswa -->
                <div class="form-step active" id="step1">
                    <h2 class="step-title">👤 Identitas Siswa</h2>
                            
                            <div class="form-grid">
                                <div class="form-group">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">NIK</label>
                                    <input type="text" name="nik" class="form-input" maxlength="16" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">NISN</label>
                                    <input type="text" name="nisn" class="form-input" maxlength="10" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-input" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group full-width">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-input" rows="3" required></textarea>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Kabupaten/Kota</label>
                                    <select name="kabupaten_id" id="kabupaten_id" class="form-input" required>
                                        <option value="">Pilih Kabupaten/Kota</option>
                                        @foreach($kabupaten as $kab)
                                            <option value="{{ $kab->id }}">{{ $kab->nama_kabupaten }}</option>
                                        @endforeach
                                    </select>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Kecamatan</label>
                                    <select name="kecamatan_id" id="kecamatan_id" class="form-input" required disabled>
                                        <option value="">Pilih Kecamatan</option>
                                    </select>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Kelurahan</label>
                                    <select name="kelurahan_id" id="kelurahan_id" class="form-input" required disabled>
                                        <option value="">Pilih Kelurahan</option>
                                    </select>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Nomor HP</label>
                                    <input type="tel" name="nomor_hp" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Pilihan Jurusan</label>
                                    <select name="jurusan_id" class="form-input" required>
                                        <option value="">Pilih Jurusan</option>
                                        @foreach($jurusan as $j)
                                            <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
                                        @endforeach
                                    </select>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group full-width" style="margin-top: 30px;">
                                    <h3 style="color: #a78bfa; margin: 20px 0 10px 0; font-size: 18px; border-bottom: 2px solid #a78bfa; padding-bottom: 10px;">Data Asal Sekolah</h3>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Nama Sekolah</label>
                                    <input type="text" name="nama_sekolah" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">NPSN</label>
                                    <input type="text" name="npsn" class="form-input" maxlength="8" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Alamat Sekolah</label>
                                    <input type="text" name="alamat_sekolah" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Status Sekolah</label>
                                    <select name="status_sekolah" class="form-input" required>
                                        <option value="">Pilih Status</option>
                                        <option value="NEGERI">Negeri</option>
                                        <option value="SWASTA">Swasta</option>
                                    </select>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Nilai UN</label>
                                    <input type="number" name="nilai_un" class="form-input" step="0.01" min="0" max="100" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Nilai Rata-rata</label>
                                    <input type="number" name="nilai_rata" class="form-input" step="0.01" min="0" max="100" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Tahun Lulus</label>
                                    <input type="text" name="tahun_lulus" class="form-input" maxlength="4" placeholder="2024" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">No. SKHUN</label>
                                    <input type="text" name="no_skhun" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group full-width" style="margin-top: 30px;">
                                    <h3 style="color: #a78bfa; margin: 20px 0 10px 0; font-size: 18px; border-bottom: 2px solid #a78bfa; padding-bottom: 10px;">Data Orang Tua</h3>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Pekerjaan Ayah</label>
                                    <input type="text" name="pekerjaan_ayah" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Nama Ibu</label>
                                    <input type="text" name="nama_ibu" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Pekerjaan Ibu</label>
                                    <input type="text" name="pekerjaan_ibu" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">No. HP Orang Tua</label>
                                    <input type="tel" name="no_telepon_ortu" class="form-input" required>
                                    <div class="input-glow"></div>
                                </div>
                            </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-next" onclick="nextStep()">
                            Selanjutnya
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Upload Berkas -->
                <div class="form-step" id="step2">
                    <h2 class="step-title">📁 Upload Berkas</h2>
                            
                            <div class="upload-grid">
                                <div class="upload-item">
                                    <label class="upload-label">
                                        <div class="upload-icon">
                                            <i class="fas fa-camera"></i>
                                        </div>
                                        <span class="upload-text">Pas Foto 3×4</span>
                                        <span class="upload-required">*Wajib</span>
                                        <input type="file" name="pas_foto" accept="image/*" required>
                                        <div class="upload-preview"></div>
                                    </label>
                                </div>

                                <div class="upload-item">
                                    <label class="upload-label">
                                        <div class="upload-icon">
                                            <i class="fas fa-file-alt"></i>
                                        </div>
                                        <span class="upload-text">Akta Kelahiran</span>
                                        <span class="upload-required">*Wajib</span>
                                        <input type="file" name="akta_kelahiran" accept=".pdf,.jpg,.jpeg,.png" required>
                                        <div class="upload-preview"></div>
                                    </label>
                                </div>

                                <div class="upload-item">
                                    <label class="upload-label">
                                        <div class="upload-icon">
                                            <i class="fas fa-id-card"></i>
                                        </div>
                                        <span class="upload-text">KTP Orang Tua</span>
                                        <span class="upload-required">*Wajib</span>
                                        <input type="file" name="ktp_ortu" accept=".pdf,.jpg,.jpeg,.png" required>
                                        <div class="upload-preview"></div>
                                    </label>
                                </div>

                                <div class="upload-item">
                                    <label class="upload-label">
                                        <div class="upload-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <span class="upload-text">Kartu Keluarga</span>
                                        <span class="upload-required">*Wajib</span>
                                        <input type="file" name="kartu_keluarga" accept=".pdf,.jpg,.jpeg,.png" required>
                                        <div class="upload-preview"></div>
                                    </label>
                                </div>

                                <div class="upload-item">
                                    <label class="upload-label">
                                        <div class="upload-icon">
                                            <i class="fas fa-certificate"></i>
                                        </div>
                                        <span class="upload-text">Ijazah</span>
                                        <span class="upload-required">*Wajib</span>
                                        <input type="file" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" required>
                                        <div class="upload-preview"></div>
                                    </label>
                                </div>

                                <div class="upload-item">
                                    <label class="upload-label">
                                        <div class="upload-icon">
                                            <i class="fas fa-trophy"></i>
                                        </div>
                                        <span class="upload-text">Sertifikat Prestasi</span>
                                        <span class="upload-optional">Opsional</span>
                                        <input type="file" name="sertifikat_prestasi" accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="upload-preview"></div>
                                    </label>
                                </div>

                                <div class="upload-item">
                                    <label class="upload-label">
                                        <div class="upload-icon">
                                            <i class="fas fa-scroll"></i>
                                        </div>
                                        <span class="upload-text">SKHUN</span>
                                        <span class="upload-required">*Wajib</span>
                                        <input type="file" name="skhun" accept=".pdf,.jpg,.jpeg,.png" required>
                                        <div class="upload-preview"></div>
                                    </label>
                                </div>
                            </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-prev" onclick="prevStep()">
                            <i class="fas fa-arrow-left"></i>
                            Sebelumnya
                        </button>
                        <button type="button" class="btn btn-next" onclick="nextStep()">
                            Selanjutnya
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Konfirmasi -->
                <div class="form-step" id="step3">
                    <h2 class="step-title">✅ Konfirmasi Data</h2>
                            
                            <div class="confirmation-content">
                                <div class="data-section">
                                    <h3 class="section-title">Data Identitas</h3>
                                    <div class="data-grid" id="identityData"></div>
                                </div>

                                <div class="data-section">
                                    <h3 class="section-title">Berkas Upload</h3>
                                    <div class="files-grid" id="filesData"></div>
                                </div>
                            </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-prev" onclick="prevStep()">
                            <i class="fas fa-arrow-left"></i>
                            Edit Kembali
                        </button>
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Pendaftaran
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
