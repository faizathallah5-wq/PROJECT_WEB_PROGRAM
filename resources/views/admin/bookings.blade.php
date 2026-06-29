@extends('layouts.app')

@section('title', 'Kelola Bookings - Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Bookings</h1>
    <p class="text-gray-600">Pantau dan update status semua peminjaman.</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Item</th>
                    <th class="px-6 py-3">Periode</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @foreach($bookings as $booking)
                    <tr class="hover:bg-gray-50">

                        {{-- ID --}}
                        <td class="px-6 py-4 font-medium">
                            #{{ $booking->id }}
                        </td>

                        {{-- Customer --}}
                        <td class="px-6 py-4">
                            <p class="font-medium">{{ $booking->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $booking->user->email }}</p>

                            @if(in_array($booking->status, ['paid', 'active', 'returned', 'completed']))
                                <div class="mt-2 text-xs text-gray-600 space-y-1">
                                    <p>
                                        <strong>No HP:</strong>
                                        {{ $booking->user->phone ?? '-' }}
                                    </p>

                                    <p>
                                        <strong>Alamat:</strong>
                                        {{ $booking->user->address ?? '-' }}
                                    </p>

                                    @if($booking->user->ktp_image)
                                        <a href="{{ asset('storage/' . $booking->user->ktp_image) }}"
                                           target="_blank"
                                           class="inline-block text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                            📄 Lihat KTP
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </td>

                        {{-- Item --}}
                        <td class="px-6 py-4">
                            {{ $booking->item->name }}
                        </td>

                        {{-- Periode --}}
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $booking->start_date->format('d M Y') }}
                            <br>
                            s/d
                            {{ $booking->end_date->format('d M Y') }}
                        </td>

                        {{-- Total --}}
                        <td class="px-6 py-4 font-medium">
                            Rp {{ number_format($booking->total_rent_price, 0, ',', '.') }}
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'pending'   => 'bg-yellow-100 text-yellow-700',
                                    'paid'      => 'bg-teal-100 text-teal-700',
                                    'active'    => 'bg-green-100 text-green-700',
                                    'returned'  => 'bg-blue-100 text-blue-700',
                                    'completed' => 'bg-purple-100 text-purple-700',
                                ];
                            @endphp

                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.bookings.update', $booking->id) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('PUT')

                                <select name="status"
                                        onchange="this.form.submit()"
                                        class="text-xs border border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-blue-500">
                                    <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="paid" {{ $booking->status === 'paid' ? 'selected' : '' }}>
                                        Paid
                                    </option>

                                    <option value="active" {{ $booking->status === 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="returned" {{ $booking->status === 'returned' ? 'selected' : '' }}>
                                        Returned
                                    </option>

                                    <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>
                                </select>
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-200">
        {{ $bookings->links() }}
    </div>
</div>
@endsection