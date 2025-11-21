@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 font-weight-bold text-dark">Detail Pembayaran</h1>
            <p class="text-muted">Verifikasi dan kelola pembayaran</p>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Payment Info -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Informasi Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Kode Invoice:</strong> {{ $pembayaran->kode_invoice }}</p>
                            <p><strong>Status:</strong> 
                                @php $badge = $pembayaran->status_badge; @endphp
                                <span class="badge {{ $badge['class'] }} text-white">{{ $badge['text'] }}</span>
                            </p>
                            <p><strong>Jumlah:</strong> Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Metode:</strong> {{ $pembayaran->metode_pembayaran }}</p>
                            <p><strong>Tanggal Expired:</strong> {{ $pembayaran->tanggal_expired?->format('d M Y H:i') }}</p>
                            <p><strong>Tanggal Bayar:</strong> {{ $pembayaran->tanggal_bayar?->format('d M Y H:i') ?? 'Belum bayar' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registrant Info -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="m-0 font-weight-bold">Data Pendaftar</h6>
                </div>
                <div class="card-body">
                    @php $siswa = $pembayaran->pendaftar->dataSiswa; @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nomor Pendaftaran:</strong> {{ $pembayaran->pendaftar->nomor_pendaftaran }}</p>
                            <p><strong>Nama:</strong> {{ $siswa?->nama_lengkap }}</p>
                            <p><strong>NISN:</strong> {{ $siswa?->nisn }}</p>
                            <p><strong>Jurusan:</strong> {{ $pembayaran->pendaftar->jurusan?->nama_jurusan }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>No HP:</strong> {{ $siswa?->no_hp }}</p>
                            <p><strong>Email:</strong> {{ $pembayaran->pendaftar->user?->email }}</p>
                            <p><strong>Status Pendaftaran:</strong>
                                @php $badge = $pembayaran->pendaftar->status_badge; @endphp
                                <span class="badge {{ $badge['class'] }} text-white">{{ $badge['text'] }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action -->
            @if($pembayaran->status_pembayaran === 'PENDING')
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="m-0 font-weight-bold">Tindakan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form method="POST" action="{{ route('admin.pembayaran.verify', $pembayaran->id) }}">
                                @csrf
                                <h6 class="mb-3">Verifikasi Pembayaran</h6>
                                <div class="form-group mb-2">
                                    <label>Tanggal Bayar <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_bayar" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Catatan</label>
                                    <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan verifikasi..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-check"></i> Verifikasi
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <form method="POST" action="{{ route('admin.pembayaran.reject', $pembayaran->id) }}">
                                @csrf
                                <h6 class="mb-3">Tolak Pembayaran</h6>
                                <div class="form-group mb-3">
                                    <label>Alasan Penolakan <span class="text-danger">*</span></label>
                                    <textarea name="alasan" class="form-control" rows="3" required placeholder="Masukkan alasan..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            @if($pembayaran->pendaftar->berkasPendaftar)
            <div class="card shadow mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="m-0 font-weight-bold">Dokumen ({{ $pembayaran->pendaftar->berkasPendaftar->count() }})</h6>
                </div>
                <div class="list-group list-group-flush">
                    @foreach($pembayaran->pendaftar->berkasPendaftar as $berkas)
                    <a href="{{ $berkas->file_url }}" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between">
                        <div>
                            <div>{{ $berkas->jenis_berkas }}</div>
                            <small class="text-muted">{{ $berkas->formatted_size }}</small>
                        </div>
                        <div>
                            @if($berkas->status_verifikasi === 'VERIFIED')
                                <span class="badge bg-success">✓</span>
                            @elseif($berkas->status_verifikasi === 'REJECTED')
                                <span class="badge bg-danger">✗</span>
                            @else
                                <span class="badge bg-warning">•</span>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h6 class="m-0 font-weight-bold">Status Timeline</h6>
                </div>
                <div class="card-body p-0">
                    @foreach($pembayaran->pendaftar->riwayatStatus()->limit(5)->get() as $history)
                    <div class="p-3 border-bottom">
                        <p class="mb-1"><small><strong>{{ $history->status_baru }}</strong></small></p>
                        <p class="mb-0"><small class="text-muted">{{ $history->created_at->format('d M Y H:i') }}</small></p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
