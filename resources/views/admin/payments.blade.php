@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran - Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Verifikasi Pembayaran</h1>
    <p class="text-gray-600">Periksa dan verifikasi bukti pembayaran dari customer.</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Item</th>
                    <th class="px-6 py-3">Tipe</th>
                    <th class="px-6 py-3">Jumlah</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Bukti</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($payments as $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">#{{ $payment->id }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium">{{ $payment->booking->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $payment->booking->user->email }}</p>
                        </td>
                        <td class="px-6 py-4">{{ $payment->booking->item->name }}</td>
                        <td class="px-6 py-4 capitalize">{{ str_replace('_', ' ', $payment->payment_type) }}</td>
                        <td class="px-6 py-4 font-medium">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">{{ $payment->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">
                            @if($payment->payment_proof)
                                <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" 
                                    class="text-blue-600 hover:underline text-sm">
                                    <i class="fas fa-eye mr-1"></i>Lihat
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'verified' => 'bg-green-100 text-green-700',
                                    'failed' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColors[$payment->status] }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($payment->status === 'pending')
                                <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST" class="inline space-x-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="verified">
                                    <button type="submit" class="text-green-600 hover:text-green-800 font-medium text-sm">
                                        <i class="fas fa-check mr-1"></i>Approve
                                    </button>
                                    <input type="hidden" name="status_fail" value="failed">
                                    <button type="button" onclick="this.form.querySelector('[name=status]').value='failed'; this.form.submit()" 
                                        class="text-red-600 hover:text-red-800 font-medium text-sm">
                                        <i class="fas fa-times mr-1"></i>Reject
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $payments->links() }}
    </div>
</div>
@endsection