@extends('layouts.app')

@section('title', 'Pembayaran Booking #' . $booking->id)

@section('content')
<div class="max-w-lg mx-auto py-12 px-4">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center">
        
        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
        </div>

        <h2 class="font-bold text-gray-900 text-xl mb-1">Selesaikan Pembayaran</h2>
        <p class="text-gray-400 text-sm mb-6">Booking #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }} — {{ $booking->item->name }}</p>

        <div class="bg-blue-50 rounded-xl p-4 mb-6">
            <p class="text-blue-700 text-sm font-semibold mb-1">Total Pembayaran</p>
            <p class="text-blue-900 font-extrabold text-2xl">
                Rp {{ number_format($booking->dp_amount + $booking->deposit_amount, 0, ',', '.') }}
            </p>
            <p class="text-blue-500 text-xs mt-1">
                DP Rp {{ number_format($booking->dp_amount, 0, ',', '.') }} + 
                Deposit Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}
            </p>
        </div>

        <button id="pay-button"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Bayar Sekarang via Midtrans
        </button>

        <a href="{{ route('booking.show', $booking->id) }}" 
           class="mt-3 block text-sm text-gray-400 hover:text-gray-600 transition">
            ← Kembali ke Detail Booking
        </a>
    </div>
</div>

{{-- Midtrans Snap JS --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function (result) {
                window.location.href = '{{ route('booking.show', $booking->id) }}?payment=success';
            },
            onPending: function (result) {
                window.location.href = '{{ route('booking.show', $booking->id) }}?payment=pending';
            },
            onError: function (result) {
                window.location.href = '{{ route('booking.show', $booking->id) }}?payment=error';
            },
            onClose: function () {
                // User tutup popup tanpa bayar
            }
        });
    });
</script>
@endsection