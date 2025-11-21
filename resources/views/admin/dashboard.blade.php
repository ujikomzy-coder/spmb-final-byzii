@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4 fade-in">
    <!-- Header -->
    <div class="row mb-4 scroll-reveal">
        <div class="col-md-8">
            <h1 class="h3 font-weight-bold" style="color: var(--primary-color);">Dashboard Admin</h1>
            <p class="text-muted">Selamat datang kembali! Berikut adalah ringkasan data pendaftaran Anda.</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="text-sm text-muted">
                <i class="ri-calendar-line"></i> {{ date('l, d F Y') }}
            </div>
        </div>
    </div>

    <!-- Main Stats Cards Row 1 -->
    <div class="row mb-4 scroll-reveal">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <i class="ri-group-line fs-3 me-2" style="color: var(--primary-color);"></i>
                        <div class="text-uppercase mb-0 font-weight-bold text-xs" style="color: var(--primary-color);">Total Pendaftar</div>
                    </div>
                    <div class="h3 mb-0 font-weight-bold stat-number" data-target="{{ $stats['total_pendaftar'] }}">0</div>
                    <small class="text-muted">Seluruh pendaftar yang terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern border-left-warning h-100 py-2">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <i class="ri-time-line fs-3 me-2 text-warning"></i>
                        <div class="text-warning text-uppercase mb-0 font-weight-bold text-xs">Menunggu Verifikasi</div>
                    </div>
                    <div class="h3 mb-0 font-weight-bold stat-number" data-target="{{ $stats['pending_verifikasi'] }}">0</div>
                    <small class="text-muted">Status: SUBMIT</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern border-left-info h-100 py-2">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <i class="ri-checkbox-circle-line fs-3 me-2 text-info"></i>
                        <div class="text-info text-uppercase mb-0 font-weight-bold text-xs">Sudah Disetujui</div>
                    </div>
                    <div class="h3 mb-0 font-weight-bold stat-number" data-target="{{ $stats['sudah_disetujui'] }}">0</div>
                    <small class="text-muted">Lolos verifikasi administrasi</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <i class="ri-money-dollar-circle-line fs-3 me-2 text-success"></i>
                        <div class="text-success text-uppercase mb-0 font-weight-bold text-xs">Sudah Bayar</div>
                    </div>
                    <div class="h3 mb-0 font-weight-bold stat-number" data-target="{{ $stats['sudah_bayar'] }}">0</div>
                    <small class="text-muted">Pembayaran terverifikasi</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Row 2 -->
    <div class="row mb-4 scroll-reveal">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-danger text-uppercase mb-1 font-weight-bold text-xs">Diterima</div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['diterima'] }}</div>
                    <small class="text-muted">Peserta didik baru</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-secondary text-uppercase mb-1 font-weight-bold text-xs">Ditolak</div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['ditolak'] }}</div>
                    <small class="text-muted">Tidak memenuhi kriteria</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-success text-uppercase mb-1 font-weight-bold text-xs">Total Terbayar</div>
                    <div class="h6 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($paymentStats['total_terbayar'], 0, ',', '.') }}</div>
                    <small class="text-muted">{{ $paymentStats['pembayaran_lunas'] }} transaksi</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-warning text-uppercase mb-1 font-weight-bold text-xs">Menunggu Pembayaran</div>
                    <div class="h6 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($paymentStats['total_menunggu'], 0, ',', '.') }}</div>
                    <small class="text-muted">{{ $paymentStats['pembayaran_pending'] }} invoice</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Status Chart -->
        <div class="col-xl-6 mb-4">
            <div class="card shadow">
                <div class="card-header text-white" style="background: var(--primary-color); border-radius: 16px 16px 0 0;">
                    <h6 class="m-0 font-weight-bold"><i class="ri-pie-chart-line me-2"></i>Distribusi Pendaftar Berdasarkan Status</h6>
                </div>
                <div class="card-body" style="height: 300px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Jurusan Chart -->
        <div class="col-xl-6 mb-4">
            <div class="card shadow">
                <div class="card-header text-white" style="background: var(--primary-color); border-radius: 16px 16px 0 0;">
                    <h6 class="m-0 font-weight-bold"><i class="ri-bar-chart-line me-2"></i>Pendaftar Per Jurusan</h6>
                </div>
                <div class="card-body" style="height: 300px;">
                    <canvas id="jurusanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Document Stats -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header text-white" style="background: var(--primary-color); border-radius: 16px 16px 0 0;">
                    <h6 class="m-0 font-weight-bold"><i class="ri-file-check-line me-2"></i>Status Verifikasi Dokumen</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 font-weight-bold text-primary">{{ $berkasStats['total_dokumen'] }}</div>
                                <small class="text-muted">Total Dokumen</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 font-weight-bold text-success">{{ $berkasStats['terverifikasi'] }}</div>
                                <small class="text-muted">Terverifikasi</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 font-weight-bold text-warning">{{ $berkasStats['menunggu'] }}</div>
                                <small class="text-muted">Menunggu</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 font-weight-bold text-danger">{{ $berkasStats['ditolak'] }}</div>
                                <small class="text-muted">Ditolak</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Tables Row -->
    <div class="row">
        <!-- Pending Approvals -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background: var(--accent-color); border-radius: 16px 16px 0 0;">
                    <h6 class="m-0 font-weight-bold">
                        <i class="ri-time-line"></i> Menunggu Persetujuan ({{ count($pendingApprovals) }})
                    </h6>
                    <a href="{{ route('admin.pendaftar.index', ['status' => 'SUBMIT']) }}" class="btn btn-sm btn-light">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    @forelse($pendingApprovals as $pendaftar)
                    <div class="border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">{{ $pendaftar->dataSiswa?->nama_lengkap }}</h6>
                            <small class="text-muted">
                                {{ $pendaftar->nomor_pendaftaran }} • {{ $pendaftar->jurusan?->nama_jurusan }}
                            </small>
                        </div>
                        <a href="{{ route('admin.pendaftar.show', $pendaftar->id) }}" class="btn btn-sm btn-primary">
                            Review
                        </a>
                    </div>
                    @empty
                    <div class="p-3 text-center text-muted">
                        Tidak ada yang menunggu persetujuan
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Pending Payments -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background: #ef4444; border-radius: 16px 16px 0 0;">
                    <h6 class="m-0 font-weight-bold">
                        <i class="ri-money-dollar-circle-line"></i> Menunggu Pembayaran ({{ count($pendingPayments) }})
                    </h6>
                    <a href="{{ route('admin.pembayaran.index', ['status' => 'PENDING']) }}" class="btn btn-sm btn-light">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    @forelse($pendingPayments as $pembayaran)
                    <div class="border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">{{ $pembayaran->pendaftar->dataSiswa?->nama_lengkap }}</h6>
                            <small class="text-muted">
                                {{ $pembayaran->kode_invoice }} • 
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </small>
                        </div>
                        <a href="{{ route('admin.pembayaran.show', $pembayaran->id) }}" class="btn btn-sm btn-info">
                            Verifikasi
                        </a>
                    </div>
                    @empty
                    <div class="p-3 text-center text-muted">
                        Tidak ada pembayaran yang menunggu
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Registrations -->
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background: var(--primary-color); border-radius: 16px 16px 0 0;">
                    <h6 class="m-0 font-weight-bold">
                        <i class="ri-file-list-3-line"></i> Pendaftaran Terbaru
                    </h6>
                    <a href="{{ route('admin.pendaftar.index') }}" class="btn btn-sm btn-light">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Nomor Pendaftaran</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Status</th>
                                <th>Tanggal Submit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPendaftars as $pendaftar)
                            <tr>
                                <td>{{ $pendaftar->nomor_pendaftaran }}</td>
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
                                        <i class="ri-eye-line"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada pendaftaran
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['SUBMIT', 'ADM_APPROVE', 'PAID', 'LULUS', 'TIDAK_LULUS'],
            datasets: [{
                data: [
                    {{ $pendaftarByStatus['SUBMIT'] }},
                    {{ $pendaftarByStatus['ADM_APPROVE'] }},
                    {{ $pendaftarByStatus['PAID'] }},
                    {{ $pendaftarByStatus['LULUS'] }},
                    {{ $pendaftarByStatus['TIDAK_LULUS'] }}
                ],
                backgroundColor: [
                    '#f59e0b',
                    '#008080',
                    '#10b981',
                    '#FF6600',
                    '#6b7280'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Jurusan Distribution Chart
    const jurusanCtx = document.getElementById('jurusanChart').getContext('2d');
    new Chart(jurusanCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($pendaftarPerJurusan as $jurusan)
                    '{{ $jurusan->nama_jurusan }}',
                @endforeach
            ],
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: [
                    @foreach($pendaftarPerJurusan as $jurusan)
                        {{ $jurusan->pendaftar_count }},
                    @endforeach
                ],
                backgroundColor: '#008080'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
@endsection