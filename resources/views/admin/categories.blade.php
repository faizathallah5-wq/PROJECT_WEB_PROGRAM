@extends('layouts.app')

@section('title', 'Kelola Kategori - Admin')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl p-8 text-white shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-tags mr-2"></i>Kelola Kategori
                </h1>
                <p class="text-purple-100">Tambah, edit, dan hapus kategori barang sewa.</p>
            </div>
            <button onclick="document.getElementById('addCategoryModal').classList.remove('hidden')" 
                class="mt-4 md:mt-0 bg-white text-purple-600 px-6 py-3 rounded-xl font-semibold hover:bg-purple-50 transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                <i class="fas fa-plus mr-2"></i>Tambah Kategori
            </button>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($categories as $category)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition group">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="h-16 w-16 bg-gradient-to-br from-purple-100 to-pink-100 rounded-2xl flex items-center justify-center">
                            <i class="fas {{ $category->icon ?? 'fa-tag' }} text-purple-600 text-2xl"></i>
                        </div>
                        <div class="flex gap-2">
                            <button onclick='editCategory(@json($category))' 
                                class="h-9 w-9 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition flex items-center justify-center">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $category->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-9 w-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition flex items-center justify-center">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>

                    <div class="flex items-center justify-between pt-4 border-t">
                        <div>
                            <p class="text-xs text-gray-500">Total Items</p>
                            <p class="text-2xl font-bold text-purple-600">{{ $category->items_count }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                            {{ $category->slug }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow-sm p-12 text-center">
                <div class="h-20 w-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tags text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Belum ada kategori</h3>
                <p class="text-gray-500 text-sm mb-4">Mulai tambahkan kategori pertama Anda.</p>
                <button onclick="document.getElementById('addCategoryModal').classList.remove('hidden')" 
                    class="bg-purple-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-purple-700 transition">
                    <i class="fas fa-plus mr-2"></i>Tambah Kategori
                </button>
            </div>
        @endforelse
    </div>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-t-2xl">
            <h2 class="text-xl font-bold flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                Tambah Kategori Baru
            </h2>
        </div>
        
        <form action="{{ route('admin.categories.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tag text-purple-500 mr-1"></i> Nama Kategori
                </label>
                <input type="text" name="name" required placeholder="Contoh: Laptop"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-icons text-purple-500 mr-1"></i> Ikon (FontAwesome)
                </label>
                <input type="text" name="icon" placeholder="fa-laptop" 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                <p class="text-xs text-gray-500 mt-1">Contoh: fa-mobile-alt, fa-gamepad, fa-camera, fa-laptop</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left text-purple-500 mr-1"></i> Deskripsi
                </label>
                <textarea name="description" rows="3" placeholder="Deskripsi kategori..."
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('addCategoryModal').classList.add('hidden')" 
                    class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-semibold hover:shadow-lg transition">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editCategoryModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-t-2xl">
            <h2 class="text-xl font-bold flex items-center gap-2">
                <i class="fas fa-edit"></i>
                Edit Kategori
            </h2>
        </div>
        
        <form id="editCategoryForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tag text-amber-500 mr-1"></i> Nama Kategori
                </label>
                <input type="text" name="name" id="edit_name" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-icons text-amber-500 mr-1"></i> Ikon (FontAwesome)
                </label>
                <input type="text" name="icon" id="edit_icon"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left text-amber-500 mr-1"></i> Deskripsi
                </label>
                <textarea name="description" id="edit_description" rows="3"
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

<script>
function editCategory(category) {
    document.getElementById('editCategoryForm').action = '/admin/categories/' + category.id;
    document.getElementById('edit_name').value = category.name;
    document.getElementById('edit_icon').value = category.icon || '';
    document.getElementById('edit_description').value = category.description || '';
    document.getElementById('editCategoryModal').classList.remove('hidden');
}

// Close modal on backdrop click
document.getElementById('addCategoryModal').addEventListener('click', function(e) {
    if (e.target === this) this.classList.add('hidden');
});

document.getElementById('editCategoryModal').addEventListener('click', function(e) {
    if (e.target === this) this.classList.add('hidden');
});
</script>
@endsection