@extends('layouts.app')

@section('title', 'Pembayaran QRIS - Rental.ly')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white rounded-xl shadow-sm p-8 text-center">
            <h1 class="text-2xl font-bold mb-2">Scan QR Code untuk Pembayaran</h1>
            <p class="text-gray-600 mb-6">Silakan scan QR code di bawah ini menggunakan aplikasi GoPay, ShopeePay, atau e-wallet lainnya.</p>

            <!-- Detail Transaksi -->
            <div class="bg-gray-50 p-4 rounded-lg mb-6 inline-block">
                <p class="text-sm text-gray-500">Order ID</p>
                <p class="font-bold text-lg">BOOKING-{{ $booking->id }}</p>
                <p class="text-sm text-gray-500 mt-2">Total Pembayaran</p>
                <p class="font-bold text-2xl text-blue-600">Rp {{ number_format($booking->total_rent_price, 0, ',', '.') }}</p>
            </div>

            <!-- Gambar QR Code -->
            <div class="flex justify-center mb-6">
                <img src="{{ $qrCodeUrl }}" alt="QR Code QRIS" class="w-64 h-64 border-4 border-gray-200 rounded-lg p-2">
            </div>

            <!-- Aksi -->
            <div class="space-y-3">
                <form action="{{ route('booking.qris.check', $booking->id) }}" method="GET">
                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        <i class="fas fa-check-circle mr-2"></i> Saya Sudah Membayar
                    </button>
                </form>
                
                <a href="{{ route('booking.show', $booking->id) }}" class="block w-full bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Kembali ke Detail Booking
                </a>
            </div>

            <p class="text-xs text-gray-400 mt-6">
                * QR Code akan kedaluwarsa dalam 15 menit.
            </p>
        </div>
    </div>
</div>
@endsection