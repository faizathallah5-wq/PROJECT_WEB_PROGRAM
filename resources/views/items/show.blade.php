@extends('layouts.app')

@section('title', $item->name . ' - Rental.ly')

@section('content')

{{-- Breadcrumb --}}
<nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
    <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
    <span>/</span>
    <a href="{{ route('catalog') }}" class="hover:text-blue-600 transition">Katalog</a>
    <span>/</span>
    <span class="text-gray-800 font-medium truncate max-w-xs">{{ $item->name }}</span>
</nav>

{{-- Main Detail --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-10">
    <div class="flex flex-col lg:flex-row">

        {{-- Gambar --}}
        <div class="lg:w-1/2 relative bg-gradient-to-br from-gray-50 via-gray-100 to-gray-50 flex items-center justify-center p-8 lg:p-12 overflow-hidden">
            {{-- Background Pattern --}}
            <div class="absolute inset-0 opacity-5">
                <div class="absolute inset-0" style="background-image: radial-gradient(circle, #3b82f6 1px, transparent 1px); background-size: 20px 20px;"></div>
            </div>

            @if($item->image)
                {{-- Main Image --}}
                <div class="relative z-10 w-full h-full flex items-center justify-center">
                    <img src="{{ asset('storage/' . $item->image) }}"
                        alt="{{ $item->name }}"
                        class="max-h-[500px] w-full object-contain drop-shadow-2xl hover:scale-105 transition duration-500">
                </div>

                {{-- Image Badge --}}
                <div class="absolute top-4 left-4 z-20">
                    <span class="bg-white/90 backdrop-blur-sm text-gray-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1">
                        <i class="fas fa-image text-blue-500"></i>
                        Foto Produk
                    </span>
                </div>

                {{-- Zoom Hint --}}
                <div class="absolute bottom-4 right-4 z-20">
                    <span class="bg-white/90 backdrop-blur-sm text-gray-500 text-xs font-medium px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1">
                        <i class="fas fa-search-plus"></i>
                        Hover untuk zoom
                    </span>
                </div>
            @else
                {{-- Empty State --}}
                <div class="relative z-10 flex flex-col items-center justify-center text-gray-400 p-8">
                    <div class="h-32 w-32 bg-gray-200 rounded-full flex items-center justify-center mb-4 shadow-inner">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold text-gray-500 mb-1">Tidak Ada Gambar</p>
                    <p class="text-sm text-gray-400">Foto produk akan segera ditambahkan</p>
                </div>
            @endif

            {{-- Decorative Elements --}}
            <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-blue-200 rounded-full opacity-20 blur-3xl"></div>
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-indigo-200 rounded-full opacity-20 blur-3xl"></div>
        </div>

        {{-- Info Produk --}}
        <div class="flex-1 p-8 flex flex-col">
            <div class="flex items-start justify-between gap-4 mb-2">
                <div>
                    {{-- Badge Kategori - FIXED --}}
                    @php
                        // Handle jika category adalah object atau string
                        $categoryName = is_object($item->category) ? $item->category->name : ucfirst($item->category);
                        $categoryEmojis = [
                            'iphone' => '📱',
                            'ps' => '🎮',
                            'kamera' => '📷',
                        ];
                        $categoryKey = is_object($item->category) ? $item->category->slug ?? strtolower($item->category->name) : strtolower($item->category);
                        $emoji = $categoryEmojis[$categoryKey] ?? '📦';
                    @endphp
                    <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full mb-3 shadow-md">
                        <span>{{ $emoji }}</span>
                        {{ $categoryName }}
                    </span>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">{{ $item->name }}</h1>
                </div>
                {{-- Badge stok --}}
                @if($item->stock > 0)
                    <span class="shrink-0 bg-green-50 text-green-600 text-xs font-bold px-3 py-1.5 rounded-full border border-green-100 flex items-center gap-1">
                        <i class="fas fa-check-circle"></i>
                        Tersedia ({{ $item->stock }} unit)
                    </span>
                @else
                    <span class="shrink-0 bg-red-50 text-red-500 text-xs font-bold px-3 py-1.5 rounded-full border border-red-100">
                        Stok Habis
                    </span>
                @endif
            </div>

            <p class="text-gray-500 text-sm leading-relaxed mb-6">{{ $item->description }}</p>

            {{-- Harga --}}
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-6 mb-6 border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <p class="text-xs text-gray-400 font-medium mb-1 uppercase tracking-wide">Harga Sewa</p>
                        <p class="text-3xl font-extrabold text-blue-600">
                            Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}
                            <span class="text-sm text-gray-400 font-normal">/hari</span>
                        </p>
                    </div>
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <p class="text-xs text-gray-400 font-medium mb-1 uppercase tracking-wide">Deposit</p>
                        <p class="text-3xl font-extrabold text-gray-800">
                            Rp {{ number_format($item->deposit_amount, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-1"><i class="fas fa-info-circle mr-1"></i>dikembalikan setelah sewa</p>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            @if($item->stock > 0)
                @auth
                    @php
                        $hasKtp = !empty(auth()->user()->ktp_image);
                        $isVerified = isset(auth()->user()->ktp_verified_at) && auth()->user()->ktp_verified_at !== null;
                    @endphp
                    
                    @if($hasKtp && $isVerified)
                        {{-- User sudah terverifikasi, tampilkan form booking --}}
                        <form action="{{ route('booking.create') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <div class="flex-1">
                                <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Tanggal Mulai</label>
                                <input type="date" name="start_date" required min="{{ date('Y-m-d') }}"
                                    class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Tanggal Selesai</label>
                                <input type="date" name="end_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                    class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            </div>
                            <div class="flex items-end">
                                <button type="submit"
                                    class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold px-8 py-3 rounded-lg transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 whitespace-nowrap">
                                    <i class="fas fa-shopping-cart mr-2"></i>Sewa Sekarang
                                </button>
                            </div>
                        </form>
                    @elseif($hasKtp && !$isVerified)
                        {{-- KTP sudah diupload tapi belum diverifikasi --}}
                        <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-5 flex items-start gap-3">
                            <div class="h-10 w-10 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-yellow-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-yellow-800 font-semibold mb-1">KTP Sedang Diverifikasi</p>
                                <p class="text-xs text-yellow-700 mb-2">KTP Anda sedang dalam proses verifikasi oleh admin. Silakan tunggu hingga proses selesai.</p>
                                <a href="{{ route('profile') }}" class="text-xs text-yellow-800 font-semibold hover:underline inline-flex items-center gap-1">
                                    Lihat Status <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    @else
                        {{-- KTP belum diupload --}}
                        <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-5 flex items-start gap-3">
                            <div class="h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-id-card text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-blue-800 font-semibold mb-1">Verifikasi KTP Diperlukan</p>
                                <p class="text-xs text-blue-700 mb-2">Silakan upload KTP Anda untuk melakukan pemesanan. Verifikasi dilakukan oleh admin.</p>
                                <a href="{{ route('profile') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-xs transition shadow-md">
                                    <i class="fas fa-upload mr-1"></i>Upload KTP Sekarang
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    {{-- User belum login --}}
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-lock text-blue-600"></i>
                            </div>
                            <p class="text-sm text-blue-800 font-medium">Login untuk menyewa perangkat ini.</p>
                        </div>
                        <a href="{{ route('login') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg text-sm transition shadow-md hover:shadow-lg whitespace-nowrap">
                            Login
                        </a>
                    </div>
                @endauth
            @else
                <div class="bg-gray-100 rounded-xl p-6 text-center border-2 border-dashed border-gray-300">
                    <i class="fas fa-box-open text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500 font-medium text-sm">Stok sedang habis. Cek lagi nanti.</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Related Items --}}
@if($relatedItems->count() > 0)
<div>
    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
        <i class="fas fa-th-large text-blue-500"></i>
        Perangkat Serupa
    </h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        @foreach($relatedItems as $related)
            <a href="{{ route('item.show', $related->id) }}"
               class="bg-white rounded-2xl border-2 border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden group transform hover:-translate-y-1">
                <div class="h-40 bg-gradient-to-br from-gray-50 to-gray-100 overflow-hidden relative">
                    @if($related->image)
                        <img src="{{ asset('storage/' . $related->image) }}"
                             alt="{{ $related->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-box-open text-5xl text-gray-300"></i>
                        </div>
                    @endif
                    @if($related->stock > 0)
                        <span class="absolute top-2 right-2 bg-green-500 text-white text-[10px] font-bold px-2 py-1 rounded-full">
                            Tersedia
                        </span>
                    @endif
                </div>
                <div class="p-4">
                    <p class="text-xs text-gray-400 font-medium uppercase mb-1">{{ ucfirst($related->category) }}</p>
                    <p class="font-bold text-gray-900 text-sm line-clamp-1 mb-2">{{ $related->name }}</p>
                    <p class="text-blue-600 font-extrabold text-base">
                        Rp {{ number_format($related->rental_price_per_day, 0, ',', '.') }}
                        <span class="text-gray-400 text-xs font-normal">/hari</span>
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endif

@endsection