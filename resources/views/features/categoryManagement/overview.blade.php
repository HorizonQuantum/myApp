<div class="space-y-8">
    <!-- Header Card -->
    <div class="bg-gradient-to-br from-violet-50 to-purple-50 rounded-2xl p-6 shadow-sm border border-violet-100">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Kelola Kategori Alat</h2>
                <p class="text-sm text-gray-600 mt-1">Organisir alat berdasarkan kategori untuk memudahkan pencarian</p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Search -->
                <div class="relative">
                    <input type="text" 
                           placeholder="Cari kategori..." 
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500 focus:outline-none transition-all">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                
                <!-- Add Button -->
                <a href="{{ route(Auth::user()->role.'.category-management.create') }}" 
                   class="px-4 py-2 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white rounded-lg shadow-sm hover:shadow-md transition-all flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Kategori</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
        <!-- Table Header -->
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Daftar Kategori</h3>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nama Kategori
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Slug
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jumlah Alat
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $categories = [
                            ['id' => 1, 'name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Perangkat elektronik dan digital', 'items_count' => 42, 'status' => 'active', 'color' => 'blue'],
                            ['id' => 2, 'name' => 'Perkakas', 'slug' => 'perkakas', 'description' => 'Alat perkakas dan tools', 'items_count' => 28, 'status' => 'active', 'color' => 'amber'],
                            ['id' => 3, 'name' => 'Alat Tulis', 'slug' => 'alat-tulis', 'description' => 'Perlengkapan tulis menulis', 'items_count' => 15, 'status' => 'active', 'color' => 'emerald'],
                            ['id' => 4, 'name' => 'Furniture', 'slug' => 'furniture', 'description' => 'Perabotan dan furniture', 'items_count' => 12, 'status' => 'active', 'color' => 'violet'],
                            ['id' => 5, 'name' => 'Laboratorium', 'slug' => 'laboratorium', 'description' => 'Alat-alat lab dan penelitian', 'items_count' => 8, 'status' => 'active', 'color' => 'cyan'],
                            ['id' => 6, 'name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Peralatan olahraga', 'items_count' => 6, 'status' => 'active', 'color' => 'pink'],
                            ['id' => 7, 'name' => 'Multimedia', 'slug' => 'multimedia', 'description' => 'Perangkat audio dan video', 'items_count' => 9, 'status' => 'inactive', 'color' => 'purple'],
                            ['id' => 8, 'name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Kategori lainnya', 'items_count' => 0, 'status' => 'active', 'color' => 'gray'],
                        ];
                    @endphp
                    
                    @foreach($categories as $category)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- Category Name -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 rounded-lg bg-{{ $category['color'] }}-100 flex items-center justify-center">
                                        <i class="fas fa-tag text-{{ $category['color'] }}-600"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $category['name'] }}</div>
                                    <div class="text-sm text-gray-500">{{ $category['description'] }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Slug -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <code class="text-sm text-gray-900 bg-gray-100 px-2 py-1 rounded">/{{ $category['slug'] }}</code>
                        </td>
                        
                        <!-- Items Count -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-gray-900">{{ $category['items_count'] }}</span>
                                @if($category['items_count'] > 0)
                                <div class="ml-3 w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-{{ $category['color'] }}-500 h-2 rounded-full" 
                                         style="width: {{ min($category['items_count'] * 2, 100) }}%"></div>
                                </div>
                                @endif
                            </div>
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $category['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $category['status'] == 'active' ? 'Aktif' : 'Non-Aktif' }}
                            </span>
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <!-- Edit -->
                                <button class="text-gray-400 hover:text-violet-600 transition-colors p-1 rounded hover:bg-violet-50" 
                                        title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <!-- Delete -->
                                <button class="text-gray-400 hover:text-red-600 transition-colors p-1 rounded hover:bg-red-50" 
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-500">
                    Menampilkan <span class="font-medium">8</span> kategori
                </div>
                <div class="flex items-center space-x-2">
                    <button class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        Sebelumnya
                    </button>
                    <button class="px-3 py-1 bg-violet-600 text-white rounded text-sm hover:bg-violet-700 transition-colors">
                        1
                    </button>
                    <button class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        2
                    </button>
                    <button class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        Selanjutnya
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>