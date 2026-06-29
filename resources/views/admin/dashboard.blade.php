@extends('layouts.app')

@section('title', 'Admin Dashboard - Rental.ly')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
    <p class="text-gray-600">Panel administrasi untuk mengelola sistem rental.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Items</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_items'] }}</p>
            </div>
            <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-box text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">Booking Aktif</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['active_bookings'] }}</p>
            </div>
            <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-check text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">Pending Payment</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['pending_payments'] }}</p>
            </div>
            <div class="h-12 w-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Revenue</p>
                <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            </div>
            <div class="h-12 w-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-900">Booking Terbaru</h2>
        <a href="{{ route('admin.bookings') }}" class="text-sm text-blue-600 hover:underline font-medium">Lihat Semua &rarr;</a>
    </div>
    
    @if($recentBookings->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Customer</th>
                        <th class="px-6 py-3">Item</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($recentBookings as $booking)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">#{{ $booking->id }}</td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $booking->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $booking->user->email }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ $booking->item->name }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $booking->start_date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 font-medium">Rp {{ number_format($booking->total_rent_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'pending'   => 'bg-yellow-100 text-yellow-700',
                                        'active'    => 'bg-green-100 text-green-700',
                                        'returned'  => 'bg-blue-100 text-blue-700',
                                        'completed' => 'bg-purple-100 text-purple-700',
                                        'paid'      => 'bg-teal-100 text-teal-700',   // ← tambahkan ini
                                    ];
                                @endphp

                                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="px-6 py-12 text-center text-gray-500">
            <i class="fas fa-inbox text-4xl text-gray-300 mb-3 block"></i>
            <p>Belum ada booking</p>
        </div>
    @endif
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('admin.items') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition group">
        <div class="flex items-center space-x-4">
            <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center group-hover:bg-blue-200 transition">
                <i class="fas fa-box text-blue-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Kelola Items</h3>
                <p class="text-sm text-gray-500">Tambah, edit, hapus barang</p>
            </div>
        </div>
    </a>

    <!-- DIUBAH: Dari Verifikasi Pembayaran menjadi Verifikasi KTP -->
    <a href="{{ route('admin.ktp-verification') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition group">
        <div class="flex items-center space-x-4">
            <div class="h-12 w-12 bg-indigo-100 rounded-full flex items-center justify-center group-hover:bg-indigo-200 transition">
                <i class="fas fa-id-card text-indigo-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Verifikasi KTP</h3>
                <p class="text-sm text-gray-500">Verifikasi identitas pengguna</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.returns') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition group">
        <div class="flex items-center space-x-4">
            <div class="h-12 w-12 bg-orange-100 rounded-full flex items-center justify-center group-hover:bg-orange-200 transition">
                <i class="fas fa-undo text-orange-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Inspeksi Pengembalian</h3>
                <p class="text-sm text-gray-500">Cek kondisi barang</p>
            </div>
        </div>
    </a>
</div>
@endsection