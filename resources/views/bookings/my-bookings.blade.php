@extends('layouts.app')

@section('title', 'Pesanan Saya - Rental.ly')

@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900">Pesanan Saya</h1>
        <p class="text-gray-500 mt-1">Riwayat dan status semua pesanan kamu.</p>
    </div>
    <a href="{{ route('catalog') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition">
        + Sewa Baru
    </a>
</div>

@if($bookings->count() > 0)

    {{-- Filter Tab Status --}}
    @php
        $activeTab = request('status', 'all');
        $tabs = [
            'all'       => 'Semua',
            'pending'   => 'Menunggu Bayar',
            'active'    => 'Aktif',
            'returned'  => 'Dikembalikan',
            'completed' => 'Selesai',
        ];
    @endphp
    <div class="flex gap-2 flex-wrap mb-6">
        @foreach($tabs as $key => $label)
            <a href="{{ route('my.bookings', $key !== 'all' ? ['status' => $key] : []) }}"
               class="text-sm font-semibold px-4 py-1.5 rounded-full transition
                      {{ $activeTab === $key
                         ? 'bg-blue-600 text-white'
                         : 'bg-white text-gray-500 border border-gray-200 hover:border-blue-300 hover:text-blue-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @foreach($bookings as $booking)
        @php
            $statusConfig = [
                'pending'   => ['bg-yellow-50 text-yellow-700 border-yellow-200', 'Menunggu Pembayaran'],
                'active'    => ['bg-blue-50 text-blue-700 border-blue-200', 'Sedang Disewa'],
                'returned'  => ['bg-purple-50 text-purple-700 border-purple-200', 'Dikembalikan'],
                'completed' => ['bg-green-50 text-green-700 border-green-200', 'Selesai'],
            ];
            $sc = $statusConfig[$booking->status] ?? ['bg-gray-50 text-gray-600 border-gray-200', ucfirst($booking->status)];
        @endphp
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden">
            <div class="flex flex-col sm:flex-row gap-0">
                
                {{-- Gambar --}}
                <div class="sm:w-40 h-36 sm:h-auto bg-gray-50 shrink-0 overflow-hidden">
                    @if($booking->item->image)
                        <img src="{{ asset('storage/' . $booking->item->image) }}"
                             alt="{{ $booking->item->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1 p-5 flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs text-gray-400">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full border {{ $sc[0] }}">{{ $sc[1] }}</span>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ $booking->item->name }}</h3>
                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-gray-500">
                            <span>
                                📅 {{ \Carbon\Carbon::parse($booking->start_date)->format('d M') }}
                                – {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                            </span>
                            <span>
                                ⏱ {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) }} hari
                            </span>
                        </div>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-xs text-gray-400 mb-0.5">Total Sewa</p>
                        <p class="font-extrabold text-gray-900 text-lg">Rp {{ number_format($booking->total_rent_price, 0, ',', '.') }}</p>
                        <a href="{{ route('booking.show', $booking->id) }}"
                           class="mt-3 inline-block bg-gray-900 hover:bg-blue-600 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

@else
    <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
        <svg class="w-14 h-14 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p class="font-bold text-gray-700 text-lg mb-1">Belum ada pesanan</p>
        <p class="text-gray-400 text-sm mb-6">Mulai sewa perangkat favoritmu sekarang.</p>
        <a href="{{ route('catalog') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl transition">
            Lihat Katalog
        </a>
    </div>
@endif

@endsection