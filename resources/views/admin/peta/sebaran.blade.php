@extends('layouts.admin')

@section('page-title', 'Peta Sebaran Pendaftar')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-3xl shadow-xl p-8 text-white animate-fade-in-up">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold mb-2">Peta Sebaran Pendaftar</h2>
                <p class="text-green-100 text-lg">Visualisasi geografis domisili calon siswa untuk analisis strategis</p>
            </div>
            <div class="hidden md:block">
                <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-map-marked-alt text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 animate-fade-in-up" style="animation-delay: 0.1s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Total Lokasi</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $pendaftar->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-map-pin text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 animate-fade-in-up" style="animation-delay: 0.2s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Radius Terjauh</p>
                    <p class="text-3xl font-bold text-gray-900">25 <span class="text-lg">km</span></p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-ruler text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 animate-fade-in-up" style="animation-delay: 0.3s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Kota Terbanyak</p>
                    <p class="text-xl font-bold text-gray-900">Bandung</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-city text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 animate-fade-in-up" style="animation-delay: 0.4s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Cluster Area</p>
                    <p class="text-3xl font-bold text-gray-900">8</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-layer-group text-yellow-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Container -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in-up" style="animation-delay: 0.5s;">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-globe-asia mr-3 text-blue-500"></i>
                        Peta Interaktif Sebaran Pendaftar
                    </h3>
                    <p class="text-gray-600 mt-1">Klik pada marker untuk melihat detail pendaftar</p>
                </div>
                <div class="flex space-x-2">
                    <button id="toggleHeatmap" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-fire mr-2"></i>Heatmap
                    </button>
                    <button id="toggleCluster" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                        <i class="fas fa-layer-group mr-2"></i>Cluster
                    </button>
                </div>
            </div>
        </div>
        
        <div class="relative">
            <div id="map" class="w-full h-96 bg-gray-100"></div>
            
            <!-- Map Loading -->
            <div id="mapLoading" class="absolute inset-0 bg-white bg-opacity-90 flex items-center justify-center">
                <div class="text-center">
                    <div class="w-12 h-12 border-4 border-blue-600 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
                    <p class="text-gray-600">Memuat peta...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Legend & Filters -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Legend -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 animate-fade-in-up" style="animation-delay: 0.6s;">
            <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                Legenda
            </h4>
            <div class="space-y-3">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                    <span class="text-sm text-gray-700">Diterima (LULUS)</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-blue-500 rounded-full mr-3"></div>
                    <span class="text-sm text-gray-700">Dalam Proses</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                    <span class="text-sm text-gray-700">Tidak Lulus</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded-full mr-3"></div>
                    <span class="text-sm text-gray-700">Menunggu Pembayaran</span>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 animate-fade-in-up" style="animation-delay: 0.7s;">
            <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-filter mr-2 text-purple-500"></i>
                Filter
            </h4>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="LULUS">Diterima</option>
                        <option value="TIDAK_LULUS">Tidak Lulus</option>
                        <option value="PAID">Menunggu Hasil</option>
                        <option value="SUBMIT">Dalam Proses</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jurusan</label>
                    <select id="jurusanFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Jurusan</option>
                        @foreach(\App\Models\Jurusan::all() as $jurusan)
                        <option value="{{ $jurusan->id }}">{{ $jurusan->nama_jurusan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 animate-fade-in-up" style="animation-delay: 0.8s;">
            <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-bar mr-2 text-green-500"></i>
                Statistik Area
            </h4>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Bandung Kota</span>
                    <span class="font-semibold text-gray-900">45%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Bandung Barat</span>
                    <span class="font-semibold text-gray-900">25%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Cimahi</span>
                    <span class="font-semibold text-gray-900">15%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Lainnya</span>
                    <span class="font-semibold text-gray-900">15%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map
    const map = L.map('map').setView([-6.9147, 107.6098], 11);
    
    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Data pendaftar
    const pendaftarData = @json($pendaftar);
    
    // Marker cluster group
    const markers = L.markerClusterGroup({
        chunkedLoading: true,
        maxClusterRadius: 50
    });

    // Heat map data
    const heatData = [];
    
    // Color mapping for status
    const statusColors = {
        'LULUS': '#10b981',
        'TIDAK_LULUS': '#ef4444', 
        'PAID': '#f59e0b',
        'SUBMIT': '#3b82f6',
        'ADM_PASS': '#6366f1',
        'ADM_REJECT': '#ef4444'
    };

    // Create markers
    pendaftarData.forEach(function(pendaftar) {
        if (pendaftar.latitude && pendaftar.longitude) {
            const color = statusColors[pendaftar.status] || '#6b7280';
            
            // Custom marker
            const marker = L.circleMarker([pendaftar.latitude, pendaftar.longitude], {
                radius: 8,
                fillColor: color,
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            });

            // Popup content
            const popupContent = `
                <div class="p-3 min-w-[250px]">
                    <h3 class="font-bold text-lg text-gray-900 mb-2">${pendaftar.user.name}</h3>
                    <div class="space-y-1 text-sm">
                        <p><strong>No. Pendaftaran:</strong> ${pendaftar.nomor_pendaftaran}</p>
                        <p><strong>Jurusan:</strong> ${pendaftar.jurusan.nama_jurusan}</p>
                        <p><strong>Status:</strong> 
                            <span class="px-2 py-1 rounded-full text-xs font-medium" style="background-color: ${color}20; color: ${color}">
                                ${pendaftar.status}
                            </span>
                        </p>
                        <p><strong>Nilai Rata-rata:</strong> ${pendaftar.nilai_rata}</p>
                    </div>
                </div>
            `;
            
            marker.bindPopup(popupContent);
            markers.addLayer(marker);
            
            // Add to heat data
            heatData.push([pendaftar.latitude, pendaftar.longitude, 1]);
        }
    });

    // Add markers to map
    map.addLayer(markers);
    
    // Heat map layer
    let heatLayer = null;
    let showHeatmap = false;
    let showCluster = true;

    // Toggle heatmap
    document.getElementById('toggleHeatmap').addEventListener('click', function() {
        if (!showHeatmap) {
            heatLayer = L.heatLayer(heatData, {
                radius: 25,
                blur: 15,
                maxZoom: 17,
                gradient: {
                    0.0: 'blue',
                    0.5: 'lime', 
                    1.0: 'red'
                }
            }).addTo(map);
            this.classList.add('bg-blue-800');
            showHeatmap = true;
        } else {
            if (heatLayer) {
                map.removeLayer(heatLayer);
                heatLayer = null;
            }
            this.classList.remove('bg-blue-800');
            showHeatmap = false;
        }
    });

    // Toggle cluster
    document.getElementById('toggleCluster').addEventListener('click', function() {
        if (showCluster) {
            map.removeLayer(markers);
            this.classList.remove('bg-green-600');
            this.classList.add('bg-gray-600');
            showCluster = false;
        } else {
            map.addLayer(markers);
            this.classList.remove('bg-gray-600');
            this.classList.add('bg-green-600');
            showCluster = true;
        }
    });

    // Filters
    document.getElementById('statusFilter').addEventListener('change', function() {
        filterMarkers();
    });

    document.getElementById('jurusanFilter').addEventListener('change', function() {
        filterMarkers();
    });

    function filterMarkers() {
        const statusFilter = document.getElementById('statusFilter').value;
        const jurusanFilter = document.getElementById('jurusanFilter').value;
        
        markers.clearLayers();
        
        pendaftarData.forEach(function(pendaftar) {
            if (pendaftar.latitude && pendaftar.longitude) {
                let show = true;
                
                if (statusFilter && pendaftar.status !== statusFilter) {
                    show = false;
                }
                
                if (jurusanFilter && pendaftar.jurusan_id != jurusanFilter) {
                    show = false;
                }
                
                if (show) {
                    const color = statusColors[pendaftar.status] || '#6b7280';
                    
                    const marker = L.circleMarker([pendaftar.latitude, pendaftar.longitude], {
                        radius: 8,
                        fillColor: color,
                        color: '#ffffff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    });

                    const popupContent = `
                        <div class="p-3 min-w-[250px]">
                            <h3 class="font-bold text-lg text-gray-900 mb-2">${pendaftar.user.name}</h3>
                            <div class="space-y-1 text-sm">
                                <p><strong>No. Pendaftaran:</strong> ${pendaftar.nomor_pendaftaran}</p>
                                <p><strong>Jurusan:</strong> ${pendaftar.jurusan.nama_jurusan}</p>
                                <p><strong>Status:</strong> 
                                    <span class="px-2 py-1 rounded-full text-xs font-medium" style="background-color: ${color}20; color: ${color}">
                                        ${pendaftar.status}
                                    </span>
                                </p>
                                <p><strong>Nilai Rata-rata:</strong> ${pendaftar.nilai_rata}</p>
                            </div>
                        </div>
                    `;
                    
                    marker.bindPopup(popupContent);
                    markers.addLayer(marker);
                }
            }
        });
    }

    // Hide loading
    setTimeout(() => {
        document.getElementById('mapLoading').style.display = 'none';
    }, 1000);

    // Add scale control
    L.control.scale().addTo(map);
});
</script>
@endpush
@endsection