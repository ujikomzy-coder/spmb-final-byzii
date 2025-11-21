@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
        <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 font-weight-bold text-dark">Detail Pendaftar</h1>
            <div class="mt-2">
                <p><strong>{{ $pendaftar->dataSiswa?->nama_lengkap }}</strong></p>
                <p class="text-muted">{{ $pendaftar->nomor_pendaftaran }}</p>
                @php $badge = $pendaftar->status_badge; @endphp
                <span class="badge {{ $badge['class'] }} text-white" style="font-size: 0.95rem; padding: 0.5rem 0.75rem;">
                    <i class="fas fa-circle-notch"></i> {{ $badge['text'] }}
                </span>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.pendaftar.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

        </div>

    <!-- Workflow Progress Card -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-tasks"></i> Status Alur Pendaftaran</h6>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <!-- Step 1: Submit -->
                <div class="col-md-3 col-sm-6 mb-3">
                    <div style="display: inline-block; width: 60px; height: 60px; border-radius: 50%; background-color: #28a745; line-height: 60px; color: white; font-weight: bold; font-size: 1.5rem;">
                        <i class="fas fa-check"></i>
                    </div>
                    <p class="mt-3 mb-0 font-weight-bold">Submit</p>
                    <small class="text-muted">Pengisian Form</small>
                </div>

                <!-- Step 2: Admin Verification -->
                <div class="col-md-3 col-sm-6 mb-3">
                    <div style="display: inline-block; width: 60px; height: 60px; border-radius: 50%; background-color: {{ in_array($pendaftar->status, ['ADM_APPROVE', 'ADM_PASS', 'PAYMENT_PENDING', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? '#28a745' : '#e9ecef' }}; line-height: 60px; color: {{ in_array($pendaftar->status, ['ADM_APPROVE', 'ADM_PASS', 'PAYMENT_PENDING', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? 'white' : '#999' }}; font-weight: bold; font-size: 1.5rem;">
                        {{ in_array($pendaftar->status, ['ADM_APPROVE', 'ADM_PASS', 'PAYMENT_PENDING', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? '✓' : '2' }}
                    </div>
                    <p class="mt-3 mb-0 font-weight-bold">Verifikasi Admin</p>
                    <small class="text-muted">Cek Data & Berkas</small>
                    @if(in_array($pendaftar->status, ['ADM_APPROVE', 'ADM_PASS', 'PAYMENT_PENDING', 'PAID', 'LULUS', 'TIDAK_LULUS']))
                    <div class="mt-2"><small class="badge bg-success">{{ $pendaftar->tanggal_verifikasi?->format('d M Y') }}</small></div>
                    @endif
                </div>

                <!-- Step 3: Payment -->
                <div class="col-md-3 col-sm-6 mb-3">
                    <div style="display: inline-block; width: 60px; height: 60px; border-radius: 50%; background-color: {{ in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS']) ? '#28a745' : '#e9ecef' }}; line-height: 60px; color: {{ in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS']) ? 'white' : '#999' }}; font-weight: bold; font-size: 1.5rem;">
                        {{ in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS']) ? '✓' : '3' }}
                    </div>
                    <p class="mt-3 mb-0 font-weight-bold">Pembayaran</p>
                    <small class="text-muted">Verifikasi Tagihan</small>
                </div>

                <!-- Step 4: Result -->
                <div class="col-md-3 col-sm-6 mb-3">
                    <div style="display: inline-block; width: 60px; height: 60px; border-radius: 50%; background-color: {{ in_array($pendaftar->status, ['LULUS', 'TIDAK_LULUS']) ? ($pendaftar->status === 'LULUS' ? '#28a745' : '#dc3545') : '#e9ecef' }}; line-height: 60px; color: {{ in_array($pendaftar->status, ['LULUS', 'TIDAK_LULUS']) ? 'white' : '#999' }}; font-weight: bold; font-size: 1.5rem;">
                        {{ in_array($pendaftar->status, ['LULUS', 'TIDAK_LULUS']) ? '✓' : '4' }}
                    </div>
                    <p class="mt-3 mb-0 font-weight-bold">Hasil</p>
                    <small class="text-muted">Pengumuman</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">            <!-- Student Info -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Data Siswa</h6>
                </div>
                <div class="card-body">
                    @php $siswa = $pendaftar->dataSiswa; @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama Lengkap:</strong> {{ $siswa?->nama_lengkap }}</p>
                            <p><strong>NISN:</strong> {{ $siswa?->nisn }}</p>
                            <p><strong>NIK:</strong> {{ $siswa?->nik }}</p>
                            <p><strong>Jenis Kelamin:</strong> {{ $siswa?->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                            <p><strong>Tempat Lahir:</strong> {{ $siswa?->tempat_lahir }}</p>
                            <p><strong>Tanggal Lahir:</strong> {{ $siswa?->tanggal_lahir?->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>No. HP:</strong> {{ $siswa?->no_hp }}</p>
                            <p><strong>Email:</strong> {{ $pendaftar->user?->email }}</p>
                            <p><strong>Alamat:</strong> {{ $siswa?->alamat }}</p>
                            <p><strong>Kelurahan:</strong> {{ $siswa?->kelurahan }}</p>
                            <p><strong>Kecamatan:</strong> {{ $siswa?->kecamatan }}</p>
                            <p><strong>Kabupaten:</strong> {{ $siswa?->kabupaten }}</p>
                        </div>
                    </div>
                    @if($siswa?->foto)
                    <div class="mt-3">
                        <strong>Foto:</strong>
                        <div>
                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto" class="img-thumbnail" style="max-width: 150px;">
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- School Info -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="m-0 font-weight-bold">Data Asal Sekolah</h6>
                </div>
                <div class="card-body">
                    @php $sekolah = $pendaftar->asalSekolah; @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama Sekolah:</strong> {{ $sekolah?->nama_sekolah }}</p>
                            <p><strong>NPSN:</strong> {{ $sekolah?->npsn }}</p>
                            <p><strong>Alamat:</strong> {{ $sekolah?->alamat_sekolah }}</p>
                            <p><strong>Tahun Lulus:</strong> {{ $sekolah?->tahun_lulus }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>No. Ijazah:</strong> {{ $sekolah?->no_ijazah }}</p>
                            <p><strong>No. SKHUN:</strong> {{ $sekolah?->no_skhun }}</p>
                            <p><strong>Nilai UN:</strong> {{ $sekolah?->nilai_un }}</p>
                            <p><strong>Nilai Rata-rata:</strong> {{ $sekolah?->nilai_rata }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parent Info -->
            <div class="card shadow mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="m-0 font-weight-bold">Data Orang Tua</h6>
                </div>
                <div class="card-body">
                    @php $ortu = $pendaftar->dataOrtu; @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama Ayah:</strong> {{ $ortu?->nama_ayah }}</p>
                            <p><strong>Pekerjaan Ayah:</strong> {{ $ortu?->pekerjaan_ayah }}</p>
                            <p><strong>No. HP Ayah:</strong> {{ $ortu?->no_hp_ayah }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Nama Ibu:</strong> {{ $ortu?->nama_ibu }}</p>
                            <p><strong>Pekerjaan Ibu:</strong> {{ $ortu?->pekerjaan_ibu }}</p>
                            <p><strong>No. HP Ibu:</strong> {{ $ortu?->no_hp_ibu }}</p>
                        </div>
                    </div>
                    <p><strong>Alamat Orang Tua:</strong> {{ $ortu?->alamat }}</p>
                </div>
            </div>

            <!-- Documents -->
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="m-0 font-weight-bold">Dokumen Pendaftar ({{ $pendaftar->berkasPendaftar->count() }})</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Jenis Berkas</th>
                                <th>Ukuran</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftar->berkasPendaftar as $berkas)
                            <tr>
                                <td>{{ $berkas->jenis_berkas }}</td>
                                <td><small>{{ number_format($berkas->ukuran_file / 1024, 2) }} KB</small></td>
                                <td>
                                    @if($berkas->status_verifikasi === 'DITERIMA')
                                        <span class="badge bg-success">Diterima</span>
                                    @elseif($berkas->status_verifikasi === 'DITOLAK')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td><small>{{ $berkas->catatan ?? '-' }}</small></td>
                                <td>
                                    <a href="{{ asset('storage/' . $berkas->file_path) }}" target="_blank" class="btn btn-sm btn-info" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($berkas->status_verifikasi === 'PENDING')
                                        <button type="button" class="btn btn-sm btn-success" onclick="verifBerkas({{ $berkas->id }})" title="Terima">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="tolakBerkas({{ $berkas->id }}, '{{ $berkas->jenis_berkas }}')" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Tidak ada dokumen</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Status History -->
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h6 class="m-0 font-weight-bold">Riwayat Status</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Status Lama</th>
                                <th>Status Baru</th>
                                <th>Keterangan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftar->riwayatStatus as $history)
                            <tr>
                                <td><small>{{ $history->status_lama ?? '-' }}</small></td>
                                <td><small>{{ $history->status_baru }}</small></td>
                                <td><small>{{ $history->keterangan ?? '-' }}</small></td>
                                <td><small>{{ $history->created_at->format('d M Y H:i') }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada riwayat</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Status Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Status Pendaftaran</h6>
                </div>
                <div class="card-body">
                    @php $badge = $pendaftar->status_badge; @endphp
                    <div class="text-center mb-3">
                        <h5 class="mb-2">{{ $badge['text'] }}</h5>
                        <span class="badge {{ $badge['class'] }} text-white" style="font-size: 14px; padding: 8px 12px;">
                            {{ $pendaftar->status }}
                        </span>
                    </div>
                    <hr>
                    <p><strong>Nomor Pendaftaran:</strong><br>{{ $pendaftar->nomor_pendaftaran }}</p>
                    <p><strong>Jurusan:</strong><br>{{ $pendaftar->jurusan?->nama_jurusan }}</p>
                    <p><strong>Tanggal Submit:</strong><br>{{ $pendaftar->tanggal_submit?->format('d M Y H:i') }}</p>
                    @if($pendaftar->tanggal_verifikasi)
                    <p><strong>Tanggal Verifikasi:</strong><br>{{ $pendaftar->tanggal_verifikasi->format('d M Y H:i') }}</p>
                    @endif
                </div>
            </div>

            <!-- Actions Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="m-0 font-weight-bold">Tindakan</h6>
                </div>
                <div class="card-body">
                    @if($pendaftar->status === 'SUBMIT')
                    <form method="POST" action="{{ route('admin.pendaftar.approve', $pendaftar->id) }}" class="mb-2">
                        @csrf
                        <div class="form-group mb-2">
                            <label><small>Catatan</small></label>
                            <textarea name="catatan" class="form-control form-control-sm" rows="2" placeholder="Catatan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100">
                            <i class="fas fa-check"></i> Setujui
                        </button>
                    </form>

                    <button type="button" class="btn btn-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                    @else
                    <p class="text-muted text-sm">Tidak ada tindakan tersedia untuk status saat ini</p>
                    @endif
                </div>
            </div>

            <!-- Payment Card -->
            @php $pembayaran = $pendaftar->pembayaran()->first(); @endphp
            @if($pembayaran)
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h6 class="m-0 font-weight-bold">Informasi Pembayaran</h6>
                </div>
                <div class="card-body">
                    <p><strong>Invoice:</strong><br>{{ $pembayaran->kode_invoice }}</p>
                    <p><strong>Jumlah:</strong><br>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                    @php $pbadge = $pembayaran->status_badge ?? ['class' => 'bg-secondary', 'text' => 'Unknown']; @endphp
                    <p><strong>Status:</strong><br><span class="badge {{ $pbadge['class'] }} text-white">{{ $pbadge['text'] }}</span></p>
                    <a href="{{ route('admin.pembayaran.show', $pembayaran->id) }}" class="btn btn-info btn-sm w-100 mt-2">
                        <i class="fas fa-eye"></i> Detail Pembayaran
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pendaftaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.pendaftar.reject', $pendaftar->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan" class="form-control" rows="4" required placeholder="Masukkan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tolak Berkas -->
<div class="modal fade" id="tolakBerkasModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Berkas: <span id="jenisBerkasLabel"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="tolakBerkasForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="catatan" class="form-control" rows="3" required placeholder="Masukkan alasan penolakan berkas..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Berkas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function verifBerkas(berkasId) {
    if (!confirm('Apakah Anda yakin ingin menerima berkas ini?')) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/berkas/${berkasId}/verify`;
    
    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = '{{ csrf_token() }}';
    
    const status = document.createElement('input');
    status.type = 'hidden';
    status.name = 'status';
    status.value = 'DITERIMA';
    
    form.appendChild(csrf);
    form.appendChild(status);
    document.body.appendChild(form);
    form.submit();
}

function tolakBerkas(berkasId, jenisBerkas) {
    document.getElementById('jenisBerkasLabel').textContent = jenisBerkas;
    const form = document.getElementById('tolakBerkasForm');
    form.action = `/admin/berkas/${berkasId}/verify`;
    
    const oldStatus = form.querySelector('input[name="status"]');
    if (oldStatus) oldStatus.remove();
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = 'DITOLAK';
    form.appendChild(statusInput);
    
    new bootstrap.Modal(document.getElementById('tolakBerkasModal')).show();
}
</script>
@endsection
