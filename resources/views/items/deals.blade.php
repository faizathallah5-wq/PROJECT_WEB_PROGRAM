@extends('layouts.app')

@section('title', 'Deals - Rental.ly')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">🔥 Deals Spesial</h1>
    <p class="text-gray-600">Barang dengan harga sewa di bawah Rp 100.000/hari!</p>
</div>

@if($items->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($items as $item)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition group">
                <a href="{{ route('item.show', $item->id) }}">
                    <div class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden relative">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="h-full w-full object-cover group-hover:scale-110 transition duration-300">
                        @else
                            <i class="fas fa-box-open text-6xl text-gray-300"></i>
                        @endif
                        
                        <span class="absolute top-3 left-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                            DEAL!
                        </span>
                    </div>
                    
                    <div class="p-4">
                        <span class="inline-block px-2 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full uppercase mb-2">
                            {{ $item->category }}
                        </span>
                        <h3 class="font-bold text-gray-900 mb-1 line-clamp-2">{{ $item->name }}</h3>
                        <p class="text-gray-500 text-sm mb-3 line-clamp-2 h-10">{{ $item->description }}</p>
                        
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <span class="text-blue-600 font-bold text-lg">Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}</span>
                                <span class="text-xs text-gray-500">/hari</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $items->links() }}
    </div>
@else
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <i class="fas fa-tag text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-700 mb-2">Belum ada deals</h3>
        <p class="text-gray-500">Nantikan promo menarik dari kami!</p>
    </div>
@endif
@endsection