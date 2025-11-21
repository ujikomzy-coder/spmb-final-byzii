<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Pendaftaran - {{ $pendaftar->nomor_pendaftaran }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.6; color: #333; }
        .container { padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #4F46E5; padding-bottom: 15px; }
        .header h1 { font-size: 20px; color: #4F46E5; margin-bottom: 5px; }
        .header h2 { font-size: 16px; color: #6B7280; margin-bottom: 3px; }
        .header p { font-size: 10px; color: #9CA3AF; }
        .status-badge { display: inline-block; padding: 8px 20px; background: #10B981; color: white; border-radius: 5px; font-weight: bold; margin: 15px 0; }
        .section { margin-bottom: 20px; }
        .section-title { background: #4F46E5; color: white; padding: 8px 12px; font-weight: bold; font-size: 13px; margin-bottom: 10px; }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 6px 10px; border-bottom: 1px solid #E5E7EB; }
        .info-table td:first-child { width: 35%; font-weight: bold; color: #4B5563; }
        .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #6B7280; border-top: 2px solid #E5E7EB; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SMK BAKTI NUSANTARA 666</h1>
            <h2>HASIL PENDAFTARAN PESERTA DIDIK BARU</h2>
            <p>Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}</p>
        </div>

        <div style="text-align: center;">
            <div class="status-badge">✓ DITERIMA SEBAGAI SISWA BARU</div>
        </div>

        <div class="section">
            <div class="section-title">INFORMASI PENDAFTARAN</div>
            <table class="info-table">
                <tr>
                    <td>Nomor Pendaftaran</td>
                    <td>{{ $pendaftar->nomor_pendaftaran }}</td>
                </tr>
                <tr>
                    <td>Tanggal Pendaftaran</td>
                    <td>{{ $pendaftar->created_at->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><strong style="color: #10B981;">DITERIMA</strong></td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td>{{ $pendaftar->jurusan->nama_jurusan ?? '-' }}</td>
                </tr>
            </table>
        </div>

        @if($dataSiswa)
        <div class="section">
            <div class="section-title">DATA PRIBADI</div>
            <table class="info-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>{{ $dataSiswa->nama_lengkap }}</td>
                </tr>
                <tr>
                    <td>NISN</td>
                    <td>{{ $dataSiswa->nisn }}</td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>{{ $dataSiswa->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>{{ $dataSiswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir</td>
                    <td>{{ $dataSiswa->tempat_lahir ?? '-' }}, {{ $dataSiswa->tanggal_lahir ? \Carbon\Carbon::parse($dataSiswa->tanggal_lahir)->format('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Agama</td>
                    <td>{{ $dataSiswa->agama ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>{{ $dataSiswa->alamat ?? '-' }}</td>
                </tr>
                <tr>
                    <td>No. Telepon</td>
                    <td>{{ $dataSiswa->no_telepon ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $dataSiswa->email ?? $pendaftar->user->email ?? '-' }}</td>
                </tr>
            </table>
        </div>
        @endif

        @if($asalSekolah)
        <div class="section">
            <div class="section-title">ASAL SEKOLAH</div>
            <table class="info-table">
                <tr>
                    <td>Nama Sekolah</td>
                    <td>{{ $asalSekolah->nama_sekolah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>NPSN</td>
                    <td>{{ $asalSekolah->npsn ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Alamat Sekolah</td>
                    <td>{{ $asalSekolah->alamat_sekolah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Status Sekolah</td>
                    <td>{{ $asalSekolah->status_sekolah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tahun Lulus</td>
                    <td>{{ $asalSekolah->tahun_lulus ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Nilai UN</td>
                    <td>{{ $asalSekolah->nilai_un ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Nilai Rata-rata</td>
                    <td>{{ $asalSekolah->nilai_rata ?? '-' }}</td>
                </tr>
                <tr>
                    <td>No. SKHUN</td>
                    <td>{{ $asalSekolah->no_skhun ?? '-' }}</td>
                </tr>
            </table>
        </div>
        @endif

        @if($dataOrtu)
        <div class="section">
            <div class="section-title">DATA ORANG TUA / WALI</div>
            <table class="info-table">
                <tr>
                    <td>Nama Ayah</td>
                    <td>{{ $dataOrtu->nama_ayah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan Ayah</td>
                    <td>{{ $dataOrtu->pekerjaan_ayah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Nama Ibu</td>
                    <td>{{ $dataOrtu->nama_ibu ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan Ibu</td>
                    <td>{{ $dataOrtu->pekerjaan_ibu ?? '-' }}</td>
                </tr>
                <tr>
                    <td>No. Telepon Orang Tua</td>
                    <td>{{ $dataOrtu->no_telepon ?? '-' }}</td>
                </tr>
            </table>
        </div>
        @endif

        @if($pembayaran)
        <div class="section">
            <div class="section-title">INFORMASI PEMBAYARAN</div>
            <table class="info-table">
                <tr>
                    <td>Kode Invoice</td>
                    <td>{{ $pembayaran->kode_invoice }}</td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>{{ $pembayaran->metode_pembayaran }}</td>
                </tr>
                <tr>
                    <td>Jumlah Bayar</td>
                    <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tanggal Bayar</td>
                    <td>{{ $pembayaran->tanggal_bayar ? $pembayaran->tanggal_bayar->format('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Status Pembayaran</td>
                    <td><strong style="color: #10B981;">VERIFIED</strong></td>
                </tr>
            </table>
        </div>
        @endif

        @if($pendaftar->keterangan_penerimaan)
        <div class="section">
            <div class="section-title">KETERANGAN</div>
            <p style="padding: 10px; background: #F3F4F6; border-left: 4px solid #4F46E5;">
                {{ $pendaftar->keterangan_penerimaan }}
            </p>
        </div>
        @endif

        <div class="section" style="margin-top: 30px;">
            <p style="text-align: center; font-size: 11px; color: #6B7280; line-height: 1.8;">
                <strong>Selamat!</strong> Anda telah diterima sebagai siswa baru SMK Bakti Nusantara 666.<br>
                Silakan tunggu informasi lebih lanjut mengenai daftar ulang dan orientasi siswa baru.
            </p>
        </div>

        <div class="footer">
            <p><strong>SMK Bakti Nusantara 666</strong></p>
            <p>Jl. Pendidikan No. 666, Bandung, Jawa Barat</p>
            <p>Telp: (022) 1234567 | Email: info@smkbaktinusantara666.sch.id</p>
            <p style="margin-top: 10px; font-size: 9px;">Dokumen ini dicetak pada {{ now()->format('d F Y, H:i') }} WIB</p>
        </div>
    </div>
</body>
</html>
