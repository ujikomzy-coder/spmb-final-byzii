@extends('layouts.admin')

@section('page-title', 'Verifikasi Pendaftaran')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl shadow-xl p-8 text-white animate-fade-in-up">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold mb-2">Verifikasi Administrasi</h2>
                <p class="text-blue-100 text-lg">Verifikasi kelengkapan berkas dan data pendaftar</p>
            </div>
            <div class="hidden md:block">
                <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 animate-fade-in-up" style="animation-delay: 0.1s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Menunggu Verifikasi</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $pendaftar->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 animate-fade-in-up" style="animation-delay: 0.2s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Diverifikasi Hari Ini</p>
                    <p class="text-3xl font-bold text-green-600">{{ $verifiedToday ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 animate-fade-in-up" style="animation-delay: 0.3s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Ditolak</p>
                    <p class="text-3xl font-bold text-red-600">{{ $rejectedTotal ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-times text-red-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 animate-fade-in-up" style="animation-delay: 0.4s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Rata-rata Waktu</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $avgTime ?? 0 }} <span class="text-lg">min</span></p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-stopwatch text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in-up" style="animation-delay: 0.5s;">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Daftar Pendaftar</h3>
                    <p class="text-gray-600 mt-1">Kelola verifikasi administrasi pendaftar</p>
                </div>
                <div class="flex space-x-3">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                        <i class="fas fa-download mr-2"></i>Export
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pendaftar</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jurusan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Berkas</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Daftar</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pendaftar as $p)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($p->user && $p->user->profile_photo)
                                    <img src="{{ asset('storage/' . $p->user->profile_photo) }}" 
                                         alt="Profile" 
                                         class="w-10 h-10 rounded-full object-cover mr-4 cursor-pointer hover:opacity-80 transition-opacity"
                                         onclick="showPhotoModal('{{ asset('storage/' . $p->user->profile_photo) }}', '{{ $p->user->name }}')">
                                @else
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold mr-4">
                                        @if($p->user && $p->user->name)
                                            {{ strtoupper(substr($p->user->name, 0, 1)) }}
                                        @else
                                            U
                                        @endif
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">
                                        @if($p->user && $p->user->name)
                                            {{ $p->user->name }}
                                        @else
                                            Nama tidak tersedia
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        @if($p->nomor_pendaftaran)
                                            {{ $p->nomor_pendaftaran }}
                                        @else
                                            No. pendaftaran tidak tersedia
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                @if($p->jurusan && $p->jurusan->nama_jurusan)
                                    {{ $p->jurusan->nama_jurusan }}
                                @else
                                    Jurusan tidak tersedia
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">
                                @if($p->jurusan && $p->jurusan->kode_jurusan)
                                    {{ $p->jurusan->kode_jurusan }}
                                @else
                                    Kode tidak tersedia
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center cursor-pointer hover:bg-blue-50 p-2 rounded-lg transition-colors" onclick="showBerkasModal({{ $p->id }})">
                                <span class="text-sm text-gray-900 mr-2">
                                    @if($p->berkasPendaftar)
                                        {{ $p->berkasPendaftar->count() }} berkas
                                    @else
                                        Tidak ada berkas
                                    @endif
                                </span>
                                @if($p->berkasPendaftar && $p->berkasPendaftar->count() >= 5)
                                    <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Lengkap</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Kurang</span>
                                @endif
                                <i class="fas fa-eye ml-2 text-gray-400"></i>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($p->created_at)
                                {{ $p->created_at->format('d M Y') }}
                            @else
                                Tanggal tidak tersedia
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">

                            <button onclick="approvePendaftar({{ $p->id }})"
                                    class="inline-flex items-center px-3 py-1 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                                <i class="fas fa-check mr-1"></i>Terima
                            </button>

                            <button onclick="showRejectModal({{ $p->id }})"
                                    class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                                <i class="fas fa-times mr-1"></i>Tolak
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-4"></i>
                                <p class="text-lg font-medium">Tidak ada data</p>
                                <p class="text-sm">Belum ada pendaftar yang perlu diverifikasi</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendaftar->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $pendaftar->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Photo Modal -->
<div id="photoModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50" onclick="hidePhotoModal()">
    <div class="bg-white rounded-2xl p-6 max-w-lg w-full mx-4 animate-scale-in" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-4">
            <h3 id="photoModalTitle" class="text-xl font-bold text-gray-900">Foto Profil</h3>
            <button onclick="hidePhotoModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="text-center">
            <img id="photoModalImage" src="" alt="Profile" class="w-full max-w-sm mx-auto rounded-lg shadow-lg">
        </div>
    </div>
</div>

<!-- Berkas Modal -->
<div id="berkasModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4" onclick="hideBerkasModal()">
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden animate-scale-in" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Detail Pendaftar & Berkas</h3>
            <button onclick="hideBerkasModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="overflow-y-auto max-h-[calc(90vh-80px)]">
            <div id="berkasModalContent" class="p-6">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 animate-scale-in">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Tolak Pendaftar</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <input type="hidden" name="status" value="ADM_REJECT">

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                <textarea name="catatan" required rows="4"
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
function showPhotoModal(photoUrl, userName) {
    const modal = document.getElementById('photoModal');
    const image = document.getElementById('photoModalImage');
    const title = document.getElementById('photoModalTitle');
    
    image.src = photoUrl;
    title.textContent = `Foto Profil - ${userName}`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function hidePhotoModal() {
    const modal = document.getElementById('photoModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function showBerkasModal(pendaftarId) {
    const modal = document.getElementById('berkasModal');
    const content = document.getElementById('berkasModalContent');
    
    content.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner animate-spin text-2xl text-blue-600"></i><p class="mt-2">Memuat data...</p></div>';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    console.log('Fetching data for pendaftar ID:', pendaftarId);
    
    fetch(`/admin/pendaftar/${pendaftarId}/detail`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                content.innerHTML = data.html;
            } else {
                content.innerHTML = '<div class="text-center py-8 text-red-600"><i class="fas fa-exclamation-triangle text-2xl"></i><p class="mt-2">Gagal memuat data: ' + (data.message || 'Unknown error') + '</p></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            content.innerHTML = '<div class="text-center py-8 text-red-600"><i class="fas fa-exclamation-triangle text-2xl"></i><p class="mt-2">Terjadi kesalahan: ' + error.message + '</p></div>';
        });
}

function hideBerkasModal() {
    const modal = document.getElementById('berkasModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function approvePendaftar(pendaftarId) {
    if (confirm('Terima pendaftar ini?')) {
        fetch(`/admin/verifikasi/${pendaftarId}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Pendaftar berhasil diterima!', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showNotification(data.message || 'Terjadi kesalahan', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan jaringan', 'error');
        });
    }
}

function showRejectModal(pendaftarId) {
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');

    form.action = `/admin/verifikasi/${pendaftarId}/reject`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function hideRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('rejectForm').reset();
}

// Handle reject form submission
document.getElementById('rejectForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner animate-spin mr-1"></i>Memproses...';
    submitBtn.disabled = true;
    
    fetch(this.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            hideRejectModal();
            showNotification('Pendaftar berhasil ditolak!', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification(data.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan jaringan', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Close modal when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideRejectModal();
    }
});

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500'
    };
    
    notification.className = `fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : 'info'}-circle mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>
@endpush
@endsection