@extends('layouts.app')

@section('title', 'Katalog - Rental.ly')

@section('content')

{{-- Header --}}
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-900">Katalog Perangkat</h1>
    <p class="text-gray-500 mt-1">Temukan perangkat yang kamu butuhkan dan sewa hari ini.</p>
</div>

{{-- Filter & Search Bar --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-8">
    <form action="{{ route('catalog') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-end">
        
        {{-- Search --}}
        <div class="flex-1">
            <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Cari Barang</label>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Nama perangkat..."
                class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>

        {{-- Kategori --}}
        <div class="w-full md:w-48">
            <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Kategori</label>
            <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Category::all() as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Sort --}}
        <div class="w-full md:w-48">
            <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Urutkan</label>
            <select name="sort" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="newest"     {{ request('sort') == 'newest'     ? 'selected' : '' }}>Terbaru</option>
                <option value="price_low"  {{ request('sort') == 'price_low'  ? 'selected' : '' }}>Harga Terendah</option>
                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
            </select>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-2">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                Cari
            </button>
            <a href="{{ route('catalog') }}"
                class="border border-gray-200 text-gray-500 hover:text-gray-800 hover:border-gray-300 font-semibold px-4 py-2.5 rounded-lg text-sm transition">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Active Filters --}}
@if(request('search') || request('category') || request('sort'))
<div class="flex flex-wrap gap-2 mb-5">
    @if(request('search'))
        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full">
            Pencarian: "{{ request('search') }}"
            <a href="{{ request()->fullUrlWithoutParameters(['search']) }}">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
        </span>
    @endif
    @if(request('category'))
        @php
            $selectedCategory = \App\Models\Category::find(request('category'));
        @endphp
        @if($selectedCategory)
            <span class="inline-flex items-center gap-1.5 bg-purple-50 text-purple-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                @if($selectedCategory->icon)
                    <i class="fas {{ $selectedCategory->icon }}"></i>
                @endif
                Kategori: {{ $selectedCategory->name }}
                <a href="{{ request()->fullUrlWithoutParameters(['category']) }}">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            </span>
        @endif
    @endif
    @if(request('sort'))
        @php
            $sortLabels = [
                'newest' => 'Terbaru',
                'price_low' => 'Harga Terendah',
                'price_high' => 'Harga Tertinggi',
            ];
        @endphp
        <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 text-xs font-semibold px-3 py-1.5 rounded-full">
            <i class="fas fa-sort"></i>
            {{ $sortLabels[request('sort')] ?? request('sort') }}
        </span>
    @endif
</div>
@endif

{{-- Results Count --}}
<p class="text-sm text-gray-500 mb-5">
    Menampilkan <span class="font-semibold text-gray-800">{{ $items->total() }}</span> perangkat
</p>

{{-- Grid Produk --}}
@if($items->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
        @foreach($items as $item)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 border border-gray-100 flex flex-col group">
                
                {{-- Gambar --}}
                <div class="relative overflow-hidden">
                    <div class="h-48 bg-gray-50 overflow-hidden">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->name }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Badge stok --}}
                    @if($item->stock > 0)
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-green-600 text-xs font-bold px-2.5 py-1 rounded-full border border-green-100 shadow-sm">
                            <i class="fas fa-circle text-[6px] mr-1"></i>Tersedia
                        </span>
                    @else
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-red-500 text-xs font-bold px-2.5 py-1 rounded-full border border-red-100 shadow-sm">
                            <i class="fas fa-circle text-[6px] mr-1"></i>Habis
                        </span>
                    @endif

                    {{-- Badge kategori --}}
                    @if($item->category)
                        <span class="absolute top-3 right-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm">
                            @if($item->category->icon)
                                <i class="fas {{ $item->category->icon }} mr-1"></i>
                            @endif
                            {{ $item->category->name }}
                        </span>
                    @endif
                </div>

                {{-- Info --}}
                <div class="p-4 flex flex-col flex-1">
                    <h3 class="font-bold text-gray-900 mb-1 line-clamp-1 group-hover:text-blue-600 transition">{{ $item->name }}</h3>
                    <p class="text-gray-500 text-xs line-clamp-2 mb-4 flex-1">{{ $item->description }}</p>

                    {{-- Harga & Deposit --}}
                    <div class="space-y-1 mb-4 pb-4 border-b border-gray-100">
                        <div class="flex justify-between items-center">
                            <p class="text-xs text-gray-400">Harga sewa</p>
                            <p class="text-blue-600 font-extrabold text-base">
                                Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}
                                <span class="text-gray-400 text-xs font-normal">/hari</span>
                            </p>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-xs text-gray-400">Deposit</p>
                            <p class="text-gray-600 font-semibold text-xs">
                                Rp {{ number_format($item->deposit_amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex justify-between items-center mt-auto">
                        <span class="text-xs text-gray-500">
                            <i class="fas fa-cubes mr-1"></i>Stok: <strong>{{ $item->stock }}</strong>
                        </span>
                        <a href="{{ route('item.show', $item->id) }}"
                           class="bg-gray-900 hover:bg-blue-600 text-white text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-1.5">
                            Lihat Detail
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">
        {{ $items->links() }}
    </div>

@else
    <div class="bg-white rounded-xl border border-gray-100 p-16 text-center">
        <div class="h-20 w-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-1">Tidak ada perangkat yang ditemukan</h3>
        <p class="text-gray-500 text-sm mb-4">Coba ubah filter pencarian Anda.</p>
        <a href="{{ route('catalog') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
            Lihat semua katalog
        </a>
    </div>
@endif

@endsection