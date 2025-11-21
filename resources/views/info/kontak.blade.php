@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h1>
            <p class="text-xl text-gray-600">SMK Bakti Nusantara 666</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="space-y-8">
                <!-- Alamat -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-map-marker-alt text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">Alamat Sekolah</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-800 font-semibold mb-2">SMK Bakti Nusantara 666</p>
                        <p class="text-gray-600 mb-4">Jl. Pendidikan No. 123, Kelurahan Sukamaju, Kecamatan Bandung Utara, Kota Bandung, Jawa Barat 40123</p>
                        <a href="https://maps.google.com" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            Lihat di Google Maps
                        </a>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 text-white">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-phone text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">Kontak</h3>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center">
                            <i class="fas fa-phone text-green-500 mr-4 w-5"></i>
                            <div>
                                <p class="font-semibold text-gray-800">Telepon</p>
                                <p class="text-gray-600">(022) 1234-5678</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-mobile-alt text-green-500 mr-4 w-5"></i>
                            <div>
                                <p class="font-semibold text-gray-800">WhatsApp</p>
                                <p class="text-gray-600">+62 812-3456-7890</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-green-500 mr-4 w-5"></i>
                            <div>
                                <p class="font-semibold text-gray-800">Email</p>
                                <p class="text-gray-600">info@smkbn666.sch.id</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jam Operasional -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 text-white">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-clock text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">Jam Operasional</h3>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Senin - Jumat</span>
                            <span class="font-semibold text-gray-800">07:00 - 16:00 WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sabtu</span>
                            <span class="font-semibold text-gray-800">07:00 - 12:00 WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Minggu</span>
                            <span class="font-semibold text-red-600">Tutup</span>
                        </div>
                        <div class="border-t pt-3 mt-4">
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-info-circle mr-2"></i>
                                Pendaftaran online tersedia 24/7
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-pink-500 to-rose-600 p-6 text-white">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-share-alt text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">Media Sosial</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-4">
                            <a href="https://www.instagram.com/smkbaktinusantara666" target="_blank" class="flex items-center p-3 bg-pink-50 rounded-xl hover:bg-pink-100 transition-colors">
                                <i class="fab fa-instagram text-pink-600 text-xl mr-3"></i>
                                <span class="font-medium text-gray-800">Instagram</span>
                            </a>
                            <a href="https://www.facebook.com/smkbaktinusantara666" target="_blank" class="flex items-center p-3 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">
                                <i class="fab fa-facebook-f text-blue-600 text-xl mr-3"></i>
                                <span class="font-medium text-gray-800">Facebook</span>
                            </a>
                            <a href="https://youtube.com/@baknustv9545" target="_blank" class="flex items-center p-3 bg-red-50 rounded-xl hover:bg-red-100 transition-colors">
                                <i class="fab fa-youtube text-red-600 text-xl mr-3"></i>
                                <span class="font-medium text-gray-800">YouTube</span>
                            </a>
                            <a href="https://x.com/smkbaktinusantara666" target="_blank" class="flex items-center p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                <i class="fab fa-x-twitter text-gray-800 text-xl mr-3"></i>
                                <span class="font-medium text-gray-800">Twitter</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white">
                    <h3 class="text-2xl font-bold mb-2">Kirim Pesan</h3>
                    <p class="text-indigo-100">Punya pertanyaan? Kirim pesan kepada kami</p>
                </div>
                <div class="p-6">
                    <form class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Masukkan nama lengkap">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Masukkan email">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">No. WhatsApp</label>
                            <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Subjek</label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="">Pilih subjek</option>
                                <option value="pendaftaran">Informasi Pendaftaran</option>
                                <option value="jurusan">Informasi Jurusan</option>
                                <option value="biaya">Informasi Biaya</option>
                                <option value="beasiswa">Informasi Beasiswa</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
                            <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Tulis pesan Anda di sini..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white font-bold py-4 rounded-xl hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="https://wa.me/6281234567890" target="_blank" class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-2xl text-center transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fab fa-whatsapp text-4xl mb-3"></i>
                <h3 class="text-xl font-bold mb-2">Chat WhatsApp</h3>
                <p class="text-green-100">Hubungi kami via WhatsApp</p>
            </a>
            <a href="tel:+622212345678" class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-2xl text-center transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-phone text-4xl mb-3"></i>
                <h3 class="text-xl font-bold mb-2">Telepon</h3>
                <p class="text-blue-100">Hubungi langsung via telepon</p>
            </a>
            <a href="{{ route('register') }}" class="bg-purple-500 hover:bg-purple-600 text-white p-6 rounded-2xl text-center transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-user-plus text-4xl mb-3"></i>
                <h3 class="text-xl font-bold mb-2">Daftar Online</h3>
                <p class="text-purple-100">Daftar sekarang juga</p>
            </a>
        </div>
    </div>
</div>
@endsection