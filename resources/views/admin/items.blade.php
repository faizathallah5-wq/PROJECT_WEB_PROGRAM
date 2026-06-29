@extends('layouts.app')

@section('title', 'Kelola Items - Admin')

@section('content')
<div class="space-y-6">
    
    <!-- Header dengan Gradient -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-8 text-white shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-box-open mr-2"></i>Kelola Items
                </h1>
                <p class="text-blue-100">Tambah, edit, dan hapus barang sewa dengan mudah.</p>
            </div>
            <div class="flex gap-3">
                <button onclick="openCategoryModal()" 
                    class="bg-white/20 backdrop-blur-sm text-white px-5 py-3 rounded-xl font-semibold hover:bg-white/30 transition-all border border-white/30">
                    <i class="fas fa-tags mr-2"></i>Kelola Kategori
                </button>
                <button onclick="document.getElementById('addItemModal').classList.remove('hidden')" 
                    class="bg-white text-blue-600 px-6 py-3 rounded-xl font-semibold hover:bg-blue-50 transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <i class="fas fa-plus mr-2"></i>Tambah Item
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Items</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $items->total() }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Tersedia</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $items->where('stock', '>', 0)->count() }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-red-500 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Stok Habis</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $items->where('stock', 0)->count() }}</p>
                </div>
                <div class="h-12 w-12 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-xl shadow-sm p-4">
        <div class="flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" id="searchInput" placeholder="Cari item berdasarkan nama..." 
                    class="w-full pl-11 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <select id="categoryFilter" class="w-full md:w-56 px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Semua Kategori</option>
                <!-- Kategori akan di-load via JavaScript -->
            </select>
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left" id="itemsTable">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Gambar</th>
                        <th class="px-6 py-4 font-semibold">Nama & Deskripsi</th>
                        <th class="px-6 py-4 font-semibold">Kategori</th>
                        <th class="px-6 py-4 font-semibold">Harga/Hari</th>
                        <th class="px-6 py-4 font-semibold">Deposit</th>
                        <th class="px-6 py-4 font-semibold">Stok</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-blue-50/30 transition item-row" 
                            data-name="{{ strtolower($item->name) }}" 
                            data-category-id="{{ $item->category_id }}">
                            <td class="px-6 py-4">
                                <div class="h-14 w-14 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center overflow-hidden shadow-sm">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" 
                                            class="h-full w-full object-cover" 
                                            alt="{{ $item->name }}"
                                            onerror="this.parentElement.innerHTML='<i class=\'fas fa-box text-gray-400 text-xl\'></i>'">
                                    @else
                                        <i class="fas fa-box-open text-gray-400 text-xl"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $item->name }}</p>
                                <p class="text-xs text-gray-500 line-clamp-1 mt-1">{{ $item->description }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->category)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 border border-blue-200">
                                        @if($item->category->icon)
                                            <i class="fas {{ $item->category->icon }}"></i>
                                        @endif
                                        {{ $item->category->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-900">Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500">per hari</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-700">Rp {{ number_format($item->deposit_amount, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->stock > 0)
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-green-100 text-green-700 border border-green-200">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        {{ $item->stock }} unit
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-100 text-red-700 border border-red-200">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick='editItem(@json($item))' 
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-blue-50 text-blue-600 hover:bg-blue-100 transition border border-blue-200">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </button>
                                    
                                    <form action="{{ route('admin.items.delete', $item->id) }}" method="POST" class="inline" 
                                        onsubmit="return confirmDelete('{{ addslashes($item->name) }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 transition border border-red-200">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-20 w-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-box-open text-gray-400 text-3xl"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Belum ada item</h3>
                                    <p class="text-gray-500 text-sm mb-4">Mulai tambahkan barang sewa pertama Anda.</p>
                                    <button onclick="document.getElementById('addItemModal').classList.remove('hidden')" 
                                        class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                                        <i class="fas fa-plus mr-2"></i>Tambah Item
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($items->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ============================================ -->
<!-- ADD ITEM MODAL -->
<!-- ============================================ -->
<div id="addItemModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-fadeIn">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl animate-slideUp">
        <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-t-2xl">
            <h2 class="text-xl font-bold flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                Tambah Item Baru
            </h2>
            <button onclick="document.getElementById('addItemModal').classList.add('hidden')" 
                class="text-white/80 hover:text-white transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tag text-blue-500 mr-1"></i> Nama Barang
                </label>
                <input type="text" name="name" required placeholder="Contoh: iPhone 15 Pro Max"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-list text-blue-500 mr-1"></i> Kategori
                    </label>
                    <select name="category_id" id="add_category_id" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition">
                        <option value="">-- Pilih Kategori --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-cubes text-blue-500 mr-1"></i> Stok
                    </label>
                    <input type="number" name="stock" required min="0" placeholder="0"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left text-blue-500 mr-1"></i> Deskripsi
                </label>
                <textarea name="description" required rows="3" placeholder="Deskripsikan barang sewa Anda..."
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave text-blue-500 mr-1"></i> Harga Sewa/Hari (Rp)
                    </label>
                    <input type="number" name="rental_price_per_day" required min="0" placeholder="100000"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-shield-alt text-blue-500 mr-1"></i> Deposit (Rp)
                    </label>
                    <input type="number" name="deposit_amount" required min="0" placeholder="500000"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-image text-blue-500 mr-1"></i> Gambar Barang
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer" 
                     onclick="document.getElementById('add_image').click()">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                    <p class="text-sm text-gray-600">Klik untuk upload gambar</p>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG, JPEG (Max 2MB)</p>
                    <input type="file" id="add_image" name="image" accept="image/*" class="hidden">
                    <img id="add_image_preview" class="hidden mt-3 mx-auto max-h-32 rounded-lg">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('addItemModal').classList.add('hidden')" 
                    class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-lg font-semibold hover:shadow-lg transition transform hover:-translate-y-0.5">
                    <i class="fas fa-save mr-2"></i>Simpan Item
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================ -->
<!-- EDIT ITEM MODAL -->
<!-- ============================================ -->
<div id="editItemModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-fadeIn">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl animate-slideUp">
        <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-t-2xl">
            <h2 class="text-xl font-bold flex items-center gap-2">
                <i class="fas fa-edit"></i>
                Edit Item
            </h2>
            <button onclick="document.getElementById('editItemModal').classList.add('hidden')" 
                class="text-white/80 hover:text-white transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="editItemForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tag text-amber-500 mr-1"></i> Nama Barang
                </label>
                <input type="text" name="name" id="edit_name" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 transition">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-list text-amber-500 mr-1"></i> Kategori
                    </label>
                    <select name="category_id" id="edit_category_id" required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 transition">
                        <option value="">-- Pilih Kategori --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-cubes text-amber-500 mr-1"></i> Stok
                    </label>
                    <input type="number" name="stock" id="edit_stock" required min="0"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left text-amber-500 mr-1"></i> Deskripsi
                </label>
                <textarea name="description" id="edit_description" required rows="3"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 transition"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave text-amber-500 mr-1"></i> Harga Sewa/Hari (Rp)
                    </label>
                    <input type="number" name="rental_price_per_day" id="edit_price" required min="0"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-shield-alt text-amber-500 mr-1"></i> Deposit (Rp)
                    </label>
                    <input type="number" name="deposit_amount" id="edit_deposit" required min="0"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-image text-amber-500 mr-1"></i> Gambar Barang
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-amber-500 transition cursor-pointer" 
                     onclick="document.getElementById('edit_image').click()">
                    <div id="edit_current_image_container">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                        <p class="text-sm text-gray-600">Klik untuk ganti gambar</p>
                    </div>
                    <input type="file" id="edit_image" name="image" accept="image/*" class="hidden">
                    <img id="edit_image_preview" class="hidden mt-3 mx-auto max-h-32 rounded-lg">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('editItemModal').classList.add('hidden')" 
                    class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-lg font-semibold hover:shadow-lg transition transform hover:-translate-y-0.5">
                    <i class="fas fa-save mr-2"></i>Update Item
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================ -->
<!-- CATEGORY MANAGEMENT MODAL -->
<!-- ============================================ -->
<div id="categoryModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-fadeIn">
    <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden shadow-2xl animate-slideUp flex flex-col">
        <!-- Header -->
        <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-purple-600 to-pink-600 text-white">
            <h2 class="text-xl font-bold flex items-center gap-2">
                <i class="fas fa-tags"></i>
                Kelola Kategori
            </h2>
            <button onclick="closeCategoryModal()" class="text-white/80 hover:text-white transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-6">
            <!-- Add Category Form -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-5 mb-6 border border-purple-100">
                <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-purple-600"></i>
                    Tambah Kategori Baru
                </h3>
                <form id="addCategoryForm" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="md:col-span-1">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Kategori</label>
                            <input type="text" id="cat_name" required placeholder="Contoh: Laptop"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div class="md:col-span-1">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Ikon FontAwesome</label>
                            <input type="text" id="cat_icon" placeholder="fa-laptop"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: fa-mobile-alt, fa-camera</p>
                        </div>
                        <div class="md:col-span-1 flex items-end">
                            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold px-4 py-2 rounded-lg hover:shadow-lg transition text-sm">
                                <i class="fas fa-plus mr-1"></i> Tambah
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi (Opsional)</label>
                        <input type="text" id="cat_description" placeholder="Deskripsi singkat kategori..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
                    </div>
                </form>
            </div>

            <!-- Categories List -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-list text-purple-600"></i>
                        Daftar Kategori
                    </h3>
                    <span id="categoryCount" class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">0 kategori</span>
                </div>
                <div id="categoriesList" class="space-y-2">
                    <!-- Loading state -->
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                        <p class="text-sm">Memuat kategori...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- EDIT CATEGORY MODAL -->
<!-- ============================================ -->
<div id="editCategoryModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] flex items-center justify-center p-4 animate-fadeIn">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl animate-slideUp">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-t-2xl flex justify-between items-center">
            <h2 class="text-lg font-bold flex items-center gap-2">
                <i class="fas fa-edit"></i>
                Edit Kategori
            </h2>
            <button onclick="document.getElementById('editCategoryModal').classList.add('hidden')" class="text-white/80 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="editCategoryForm" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_cat_id">
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" id="edit_cat_name" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ikon FontAwesome</label>
                <input type="text" id="edit_cat_icon"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
                <textarea id="edit_cat_description" rows="2"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('editCategoryModal').classList.add('hidden')" 
                    class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-lg font-semibold hover:shadow-lg transition">
                    <i class="fas fa-save mr-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Animations & Styles -->
<style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .animate-fadeIn { animation: fadeIn 0.2s ease-out; }
    .animate-slideUp { animation: slideUp 0.3s ease-out; }
</style>

<script>
// ============================================
// CATEGORY MANAGEMENT (AJAX)
// ============================================
let categories = [];

// Load categories from server
async function loadCategories() {
    try {
        const response = await fetch('/admin/categories-json');
        const data = await response.json();
        categories = data;
        renderCategoriesList();
        updateCategoryDropdowns();
    } catch (error) {
        console.error('Error loading categories:', error);
        document.getElementById('categoriesList').innerHTML = `
            <div class="text-center py-8 text-red-500">
                <i class="fas fa-exclamation-circle text-2xl mb-2"></i>
                <p class="text-sm">Gagal memuat kategori</p>
            </div>
        `;
    }
}

// Render categories list in modal
function renderCategoriesList() {
    const container = document.getElementById('categoriesList');
    const countEl = document.getElementById('categoryCount');
    countEl.textContent = `${categories.length} kategori`;

    if (categories.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-400">
                <i class="fas fa-inbox text-3xl mb-2"></i>
                <p class="text-sm">Belum ada kategori. Tambahkan kategori pertama Anda!</p>
            </div>
        `;
        return;
    }

    container.innerHTML = categories.map(cat => `
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <div class="h-12 w-12 bg-gradient-to-br from-purple-100 to-pink-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas ${cat.icon || 'fa-tag'} text-purple-600 text-lg"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-gray-900 truncate">${cat.name}</h4>
                    <p class="text-xs text-gray-500 truncate">${cat.description || 'Tidak ada deskripsi'}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-[10px] text-gray-400"><i class="fas fa-box mr-1"></i>${cat.items_count || 0} item</span>
                        <span class="text-[10px] text-gray-400">•</span>
                        <span class="text-[10px] text-gray-400">Slug: ${cat.slug}</span>
                    </div>
                </div>
            </div>
            <div class="flex gap-2 flex-shrink-0">
                <button onclick='editCategory(${JSON.stringify(cat)})' 
                    class="h-9 w-9 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition flex items-center justify-center border border-blue-200">
                    <i class="fas fa-edit text-sm"></i>
                </button>
                <button onclick="deleteCategory(${cat.id}, '${cat.name.replace(/'/g, "\\'")}', ${cat.items_count || 0})" 
                    class="h-9 w-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition flex items-center justify-center border border-red-200">
                    <i class="fas fa-trash text-sm"></i>
                </button>
            </div>
        </div>
    `).join('');
}

// Update all category dropdowns
function updateCategoryDropdowns() {
    const options = '<option value="">-- Pilih Kategori --</option>' + 
        categories.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
    
    // Update filter dropdown
    const filterDropdown = document.getElementById('categoryFilter');
    const currentValue = filterDropdown.value;
    filterDropdown.innerHTML = '<option value="">Semua Kategori</option>' + 
        categories.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
    filterDropdown.value = currentValue;
    
    // Update add item dropdown
    const addDropdown = document.getElementById('add_category_id');
    const addCurrentValue = addDropdown.value;
    addDropdown.innerHTML = options;
    addDropdown.value = addCurrentValue;
    
    // Update edit item dropdown
    const editDropdown = document.getElementById('edit_category_id');
    const editCurrentValue = editDropdown.value;
    editDropdown.innerHTML = options;
    editDropdown.value = editCurrentValue;
}

// Open category modal
function openCategoryModal() {
    document.getElementById('categoryModal').classList.remove('hidden');
    loadCategories();
}

// Close category modal
function closeCategoryModal() {
    document.getElementById('categoryModal').classList.add('hidden');
}

function editCategory(category) {
    console.log('Edit category:', category); // Debug
    
    // Fill form dengan data kategori
    document.getElementById('edit_cat_id').value = category.id;
    document.getElementById('edit_cat_name').value = category.name;
    document.getElementById('edit_cat_icon').value = category.icon || '';
    document.getElementById('edit_cat_description').value = category.description || '';
    
    // Show modal
    document.getElementById('editCategoryModal').classList.remove('hidden');
}
// ============================================
// ADD CATEGORY
// ============================================
document.getElementById('addCategoryForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('cat_name').value,
        icon: document.getElementById('cat_icon').value,
        description: document.getElementById('cat_description').value
    };

    try {
        const response = await fetch('/admin/categories-json', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            this.reset();
            await loadCategories();
        } else {
            showNotification(result.message || 'Gagal menambah kategori', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat menambah kategori', 'error');
    }
});

// ============================================
// UPDATE CATEGORY
// ============================================
document.getElementById('editCategoryForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const id = document.getElementById('edit_cat_id').value;
    const formData = {
        name: document.getElementById('edit_cat_name').value,
        icon: document.getElementById('edit_cat_icon').value,
        description: document.getElementById('edit_cat_description').value
    };

    try {
        const response = await fetch(`/admin/categories-json/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            document.getElementById('editCategoryModal').classList.add('hidden');
            await loadCategories();
        } else {
            showNotification(result.message || 'Gagal update kategori', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat update kategori', 'error');
    }
});

// ============================================
// DELETE CATEGORY
// ============================================
async function deleteCategory(id, name, itemsCount) {
    let message = `Apakah Anda yakin ingin menghapus kategori "${name}"?`;
    if (itemsCount > 0) {
        message += `\n\n⚠️ PERINGATAN: Ada ${itemsCount} item yang menggunakan kategori ini.`;
    }
    
    if (!confirm(message)) return;

    try {
        const response = await fetch(`/admin/categories-json/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            await loadCategories();
        } else {
            showNotification(result.message || 'Gagal menghapus kategori', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat menghapus kategori', 'error');
    }
}

// ============================================
// NOTIFICATION HELPER
// ============================================
function showNotification(message, type = 'success') {
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500'
    };
    
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-[100] animate-slideUp flex items-center gap-2`;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transition = 'opacity 0.3s';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ============================================
// EDIT ITEM FUNCTION
// ============================================
function editItem(item) {
    document.getElementById('editItemForm').action = '/admin/items/' + item.id;
    document.getElementById('edit_name').value = item.name;
    document.getElementById('edit_category_id').value = item.category_id;
    document.getElementById('edit_stock').value = item.stock;
    document.getElementById('edit_description').value = item.description;
    document.getElementById('edit_price').value = item.rental_price_per_day;
    document.getElementById('edit_deposit').value = item.deposit_amount;
    
    const container = document.getElementById('edit_current_image_container');
    const preview = document.getElementById('edit_image_preview');
    
    if (item.image) {
        container.innerHTML = `
            <img src="/storage/${item.image}" class="h-32 mx-auto rounded-lg border-2 border-gray-200 object-cover">
            <p class="text-xs text-gray-500 mt-2">Klik untuk ganti gambar</p>
        `;
        preview.classList.add('hidden');
    } else {
        container.innerHTML = `
            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
            <p class="text-sm text-gray-600">Klik untuk upload gambar</p>
        `;
        preview.classList.add('hidden');
    }
    
    document.getElementById('editItemModal').classList.remove('hidden');
}

// ============================================
// DELETE CONFIRMATION
// ============================================
function confirmDelete(name) {
    return confirm(`⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus item "${name}"?\n\nTindakan ini tidak dapat dibatalkan.`);
}

// ============================================
// IMAGE PREVIEW
// ============================================
document.getElementById('add_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('add_image_preview');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
});

document.getElementById('edit_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('edit_image_preview');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
});

// ============================================
// SEARCH & FILTER FUNCTIONALITY
// ============================================
const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');

function filterItems() {
    const searchTerm = searchInput.value.toLowerCase();
    const categoryId = categoryFilter.value;
    const rows = document.querySelectorAll('.item-row');
    
    rows.forEach(row => {
        const name = row.getAttribute('data-name');
        const rowCategoryId = row.getAttribute('data-category-id');
        
        const matchesSearch = name.includes(searchTerm);
        const matchesCategory = !categoryId || rowCategoryId === categoryId;
        
        if (matchesSearch && matchesCategory) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

searchInput.addEventListener('input', filterItems);
categoryFilter.addEventListener('change', filterItems);

// ============================================
// CLOSE MODAL ON BACKDROP CLICK
// ============================================
['addItemModal', 'editItemModal', 'categoryModal', 'editCategoryModal'].forEach(id => {
    const modal = document.getElementById(id);
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) this.classList.add('hidden');
        });
    }
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        ['addItemModal', 'editItemModal', 'categoryModal', 'editCategoryModal'].forEach(id => {
            document.getElementById(id)?.classList.add('hidden');
        });
    }
});

// Load categories on page load
document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
});
</script>
@endsection