<!DOCTYPE html>
<html>
<head>
    <title>Test Simple</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; margin-top: 5px; }
        .success { color: green; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Test Form Pendaftaran</h1>
        
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif
        
        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <p><strong>User:</strong> {{ Auth::user()->name }} (ID: {{ Auth::id() }})</p>
        
        <form method="POST" action="{{ url('/pendaftar/daftar') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="Test User {{ rand(1000,9999) }}" required>
            </div>
            
            <div class="form-group">
                <label>NIK</label>
                <input type="text" name="nik" value="{{ rand(1000000000000000, 9999999999999999) }}" required>
            </div>
            
            <div class="form-group">
                <label>NISN</label>
                <input type="text" name="nisn" value="{{ rand(1000000000, 9999999999) }}" required>
            </div>
            
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="Jakarta" required>
            </div>
            
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="2000-01-01" required>
            </div>
            
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required>Jl. Test No. 123, Jakarta</textarea>
            </div>
            
            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="nomor_hp" value="081234567890" required>
            </div>
            
            <div class="form-group">
                <label>Jurusan</label>
                <select name="jurusan_id" required>
                    @foreach(App\Models\Jurusan::all() as $j)
                        <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>
            
            <h3>Upload Files (buat file text kecil untuk test)</h3>
            
            <div class="form-group">
                <label>Pas Foto</label>
                <input type="file" name="pas_foto" required>
            </div>
            
            <div class="form-group">
                <label>Akta Kelahiran</label>
                <input type="file" name="akta_kelahiran" required>
            </div>
            
            <div class="form-group">
                <label>KTP Orang Tua</label>
                <input type="file" name="ktp_ortu" required>
            </div>
            
            <div class="form-group">
                <label>Kartu Keluarga</label>
                <input type="file" name="kartu_keluarga" required>
            </div>
            
            <div class="form-group">
                <label>Ijazah</label>
                <input type="file" name="ijazah" required>
            </div>
            
            <div class="form-group">
                <label>SKHUN</label>
                <input type="file" name="skhun" required>
            </div>
            
            <div class="form-group">
                <label>Sertifikat Prestasi (Opsional)</label>
                <input type="file" name="sertifikat_prestasi">
            </div>
            
            <button type="submit">KIRIM PENDAFTARAN</button>
        </form>
    </div>
</body>
</html>