@extends('keuangan.layouts.app')

@section('title', 'Dashboard Keuangan')

@section('content')
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Pembayaran</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu Verifikasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['menunggu'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Terverifikasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['verified'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Ditolak</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['rejected'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-times fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Selamat Datang, Tim Keuangan!</h6>
            </div>
            <div class="card-body">
                <p>Anda dapat melakukan verifikasi pembayaran pendaftar melalui menu <strong>Verifikasi Pembayaran</strong>.</p>
                <div class="row">
                    <div class="col-md-6">
                        <h6>Tugas Keuangan:</h6>
                        <ul>
                            <li>Memverifikasi bukti pembayaran pendaftar</li>
                            <li>Menyetujui atau menolak pembayaran</li>
                            <li>Memberikan catatan/keterangan verifikasi</li>
                            <li>Memastikan keakuratan data pembayaran</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Status Pembayaran:</h6>
                        <ul>
                            <li><span class="badge badge-secondary">PENDING</span> - Belum upload bukti</li>
                            <li><span class="badge badge-warning">MENUNGGU_VERIFIKASI</span> - Perlu diverifikasi</li>
                            <li><span class="badge badge-success">VERIFIED</span> - Sudah diverifikasi</li>
                            <li><span class="badge badge-danger">REJECTED</span> - Ditolak</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection