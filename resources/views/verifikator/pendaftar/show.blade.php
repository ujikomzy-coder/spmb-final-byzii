@extends('verifikator.layouts.app')

@section('title', 'Detail Pendaftar')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftar</h6>
                <a href="{{ route('verifikator.pendaftar.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <!-- Data Siswa -->
                    <div class="col-md-6">
                        <h5>Data Identitas</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%">No. Pendaftaran</td>
                                <td>: {{ $pendaftar->nomor_pendaftaran }}</td>
                            </tr>
                            <tr>
                                <td>Nama Lengkap</td>
                                <td>: {{ $pendaftar->dataSiswa->nama_lengkap ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>NIK</td>
                                <td>: {{ $pendaftar->dataSiswa->nik ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>NISN</td>
                                <td>: {{ $pendaftar->dataSiswa->nisn ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Tempat, Tanggal Lahir</td>
                                <td>: {{ $pendaftar->dataSiswa->tempat_lahir ?? '-' }}, {{ $pendaftar->dataSiswa->tanggal_lahir ? \Carbon\Carbon::parse($pendaftar->dataSiswa->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td>Jenis Kelamin</td>
                                <td>: {{ $pendaftar->dataSiswa->jenis_kelamin == 'L' ? 'Laki-laki' : ($pendaftar->dataSiswa->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</td>
                            </tr>
                            <tr>
                                <td>Alamat</td>
                                <td>: {{ $pendaftar->dataSiswa->alamat ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>No. HP</td>
                                <td>: {{ $pendaftar->dataSiswa->nomor_hp ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Jurusan Pilihan</td>
                                <td>: {{ $pendaftar->jurusan->nama_jurusan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <h5>Status Verifikasi</h5>
                        <div class="mb-3">
                            <strong>Status Saat Ini:</strong>
                            @switch($pendaftar->status)
                                @case('SUBMIT')
                                    <span class="badge badge-warning">Menunggu Verifikasi</span>
                                    @break
                                @case('TERVERIFIKASI')
                                    <span class="badge badge-success">Terverifikasi</span>
                                    @break
                                @case('DITOLAK')
                                    <span class="badge badge-danger">Ditolak</span>
                                    @break
                                @default
                                    <span class="badge badge-secondary">{{ $pendaftar->status }}</span>
                            @endswitch
                        </div>

                        @if($pendaftar->keterangan_verifikasi)
                        <div class="mb-3">
                            <strong>Keterangan:</strong><br>
                            <div class="alert alert-info">{{ $pendaftar->keterangan_verifikasi }}</div>
                        </div>
                        @endif

                        @if($pendaftar->verified_at)
                        <div class="mb-3">
                            <strong>Tanggal Verifikasi:</strong><br>
                            {{ $pendaftar->verified_at->format('d/m/Y H:i') }}
                        </div>
                        @endif

                        @if($pendaftar->status == 'SUBMIT')
                        <div class="mt-3">
                            <button class="btn btn-success" onclick="verifyPendaftar({{ $pendaftar->id }})">
                                <i class="fas fa-check"></i> Verifikasi
                            </button>
                            <button class="btn btn-danger" onclick="rejectPendaftar({{ $pendaftar->id }})">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Berkas -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Berkas Pendaftaran</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Jenis Berkas</th>
                                        <th>File</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendaftar->berkasPendaftar as $berkas)
                                    <tr>
                                        <td>{{ ucwords(str_replace('_', ' ', $berkas->jenis_berkas)) }}</td>
                                        <td>
                                            @if($berkas->file_path)
                                                <a href="{{ Storage::url($berkas->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                            @else
                                                <span class="text-muted">Tidak ada file</span>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($berkas->status_verifikasi)
                                                @case('DITERIMA')
                                                    <span class="badge badge-success">Terverifikasi</span>
                                                    @break
                                                @case('DITOLAK')
                                                    <span class="badge badge-danger">Ditolak</span>
                                                    @break
                                                @default
                                                    <span class="badge badge-warning">Menunggu</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $berkas->catatan ?? '-' }}</td>
                                        <td>
                                            @if($berkas->file_path && $berkas->status_verifikasi !== 'DITERIMA')
                                                <button class="btn btn-sm btn-success" onclick="verifyBerkas({{ $berkas->id }}, 'DITERIMA')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="verifyBerkas({{ $berkas->id }}, 'DITOLAK')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada berkas</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verify Pendaftar Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="verifyForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Verifikasi Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" 
                                  placeholder="Tambahkan keterangan jika diperlukan"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Pendaftar Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan *</label>
                        <textarea name="alasan" class="form-control" rows="3" 
                                  placeholder="Masukkan alasan penolakan" required></textarea>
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

<!-- Verify Berkas Modal -->
<div class="modal fade" id="berkasModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="berkasForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="berkasModalTitle">Verifikasi Berkas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="status" id="berkasStatus">
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" 
                                  placeholder="Tambahkan keterangan"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" id="berkasSubmitBtn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function verifyPendaftar(id) {
    document.getElementById('verifyForm').action = '{{ url("/verifikator/pendaftar") }}/' + id + '/verify';
    var modal = new bootstrap.Modal(document.getElementById('verifyModal'));
    modal.show();
}

function rejectPendaftar(id) {
    document.getElementById('rejectForm').action = '{{ url("/verifikator/pendaftar") }}/' + id + '/reject';
    var modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}

function verifyBerkas(id, status) {
    document.getElementById('berkasForm').action = '{{ url("/verifikator/berkas") }}/' + id + '/verify';
    document.getElementById('berkasStatus').value = status;
    
    const title = document.getElementById('berkasModalTitle');
    const submitBtn = document.getElementById('berkasSubmitBtn');
    
    if (status === 'DITERIMA') {
        title.textContent = 'Verifikasi Berkas';
        submitBtn.className = 'btn btn-success';
        submitBtn.textContent = 'Verifikasi';
    } else {
        title.textContent = 'Tolak Berkas';
        submitBtn.className = 'btn btn-danger';
        submitBtn.textContent = 'Tolak';
    }
    
    var modal = new bootstrap.Modal(document.getElementById('berkasModal'));
    modal.show();
}
</script>
@endsection