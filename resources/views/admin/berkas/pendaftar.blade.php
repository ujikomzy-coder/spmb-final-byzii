@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 font-weight-bold text-dark">Dokumen Pendaftar</h1>
            <p class="text-muted">{{ $pendaftar->dataSiswa?->nama_lengkap }} ({{ $pendaftar->nomor_pendaftaran }})</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.berkas.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Pendaftar Info Card -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Informasi Pendaftar</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nomor Pendaftaran:</strong> {{ $pendaftar->nomor_pendaftaran }}</p>
                    <p><strong>Nama:</strong> {{ $pendaftar->dataSiswa?->nama_lengkap }}</p>
                    <p><strong>Jurusan:</strong> {{ $pendaftar->jurusan?->nama_jurusan }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Status:</strong> 
                        @if($pendaftar->status === 'SUBMIT')
                            <span class="badge bg-warning">SUBMIT</span>
                        @elseif($pendaftar->status === 'VERIFIED')
                            <span class="badge bg-info">VERIFIED</span>
                        @elseif($pendaftar->status === 'ADM_PASS')
                            <span class="badge bg-success">ADM PASS</span>
                        @elseif($pendaftar->status === 'PAID')
                            <span class="badge bg-primary">PAID</span>
                        @elseif($pendaftar->status === 'LULUS')
                            <span class="badge bg-success">LULUS</span>
                        @elseif($pendaftar->status === 'TIDAK_LULUS')
                            <span class="badge bg-danger">TIDAK LULUS</span>
                        @else
                            <span class="badge bg-secondary">{{ $pendaftar->status }}</span>
                        @endif
                    </p>
                    <p><strong>Tanggal Submit:</strong> {{ $pendaftar->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Table -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Daftar Dokumen</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Jenis Berkas</th>
                        <th>Nama File</th>
                        <th>Ukuran</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($berkas as $item)
                    <tr>
                        <td>{{ $item->jenis_berkas }}</td>
                        <td>{{ $item->nama_file }}</td>
                        <td><small>{{ $item->formatted_size ?? 'N/A' }}</small></td>
                        <td>
                            @if($item->status_verifikasi === 'VERIFIED')
                                <span class="badge bg-success">Terverifikasi</span>
                            @elseif($item->status_verifikasi === 'REJECTED')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-warning">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if($item->catatan)
                                <small>{{ $item->catatan }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ $item->file_url ?? '#' }}" target="_blank" class="btn btn-sm btn-info" title="Lihat">
                                <i class="fas fa-file"></i>
                            </a>
                            @if($pendaftar->status === 'SUBMIT')
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#verifyModal{{ $item->id }}" title="Verifikasi">
                                <i class="fas fa-check"></i>
                            </button>
                            @endif
                        </td>
                    </tr>

                    <!-- Verify Modal -->
                    @if($pendaftar->status === 'SUBMIT')
                    <div class="modal fade" id="verifyModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Verifikasi Dokumen</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.berkas.verify', $item->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <p class="mb-3"><strong>{{ $item->jenis_berkas }}</strong> - {{ $item->nama_file }}</p>
                                        <div class="mb-3">
                                            <label class="form-label">Status Verifikasi</label>
                                            <select name="status" class="form-select" required>
                                                <option value="">Pilih Status</option>
                                                <option value="VERIFIED">Terverifikasi</option>
                                                <option value="REJECTED">Ditolak</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Catatan (Opsional)</label>
                                            <textarea name="catatan" class="form-control" rows="3" placeholder="Masukkan catatan..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada dokumen</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bulk Actions (if registration is still in SUBMIT status) -->
    @if($pendaftar->status === 'SUBMIT' && $berkas->count() > 0)
    <div class="card shadow mt-4">
        <div class="card-header bg-warning text-dark">
            <h6 class="m-0 font-weight-bold">Aksi Massal</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('admin.berkas.verify-all', $pendaftar->id) }}" method="POST" class="mb-3">
                        @csrf
                        <input type="hidden" name="status" value="VERIFIED">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check-double"></i> Verifikasi Semua Dokumen
                        </button>
                    </form>
                </div>
                <div class="col-md-6">
                    <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectAllModal">
                        <i class="fas fa-times-circle"></i> Tolak Semua Dokumen
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject All Modal -->
    <div class="modal fade" id="rejectAllModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Semua Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.berkas.reject-all', $pendaftar->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan</label>
                            <textarea name="alasan" class="form-control" rows="4" required placeholder="Masukkan alasan penolakan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Tolak Semua</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
