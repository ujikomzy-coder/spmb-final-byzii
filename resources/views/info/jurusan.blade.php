@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Program Keahlian</h1>
            <p class="text-xl text-gray-600">SMK Bakti Nusantara 666</p>
        </div>

        <!-- Jurusan Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Teknik Komputer dan Jaringan -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white">
                    <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-network-wired text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Teknik Komputer dan Jaringan</h3>
                    <p class="text-blue-100">TKJ</p>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-4">Program keahlian yang mempelajari instalasi, konfigurasi, dan maintenance sistem komputer dan jaringan.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Instalasi Sistem Operasi</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Konfigurasi Jaringan</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Troubleshooting Hardware</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Administrasi Server</li>
                    </ul>
                </div>
            </div>

            <!-- Rekayasa Perangkat Lunak -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 text-white">
                    <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-code text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Rekayasa Perangkat Lunak</h3>
                    <p class="text-purple-100">RPL</p>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-4">Program keahlian yang fokus pada pengembangan aplikasi dan sistem perangkat lunak.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Pemrograman Web</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Mobile Development</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Database Management</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>UI/UX Design</li>
                    </ul>
                </div>
            </div>

            <!-- Multimedia -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="bg-gradient-to-r from-pink-500 to-pink-600 p-6 text-white">
                    <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-photo-video text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Multimedia</h3>
                    <p class="text-pink-100">MM</p>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-4">Program keahlian yang mempelajari desain grafis, video editing, dan produksi multimedia.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Desain Grafis</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Video Editing</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Animasi 2D/3D</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Fotografi Digital</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="mt-16 text-center">
            <div class="bg-white rounded-3xl shadow-xl p-8 max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Siap Bergabung?</h2>
                <p class="text-gray-600 mb-6">Pilih program keahlian yang sesuai dengan minat dan bakatmu!</p>
                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-bold rounded-2xl hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-user-plus mr-3"></i>
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection