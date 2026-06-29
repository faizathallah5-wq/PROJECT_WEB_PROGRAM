@extends('layouts.app')

@section('title', 'Verifikasi KTP - Rental.ly')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Verifikasi KTP</h1>
    <p class="text-gray-600">Kelola verifikasi identitas pengguna yang baru mendaftar.</p>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    @if($users->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Foto KTP</th>
                        <th class="px-6 py-3">Tanggal Upload</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->phone }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ asset('storage/' . $user->ktp_image) }}" target="_blank" class="text-blue-600 hover:underline font-medium">
                                    <i class="fas fa-eye mr-1"></i> Lihat KTP
                                </a>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $user->updated_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center space-x-2">
                                    <form action="{{ route('admin.ktp-verification.approve', $user->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 text-xs font-medium transition">
                                            <i class="fas fa-check mr-1"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.ktp-verification.reject', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak KTP user ini? User harus upload ulang.');">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-xs font-medium transition">
                                            <i class="fas fa-times mr-1"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    @else
        <div class="px-6 py-12 text-center text-gray-500">
            <i class="fas fa-check-circle text-4xl text-gray-300 mb-3 block"></i>
            <p class="font-medium">Tidak ada KTP yang menunggu verifikasi.</p>
            <p class="text-sm mt-1">Semua user yang upload KTP sudah diproses.</p>
        </div>
    @endif
</div>
@endsection