@extends('layouts.admin')

@section('content')
<div class="p-8">
    <div class="mb-8">
        <h3 class="text-2xl font-bold text-white mb-2">Verifikasi Penerimaan Siswa</h3>
        <p class="text-white/60">Verifikasi final untuk menerima siswa sebagai peserta didik baru</p>
    </div>

    <div class="glass-effect rounded-2xl p-6 shadow-2xl border border-white/20">
        <div class="overflow-x-auto">
            <table class="w-full text-white text-sm">
                <thead class="border-b border-white/10">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold">No. Pendaftaran</th>
                        <th class="text-left px-4 py-3 font-semibold">Nama</th>
                        <th class="text-left px-4 py-3 font-semibold">Email</th>
                        <th class="text-left px-4 py-3 font-semibold">Jumlah Bayar</th>
                        <th class="text-left px-4 py-3 font-semibold">Tanggal Bayar</th>
                        <th class="text-left px-4 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaran as $p)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors duration-300">
                        <td class="px-4 py-3 font-mono text-sm">{{ $p->pendaftar->nomor_pendaftaran ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $p->pendaftar->user->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $p->pendaftar->user->email ?? '-' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($p->jumlah_bayar ?? 0, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $p->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3">
                            <button onclick="approveFinal({{ $p->id }})" 
                                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-300 text-sm">
                                <i class="fas fa-check mr-2"></i>Terima Siswa
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-white/60">
                            Tidak ada pembayaran yang perlu diverifikasi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pembayaran->hasPages())
        <div class="mt-6 flex justify-center">
            {{ $pembayaran->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function approveFinal(id) {
    if (confirm('Apakah Anda yakin ingin menerima siswa ini sebagai peserta didik baru?')) {
        fetch(`/admin/approve-pembayaran/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Siswa berhasil diterima sebagai peserta didik baru!');
                location.reload();
            } else {
                alert(data.message || 'Gagal memproses penerimaan siswa');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }
}
</script>
@endsection