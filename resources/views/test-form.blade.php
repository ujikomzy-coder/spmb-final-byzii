<!DOCTYPE html>
<html>
<head>
    <title>Test Form</title>
</head>
<body>
    <h1>Test Form Submission</h1>
    
    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div style="color: red;">{{ session('error') }}</div>
    @endif
    
    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    
    <form method="POST" action="{{ route('pendaftar.store') }}" enctype="multipart/form-data">
        @csrf
        <p>User: {{ Auth::user()->name }} (ID: {{ Auth::id() }})</p>
        
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="Test User" required><br><br>
        <input type="text" name="nik" placeholder="NIK" value="1234567890123456" required><br><br>
        <input type="text" name="nisn" placeholder="NISN" value="1234567890" required><br><br>
        <input type="text" name="tempat_lahir" placeholder="Tempat Lahir" value="Jakarta" required><br><br>
        <input type="date" name="tanggal_lahir" value="2000-01-01" required><br><br>
        <select name="jenis_kelamin" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select><br><br>
        <textarea name="alamat" placeholder="Alamat" required>Jl. Test No. 123</textarea><br><br>
        <input type="text" name="nomor_hp" placeholder="Nomor HP" value="081234567890" required><br><br>
        <select name="jurusan_id" required>
            @foreach(App\Models\Jurusan::all() as $j)
                <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
            @endforeach
        </select><br><br>
        
        <p>Upload dummy files (create small text files):</p>
        <input type="file" name="pas_foto" required><br>
        <input type="file" name="akta_kelahiran" required><br>
        <input type="file" name="ktp_ortu" required><br>
        <input type="file" name="kartu_keluarga" required><br>
        <input type="file" name="ijazah" required><br>
        <input type="file" name="skhun" required><br>
        <input type="file" name="sertifikat_prestasi"><br><br>
        
        <button type="submit">Submit Test</button>
    </form>
</body>
</html>