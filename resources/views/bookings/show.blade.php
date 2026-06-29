@extends('layouts.app')

@section('title', 'Detail Booking #' . $booking->id)

@section('content')

{{-- Breadcrumb --}}
<nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition">Dashboard</a>
    <span>/</span>
    <a href="{{ route('my.bookings') }}" class="hover:text-blue-600 transition">Pesanan Saya</a>
    <span>/</span>
    <span class="text-gray-800 font-medium">Booking #{{ $booking->id }}</span>
</nav>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl mb-6 flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl mb-6">
        @foreach($errors->all() as $error)
            <p class="text-sm">{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Kolom Kiri: Info Booking --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Info Item --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-bold text-gray-900">Detail Pesanan</h2>
                {{-- Status Badge --}}
                @php
                    $statusConfig = [
                        'pending'   => ['bg-yellow-50 text-yellow-700 border-yellow-200', 'Menunggu Pembayaran'],
                        'active'    => ['bg-blue-50 text-blue-700 border-blue-200', 'Sedang Disewa'],
                        'returned'  => ['bg-purple-50 text-purple-700 border-purple-200', 'Dikembalikan'],
                        'completed' => ['bg-green-50 text-green-700 border-green-200', 'Selesai'],
                    ];
                    $sc = $statusConfig[$booking->status] ?? ['bg-gray-50 text-gray-600 border-gray-200', ucfirst($booking->status)];
                @endphp
                <span class="text-xs font-bold px-3 py-1.5 rounded-full border {{ $sc[0] }}">
                    {{ $sc[1] }}
                </span>
            </div>
            <div class="p-6 flex gap-5">
                {{-- Gambar --}}
                <div class="w-24 h-24 bg-gray-50 rounded-xl overflow-hidden shrink-0">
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
                <div class="flex-1">
                    <p class="text-xs text-gray-400 font-medium uppercase mb-1">{{ ucfirst($booking->item->category->name) }}</p>
                    <h3 class="font-bold text-gray-900 text-lg mb-3">{{ $booking->item->name }}</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-gray-400 text-xs mb-0.5">Tanggal Mulai</p>
                            <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs mb-0.5">Tanggal Selesai</p>
                            <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs mb-0.5">Durasi</p>
                            <p class="font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) }} hari
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs mb-0.5">No. Pesanan</p>
                            <p class="font-semibold text-gray-800">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rincian Pembayaran --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Rincian Biaya</h2>
            </div>
            <div class="p-6 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Sewa</span>
                    <span class="font-semibold text-gray-800">Rp {{ number_format($booking->total_rent_price, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">DP (30%)</span>
                    <span class="font-semibold text-gray-800">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Deposit</span>
                    <span class="font-semibold text-gray-800">Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</span>
                </div>
                <div class="border-t border-gray-100 pt-3 flex justify-between">
                    <span class="text-gray-500">Bayar Pertama (DP + Deposit)</span>
                    <span class="font-bold text-blue-600 text-base">
                        Rp {{ number_format($booking->dp_amount + $booking->deposit_amount, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Pelunasan (saat ambil)</span>
                    <span class="font-semibold text-gray-800">
                        Rp {{ number_format($booking->total_rent_price - $booking->dp_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Riwayat Pembayaran --}}
        @if($booking->payments->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Riwayat Pembayaran</h2>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($booking->payments as $payment)
                <div class="px-6 py-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        {{-- Icon --}}
                        <div class="w-9 h-9 rounded-full flex items-center justify-center
                            {{ $payment->status === 'verified' ? 'bg-green-50' : ($payment->status === 'failed' ? 'bg-red-50' : 'bg-yellow-50') }}">
                            @if($payment->status === 'verified')
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @elseif($payment->status === 'failed')
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            @else
                                <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">
                                {{ $payment->payment_type === 'dp_deposit' ? 'DP + Deposit' : ($payment->payment_type === 'full_payment' ? 'Pelunasan' : ucfirst($payment->payment_type)) }}
                            </p>
                            <p class="text-xs text-gray-400">{{ $payment->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900 text-sm">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                            {{ $payment->status === 'verified' ? 'bg-green-50 text-green-600' : ($payment->status === 'failed' ? 'bg-red-50 text-red-500' : 'bg-yellow-50 text-yellow-600') }}">
                            {{ $payment->status === 'verified' ? 'Terverifikasi' : ($payment->status === 'failed' ? 'Ditolak' : 'Menunggu') }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Info Return --}}
        @if($booking->returnLog)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Info Pengembalian</h2>
            </div>
            <div class="p-6 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Tanggal Kembali</span>
                    <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($booking->returnLog->return_date)->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Status Inspeksi</span>
                    @php
                        $retConfig = [
                            'pending_inspection' => 'bg-yellow-50 text-yellow-700',
                            'inspected'          => 'bg-blue-50 text-blue-700',
                            'resolved'           => 'bg-green-50 text-green-700',
                        ];
                    @endphp
                    <span class="text-xs font-bold px-2 py-1 rounded-full {{ $retConfig[$booking->returnLog->status] ?? 'bg-gray-50 text-gray-600' }}">
                        {{ ['pending_inspection' => 'Menunggu Inspeksi', 'inspected' => 'Sedang Diperiksa', 'resolved' => 'Selesai'][$booking->returnLog->status] ?? '-' }}
                    </span>
                </div>
                @if($booking->returnLog->fine_amount > 0)
                <div class="flex justify-between">
                    <span class="text-gray-500">Denda</span>
                    <span class="font-bold text-red-600">Rp {{ number_format($booking->returnLog->fine_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($booking->returnLog->admin_notes)
                <div class="bg-gray-50 rounded-lg p-3 mt-2">
                    <p class="text-xs text-gray-400 mb-1 font-medium">Catatan Admin</p>
                    <p class="text-gray-700">{{ $booking->returnLog->admin_notes }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

    </div>

    {{-- Kolom Kanan: Aksi --}}
<div class="space-y-5">

    {{-- PENDING: Bayar dengan Midtrans --}}
    @if($booking->status === 'pending')
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900">Pembayaran</h2>
            <p class="text-xs text-gray-400 mt-0.5">Bayar DP + Deposit untuk konfirmasi booking</p>
        </div>
        <div class="p-6">
            <div class="bg-blue-50 rounded-xl p-4 mb-5 text-sm">
                <p class="text-blue-700 font-semibold mb-1">Jumlah yang harus dibayar:</p>
                <p class="text-blue-900 font-extrabold text-xl">
                    Rp {{ number_format($booking->dp_amount + $booking->deposit_amount, 0, ',', '.') }}
                </p>
                <p class="text-blue-600 text-xs mt-1">
                    DP Rp {{ number_format($booking->dp_amount, 0, ',', '.') }} + 
                    Deposit Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}
                </p>
            </div>
            <a href="{{ route('booking.pay', $booking->id) }}"
               class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition text-sm flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Bayar Sekarang
            </a>
        </div>
    </div>
    @endif

    {{-- ACTIVE: Pelunasan + Return --}}
    @if($booking->status === 'active')
    @php
        $hasFullPayment = $booking->payments
            ->whereIn('payment_type', ['full_payment'])
            ->where('status', '!=', 'failed')
            ->count() > 0;
    @endphp

    @if(!$hasFullPayment)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900">Pelunasan</h2>
            <p class="text-xs text-gray-400 mt-0.5">Bayar sisa sebelum mengambil barang</p>
        </div>
        <div class="p-6">
            <div class="bg-blue-50 rounded-xl p-4 mb-5 text-sm">
                <p class="text-blue-700 font-semibold mb-1">Sisa yang harus dilunasi:</p>
                <p class="text-blue-900 font-extrabold text-xl">
                    Rp {{ number_format($booking->total_rent_price - $booking->dp_amount, 0, ',', '.') }}
                </p>
            </div>
            {{-- Pelunasan juga lewat Midtrans --}}
            <a href="{{ route('booking.pay', $booking->id) }}"
               class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition text-sm flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Bayar Pelunasan
            </a>
        </div>
    </div>
    @endif

    @if(!$booking->returnLog)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900">Kembalikan Barang</h2>
            <p class="text-xs text-gray-400 mt-0.5">Upload foto barang saat pengembalian</p>
        </div>
        <div class="p-6">
            <form action="{{ route('booking.return', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">Foto Barang</label>
                    <input type="file" name="tenant_photo_proof" accept="image/*" required
                        class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gray-100 file:text-gray-600 file:font-semibold hover:file:bg-gray-200 transition">
                    <p class="text-xs text-gray-400 mt-1">Foto kondisi barang sebelum diserahkan</p>
                </div>
                <button type="submit"
                    onclick="return confirm('Konfirmasi pengembalian barang?')"
                    class="w-full bg-gray-900 hover:bg-gray-700 text-white font-bold py-2.5 rounded-xl transition text-sm">
                    Konfirmasi Pengembalian
                </button>
            </form>
        </div>
    </div>
    @endif
    @endif

    {{-- COMPLETED --}}
    @if($booking->status === 'completed')
    <div class="bg-white rounded-2xl border border-green-200 shadow-sm p-6 text-center">
        <div class="w-14 h-14 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="font-bold text-gray-900">Sewa Selesai</p>
        <p class="text-gray-400 text-xs mt-1">Terima kasih sudah menyewa di Rental.ly</p>
        <a href="{{ route('catalog') }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
            Sewa Lagi
        </a>
    </div>
    @endif

</div>
    @if($booking->status == 'pending' || $booking->payment_status != 'settlement')
    <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
        <p class="text-yellow-800 text-sm text-center mb-3">
            Sudah bayar tapi status belum berubah?
        </p>
        <div class="text-center">
            <a href="{{ route('booking.check.payment', $booking->id) }}" 
            class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg">
                🔄 Sinkronisasi Status Pembayaran
            </a>
        </div>
    </div>
    @endif
@endsection