<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="#" 
               class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Tambah Kategori Baru</h1>
                <p class="text-sm text-gray-500 mt-1">Buat kategori baru untuk mengelompokkan alat</p>
            </div>
        </div>
        
        <div class="flex items-center space-x-3">
            <a href="#" 
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" form="categoryForm"
                    class="px-4 py-2 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white rounded-lg shadow-sm hover:shadow-md transition-all flex items-center space-x-2">
                <i class="fas fa-save"></i>
                <span>Simpan Kategori</span>
            </button>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <form id="categoryForm" method="POST" action="#" class="space-y-8">
            @csrf
            
            <!-- Basic Information -->
            <div>
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-violet-100 flex items-center justify-center">
                        <i class="fas fa-info-circle text-violet-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Dasar</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500 transition-all"
                               placeholder="Contoh: Elektronik">
                        <p class="text-xs text-gray-500 mt-2">Nama kategori yang mudah dipahami</p>
                    </div>
                    
                    <!-- Slug -->
                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                            Slug <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="slug" 
                               name="slug"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500 transition-all"
                               placeholder="Contoh: elektronik">
                        <p class="text-xs text-gray-500 mt-2">URL-friendly version (otomatis dibuat dari nama)</p>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea id="description" 
                              name="description"
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500 transition-all"
                              placeholder="Deskripsi singkat tentang kategori ini..."></textarea>
                    <p class="text-xs text-gray-500 mt-2">Opsional. Penjelasan tentang kategori ini</p>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Auto-generate slug from category name
    document.getElementById('name').addEventListener('input', function() {
        const slugInput = document.getElementById('slug');
        if (!slugInput.value || slugInput.dataset.manual !== 'true') {
            const slug = this.value
                .toLowerCase()
                .replace(/[^\w\s]/gi, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
        }
    });

    // Mark slug as manually edited
    document.getElementById('slug').addEventListener('input', function() {
        this.dataset.manual = 'true';
    });
</script>