@extends('verifikator.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Siswa</h3>
                </div>
                
                <!-- Stats Cards -->
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Siswa</span>
                                    <span class="info-box-number">{{ $stats['total_siswa'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary"><i class="fas fa-male"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Laki-laki</span>
                                    <span class="info-box-number">{{ $stats['laki_laki'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-pink"><i class="fas fa-female"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Perempuan</span>
                                    <span class="info-box-number">{{ $stats['perempuan'] }}</span>
                                </div>
                            </div>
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
                                    <th>Jenis Kelamin</th>
                                    <th>Jurusan</th>
                                    <th>Asal Sekolah</th>
                                    <th>Status Pembayaran</th>
                                    <th>Tanggal Diterima</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswa as $s)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $s->nomor_pendaftaran }}</td>
                                    <td>
                                        <strong>{{ $s->dataSiswa->nama_lengkap ?? '-' }}</strong><br>
                                        <small class="text-muted">{{ $s->dataSiswa->email ?? '-' }}</small>
                                    </td>
                                    <td>
                                        @if($s->dataSiswa && $s->dataSiswa->jenis_kelamin)
                                            <span class="badge {{ $s->dataSiswa->jenis_kelamin == 'L' ? 'badge-primary' : 'badge-pink' }}">
                                                {{ $s->dataSiswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $s->jurusan->nama_jurusan ?? '-' }}</td>
                                    <td>{{ $s->dataSiswa->asal_sekolah ?? '-' }}</td>
                                    <td>
                                        @php
                                            $pembayaran = $s->pembayaran()->first();
                                        @endphp
                                        @if($pembayaran)
                                            @switch($pembayaran->status_pembayaran)
                                                @case('VERIFIED')
                                                    <span class="badge badge-success">Verified</span>
                                                    @break
                                                @case('PENDING')
                                                    <span class="badge badge-warning">Pending</span>
                                                    @break
                                                @case('REJECTED')
                                                    <span class="badge badge-danger">Rejected</span>
                                                    @break
                                                @default
                                                    <span class="badge badge-secondary">{{ $pembayaran->status_pembayaran }}</span>
                                            @endswitch
                                        @else
                                            <span class="badge badge-secondary">Belum Bayar</span>
                                        @endif
                                    </td>
                                    <td>{{ $s->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">Belum ada siswa yang diterima</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $siswa->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection