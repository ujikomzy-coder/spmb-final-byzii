@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 font-weight-bold text-dark">Data Pendaftar</h1>
            <p class="text-muted">Kelola dan verifikasi data pendaftar</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center border-left-primary">
                <div class="card-body py-3">
                    <h5 class="mb-0">{{ $stats['total'] }}</h5>
                    <small class="text-muted">Total</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-left-warning">
                <div class="card-body py-3">
                    <h5 class="mb-0">{{ $stats['submit'] }}</h5>
                    <small class="text-muted">Menunggu</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-left-info">
                <div class="card-body py-3">
                    <h5 class="mb-0">{{ $stats['approved'] }}</h5>
                    <small class="text-muted">Disetujui</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-left-success">
                <div class="card-body py-3">
                    <h5 class="mb-0">{{ $stats['paid'] }}</h5>
                    <small class="text-muted">Bayar</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-left-danger">
                <div class="card-body py-3">
                    <h5 class="mb-0">{{ $stats['accepted'] }}</h5>
                    <small class="text-muted">Diterima</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-left-secondary">
                <div class="card-body py-3">
                    <h5 class="mb-0">{{ $stats['rejected'] }}</h5>
                    <small class="text-muted">Ditolak</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Filter & Pencarian</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nomor atau nama..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="all">Semua Status</option>
                        <option value="SUBMIT" {{ request('status') == 'SUBMIT' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="ADM_APPROVE" {{ request('status') == 'ADM_APPROVE' ? 'selected' : '' }}>Disetujui</option>
                        <option value="PAID" {{ request('status') == 'PAID' ? 'selected' : '' }}>Sudah Bayar</option>
                        <option value="LULUS" {{ request('status') == 'LULUS' ? 'selected' : '' }}>Diterima</option>
                        <option value="TIDAK_LULUS" {{ request('status') == 'TIDAK_LULUS' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="jurusan" class="form-select">
                        <option value="all">Semua Jurusan</option>
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" {{ request('jurusan') == $jurusan->id ? 'selected' : '' }}>
                                {{ $jurusan->nama_jurusan }}
                            </option>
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
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor Pendaftaran</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Status</th>
                        <th>Tanggal Submit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftars as $index => $pendaftar)
                    <tr>
                        <td>{{ ($pendaftars->currentPage() - 1) * 15 + $loop->iteration }}</td>
                        <td><strong>{{ $pendaftar->nomor_pendaftaran }}</strong></td>
                        <td>{{ $pendaftar->dataSiswa?->nama_lengkap }}</td>
                        <td>{{ $pendaftar->jurusan?->nama_jurusan }}</td>
                        <td>
                            @php $badge = $pendaftar->status_badge; @endphp
                            <span class="badge {{ $badge['class'] }} text-white">
                                {{ $badge['text'] }}
                            </span>
                        </td>
                        <td>{{ $pendaftar->tanggal_submit?->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.pendaftar.show', $pendaftar->id) }}" 
                               class="btn btn-sm btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($pendaftar->status == 'SUBMIT')
                                <a href="{{ route('admin.pendaftar.edit', $pendaftar->id) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada data pendaftar
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendaftars->hasPages())
        <div class="card-footer bg-light">
            {{ $pendaftars->links() }}
        </div>
        @endif
    </div>
</div>
@endsection