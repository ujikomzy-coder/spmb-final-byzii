@extends('keuangan.layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Verifikasi Pembayaran</h3>
                </div>
                
                <!-- Stats Cards -->
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-list"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total</span>
                                    <span class="info-box-number">{{ $stats['total'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Menunggu</span>
                                    <span class="info-box-number">{{ $stats['menunggu'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Verified</span>
                                    <span class="info-box-number">{{ $stats['verified'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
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
                                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                                    <option value="MENUNGGU_VERIFIKASI" {{ request('status') == 'MENUNGGU_VERIFIKASI' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                    <option value="VERIFIED" {{ request('status') == 'VERIFIED' ? 'selected' : '' }}>Verified</option>
                                    <option value="REJECTED" {{ request('status') == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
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
                                    <th>Invoice</th>
                                    <th>Pendaftar</th>
                                    <th>Jurusan</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pembayarans as $pembayaran)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pembayaran->kode_invoice }}</td>
                                    <td>
                                        <strong>{{ $pembayaran->pendaftar->dataSiswa->nama_lengkap ?? '-' }}</strong><br>
                                        <small class="text-muted">{{ $pembayaran->pendaftar->nomor_pendaftaran ?? '-' }}</small>
                                    </td>
                                    <td>{{ $pembayaran->pendaftar->jurusan->nama_jurusan ?? '-' }}</td>
                                    <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                                    <td>{{ $pembayaran->metode_pembayaran }}</td>
                                    <td>
                                        @switch($pembayaran->status_pembayaran)
                                            @case('PENDING')
                                                <span class="badge badge-secondary">Pending</span>
                                                @break
                                            @case('MENUNGGU_VERIFIKASI')
                                                <span class="badge badge-warning">Menunggu Verifikasi</span>
                                                @break
                                            @case('VERIFIED')
                                                <span class="badge badge-success">Verified</span>
                                                @break
                                            @case('REJECTED')
                                                <span class="badge badge-danger">Rejected</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>{{ $pembayaran->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('keuangan.pembayaran.show', $pembayaran->id) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        
                                        @if($pembayaran->status_pembayaran == 'MENUNGGU_VERIFIKASI')
                                            <button class="btn btn-sm btn-success" 
                                                    onclick="verifyPayment({{ $pembayaran->id }})">
                                                <i class="fas fa-check"></i> Verifikasi
                                            </button>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="rejectPayment({{ $pembayaran->id }})">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data pembayaran</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $pembayarans->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verify Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="verifyForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Verifikasi Pembayaran</h5>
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
                    <h5 class="modal-title">Tolak Pembayaran</h5>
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
function verifyPayment(id) {
    document.getElementById('verifyForm').action = '{{ url("/keuangan/pembayaran") }}/' + id + '/verify';
    var modal = new bootstrap.Modal(document.getElementById('verifyModal'));
    modal.show();
}

function rejectPayment(id) {
    document.getElementById('rejectForm').action = '{{ url("/keuangan/pembayaran") }}/' + id + '/reject';
    var modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}
</script>
@endsection