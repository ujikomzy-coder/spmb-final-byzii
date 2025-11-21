<div class="space-y-6">
    <!-- Basic Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-400 mb-1">Nomor Pendaftaran</label>
            <p class="text-white font-mono">{{ $siswa->nomor_pendaftaran }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-400 mb-1">Status</label>
            <span class="px-3 py-1 rounded-full text-xs font-medium
                @if($siswa->status === 'LULUS') bg-green-500/20 text-green-300
                @elseif($siswa->status === 'PAID') bg-blue-500/20 text-blue-300
                @elseif($siswa->status === 'ADM_PASS') bg-purple-500/20 text-purple-300
                @elseif($siswa->status === 'SUBMIT') bg-yellow-500/20 text-yellow-300
                @else bg-red-500/20 text-red-300
                @endif">
                {{ $siswa->status }}
            </span>
        </div>
    </div>

    <!-- User Info -->
    <div class="border-t border-gray-700 pt-3">
        <h4 class="text-base font-semibold text-white mb-2">Informasi Akun</h4>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1">Nama</label>
                <p class="text-white text-sm">{{ $siswa->user->name ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1">Email</label>
                <p class="text-white text-sm">{{ $siswa->user->email ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Academic Info -->
    <div class="border-t border-gray-700 pt-4">
        <h4 class="text-lg font-semibold text-white mb-3">Informasi Akademik</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Jurusan Pilihan</label>
                <p class="text-white">{{ $siswa->jurusan->nama_jurusan ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Nilai Rata-rata</label>
                <p class="text-white">{{ $siswa->nilai_rata ?? '-' }}</p>
            </div>
        </div>
    </div>

    @if($siswa->dataSiswa)
    <!-- Personal Data -->
    <div class="border-t border-gray-700 pt-4">
        <h4 class="text-lg font-semibold text-white mb-3">Data Pribadi</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Nama Lengkap</label>
                <p class="text-white">{{ $siswa->dataSiswa->nama_lengkap ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">NISN</label>
                <p class="text-white">{{ $siswa->dataSiswa->nisn ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Jenis Kelamin</label>
                <p class="text-white">{{ $siswa->dataSiswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Tanggal Lahir</label>
                <p class="text-white">{{ $siswa->dataSiswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->dataSiswa->tanggal_lahir)->format('d F Y') : '-' }}</p>
            </div>
        </div>
    </div>
    @endif

    @if($siswa->asalSekolah)
    <!-- School Data -->
    <div class="border-t border-gray-700 pt-4">
        <h4 class="text-lg font-semibold text-white mb-3">Asal Sekolah</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Nama Sekolah</label>
                <p class="text-white">{{ $siswa->asalSekolah->nama_sekolah ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">NPSN</label>
                <p class="text-white">{{ $siswa->asalSekolah->npsn ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Tahun Lulus</label>
                <p class="text-white">{{ $siswa->asalSekolah->tahun_lulus ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Nilai UN</label>
                <p class="text-white">{{ $siswa->asalSekolah->nilai_un ?? '-' }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Timestamps -->
    <div class="border-t border-gray-700 pt-4">
        <h4 class="text-lg font-semibold text-white mb-3">Informasi Waktu</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Tanggal Daftar</label>
                <p class="text-white">{{ $siswa->created_at->format('d F Y, H:i') }} WIB</p>
            </div>
            @if($siswa->tanggal_submit)
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Tanggal Submit</label>
                <p class="text-white">{{ $siswa->tanggal_submit->format('d F Y, H:i') }} WIB</p>
            </div>
            @endif
        </div>
    </div>
</div>