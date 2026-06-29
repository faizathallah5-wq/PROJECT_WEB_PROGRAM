@extends('layouts.app')

@section('title', 'Dashboard - Rental.ly')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h1>
    <p class="text-gray-600">Selamat datang kembali, {{ $user->name }}!</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
        <p class="text-sm text-gray-500 font-medium">Total Sewa</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_bookings'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
        <p class="text-sm text-gray-500 font-medium">Menunggu Pembayaran</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['pending_bookings'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
        <p class="text-sm text-gray-500 font-medium">Sedang Berjalan</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['active_bookings'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
        <p class="text-sm text-gray-500 font-medium">Selesai</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['completed_bookings'] }}</p>
    </div>
</div>

<!-- Quick Actions & Profile -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">Sewa Terbaru</h2>
            <a href="{{ route('my.bookings') }}" class="text-sm text-blue-600 hover:underline font-medium">Lihat Semua &rarr;</a>
        </div>
        
        @if($bookings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
                        <tr>
                            <th class="px-4 py-3 rounded-l-lg">Barang</th>
                            <th class="px-4 py-3">Tanggal Sewa</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3 rounded-r-lg">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($bookings as $booking)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $booking->item->name ?? 'Item dihapus' }}</td>
                                <td class="px-4 py-3 text-gray-600 text-sm">{{ $booking->start_date->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-gray-900 font-medium">Rp {{ number_format($booking->total_rent_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'active' => 'bg-green-100 text-green-700',
                                            'returned' => 'bg-blue-100 text-blue-700',
                                            'completed' => 'bg-purple-100 text-purple-700',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Pending',
                                            'active' => 'Aktif',
                                            'returned' => 'Dikembalikan',
                                            'completed' => 'Selesai',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-box-open text-4xl text-gray-300 mb-3 block"></i>
                <p>Anda belum memiliki riwayat sewa.</p>
                <a href="{{ route('catalog') }}" class="inline-block mt-3 text-blue-600 hover:underline font-medium">Mulai Sewa Sekarang &rarr;</a>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Profil Saya</h2>
        <div class="space-y-3 text-sm">
            <div>
                <p class="text-gray-500">Nama</p>
                <p class="font-medium text-gray-900">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-gray-500">Email</p>
                <p class="font-medium text-gray-900">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-gray-500">Telepon</p>
                <p class="font-medium text-gray-900">{{ $user->phone ?? '-' }}</p>
            </div>
        </div>
        <a href="{{ route('profile') }}" class="mt-6 block text-center bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-200 transition">
            Edit Profil & Upload KTP
        </a>
    </div>
</div>
@endsection