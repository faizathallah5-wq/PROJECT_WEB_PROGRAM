@extends('layouts.app')

@section('title', 'Inspeksi Pengembalian - Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Inspeksi Pengembalian</h1>
    <p class="text-gray-600">Periksa kondisi barang yang dikembalikan customer.</p>
</div>

<div class="space-y-6">
    @foreach($returns as $return)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Booking #{{ $return->booking->id }}</h3>
                    <p class="text-sm text-gray-500">{{ $return->booking->user->name }} • {{ $return->return_date->format('d M Y') }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold 
                    {{ $return->status === 'resolved' ? 'bg-green-100 text-green-700' : 
                       ($return->status === 'inspected' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                    {{ ucfirst(str_replace('_', ' ', $return->status)) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-700 mb-2">Item</p>
                    <p class="text-gray-900">{{ $return->booking->item->name }}</p>
                    <p class="text-sm text-gray-500">{{ $return->booking->item->category }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700 mb-2">Periode Sewa</p>
                    <p class="text-gray-900">{{ $return->booking->start_date->format('d M Y') }} - {{ $return->booking->end_date->format('d M Y') }}</p>
                </div>
            </div>

            <div class="mb-4">
                <p class="text-sm font-medium text-gray-700 mb-2">Foto Kondisi Barang (dari Customer)</p>
                @if($return->tenant_photo_proof)
                    <img src="{{ asset('storage/' . $return->tenant_photo_proof) }}" 
                        class="h-48 rounded-lg border object-cover cursor-pointer hover:opacity-90" 
                        onclick="window.open(this.src)">
                @endif
            </div>

            @if($return->status !== 'resolved')
                <form action="{{ route('admin.returns.update', $return->id) }}" method="POST" class="border-t pt-4">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Inspeksi</label>
                            <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="inspected" {{ $return->status === 'inspected' ? 'selected' : '' }}>Sedang Diperiksa</option>
                                <option value="resolved" {{ $return->status === 'resolved' ? 'selected' : '' }}>Selesai - Barang Baik</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Denda (jika ada)</label>
                            <input type="number" name="fine_amount" value="{{ $return->fine_amount }}" min="0" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Admin</label>
                        <textarea name="admin_notes" rows="2" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ $return->admin_notes }}</textarea>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700">
                        Update Status
                    </button>
                </form>
            @else
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <p class="text-sm text-green-800"><i class="fas fa-check-circle mr-2"></i>Pengembalian selesai diproses.</p>
                    @if($return->admin_notes)
                        <p class="text-sm text-green-700 mt-2"><strong>Catatan:</strong> {{ $return->admin_notes }}</p>
                    @endif
                    @if($return->fine_amount > 0)
                        <p class="text-sm text-green-700"><strong>Denda:</strong> Rp {{ number_format($return->fine_amount, 0, ',', '.') }}</p>
                    @endif
                </div>
            @endif
        </div>
    @endforeach
</div>

<div class="mt-6">
    {{ $returns->links() }}
</div>
@endsection