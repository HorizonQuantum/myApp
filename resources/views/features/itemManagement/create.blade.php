<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="#" 
               class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Tambah Alat Baru</h1>
                <p class="text-sm text-gray-500 mt-1">Tambahkan alat baru ke sistem inventaris peminjaman</p>
            </div>
        </div>
        
        <div class="flex items-center space-x-3">
            <a href="#" 
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" form="itemForm"
                    class="px-4 py-2 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white rounded-lg shadow-sm hover:shadow-md transition-all flex items-center space-x-2">
                <i class="fas fa-save"></i>
                <span>Simpan Alat</span>
            </button>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <form id="itemForm" method="POST" action="#" class="space-y-8">
            @csrf
            
            <!-- Basic Information -->
            <div>
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                        <i class="fas fa-info-circle text-amber-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Dasar</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Item Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Alat <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                               placeholder="Contoh: Laptop Asus ROG">
                    </div>
                    
                    <!-- Item Code -->
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                            Kode Alat <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="code" 
                               name="code"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                               placeholder="Contoh: ITM-001">
                        <p class="text-xs text-gray-500 mt-2">Kode unik untuk identifikasi alat</p>
                    </div>
                    
                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id" 
                                name="category_id"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                            <option value="">Pilih Kategori</option>
                            <option value="1">Elektronik</option>
                            <option value="2">Perkakas</option>
                            <option value="3">Alat Tulis</option>
                            <option value="4">Furniture</option>
                            <option value="5">Laboratorium</option>
                        </select>
                    </div>
                    
                    <!-- Condition -->
                    <div>
                        <label for="condition" class="block text-sm font-medium text-gray-700 mb-2">
                            Kondisi <span class="text-red-500">*</span>
                        </label>
                        <select id="condition" 
                                name="condition"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                            <option value="">Pilih Kondisi</option>
                            <option value="good">Baik</option>
                            <option value="fair">Cukup</option>
                            <option value="bad">Rusak</option>
                        </select>
                    </div>
                    
                    <!-- Stock -->
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="stock" 
                               name="stock"
                               required
                               min="1"
                               value="1"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                    </div>
                    
                    <!-- Available Stock -->
                    <div>
                        <label for="available_stock" class="block text-sm font-medium text-gray-700 mb-2">
                            Stok Tersedia <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="available_stock" 
                               name="available_stock"
                               required
                               min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                        <p class="text-xs text-gray-500 mt-2">Jumlah yang siap dipinjam (≤ total stok)</p>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi Alat
                    </label>
                    <textarea id="description" 
                              name="description"
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                              placeholder="Deskripsi detail tentang alat ini..."></textarea>
                </div>
            </div>
            
            <!-- Image Upload -->
            <div>
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-image text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Foto Alat</h3>
                </div>
                
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-amber-400 transition-colors">
                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Upload Foto Alat</h4>
                    <p class="text-sm text-gray-500 mb-4">Drag & drop atau klik untuk upload foto</p>
                    <input type="file" 
                           id="image" 
                           name="image"
                           accept="image/*"
                           class="hidden">
                    <label for="image" 
                           class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg cursor-pointer transition-colors">
                        Pilih File
                    </label>
                    <p class="text-xs text-gray-500 mt-4">Format: JPG, PNG (Maks. 2MB)</p>
                </div>
                
                <!-- Image Preview -->
                <div id="imagePreview" class="mt-4 hidden">
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                        <img id="previewImage" class="w-20 h-20 object-cover rounded-lg">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900" id="fileName"></p>
                            <p class="text-xs text-gray-500" id="fileSize"></p>
                        </div>
                        <button type="button" 
                                onclick="removeImage()"
                                class="text-red-600 hover:text-red-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Image upload preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
                document.getElementById('fileName').textContent = file.name;
                document.getElementById('fileSize').textContent = formatFileSize(file.size);
                document.getElementById('imagePreview').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    function removeImage() {
        document.getElementById('image').value = '';
        document.getElementById('imagePreview').classList.add('hidden');
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Auto-set available stock to stock value
    document.getElementById('stock').addEventListener('input', function() {
        const availableStock = document.getElementById('available_stock');
        if (!availableStock.value || parseInt(availableStock.value) > parseInt(this.value)) {
            availableStock.value = this.value;
        }
        availableStock.max = this.value;
    });

    // Form validation
    document.getElementById('itemForm').addEventListener('submit', function(e) {
        const stock = parseInt(document.getElementById('stock').value);
        const availableStock = parseInt(document.getElementById('available_stock').value);
        
        if (availableStock > stock) {
            e.preventDefault();
            alert('Stok tersedia tidak boleh lebih besar dari total stok!');
            return false;
        }
        
        if (stock < 1) {
            e.preventDefault();
            alert('Total stok minimal 1!');
            return false;
        }
        
        return true;
    });
</script>