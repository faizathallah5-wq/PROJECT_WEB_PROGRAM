@extends('layouts.app')

@section('title', 'Beranda — Rental.ly')

@section('content')

{{-- Hero Section --}}
<section class="relative bg-white rounded-3xl overflow-hidden mb-14 border border-gray-100 shadow-sm">
    <div class="flex flex-col md:flex-row items-stretch min-h-[480px]">

        {{-- Konten Kiri --}}
        <div class="flex-1 flex flex-col justify-center px-10 py-16 md:py-20 z-10">
            <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-7 w-fit">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
                Koleksi Terbaru
            </span>

            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-5">
                Perangkat profesional,<br>
                <span class="text-blue-600">siap pakai hari ini.</span>
            </h1>

            <p class="text-gray-500 text-base leading-relaxed mb-9 max-w-md">
                Akses laptop, kamera, dan perangkat audio terbaik tanpa perlu membelinya.
                Sewa harian, mingguan, atau bulanan — sesuai kebutuhan Anda.
            </p>

            <form action="{{ route('catalog') }}" method="GET"
                  class="flex items-center gap-2 max-w-sm">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari perangkat yang Anda butuhkan..."
                    value="{{ request('search') }}"
                    class="flex-1 border border-gray-200 rounded-xl px-5 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-gray-50 placeholder-gray-400">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold px-7 py-3 rounded-xl transition-colors duration-200 whitespace-nowrap">
                    Cari
                </button>
            </form>

            {{-- Trust Badges --}}
            <div class="flex items-center gap-6 mt-10">
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <span class="text-green-500 font-bold text-base">✓</span>
                    Pengiriman Cepat
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <span class="text-green-500 font-bold text-base">✓</span>
                    Pembayaran Aman
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <span class="text-green-500 font-bold text-base">✓</span>
                    Garansi Perangkat
                </div>
            </div>
        </div>

        {{-- Gambar Kanan --}}
        <div class="flex-1 hidden md:block relative min-h-[420px]">
            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&q=80"
                 alt="Perangkat profesional pilihan"
                 class="w-full h-full object-cover absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent"></div>
        </div>
    </div>
</section>

{{-- Jelajahi Kategori --}}
<section class="mb-14">
    <div class="flex justify-between items-center mb-7">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Jelajahi Berdasarkan Kategori</h2>
            <p class="text-gray-400 text-sm mt-1">Temukan perangkat yang tepat untuk setiap kebutuhan Anda.</p>
        </div>
        <a href="{{ route('catalog') }}"
           class="text-blue-600 hover:text-blue-700 text-sm font-semibold flex items-center gap-1.5 transition-colors">
            Lihat Semua Katalog
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        {{-- Kartu Besar: Laptop --}}
        <a href="{{ route('catalog', ['category' => 'Laptop']) }}"
           class="lg:col-span-7 relative rounded-2xl overflow-hidden h-96 group block">
            <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&q=80"
                 alt="Laptop dan Workstation"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
            <div class="absolute bottom-8 left-8 text-white">
                <span class="inline-block bg-white/20 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full mb-3">
                    Paling Banyak Disewa
                </span>
                <p class="font-extrabold text-3xl leading-tight mb-1">Laptop &amp; Workstation</p>
                <p class="text-white/75 text-base">Mesin bertenaga tinggi untuk setiap proyek.</p>
            </div>
        </a>

        {{-- Kartu Kanan --}}
        <div class="lg:col-span-5 flex flex-col gap-5">
            <a href="{{ route('catalog', ['category' => 'Kamera']) }}"
               class="relative rounded-2xl overflow-hidden flex-1 group block min-h-[176px]">
                <img src="https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=600&q=80"
                     alt="Kamera dan Lensa"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white">
                    <p class="font-extrabold text-2xl">Kamera &amp; Lensa</p>
                    <p class="text-white/70 text-sm mt-0.5">Abadikan setiap momen dengan sempurna.</p>
                </div>
            </a>

            <a href="{{ route('catalog', ['category' => 'Audio']) }}"
               class="relative rounded-2xl overflow-hidden flex-1 group block min-h-[176px]">
                <img src="https://images.unsplash.com/photo-1598653222000-6b7b7a552625?w=600&q=80"
                     alt="Perangkat Audio Profesional"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white">
                    <p class="font-extrabold text-2xl">Audio Profesional</p>
                    <p class="text-white/70 text-sm mt-0.5">Suara jernih untuk studio dan lapangan.</p>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- Cara Kerja --}}
<section class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-3xl px-8 py-14 mb-14 text-white">
    <div class="text-center mb-12">
        <h2 class="text-2xl font-extrabold mb-2">Cara Menyewa di Rental.ly</h2>
        <p class="text-blue-100 text-sm max-w-md mx-auto">Proses penyewaan yang mudah dan cepat, hanya dalam tiga langkah sederhana.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
        {{-- Garis penghubung (hanya desktop) --}}
        <div class="hidden md:block absolute top-8 left-1/3 right-1/3 h-0.5 bg-white/20"></div>

        <div class="flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-white/15 backdrop-blur rounded-2xl flex items-center justify-center mb-5 text-3xl shadow-sm">
                🔍
            </div>
            <p class="font-bold text-lg mb-2">Pilih Perangkat</p>
            <p class="text-blue-100 text-sm leading-relaxed">
                Telusuri katalog lengkap kami dan temukan perangkat yang sesuai dengan kebutuhan Anda.
            </p>
        </div>

        <div class="flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-white/15 backdrop-blur rounded-2xl flex items-center justify-center mb-5 text-3xl shadow-sm">
                📅
            </div>
            <p class="font-bold text-lg mb-2">Tentukan Durasi Sewa</p>
            <p class="text-blue-100 text-sm leading-relaxed">
                Pilih tanggal mulai dan selesai sesuai jadwal — sewa harian, mingguan, atau bulanan tersedia.
            </p>
        </div>

        <div class="flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-white/15 backdrop-blur rounded-2xl flex items-center justify-center mb-5 text-3xl shadow-sm">
                🚚
            </div>
            <p class="font-bold text-lg mb-2">Terima &amp; Kembalikan</p>
            <p class="text-blue-100 text-sm leading-relaxed">
                Perangkat kami antarkan langsung ke lokasi Anda. Setelah selesai, kembalikan dengan mudah.
            </p>
        </div>
    </div>
</section>

{{-- Perangkat Unggulan --}}
<section class="mb-14">
    <div class="flex justify-between items-center mb-7">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Perangkat Unggulan</h2>
            <p class="text-gray-400 text-sm mt-1">Pilihan terpopuler dari pelanggan kami.</p>
        </div>
        <a href="{{ route('catalog') }}"
           class="text-blue-600 hover:text-blue-700 text-sm font-semibold flex items-center gap-1.5 transition-colors">
            Lihat Semua
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    @if($topRated->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($topRated as $item)
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 border border-gray-100 group flex flex-col">

                    {{-- Gambar Produk --}}
                    <div class="relative h-52 bg-gray-50 overflow-hidden">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center gap-2">
                                <span class="text-5xl opacity-30">📦</span>
                                <p class="text-gray-300 text-xs">Foto tidak tersedia</p>
                            </div>
                        @endif

                        {{-- Badge Ketersediaan --}}
                        <span class="absolute top-3 left-3 bg-emerald-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow-sm">
                            Tersedia
                        </span>
                    </div>

                    {{-- Detail Produk --}}
                    <div class="p-5 flex flex-col flex-1">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">
                            {{ $item->category }}
                        </p>
                        <h3 class="font-bold text-gray-900 mb-4 line-clamp-2 leading-snug flex-1">
                            {{ $item->name }}
                        </h3>

                        <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-50">
                            <div>
                                <span class="text-blue-600 font-extrabold text-xl">
                                    Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}
                                </span>
                                <span class="text-gray-400 text-xs block leading-tight">per hari</span>
                            </div>
                            <a href="{{ route('item.show', $item->id) }}"
                               class="bg-gray-900 hover:bg-blue-600 active:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-200">
                                Sewa Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl border border-dashed border-gray-200 p-16 text-center">
            <span class="text-5xl opacity-30 block mb-4">📦</span>
            <p class="text-gray-500 font-medium">Belum ada perangkat unggulan saat ini.</p>
            <p class="text-gray-400 text-sm mt-1">Silakan kunjungi halaman katalog untuk melihat seluruh koleksi kami.</p>
            <a href="{{ route('catalog') }}" class="inline-block mt-5 bg-blue-600 text-white text-sm font-semibold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition-colors">
                Lihat Katalog
            </a>
        </div>
    @endif
</section>

{{-- Banner CTA --}}
<section class="bg-gray-900 rounded-3xl px-10 py-12 mb-4 flex flex-col md:flex-row items-center justify-between gap-6">
    <div>
        <h2 class="text-2xl font-extrabold text-white mb-2">Butuh perangkat untuk proyek Anda?</h2>
        <p class="text-gray-400 text-sm max-w-md">
            Kami siap membantu Anda menemukan perangkat yang tepat. Hubungi tim kami atau langsung mulai menyewa.
        </p>
    </div>
    <div class="flex gap-3 shrink-0">
        <a href="{{ route('catalog') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-7 py-3 rounded-xl transition-colors duration-200 text-sm whitespace-nowrap">
            Mulai Menyewa
        </a>
        <a href="#"
           class="bg-white/10 hover:bg-white/20 text-white font-semibold px-7 py-3 rounded-xl transition-colors duration-200 text-sm whitespace-nowrap">
            Hubungi Kami
        </a>
    </div>
</section>

@endsection