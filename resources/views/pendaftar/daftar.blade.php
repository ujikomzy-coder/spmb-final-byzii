@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/galaxy-form.css') }}">
@endpush

@push('scripts')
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
@endpush

@section('content')
<div class="galaxy-form-page">
    <div class="galaxy-container">
        <!-- Galaxy Background -->
        <div class="galaxy-bg">
            <div class="stars"></div>
            <div class="stars2"></div>
            <div class="stars3"></div>
            <div class="nebula"></div>
        </div>

        <!-- Form Container -->
        <div class="form-wrapper">
            <div class="form-container">
                <!-- Header -->
                <div class="form-header">
                    <div class="icon-container">
                        <div class="icon-glow"></div>
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h1 class="form-title">Formulir Pendaftaran</h1>
                    <p class="form-subtitle">SMK Bakti Nusantara 666</p>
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
                    
                    <!-- Step 1: Identitas Siswa -->
                    <div class="form-step active" id="step1">
                        <div class="glass-card">
                            <h2 class="step-title">Identitas Siswa</h2>
                            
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
                                <button type="button" class="btn-next" onclick="nextStep()">
                                    <span class="btn-bg"></span>
                                    <span class="btn-content">
                                        Selanjutnya
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Upload Berkas -->
                    <div class="form-step" id="step2">
                        <div class="glass-card">
                            <h2 class="step-title">Upload Berkas</h2>
                            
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
                                <button type="button" class="btn-prev" onclick="prevStep()">
                                    <span class="btn-bg"></span>
                                    <span class="btn-content">
                                        <i class="fas fa-arrow-left"></i>
                                        Sebelumnya
                                    </span>
                                </button>
                                <button type="button" class="btn-next" onclick="nextStep()">
                                    <span class="btn-bg"></span>
                                    <span class="btn-content">
                                        Selanjutnya
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Konfirmasi -->
                    <div class="form-step" id="step3">
                        <div class="glass-card">
                            <h2 class="step-title">Konfirmasi Data</h2>
                            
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
                                <button type="button" class="btn-prev" onclick="prevStep()">
                                    <span class="btn-bg"></span>
                                    <span class="btn-content">
                                        <i class="fas fa-arrow-left"></i>
                                        Edit Kembali
                                    </span>
                                </button>
                                <button type="submit" class="btn-submit">
                                    <span class="btn-bg"></span>
                                    <span class="btn-content">
                                        <i class="fas fa-paper-plane"></i>
                                        Kirim Pendaftaran
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection
