@extends('keuangan.layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Detail Pembayaran</h6>
                <a href="{{ route('keuangan.pembayaran.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <!-- Payment Info -->
                    <div class="col-md-6">
                        <h5>Informasi Pembayaran</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%">Kode Invoice</td>
                                <td>: {{ $pembayaran->kode_invoice }}</td>
                            </tr>
                            <tr>
                                <td>Jumlah Bayar</td>
                                <td>: Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Metode Pembayaran</td>
                                <td>: {{ $pembayaran->metode_pembayaran }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Bayar</td>
                                <td>: {{ $pembayaran->tanggal_bayar ? $pembayaran->tanggal_bayar->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Expired</td>
                                <td>: {{ $pembayaran->tanggal_expired ? $pembayaran->tanggal_expired->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Student Info -->
                    <div class="col-md-6">
                        <h5>Data Pendaftar</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%">No. Pendaftaran</td>
                                <td>: {{ $pembayaran->pendaftar->nomor_pendaftaran }}</td>
                            </tr>
                            <tr>
                                <td>Nama Lengkap</td>
                                <td>: {{ $pembayaran->pendaftar->dataSiswa->nama_lengkap ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>NIK</td>
                                <td>: {{ $pembayaran->pendaftar->dataSiswa->nik ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Jurusan</td>
                                <td>: {{ $pembayaran->pendaftar->jurusan->nama_jurusan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>No. HP</td>
                                <td>: {{ $pembayaran->pendaftar->dataSiswa->nomor_hp ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Payment Status -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Status Pembayaran</h5>
                        <div class="mb-3">
                            <strong>Status Saat Ini:</strong>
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
                        </div>

                        @if($pembayaran->keterangan)
                        <div class="mb-3">
                            <strong>Keterangan:</strong><br>
                            <div class="alert alert-info">{{ $pembayaran->keterangan }}</div>
                        </div>
                        @endif

                        @if($pembayaran->tanggal_verifikasi)
                        <div class="mb-3">
                            <strong>Tanggal Verifikasi:</strong><br>
                            {{ $pembayaran->tanggal_verifikasi->format('d/m/Y H:i') }}
                        </div>
                        @endif

                        @if($pembayaran->verifiedBy)
                        <div class="mb-3">
                            <strong>Diverifikasi oleh:</strong><br>
                            {{ $pembayaran->verifiedBy->name }} ({{ ucfirst($pembayaran->verifiedBy->role) }})
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Bukti Pembayaran -->
                @if($pembayaran->bukti_pembayaran)
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Bukti Pembayaran</h5>
                        <div class="text-center">
                            @if(str_contains($pembayaran->bukti_pembayaran, '.pdf'))
                                <div class="mb-3">
                                    <i class="fas fa-file-pdf text-danger" style="font-size: 3rem;"></i>
                                    <p class="mt-2">File PDF</p>
                                </div>
                                <a href="{{ Storage::url($pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-primary">
                                    <i class="fas fa-download"></i> Download PDF
                                </a>
                            @else
                                <img src="{{ Storage::url($pembayaran->bukti_pembayaran) }}" 
                                     alt="Bukti Pembayaran" 
                                     class="img-fluid" 
                                     style="max-height: 400px; border: 1px solid #ddd; border-radius: 8px;">
                                <div class="mt-3">
                                    <a href="{{ Storage::url($pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-primary">
                                        <i class="fas fa-external-link-alt"></i> Lihat Full Size
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                @if($pembayaran->status_pembayaran == 'MENUNGGU_VERIFIKASI')
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <button class="btn btn-success btn-lg me-3" onclick="verifyPayment({{ $pembayaran->id }})">
                            <i class="fas fa-check"></i> Verifikasi Pembayaran
                        </button>
                        <button class="btn btn-danger btn-lg" onclick="rejectPayment({{ $pembayaran->id }})">
                            <i class="fas fa-times"></i> Tolak Pembayaran
                        </button>
                    </div>
                </div>
                @endif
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