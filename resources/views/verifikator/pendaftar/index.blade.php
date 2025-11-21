@extends('verifikator.layouts.app')

@section('title', 'Data Pendaftar')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Pendaftar</h6>
    </div>
    
    <div class="card-body">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info"><i class="fas fa-list"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total</span>
                        <span class="info-box-number">{{ $stats['total'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Menunggu</span>
                        <span class="info-box-number">{{ $stats['pending'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Verified</span>
                        <span class="info-box-number">{{ $stats['verified'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-danger"><i class="fas fa-times"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Rejected</span>
                        <span class="info-box-number">{{ $stats['rejected'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="row mb-3">
            <div class="col-md-4">
                <form method="GET">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <option value="all">Semua Status</option>
                        <option value="SUBMIT" {{ request('status') == 'SUBMIT' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="TERVERIFIKASI" {{ request('status') == 'TERVERIFIKASI' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="ADM_REJECT" {{ request('status') == 'ADM_REJECT' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>Jurusan</th>
                        <th>Status</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftars as $pendaftar)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pendaftar->nomor_pendaftaran }}</td>
                        <td>
                            <strong>{{ $pendaftar->dataSiswa->nama_lengkap ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $pendaftar->dataSiswa->nik ?? '-' }}</small>
                        </td>
                        <td>{{ $pendaftar->jurusan->nama_jurusan ?? '-' }}</td>
                        <td>
                            @switch($pendaftar->status)
                                @case('SUBMIT')
                                    <span class="badge badge-warning">Menunggu Verifikasi</span>
                                    @break
                                @case('TERVERIFIKASI')
                                    <span class="badge badge-success">Terverifikasi</span>
                                    @break
                                @case('ADM_REJECT')
                                    <span class="badge badge-danger">Ditolak</span>
                                    @break
                                @default
                                    <span class="badge badge-secondary">{{ $pendaftar->status }}</span>
                            @endswitch
                        </td>
                        <td>{{ $pendaftar->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('verifikator.pendaftar.show', $pendaftar->id) }}" 
                               class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            
                            @if($pendaftar->status == 'SUBMIT')
                                <button class="btn btn-sm btn-success" 
                                        onclick="verifyPendaftar({{ $pendaftar->id }})">
                                    <i class="fas fa-check"></i> Verifikasi
                                </button>
                                <button class="btn btn-sm btn-danger" 
                                        onclick="rejectPendaftar({{ $pendaftar->id }})">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data pendaftar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        {{ $pendaftars->links() }}
    </div>
</div>

<!-- Verify Modal -->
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

<!-- Reject Modal -->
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
</script>
@endsection