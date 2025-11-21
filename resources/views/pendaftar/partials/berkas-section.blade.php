<link rel="stylesheet" href="{{ asset('css/berkas-animation.css') }}">

<!-- Documents Section with Verification Status -->
<div class="bg-white rounded-lg shadow-sm p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Verifikasi Berkas</h3>
    
    @if($berkas && $berkas->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($berkas as $file)
                <div class="berkas-card 
                    @if($file->status_verifikasi === 'DITERIMA') berkas-diterima
                    @elseif($file->status_verifikasi === 'DITOLAK') berkas-ditolak
                    @else berkas-pending
                    @endif
                    rounded-lg p-4 relative">
                    
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center gap-2">
                            @if($file->status_verifikasi === 'DITERIMA')
                                <i class="fas fa-check-circle status-icon text-2xl"></i>
                            @elseif($file->status_verifikasi === 'DITOLAK')
                                <i class="fas fa-times-circle status-icon text-2xl"></i>
                            @else
                                <i class="fas fa-clock status-icon text-2xl text-yellow-400"></i>
                            @endif
                            
                            <div>
                                <h4 class="font-semibold text-white">{{ $file->jenis_berkas }}</h4>
                                <span class="status-badge status-badge-{{ strtolower($file->status_verifikasi === 'DITERIMA' ? 'diterima' : ($file->status_verifikasi === 'DITOLAK' ? 'ditolak' : 'pending')) }}">
                                    @if($file->status_verifikasi === 'DITERIMA')
                                        <i class="fas fa-check"></i> Diterima
                                    @elseif($file->status_verifikasi === 'DITOLAK')
                                        <i class="fas fa-times"></i> Ditolak
                                    @else
                                        <i class="fas fa-hourglass-half"></i> Pending
                                    @endif
                                </span>
                            </div>
                        </div>
                        
                        @if(str_contains($file->nama_file ?? '', '.pdf'))
                            <i class="fas fa-file-pdf text-red-400 text-xl"></i>
                        @else
                            <i class="fas fa-file-image text-blue-400 text-xl"></i>
                        @endif
                    </div>
                    
                    <p class="text-sm text-gray-300 mb-3 truncate">{{ $file->nama_file }}</p>
                    
                    @if($file->status_verifikasi === 'DITOLAK' && $file->catatan)
                        <div class="catatan-box">
                            <p class="text-xs font-semibold text-red-300 mb-1">
                                <i class="fas fa-exclamation-triangle"></i> Alasan Penolakan:
                            </p>
                            <p class="text-xs text-red-200">{{ $file->catatan }}</p>
                        </div>
                    @endif
                    
                    @if($file->status_verifikasi === 'DITERIMA' && $file->verified_at)
                        <p class="text-xs text-green-300 mt-2">
                            <i class="fas fa-check-double"></i> Diverifikasi {{ $file->verified_at->diffForHumans() }}
                        </p>
                    @endif
                    
                    <div class="flex gap-2 mt-4">
                        <button onclick="viewDocument('{{ $file->id }}')" 
                                class="flex-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-eye"></i> Lihat
                        </button>
                        
                        @if($file->status_verifikasi === 'DITOLAK')
                            <button onclick="showUploadModal('{{ $file->id }}', '{{ $file->jenis_berkas }}')" 
                                    class="flex-1 upload-ulang-btn px-3 py-2 text-white text-sm rounded-lg transition-all duration-300 flex items-center justify-center gap-2 relative z-10">
                                <i class="fas fa-upload"></i> Upload Ulang
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6 grid grid-cols-3 gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $berkas->where('status_verifikasi', 'DITERIMA')->count() }}</div>
                <div class="text-sm text-gray-600">Diterima</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $berkas->where('status_verifikasi', 'PENDING')->count() }}</div>
                <div class="text-sm text-gray-600">Pending</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-red-600">{{ $berkas->where('status_verifikasi', 'DITOLAK')->count() }}</div>
                <div class="text-sm text-gray-600">Ditolak</div>
            </div>
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Belum ada berkas yang diupload</p>
    @endif
</div>

<div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Upload Ulang Berkas</h3>
            <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="uploadForm" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="berkasId" name="berkas_id">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Berkas: <span id="jenisBerkas" class="font-bold text-blue-600"></span>
                </label>
                <input type="file" name="file" id="fileInput" accept=".pdf,.jpg,.jpeg,.png" required
                       class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                <p class="mt-1 text-xs text-gray-500">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
            </div>
            
            <div class="flex gap-3">
                <button type="button" onclick="closeUploadModal()" 
                        class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-upload mr-2"></i>Upload
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showUploadModal(berkasId, jenisBerkas) {
    document.getElementById('berkasId').value = berkasId;
    document.getElementById('jenisBerkas').textContent = jenisBerkas;
    document.getElementById('uploadModal').style.display = 'flex';
    document.getElementById('uploadForm').action = `/pendaftar/berkas/${berkasId}/upload-ulang`;
}

function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
    document.getElementById('fileInput').value = '';
}

document.getElementById('uploadModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeUploadModal();
    }
});
</script>
