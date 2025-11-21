@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 font-weight-bold text-dark">Verifikasi Dokumen</h1>
            <p class="text-muted">Kelola dan verifikasi dokumen pendaftar</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="h5 mb-0">{{ $stats['total_dokumen'] }}</div>
                    <small class="text-muted">Total Dokumen</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="h5 mb-0">{{ $stats['terverifikasi'] }}</div>
                    <small class="text-muted">Terverifikasi</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="h5 mb-0">{{ $stats['menunggu'] }}</div>
                    <small class="text-muted">Menunggu</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="h5 mb-0">{{ $stats['ditolak'] }}</div>
                    <small class="text-muted">Ditolak</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Filter</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="all">Semua Status</option>
                        <option value="VERIFIED" {{ request('status') == 'VERIFIED' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Menunggu</option>
                        <option value="REJECTED" {{ request('status') == 'REJECTED' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="jenis" class="form-select">
                        <option value="all">Semua Jenis</option>
                        @foreach($jenisBerkas as $jenis)
                            <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 20%;">Pendaftar</th>
                        <th style="width: 12%;">Jenis Berkas</th>
                        <th style="width: 20%;">Nama File</th>
                        <th style="width: 8%;">Ukuran</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 12%;">Upload</th>
                        <th style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($berkas as $item)
                    <tr>
                        <td>
                            <div class="fw-bold" style="font-size: 0.9rem;">
                                {{ Str::limit($item->pendaftar->dataSiswa?->nama_lengkap, 20) }}
                            </div>
                            <small class="text-muted d-block">{{ $item->pendaftar->nomor_pendaftaran }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark" style="font-size: 0.75rem;">
                                {{ $item->jenis_berkas }}
                            </span>
                        </td>
                        <td>
                            <small title="{{ $item->nama_file }}">
                                {{ Str::limit($item->nama_file, 25) }}
                            </small>
                        </td>
                        <td>
                            <small class="text-muted">{{ $item->formatted_size ?? 'N/A' }}</small>
                        </td>
                        <td>
                            @if($item->status_verifikasi === 'VERIFIED')
                                <span class="badge bg-success" style="font-size: 0.75rem;">✓ Verified</span>
                            @elseif($item->status_verifikasi === 'REJECTED')
                                <span class="badge bg-danger" style="font-size: 0.75rem;">✗ Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark" style="font-size: 0.75rem;">⏳ Pending</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $item->created_at->format('d M Y') }}</small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ $item->file_url }}" target="_blank" class="btn btn-outline-info" title="Lihat File">
                                    <i class="fas fa-file-download"></i>
                                </a>
                                <a href="{{ route('admin.berkas.pendaftar', $item->pendaftar->id) }}" class="btn btn-outline-primary" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-inbox"></i> Tidak ada dokumen
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($berkas->hasPages())
        <div class="card-footer bg-light d-flex justify-content-center">
            {{ $berkas->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
