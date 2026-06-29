@extends('layouts.app')

@section('title', 'Profil - Rental.ly')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Profil</h1>
    <p class="text-gray-600">Perbarui informasi akun Anda.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Form Update Profile -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Informasi Akun -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-user-circle text-blue-500"></i>
                Informasi Akun
            </h2>
            
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="address" rows="3" placeholder="Masukkan alamat lengkap Anda"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('address', $user->address) }}</textarea>
                </div>

                <hr class="my-6">
                
                <!-- Ubah Password -->
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-lock text-blue-500"></i>
                    Ubah Password
                </h3>
                <p class="text-sm text-gray-500 mb-4">Kosongkan jika tidak ingin mengubah password.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                {{-- ============================================ --}}
                {{-- VERIFIKASI KTP - HANYA MUNCUL UNTUK CUSTOMER --}}
                {{-- ============================================ --}}
                @if($user->role !== 'admin')
                <hr class="my-6">
                
                <!-- Upload KTP -->
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-id-card text-blue-500"></i>
                    Verifikasi Identitas (KTP)
                </h3>
                <p class="text-sm text-gray-500 mb-4">Upload foto KTP untuk dapat melakukan pemesanan. KTP akan diverifikasi oleh admin.</p>

                {{-- Status KTP --}}
                @php
                    $hasKtp = !empty($user->ktp_image);
                    $isVerified = isset($user->ktp_verified_at) && $user->ktp_verified_at !== null;
                @endphp

                @if($hasKtp && $isVerified)
                    {{-- ✅ KTP Terverifikasi --}}
                    <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4 mb-4">
                        <div class="flex items-start gap-3">
                            <div class="h-10 w-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-green-800">KTP Terverifikasi</p>
                                <p class="text-sm text-green-700 mt-1">Identitas Anda telah diverifikasi. Anda dapat melakukan pemesanan.</p>
                                <p class="text-xs text-green-600 mt-2">
                                    <i class="fas fa-calendar-check mr-1"></i>
                                    Diverifikasi pada: {{ \Carbon\Carbon::parse($user->ktp_verified_at)->format('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>

                @elseif($hasKtp && !$isVerified)
                    {{-- ⏳ Menunggu Verifikasi --}}
                    <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-4 mb-4">
                        <div class="flex items-start gap-3">
                            <div class="h-10 w-10 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-yellow-800">Menunggu Verifikasi Admin</p>
                                <p class="text-sm text-yellow-700 mt-1">KTP Anda sedang dalam proses verifikasi oleh admin. Biasanya membutuhkan waktu 1-24 jam.</p>
                                <p class="text-xs text-yellow-600 mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Anda belum dapat melakukan pemesanan hingga KTP diverifikasi.
                                </p>
                            </div>
                        </div>
                    </div>

                @else
                    {{-- ⚠️ Belum Upload KTP --}}
                    <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-4 mb-4">
                        <div class="flex items-start gap-3">
                            <div class="h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-blue-600 text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-blue-800">Verifikasi Diperlukan</p>
                                <p class="text-sm text-blue-700 mt-1">Upload foto KTP Anda untuk dapat melakukan pemesanan. Pastikan foto jelas dan terbaca.</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Preview KTP --}}
                @if($hasKtp)
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">KTP Saat Ini</label>
                        <div class="relative inline-block group">
                            <img src="{{ asset('storage/' . $user->ktp_image) }}" alt="KTP" 
                                class="h-40 rounded-lg border-2 border-gray-200 cursor-pointer hover:border-blue-500 transition"
                                onclick="window.open(this.src)">
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition rounded-lg flex items-center justify-center">
                                <span class="text-white text-sm font-medium">
                                    <i class="fas fa-search-plus mr-1"></i> Klik untuk memperbesar
                                </span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Upload foto baru untuk mengganti KTP saat ini.
                        </p>
                    </div>
                @endif

                {{-- Upload Input --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $hasKtp ? 'Ganti Foto KTP' : 'Upload Foto KTP' }}
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer"
                         onclick="document.getElementById('ktp_image').click()">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                        <p class="text-sm text-gray-600">Klik untuk upload foto KTP</p>
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, JPEG (Max 2MB)</p>
                        <input type="file" id="ktp_image" name="ktp_image" accept="image/*" class="hidden">
                        <img id="ktp_preview" class="hidden mt-3 mx-auto max-h-32 rounded-lg">
                    </div>
                    @error('ktp_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                @endif
                {{-- ============================================ --}}
                {{-- AKHIR VERIFIKASI KTP --}}
                {{-- ============================================ --}}

                <div class="pt-4 border-t">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition transform hover:-translate-y-0.5">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="space-y-6">
        <!-- Status Akun -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-500"></i>
                Status Akun
            </h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">
                        <i class="fas fa-user-tag text-gray-400 mr-2"></i>Role
                    </span>
                    @if($user->role === 'admin')
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700 uppercase">
                            <i class="fas fa-shield-alt mr-1"></i>Admin
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 uppercase">
                            <i class="fas fa-user mr-1"></i>Customer
                        </span>
                    @endif
                </div>
                
                {{-- Status KTP - HANYA UNTUK CUSTOMER --}}
                @if($user->role !== 'admin')
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">
                        <i class="fas fa-id-card text-gray-400 mr-2"></i>Status KTP
                    </span>
                    @if($hasKtp && $isVerified)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            ✓ Terverifikasi
                        </span>
                    @elseif($hasKtp)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                            ⏳ Menunggu
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                            ✗ Belum Upload
                        </span>
                    @endif
                </div>
                @endif
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">
                        <i class="fas fa-calendar text-gray-400 mr-2"></i>Bergabung
                    </span>
                    <span class="text-sm text-gray-900">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Panduan Verifikasi - HANYA UNTUK CUSTOMER --}}
        @if($user->role !== 'admin')
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-lightbulb text-yellow-500"></i>
                Panduan Upload KTP
            </h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 text-xs"></i>
                    <span>Foto KTP harus jelas dan terbaca</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 text-xs"></i>
                    <span>Pastikan tidak ada glare/pantulan cahaya</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 text-xs"></i>
                    <span>Semua informasi harus terlihat lengkap</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 text-xs"></i>
                    <span>Format: JPG, PNG, atau JPEG</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 text-xs"></i>
                    <span>Ukuran maksimal 2MB</span>
                </li>
            </ul>
        </div>

        <!-- Info Keamanan -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
            <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                <i class="fas fa-shield-alt text-green-500"></i>
                Data Anda Aman
            </h3>
            <p class="text-sm text-gray-600">
                Informasi KTP Anda disimpan dengan aman dan hanya digunakan untuk proses verifikasi penyewaan. Kami menjamin kerahasiaan data Anda.
            </p>
        </div>
        @endif

        {{-- Info Khusus Admin - Muncul jika role admin --}}
        @if($user->role === 'admin')
        <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-xl p-6 border border-red-100">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-shield-alt text-red-500"></i>
                Akses Administrator
            </h3>
            <p class="text-sm text-gray-700 mb-4">
                Sebagai admin, Anda memiliki akses penuh untuk mengelola sistem rental.
            </p>
            <div class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-sm text-red-700 hover:text-red-900 font-medium">
                    <i class="fas fa-tachometer-alt w-4"></i>
                    <span>Dashboard Admin</span>
                </a>
                <a href="{{ route('admin.items') }}" class="flex items-center gap-2 text-sm text-red-700 hover:text-red-900 font-medium">
                    <i class="fas fa-box w-4"></i>
                    <span>Kelola Items</span>
                </a>
                <a href="{{ route('admin.bookings') }}" class="flex items-center gap-2 text-sm text-red-700 hover:text-red-900 font-medium">
                    <i class="fas fa-calendar-check w-4"></i>
                    <span>Kelola Bookings</span>
                </a>
                <a href="{{ route('admin.payments') }}" class="flex items-center gap-2 text-sm text-red-700 hover:text-red-900 font-medium">
                    <i class="fas fa-credit-card w-4"></i>
                    <span>Verifikasi Pembayaran</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-500"></i>
                Info Admin
            </h3>
            <p class="text-sm text-gray-600">
                Admin tidak memerlukan verifikasi KTP. Anda dapat langsung mengelola sistem rental.
            </p>
        </div>
        @endif
    </div>
</div>

<script>
// Preview KTP sebelum upload (hanya jika elemen ada)
const ktpInput = document.getElementById('ktp_image');
if (ktpInput) {
    ktpInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('ktp_preview');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
}
</script>
@endsection