@extends('layouts.app')

@section('title', 'Home - Rental.ly')

@section('content')

{{-- Hero Section --}}
<section class="bg-white rounded-2xl overflow-hidden mb-12 border border-gray-100 shadow-sm">
    <div class="flex flex-col md:flex-row items-center">
        <!-- Left Content -->
        <div class="flex-1 px-10 py-14 md:py-16">
            <span class="inline-flex items-center gap-1.5 bg-indigo-50 text-indigo-600 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-6">
                ✦ NEW ARRIVALS
            </span>
            
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-4">
                Precision hardware,<br>
                <span class="text-blue-600">delivered.</span>
            </h1>
            
            <p class="text-gray-500 text-base mb-8 max-w-md">
                Access the latest laptops, cameras, and professional audio gear without the commitment of ownership. 
                Rent by the day, week, or month.
            </p>

            <form action="{{ route('catalog') }}" method="GET" class="flex items-center gap-2 max-w-sm">
                <input type="text" name="search" placeholder="Find your next gear..."
                    class="flex-1 border border-gray-200 rounded-lg px-5 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" 
                    value="{{ request('search') }}">
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-lg transition whitespace-nowrap">
                    Search
                </button>
            </form>
        </div>

        <!-- Right Image -->
        <div class="flex-1 hidden md:block self-stretch relative">
            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&q=80" 
                 alt="Hero" 
                 class="w-full h-full object-cover min-h-[420px]">
        </div>
    </div>
</section>

{{-- Explore by Category --}}
<section class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Explore by Category</h2>
        <a href="{{ route('catalog') }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold flex items-center gap-1">
            View Catalog →
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Big Laptop Card -->
        <a href="{{ route('catalog', ['category' => 'Laptop']) }}" 
           class="lg:col-span-7 relative rounded-2xl overflow-hidden h-96 group block">
            <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&q=80"
                 alt="Laptops" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
            <div class="absolute bottom-8 left-8 text-white">
                <p class="font-bold text-3xl leading-tight mb-1">Laptops & Workstations</p>
                <p class="text-lg text-white/80">High-performance machines for any project.</p>
            </div>
        </a>

        <!-- Right Side Cards -->
        <div class="lg:col-span-5 flex flex-col gap-6">
            <a href="{{ route('catalog', ['category' => 'Kamera']) }}" 
               class="relative rounded-2xl overflow-hidden h-1/2 group block">
                <img src="https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=600&q=80"
                     alt="Cameras" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white">
                    <p class="font-bold text-2xl">Cameras & Lenses</p>
                </div>
            </a>

            <a href="{{ route('catalog', ['category' => 'Audio']) }}" 
               class="relative rounded-2xl overflow-hidden h-1/2 group block">
                <img src="https://images.unsplash.com/photo-1598653222000-6b7b7a552625?w=600&q=80"
                     alt="Audio" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white">
                    <p class="font-bold text-2xl">Pro Audio</p>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- How it Works --}}
<section class="bg-white rounded-2xl border border-gray-100 shadow-sm px-8 py-12 mb-12">
    <h2 class="text-2xl font-bold text-gray-900 text-center mb-10">How it Works</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                <span class="text-3xl">🔍</span>
            </div>
            <p class="font-bold text-lg text-gray-900 mb-2">1. Choose Gear</p>
            <p class="text-gray-500">Browse our curated catalog of precision hardware.</p>
        </div>

        <div class="flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                <span class="text-3xl">📅</span>
            </div>
            <p class="font-bold text-lg text-gray-900 mb-2">2. Set Duration</p>
            <p class="text-gray-500">Rent for a single shoot, day or an entire month.</p>
        </div>

        <div class="flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                <span class="text-3xl">🚚</span>
            </div>
            <p class="font-bold text-lg text-gray-900 mb-2">3. Delivered to You</p>
            <p class="text-gray-500">We ship fast in secure cases. Use it, pack it up, and return.</p>
        </div>
    </div>
</section>

{{-- Top-Rated Hardware --}}
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Top-Rated Hardware</h2>

    @if($topRated->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($topRated as $item)
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition border border-gray-100 group">
                    <div class="relative">
                        <div class="h-52 bg-gray-50 flex items-center justify-center overflow-hidden">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" 
                                     alt="{{ $item->name }}" 
                                     class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-20 h-20 bg-gray-200 rounded-2xl flex items-center justify-center">
                                    <span class="text-gray-400 text-4xl">📸</span>
                                </div>
                            @endif
                        </div>
                        <span class="absolute top-4 left-4 bg-white/95 backdrop-blur text-emerald-600 text-xs font-bold px-3 py-1 rounded-full">
                            Available
                        </span>
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">{{ $item->category }}</p>
                        <h3 class="font-bold text-gray-900 mb-3 line-clamp-2">{{ $item->name }}</h3>
                        
                        <div class="flex justify-between items-end">
                            <div>
                                <span class="text-blue-600 font-bold text-2xl">
                                    Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}
                                </span>
                                <span class="text-gray-400 text-sm"> / day</span>
                            </div>
                            <a href="{{ route('item.show', $item->id) }}" 
                               class="bg-gray-900 hover:bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition">
                                Rent
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
            <p class="text-gray-500">Belum ada perangkat unggulan saat ini.</p>
        </div>
    @endif
</section>

@endsection