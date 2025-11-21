@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 font-weight-bold text-dark">
                <i class="fas fa-check-square"></i> Verifikasi Pendaftaran
            </h1>
            <p class="text-muted">Proses verifikasi data pendaftar sebelum melanjutkan ke pembayaran</p>
        </div>
    </div>

    <!-- Filter & Pendaftar Menunggu Verifikasi -->
    <div class="card shadow mb-4">
        <div class="card-header bg-warning text-dark">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-hourglass-half"></i> Pendaftar Menunggu Verifikasi
            </h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="text-center p-3 bg-light rounded">
                        <h4 class="text-warning">{{ $pendingCount }}</h4>
                        <p class="mb-0 text-muted">Menunggu Verifikasi</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 bg-light rounded">
                        <h4 class="text-success">{{ $approvedCount }}</h4>
                        <p class="mb-0 text-muted">Sudah Disetujui</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 bg-light rounded">
                        <h4 class="text-danger">{{ $rejectedCount }}</h4>
                        <p class="mb-0 text-muted">Ditolak</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 bg-light rounded">
                        <h4 class="text-info">{{ $totalCount }}</h4>
                        <p class="mb-0 text-muted">Total Pendaftar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Verification Checklist -->
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-list-check"></i> Daftar Verifikasi
                    </h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Nomor Pendaftaran</th>
                                <th>Status Dokumen</th>
                                <th>Tanggal Submit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftars as $index => $pendaftar)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $pendaftar->dataSiswa?->nama_lengkap }}</strong>
                                </td>
                                <td><code>{{ $pendaftar->nomor_pendaftaran }}</code></td>
                                <td>
                                    @php
                                        $totalDocs = $pendaftar->berkasPendaftar->count();
                                        $verifiedDocs = $pendaftar->berkasPendaftar->where('status_verifikasi', 'VERIFIED')->count();
                                    @endphp
                                    <span class="badge bg-info">
                                        {{ $verifiedDocs }}/{{ $totalDocs }} terverifikasi
                                    </span>
                                </td>
                                <td>{{ $pendaftar->tanggal_submit?->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.pendaftar.show', $pendaftar->id) }}" 
                                       class="btn btn-sm btn-primary" title="Verifikasi">
                                        <i class="fas fa-search-plus"></i> Verifikasi
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox"></i> Tidak ada pendaftar yang menunggu verifikasi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Checklist Verifikasi -->
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-clipboard-list"></i> Panduan Verifikasi
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="mb-3">Langkah-langkah Verifikasi Pendaftaran:</h6>
                    <ol>
                        <li class="mb-2">
                            <strong>Cek Data Pribadi</strong>
                            <ul>
                                <li>Pastikan semua data pribadi sudah lengkap dan benar</li>
                                <li>Verifikasi foto identitas sudah jelas dan terlihat</li>
                                <li>Cek kesesuaian NIK dan NISN dengan dokumen</li>
                            </ul>
                        </li>
                        <li class="mb-2">
                            <strong>Cek Data Sekolah</strong>
                            <ul>
                                <li>Pastikan asal sekolah valid dan terdaftar</li>
                                <li>Verifikasi tahun lulus dan nilai rata-rata</li>
                                <li>Cek kelengkapan nomor ijazah dan SKHUN</li>
                            </ul>
                        </li>
                        <li class="mb-2">
                            <strong>Cek Data Orang Tua</strong>
                            <ul>
                                <li>Pastikan informasi orang tua lengkap</li>
                                <li>Verifikasi nomor kontak orang tua</li>
                                <li>Cek kelengkapan alamat orang tua</li>
                            </ul>
                        </li>
                        <li class="mb-2">
                            <strong>Verifikasi Dokumen</strong>
                            <ul>
                                <li>Pastikan semua dokumen yang diperlukan sudah diunggah</li>
                                <li>Verifikasi keaslian dan kelengkapan dokumen</li>
                                <li>Tolak dokumen yang tidak sesuai atau tidak jelas</li>
                            </ul>
                        </li>
                        <li class=\"mb-2\">
                            <strong>Pengambilan Keputusan</strong>
                            <ul>
                                <li><span class=\"badge bg-success\">Setujui</span> - Jika semua data dan dokumen lengkap dan benar</li>
                                <li><span class=\"badge bg-danger\">Tolak</span> - Jika ada data atau dokumen yang tidak sesuai</li>
                                <li>Berikan catatan/alasan penolakan yang jelas</li>
                            </ul>
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Status Verifikasi Sidebar -->
        <div class="col-md-4">
            <!-- Status Breakdown -->
            <div class="card shadow mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-chart-pie"></i> Ringkasan Status
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Menunggu Verifikasi</span>
                            <strong>{{ $pendingCount }}</strong>
                        </div>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar bg-warning" style="width: {{ $totalCount > 0 ? ($pendingCount / $totalCount) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Sudah Disetujui</span>
                            <strong>{{ $approvedCount }}</strong>
                        </div>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar bg-success" style="width: {{ $totalCount > 0 ? ($approvedCount / $totalCount) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Ditolak</span>
                            <strong>{{ $rejectedCount }}</strong>
                        </div>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar bg-danger" style="width: {{ $totalCount > 0 ? ($rejectedCount / $totalCount) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-tachometer-alt"></i> Statistik Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Approval Rate:</strong><br>
                        @php
                            $approvalRate = $totalCount > 0 ? round(($approvedCount / $totalCount) * 100, 1) : 0;
                        @endphp
                        <span class="h5">{{ $approvalRate }}%</span>
                    </p>
                    <p class="mb-2">
                        <strong>Rejection Rate:</strong><br>
                        @php
                            $rejectionRate = $totalCount > 0 ? round(($rejectedCount / $totalCount) * 100, 1) : 0;
                        @endphp
                        <span class="h5">{{ $rejectionRate }}%</span>
                    </p>
                    <p class="mb-0">
                        <strong>Pending Rate:</strong><br>
                        @php
                            $pendingRate = $totalCount > 0 ? round(($pendingCount / $totalCount) * 100, 1) : 0;
                        @endphp
                        <span class="h5">{{ $pendingRate }}%</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
