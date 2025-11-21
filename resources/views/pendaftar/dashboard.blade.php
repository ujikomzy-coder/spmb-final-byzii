@extends('layouts.app')

@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pendaftar-galaxy.css') }}">
@endpush

@push('scripts')
    <script defer src="{{ asset('js/pendaftar-galaxy.js') }}"></script>
@endpush

@section('content')
<div class="pendaftar-galaxy-scope">
    <!-- Background aurora layers and particles (non-interactive elements) -->
    <canvas id="galaxy-canvas" aria-hidden="true"></canvas>
    <div class="aurora-layer aurora-1" aria-hidden="true"></div>
    <div class="aurora-layer aurora-2" aria-hidden="true"></div>
    <div class="aurora-layer aurora-3" aria-hidden="true"></div>

    <div class="min-h-screen bg-gray-50 py-6">
        <div class="max-w-6xl mx-auto px-4">
        
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif
        
        @if(session('warning'))
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            </div>
        @endif
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard Pendaftar</h1>
                    <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}</p>
                    @if($notifications && $notifications->count() > 0)
                        <div class="mt-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-bell mr-1"></i>
                                {{ $notifications->count() }} notifikasi baru
                            </span>
                        </div>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">{{ now()->format('d F Y') }}</p>
                    <p class="text-sm text-gray-500">{{ now()->format('H:i') }} WIB</p>
                    @if($pendaftar)
                        <div class="mt-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                @if($pendaftar->status === 'SUBMIT') bg-yellow-100 text-yellow-800
                                @elseif($pendaftar->status === 'ADM_APPROVE') bg-green-100 text-green-800
                                @elseif($pendaftar->status === 'PAID') bg-blue-100 text-blue-800
                                @elseif($pendaftar->status === 'LULUS') bg-green-100 text-green-800
                                @elseif($pendaftar->status === 'TIDAK_LULUS') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $pendaftar->nomor_pendaftaran }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status Card -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Status Pendaftaran</h2>
            
            @if(!$pendaftar)
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-edit text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Mendaftar</h3>
                    <p class="text-gray-600 mb-4">Silakan lengkapi formulir pendaftaran untuk memulai</p>
                    <a href="{{ route('pendaftar.daftar') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-rocket mr-2"></i>
                        Mulai Pendaftaran
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Nomor Pendaftaran</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $pendaftar->nomor_pendaftaran }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Jurusan</div>
                        <div class="text-lg font-semibold text-gray-900">
                            {{ $pendaftar->jurusan ? $pendaftar->jurusan->nama_jurusan : '-' }}
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Status</div>
                        <div class="text-lg font-semibold">
                            @switch($pendaftar->status)
                                @case('SUBMIT')
                                    <span class="text-yellow-600">Menunggu Verifikasi</span>
                                    @break
                                @case('ADM_APPROVE')
                                    <span class="text-green-600">ADM_APPROVE</span>
                                    @break

                                @case('ADM_REJECT')
                                    <span class="text-red-600">Ditolak</span>
                                    @break
                                @case('PAID')
                                    <span class="text-blue-600">Pembayaran Lunas</span>
                                    @break
                                @case('LULUS')
                                    <span class="text-green-600">Diterima</span>
                                    @break
                                @case('TIDAK_LULUS')
                                    <span class="text-red-600">Tidak Diterima</span>
                                    @break
                                @default
                                    <span class="text-gray-600">{{ $pendaftar->status }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>

                <!-- Progress Steps -->
                @php
                    $isPaymentVerified = $pembayaran && $pembayaran->status_pembayaran === 'VERIFIED';
                @endphp
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ in_array($pendaftar->status, ['SUBMIT', 'ADM_APPROVE', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-sm font-medium">
                            1
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-900">Submit</div>
                    </div>
                    <div class="flex-1 h-1 mx-4 {{ in_array($pendaftar->status, ['ADM_APPROVE', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ in_array($pendaftar->status, ['ADM_APPROVE', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-sm font-medium">
                            2
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-900">Verifikasi</div>
                    </div>
                    <div class="flex-1 h-1 mx-4 {{ ($isPaymentVerified || in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS'])) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ ($isPaymentVerified || in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS'])) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-sm font-medium">
                            3
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-900">Pembayaran</div>
                    </div>
                    <div class="flex-1 h-1 mx-4 {{ in_array($pendaftar->status, ['LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ in_array($pendaftar->status, ['LULUS', 'TIDAK_LULUS']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-sm font-medium">
                            4
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-900">Hasil</div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-3">
                    @if($pendaftar->status == 'ADM_REJECT')
                        <a href="{{ route('pendaftar.daftar') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-redo mr-2"></i>
                            Daftar Ulang
                        </a>
                    @endif
                    
                    @if($pendaftar->status == 'ADM_APPROVE')
                        @if(!$pembayaran || $pembayaran->status_pembayaran === 'PENDING')
                            <a href="{{ route('pendaftar.pembayaran.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                <i class="fas fa-credit-card mr-2"></i>
                                Lanjut ke Pembayaran
                            </a>
                        @elseif($pembayaran->status_pembayaran === 'REJECTED')
                            <a href="{{ route('pendaftar.pembayaran.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                <i class="fas fa-upload mr-2"></i>
                                Upload Ulang Bukti
                            </a>
                        @elseif($pembayaran->status_pembayaran === 'VERIFIED')
                            <div class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-lg">
                                <i class="fas fa-check-circle mr-2"></i>
                                Pembayaran ADM_APPROVE
                            </div>
                        @endif
                    @endif
                    
                    @if($pendaftar->status == 'PAID')
                        <div class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 rounded-lg">
                            <i class="fas fa-check-double mr-2"></i>
                            Pembayaran Lunas - Menunggu Pengumuman
                        </div>
                    @endif
                    
                    @if($pendaftar->status == 'LULUS')
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 w-full">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-trophy text-green-600 text-xl mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-green-900">🎉 Selamat! Anda Diterima Sebagai Siswa Baru</h4>
                                        <p class="text-green-700 text-sm mt-1">
                                            {{ $pendaftar->keterangan_penerimaan ?? 'Selamat! Anda telah diterima sebagai siswa baru SMK Bakti Nusantara 666.' }}
                                        </p>
                                        <p class="text-green-600 text-xs mt-2 font-medium">
                                            <i class="fas fa-calendar mr-1"></i>
                                            Silakan tunggu informasi selanjutnya mengenai daftar ulang
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ route('pendaftar.download-hasil') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:shadow-lg transform hover:scale-105 transition-all duration-300 ml-4">
                                    <i class="fas fa-download mr-2"></i>
                                    Download PDF
                                </a>
                            </div>
                        </div>
                    @endif
                    
                    @if($pendaftar->status == 'TIDAK_LULUS')
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 w-full">
                            <div class="flex items-center">
                                <i class="fas fa-times-circle text-red-600 text-xl mr-3"></i>
                                <div>
                                    <h4 class="font-medium text-red-900">Pemberitahuan Hasil Seleksi</h4>
                                    <p class="text-red-700 text-sm mt-1">
                                        {{ $pendaftar->keterangan_penerimaan ?? 'Mohon maaf, Anda belum dapat diterima pada periode ini.' }}
                                    </p>
                                    <p class="text-red-600 text-xs mt-2 font-medium">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Terima kasih atas partisipasi Anda
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Payment Status -->
        @if($pendaftar && (in_array($pendaftar->status, ['ADM_APPROVE', 'PAID']) || ($pembayaran && in_array($pembayaran->status_pembayaran, ['PENDING', 'MENUNGGU_VERIFIKASI', 'VERIFIED', 'REJECTED']))))
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Pembayaran</h3>
            
            @if($pembayaran)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Kode Invoice</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $pembayaran->kode_invoice }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Jumlah</div>
                        <div class="text-lg font-semibold text-green-600">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Status Pembayaran</div>
                        <div class="text-lg font-semibold">
                            @switch($pembayaran->status_pembayaran)
                                @case('PENDING')
                                    <span class="text-yellow-600">Belum Bayar</span>
                                    @break
                                @case('MENUNGGU_VERIFIKASI')
                                    <span class="text-blue-600">Menunggu Verifikasi</span>
                                    @break
                                @case('VERIFIED')
                                    <span class="text-green-600">ADM_APPROVE</span>
                                    @break
                                @case('REJECTED')
                                    <span class="text-red-600">Ditolak</span>
                                    @break
                                @default
                                    <span class="text-gray-600">{{ $pembayaran->status_pembayaran }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>
                
                @if($pembayaran->status_pembayaran === 'VERIFIED')
                    <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-2"></i>
                            <span class="text-green-800 font-medium">Pembayaran telah diverifikasi. Menunggu pengumuman hasil seleksi.</span>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'REJECTED')
                    <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-times-circle text-red-600 mr-2"></i>
                                <span class="text-red-800 font-medium">Pembayaran ditolak. Silakan upload ulang bukti pembayaran.</span>
                            </div>
                            <a href="{{ route('pendaftar.pembayaran.index') }}" class="text-red-600 hover:text-red-800 font-medium">
                                Upload Ulang
                            </a>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'MENUNGGU_VERIFIKASI')
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-blue-600 mr-2"></i>
                            <span class="text-blue-800 font-medium">Bukti pembayaran sedang diverifikasi admin.</span>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'PENDING')
                    <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                                <span class="text-yellow-800 font-medium">Silakan upload bukti pembayaran Anda.</span>
                            </div>
                            <a href="{{ route('pendaftar.pembayaran.index') }}" class="text-yellow-600 hover:text-yellow-800 font-medium">
                                Upload Sekarang
                            </a>
                        </div>
                    </div>
                @endif
                
                @if($pendaftar->status === 'PAID')
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-double text-blue-600 mr-2"></i>
                            <span class="text-blue-800 font-medium">Pembayaran telah lunas. Menunggu pengumuman hasil seleksi.</span>
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-6">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-credit-card text-blue-600 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Siap untuk Pembayaran</h4>
                    <p class="text-gray-600 mb-4">Pendaftaran Anda telah diverifikasi. Silakan lanjutkan ke pembayaran.</p>
                    <a href="{{ route('pendaftar.pembayaran.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-credit-card mr-2"></i>
                        Lanjut ke Pembayaran
                    </a>
                </div>
            @endif
        </div>
        @endif

        <!-- Notifications -->
        @if($notifications && $notifications->count() > 0)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Notifikasi Terbaru</h3>
            <div class="space-y-3">
                @foreach($notifications as $notif)
                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0 mr-3">
                            @if($notif->tipe_notifikasi === 'PAYMENT')
                                <i class="fas fa-credit-card text-green-600"></i>
                            @elseif($notif->tipe_notifikasi === 'VERIFICATION')
                                <i class="fas fa-check-circle text-blue-600"></i>
                            @elseif($notif->tipe_notifikasi === 'SUCCESS')
                                <i class="fas fa-check-circle text-green-600"></i>
                            @elseif($notif->tipe_notifikasi === 'WARNING')
                                <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                            @else
                                <i class="fas fa-info-circle text-gray-600"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900">{{ $notif->judul ?? 'Notifikasi' }}</h4>
                            <p class="text-sm text-gray-600 mt-1">{{ $notif->pesan ?? 'Tidak ada pesan' }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                @if($notif->created_at)
                                    {{ $notif->created_at->diffForHumans() }}
                                @else
                                    Waktu tidak diketahui
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('pendaftar.notification.list') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Lihat Semua Notifikasi
                </a>
            </div>
        </div>
        @endif

        <!-- Data Summary -->
        @if($pendaftar)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Personal Data -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Pribadi</h3>
                @if($dataSiswa)
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama Lengkap</span>
                            <span class="font-medium">{{ $dataSiswa->nama_lengkap }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">NISN</span>
                            <span class="font-medium">{{ $dataSiswa->nisn }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jenis Kelamin</span>
                            <span class="font-medium">{{ $dataSiswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Lahir</span>
                            <span class="font-medium">
                                @if($dataSiswa->tanggal_lahir)
                                    {{ \Carbon\Carbon::parse($dataSiswa->tanggal_lahir)->format('d F Y') }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500">Data belum lengkap</p>
                @endif
            </div>

            <!-- School Data -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Asal Sekolah</h3>
                @if($asalSekolah)
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama Sekolah</span>
                            <span class="font-medium">{{ $asalSekolah->nama_sekolah ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">NPSN</span>
                            <span class="font-medium">{{ $asalSekolah->npsn ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tahun Lulus</span>
                            <span class="font-medium">{{ $asalSekolah->tahun_lulus ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nilai UN</span>
                            <span class="font-medium">{{ $asalSekolah->nilai_un ?? '-' }}</span>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500">Data belum lengkap</p>
                @endif
            </div>
        </div>

        <!-- Documents with Verification Status -->
        @include('pendaftar.partials.berkas-section')
        @endif
    </div>
</div>
</div>


<script>
// View Document
function viewDocument(id) {
    if (!id) {
        alert('ID dokumen tidak valid');
        return;
    }
    
    const url = '{{ route("pendaftar.document.view", ":id") }}'.replace(':id', id);
    const newWindow = window.open(url, '_blank');
    
    if (!newWindow) {
        alert('Popup diblokir. Silakan izinkan popup untuk melihat dokumen.');
    }
}

// Setup CSRF token for AJAX requests
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Auto refresh status every 30 seconds
let refreshInterval = setInterval(function() {
    fetch('/api/refresh-data', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken || ''
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.pendaftar && data.pendaftar.status) {
            const currentStatus = '{{ $pendaftar->status ?? "" }}';
            if (data.pendaftar.status !== currentStatus) {
                location.reload();
            }
        }
        
        // Update notification count if changed
        if (data.unread_notifications !== undefined) {
            const currentCount = {{ $notifications ? $notifications->count() : 0 }};
            if (data.unread_notifications !== currentCount) {
                location.reload();
            }
        }
    })
    .catch(error => {
        console.log('Status check failed:', error);
        // Don't spam console, reduce frequency on error
        clearInterval(refreshInterval);
        setTimeout(() => {
            refreshInterval = setInterval(arguments.callee, 60000); // Retry every minute
        }, 30000);
    });
}, 30000);

// Handle page visibility change to pause/resume refresh
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        clearInterval(refreshInterval);
    } else {
        refreshInterval = setInterval(function() {
            // Same refresh logic as above
            fetch('/api/refresh-data', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.pendaftar && data.pendaftar.status) {
                    const currentStatus = '{{ $pendaftar->status ?? "" }}';
                    if (data.pendaftar.status !== currentStatus) {
                        location.reload();
                    }
                }
            })
            .catch(error => console.log('Status check failed:', error));
        }, 30000);
    }
});
</script>
@endsection