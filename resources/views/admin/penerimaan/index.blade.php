@extends('admin.layouts.app')

@section('title', 'Penerimaan Siswa')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Penerimaan Siswa Baru</h3>
                </div>
                
                <!-- Stats Cards -->
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Lunas</span>
                                    <span class="info-box-number">{{ $stats['total'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-user-graduate"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Diterima</span>
                                    <span class="info-box-number">{{ $stats['lulus'] }}</span>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger"><i class="fas fa-user-times"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Tidak Diterima</span>
                                    <span class="info-box-number">{{ $stats['tidak_lulus'] }}</span>
                                </div>
                            </div>
                        </div> -->
                    </div>

                    <!-- Filter -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <form method="GET">
                                <select name="status" class="form-control" onchange="this.form.submit()">
                                    <option value="all">Semua Status</option>
                                    <option value="PAID" {{ request('status') == 'PAID' ? 'selected' : '' }}>Menunggu Keputusan</option>
                                    <option value="LULUS" {{ request('status') == 'LULUS' ? 'selected' : '' }}>Diterima</option>
                                    <!-- <option value="TIDAK_LULUS" {{ request('status') == 'TIDAK_LULUS' ? 'selected' : '' }}>Tidak Diterima</option> -->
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
                                    <th>Status Pembayaran</th>
                                    <th>Status Penerimaan</th>
                                    <th>Tanggal Bayar</th>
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
                                        @if($pendaftar->pembayaran->where('status_pembayaran', 'VERIFIED')->count() > 0)
                                            <span class="badge badge-success">Lunas</span>
                                        @else
                                            <span class="badge badge-warning">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($pendaftar->status)
                                            @case('PAID')
                                                <span class="badge badge-warning">Menunggu Keputusan</span>
                                                @break
                                            @case('LULUS')
                                                <span class="badge badge-success">Diterima</span>
                                                @break
                                            @case('TIDAK_LULUS')
                                                <span class="badge badge-danger">Tidak Diterima</span>
                                                @break
                                            @default
                                                <span class="badge badge-secondary">{{ $pendaftar->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        @php
                                            $pembayaranTerverifikasi = $pendaftar->pembayaran->where('status_pembayaran', 'VERIFIED')->first();
                                        @endphp
                                        {{ $pembayaranTerverifikasi ? $pembayaranTerverifikasi->tanggal_verifikasi->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.pendaftar.show', $pendaftar->id) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        
                                        @if($pendaftar->status == 'PAID')
                                            <button class="btn btn-sm btn-success" 
                                                    onclick="terimaSiswa({{ $pendaftar->id }})">
                                                <i class="fas fa-check"></i> Terima
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data pendaftar yang sudah bayar</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $pendaftars->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terima Modal -->
<div class="modal fade" id="terimaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="terimaForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Terima Sebagai Siswa Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success">
                        <i class="fas fa-graduation-cap"></i>
                        Pendaftar akan diterima sebagai siswa baru SMK Bakti Nusantara 666.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan Selamat (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" 
                                  placeholder="Selamat! Anda diterima sebagai siswa baru...">Selamat! Anda telah diterima sebagai siswa baru SMK Bakti Nusantara 666. Silakan tunggu informasi selanjutnya mengenai orientasi siswa baru.</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-graduation-cap"></i> Terima Sebagai Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tolak Modal -->
<div class="modal fade" id="tolakModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="tolakForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Penerimaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Pendaftar akan ditolak dan tidak diterima sebagai siswa baru.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan *</label>
                        <textarea name="alasan" class="form-control" rows="3" 
                                  placeholder="Masukkan alasan penolakan yang jelas..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Tolak Penerimaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function terimaSiswa(id) {
    document.getElementById('terimaForm').action = '{{ url("/admin/penerimaan") }}/' + id + '/terima';
    var modal = new bootstrap.Modal(document.getElementById('terimaModal'));
    modal.show();
}

function tolakSiswa(id) {
    document.getElementById('tolakForm').action = '{{ url("/admin/penerimaan") }}/' + id + '/tolak';
    var modal = new bootstrap.Modal(document.getElementById('tolakModal'));
    modal.show();
}
</script>
@endsection