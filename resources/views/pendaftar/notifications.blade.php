@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pendaftar-galaxy.css') }}">
@endpush

@push('scripts')
    <script defer src="{{ asset('js/pendaftar-galaxy.js') }}"></script>
@endpush

@section('content')
<div class="pendaftar-galaxy-scope">
    <canvas id="galaxy-canvas" aria-hidden="true"></canvas>
    <div class="aurora-layer aurora-1" aria-hidden="true"></div>
    <div class="aurora-layer aurora-2" aria-hidden="true"></div>
    <div class="aurora-layer aurora-3" aria-hidden="true"></div>

<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Notifikasi</h1>
                    <p class="text-gray-600">Semua notifikasi dan pemberitahuan</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('pendaftar.notification.list', ['filter' => 'unread']) }}" 
                       class="px-4 py-2 text-sm {{ request('filter') === 'unread' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg">
                        Belum Dibaca
                    </a>
                    <a href="{{ route('pendaftar.notification.list') }}" 
                       class="px-4 py-2 text-sm {{ !request('filter') ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg">
                        Semua
                    </a>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="bg-white rounded-lg shadow-sm">
            @if($notifications->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($notifications as $notification)
                        <div class="p-6 {{ $notification->status_baca === 'BELUM_DIBACA' ? 'bg-blue-50' : '' }}">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0">
                                        @if($notification->tipe_notifikasi === 'PAYMENT')
                                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-credit-card text-green-600 text-sm"></i>
                                            </div>
                                        @elseif($notification->tipe_notifikasi === 'VERIFICATION')
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-check-circle text-blue-600 text-sm"></i>
                                            </div>
                                        @else
                                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-info-circle text-gray-600 text-sm"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $notification->judul }}</h3>
                                        <p class="text-gray-600 mt-1">{{ $notification->pesan }}</p>
                                        <p class="text-sm text-gray-500 mt-2">{{ $notification->created_at->format('d F Y, H:i') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    @if($notification->status_baca === 'BELUM_DIBACA')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Baru
                                        </span>
                                        <form action="{{ route('pendaftar.notification.mark-read', $notification) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">
                                                Tandai Dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $notifications->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bell-slash text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Notifikasi</h3>
                    <p class="text-gray-600">
                        @if(request('filter') === 'unread')
                            Semua notifikasi sudah dibaca.
                        @else
                            Belum ada notifikasi untuk Anda.
                        @endif
                    </p>
                </div>
            @endif
        </div>

        <!-- Actions -->
        @if($notifications->where('status_baca', 'BELUM_DIBACA')->count() > 0)
            <div class="mt-6 text-center">
                <form action="{{ route('pendaftar.notification.mark-all-read') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Tandai Semua Sudah Dibaca
                    </button>
                </form>
            </div>
        @endif

        <!-- Back Button -->
        <div class="mt-6 text-center">
            <a href="{{ route('pendaftar.dashboard') }}" class="inline-flex items-center px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
</div>
@endsection