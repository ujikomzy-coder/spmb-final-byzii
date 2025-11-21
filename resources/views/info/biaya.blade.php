@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Biaya Pendaftaran</h1>
            <p class="text-xl text-gray-600">SMK Bakti Nusantara 666</p>
        </div>

        <!-- Biaya Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Biaya Pendaftaran -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-8 text-white text-center">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-alt text-4xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold mb-2">Biaya Pendaftaran</h2>
                    <div class="text-5xl font-bold mb-2">Rp 200.000</div>
                    <p class="text-green-100">Sekali bayar saat mendaftar</p>
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Yang Termasuk:</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            Formulir pendaftaran
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            Biaya administrasi
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            Tes seleksi masuk
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            Verifikasi berkas
                        </li>
                    </ul>
                </div>
            </div>

            <!-- SPP Bulanan -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-8 text-white text-center">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-alt text-4xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold mb-2">SPP Bulanan</h2>
                    <div class="text-5xl font-bold mb-2">Rp 350.000</div>
                    <p class="text-blue-100">Per bulan selama masa studi</p>
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Fasilitas:</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-blue-500 mr-3"></i>
                            Kegiatan belajar mengajar
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-blue-500 mr-3"></i>
                            Praktikum laboratorium
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-blue-500 mr-3"></i>
                            Perpustakaan digital
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-blue-500 mr-3"></i>
                            Ekstrakurikuler
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Metode Pembayaran -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden mb-12">
            <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-8 text-white">
                <h2 class="text-3xl font-bold text-center mb-2">Metode Pembayaran</h2>
                <p class="text-center text-purple-100">Pilih metode pembayaran yang mudah untuk Anda</p>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Bank Transfer -->
                    <div class="text-center p-6 border-2 border-gray-200 rounded-2xl hover:border-blue-500 transition-colors">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-university text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Transfer Bank</h3>
                        <p class="text-gray-600 text-sm mb-3">BCA, Mandiri, BRI, BNI</p>
                        <div class="text-xs text-gray-500">
                            <p>No. Rek: 1234567890</p>
                            <p>a.n SMK Bakti Nusantara 666</p>
                        </div>
                    </div>

                    <!-- E-Wallet -->
                    <div class="text-center p-6 border-2 border-gray-200 rounded-2xl hover:border-green-500 transition-colors">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-mobile-alt text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">E-Wallet</h3>
                        <p class="text-gray-600 text-sm mb-3">OVO, GoPay, DANA, ShopeePay</p>
                        <div class="text-xs text-gray-500">
                            <p>Scan QR Code</p>
                            <p>atau transfer langsung</p>
                        </div>
                    </div>

                    <!-- Cash -->
                    <div class="text-center p-6 border-2 border-gray-200 rounded-2xl hover:border-purple-500 transition-colors">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-money-bill-wave text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Tunai</h3>
                        <p class="text-gray-600 text-sm mb-3">Bayar langsung ke sekolah</p>
                        <div class="text-xs text-gray-500">
                            <p>Bagian Keuangan</p>
                            <p>Senin - Jumat: 08:00-15:00</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Beasiswa -->
        <div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-3xl shadow-xl p-8 text-white text-center mb-12">
            <div class="max-w-3xl mx-auto">
                <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-trophy text-4xl"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">Program Beasiswa</h2>
                <p class="text-xl text-yellow-100 mb-6">Tersedia beasiswa prestasi dan beasiswa tidak mampu untuk siswa berprestasi</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                    <div class="bg-white/10 rounded-2xl p-6">
                        <h3 class="text-xl font-bold mb-3">Beasiswa Prestasi</h3>
                        <ul class="space-y-2 text-yellow-100">
                            <li>• Nilai rata-rata minimal 8.5</li>
                            <li>• Sertifikat prestasi akademik/non-akademik</li>
                            <li>• Potongan SPP hingga 50%</li>
                        </ul>
                    </div>
                    <div class="bg-white/10 rounded-2xl p-6">
                        <h3 class="text-xl font-bold mb-3">Beasiswa Tidak Mampu</h3>
                        <ul class="space-y-2 text-yellow-100">
                            <li>• Surat keterangan tidak mampu</li>
                            <li>• Nilai rata-rata minimal 7.0</li>
                            <li>• Bebas biaya pendaftaran</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center">
            <div class="bg-white rounded-3xl shadow-xl p-8 max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Siap Mendaftar?</h2>
                <p class="text-gray-600 mb-6">Jangan lewatkan kesempatan untuk bergabung dengan SMK Bakti Nusantara 666!</p>
                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-bold rounded-2xl hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-credit-card mr-3"></i>
                    Daftar & Bayar Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection