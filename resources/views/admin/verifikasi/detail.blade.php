@extends('layouts.admin')

@section('page-title', 'Detail Pendaftar')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl shadow-xl p-8 text-white animate-fade-in-up">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold mb-2">Detail Pendaftar</h2>
                <p class="text-indigo-100 text-lg">{{ $pendaftar->user->name }} - {{ $pendaftar->nomor_pendaftaran }}</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ url()->previous() }}" 
                   class="px-6 py-3 bg-white/20 text-white rounded-xl hover:bg-white/30 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button class="px-6 py-3 bg-white text-indigo-600 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                    <i class="fas fa-print mr-2"></i>Cetak
                </button>
            </div>
        </div>
    </div>

    <!-- Status Timeline -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 animate-fade-in-up" style="animation-delay: 0.2s;">
        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-route mr-3 text-blue-500"></i>
            Status Pendaftaran
        </h3>
        
        <div class="relative">
            <!-- Progress Line -->
            <div class="absolute top-8 left-0 right-0 h-1 bg-gray-200 rounded-full">
                <div class="h-full bg-gradient-to-r from-blue-500 to-purple-500 rounded-full transition-all duration-1000 ease-out" 
                     style="width: {{ 
                        $pendaftar->status == 'SUBMIT' ? '25%' : 
                        ($pendaftar->status == 'ADM_PASS' ? '50%' : 
                        ($pendaftar->status == 'ADM_REJECT' ? '50%' : 
                        ($pendaftar->status == 'PAID' ? '75%' : '100%'))) 
                     }}"></div>
            </div>
            
            <!-- Timeline Steps -->
            <div class="relative flex justify-between">
                <!-- Step 1: Submit -->
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full {{ $pendaftar->status != 'SUBMIT' ? 'bg-gradient-to-r from-green-500 to-green-600' : 'bg-gradient-to-r from-blue-500 to-blue-600' }} flex items-center justify-center text-white font-bold mb-4 shadow-lg">
                        @if($pendaftar->status != 'SUBMIT')
                            <i class="fas fa-check text-2xl"></i>
                        @else
                            <span class="text-xl">1</span>
                        @endif
                    </div>
                    <div class="text-center">
                        <h4 class="font-semibold text-gray-800 mb-1">Submit Berkas</h4>
                        <p class="text-sm text-gray-500">{{ $pendaftar->created_at->format('d M Y') }}</p>
                    </div>
                </div>
                
                <!-- Step 2: Verifikasi -->
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full {{ in_array($pendaftar->status, ['ADM_PASS', 'PAID', 'LULUS', 'TIDAK_LULUS']) ? 'bg-gradient-to-r from-green-500 to-green-600' : ($pendaftar->status == 'ADM_REJECT' ? 'bg-gradient-to-r from-red-500 to-red-600' : 'bg-gray-300') }} flex items-center justify-center text-white font-bold mb-4 shadow-lg">
                        @if(in_array($pendaftar->status, ['ADM_PASS', 'PAID', 'LULUS', 'TIDAK_LULUS']))
                            <i class="fas fa-check text-2xl"></i>
                        @elseif($pendaftar->status == 'ADM_REJECT')
                            <i class="fas fa-times text-2xl"></i>
                        @else
                            <span class="text-xl">2</span>
                        @endif
                    </div>
                    <div class="text-center">
                        <h4 class="font-semibold text-gray-800 mb-1">Verifikasi Admin</h4>
                        <p class="text-sm text-gray-500">
                            @if(in_array($pendaftar->status, ['ADM_PASS', 'PAID', 'LULUS', 'TIDAK_LULUS']))
                                Diterima
                            @elseif($pendaftar->status == 'ADM_REJECT')
                                Ditolak
                            @else
                                Menunggu
                            @endif
                        </p>
                    </div>
                </div>
                
                <!-- Step 3: Pembayaran -->
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full {{ in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS']) ? 'bg-gradient-to-r from-yellow-500 to-yellow-600' : 'bg-gray-300' }} flex items-center justify-center text-white font-bold mb-4 shadow-lg">
                        @if(in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS']))
                            <i class="fas fa-check text-2xl"></i>
                        @else
                            <span class="text-xl">3</span>
                        @endif
                    </div>
                    <div class="text-center">
                        <h4 class="font-semibold text-gray-800 mb-1">Pembayaran</h4>
                        <p class="text-sm text-gray-500">{{ in_array($pendaftar->status, ['PAID', 'LULUS', 'TIDAK_LULUS']) ? 'Lunas' : 'Menunggu' }}</p>
                    </div>
                </div>
                
                <!-- Step 4: Hasil -->
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full {{ $pendaftar->status == 'LULUS' ? 'bg-gradient-to-r from-green-600 to-green-700' : ($pendaftar->status == 'TIDAK_LULUS' ? 'bg-gradient-to-r from-red-600 to-red-700' : 'bg-gray-300') }} flex items-center justify-center text-white font-bold mb-4 shadow-lg">
                        @if($pendaftar->status == 'LULUS')
                            <i class="fas fa-trophy text-2xl"></i>
                        @elseif($pendaftar->status == 'TIDAK_LULUS')
                            <i class="fas fa-times text-2xl"></i>
                        @else
                            <span class="text-xl">4</span>
                        @endif
                    </div>
                    <div class="text-center">
                        <h4 class="font-semibold text-gray-800 mb-1">Hasil Akhir</h4>
                        <p class="text-sm text-gray-500">
                            @if($pendaftar->status == 'LULUS')
                                Diterima
                            @elseif($pendaftar->status == 'TIDAK_LULUS')
                                Tidak Diterima
                            @else
                                Menunggu
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Data -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Data Siswa -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in-up" style="animation-delay: 0.4s;">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-user mr-3"></i>
                        Data Siswa
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">Nama Lengkap</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->dataSiswa->nama_lengkap }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">NISN</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->dataSiswa->nisn }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">NIK</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->dataSiswa->nik }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">Jenis Kelamin</label>
                            <p class="text-lg font-semibold text-gray-900">
                                <i class="fas {{ $pendaftar->dataSiswa->jenis_kelamin == 'L' ? 'fa-mars text-blue-500' : 'fa-venus text-pink-500' }} mr-2"></i>
                                {{ $pendaftar->dataSiswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">Tempat, Tanggal Lahir</label>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ $pendaftar->dataSiswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftar->dataSiswa->tanggal_lahir)->format('d F Y') }}
                            </p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">No HP</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->dataSiswa->no_hp }}</p>
                        </div>
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-medium text-gray-500">Alamat</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->dataSiswa->alamat }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Orang Tua -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in-up" style="animation-delay: 0.6s;">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-users mr-3"></i>
                        Data Orang Tua
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Data Ayah -->
                        <div>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-male mr-2 text-blue-500"></i>Data Ayah
                            </h4>
                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">Nama</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->nama_ayah }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">NIK</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->nik_ayah }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">Pekerjaan</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->pekerjaan_ayah }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">Penghasilan</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->penghasilan_ayah }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">No HP</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->no_hp_ayah }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Data Ibu -->
                        <div>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-female mr-2 text-pink-500"></i>Data Ibu
                            </h4>
                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">Nama</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->nama_ibu }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">NIK</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->nik_ibu }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">Pekerjaan</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->pekerjaan_ibu }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">Penghasilan</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->penghasilan_ibu }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-medium text-gray-500">No HP</label>
                                    <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->no_hp_ibu }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-gray-500">Alamat Orang Tua</label>
                            <p class="font-semibold text-gray-900">{{ $pendaftar->dataOrtu->alamat }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Asal Sekolah -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in-up" style="animation-delay: 0.8s;">
                <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-6">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-school mr-3"></i>
                        Asal Sekolah
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">Nama Sekolah</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->asalSekolah->nama_sekolah }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">NPSN</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->asalSekolah->npsn }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">No Ijazah</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->asalSekolah->no_ijazah }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">No SKHUN</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->asalSekolah->no_skhun }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">Nilai UN</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->asalSekolah->nilai_un }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">Nilai Rata-rata</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->asalSekolah->nilai_rata }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-500">Tahun Lulus</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->asalSekolah->tahun_lulus }}</p>
                        </div>
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-medium text-gray-500">Alamat Sekolah</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $pendaftar->asalSekolah->alamat_sekolah }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Info & Actions -->
        <div class="space-y-8">
            <!-- Quick Info -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 animate-fade-in-up" style="animation-delay: 1s;">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                    Informasi Cepat
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">No. Pendaftaran</span>
                        <span class="font-bold text-blue-600">{{ $pendaftar->nomor_pendaftaran }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Jurusan</span>
                        <span class="font-bold text-purple-600">{{ $pendaftar->jurusan->kode_jurusan }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Nilai Rata-rata</span>
                        <span class="font-bold text-green-600">{{ $pendaftar->nilai_rata }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Status</span>
                        <span class="px-2 py-1 rounded-full text-xs font-medium 
                            {{ $pendaftar->status == 'SUBMIT' ? 'bg-blue-100 text-blue-800' : 
                               ($pendaftar->status == 'ADM_PASS' ? 'bg-green-100 text-green-800' : 
                               ($pendaftar->status == 'ADM_REJECT' ? 'bg-red-100 text-red-800' : 
                               ($pendaftar->status == 'PAID' ? 'bg-yellow-100 text-yellow-800' : 
                               ($pendaftar->status == 'LULUS' ? 'bg-green-600 text-white' : 
                               'bg-red-600 text-white')))) }}">
                            {{ $pendaftar->status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Berkas -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 animate-fade-in-up" style="animation-delay: 1.2s;">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-folder-open mr-2 text-orange-500"></i>
                    Berkas Pendaftaran
                </h3>
                <div class="space-y-3">
                    @foreach($pendaftar->berkas as $berkas)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-file-alt text-blue-600 text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ $berkas->jenis }}</span>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $berkas->valid ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $berkas->valid ? 'Valid' : 'Pending' }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Actions -->
            @if($pendaftar->status == 'SUBMIT')
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 animate-fade-in-up" style="animation-delay: 1.4s;">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-cogs mr-2 text-purple-500"></i>
                    Aksi Verifikasi
                </h3>
                <div class="space-y-3">
                    <form method="POST" action="{{ route('admin.verifikasi.administrasi.update', $pendaftar->id) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="ADM_PASS">
                        <button type="submit" 
                                class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 font-semibold"
                                onclick="return confirm('Terima pendaftar ini?')">
                            <i class="fas fa-check mr-2"></i>Terima Pendaftar
                        </button>
                    </form>
                    
                    <button onclick="showRejectModal()" 
                            class="w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 font-semibold">
                        <i class="fas fa-times mr-2"></i>Tolak Pendaftar
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if($pendaftar->status == 'SUBMIT')
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 animate-scale-in">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Tolak Pendaftar</h3>
        <form method="POST" action="{{ route('admin.verifikasi.administrasi.update', $pendaftar->id) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="ADM_REJECT">
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                <textarea name="catatan_penolakan" required rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                          placeholder="Masukkan alasan penolakan..."></textarea>
            </div>
            
            <div class="flex space-x-3">
                <button type="button" onclick="hideRejectModal()" 
                        class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                    Batal
                </button>
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                    Tolak
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function hideRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Close modal when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideRejectModal();
    }
});
</script>
@endpush
@endif
@endsection