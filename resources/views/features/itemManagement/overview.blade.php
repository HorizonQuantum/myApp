<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-6 shadow-sm border border-amber-100">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Kelola Inventaris Alat</h2>
                <p class="text-sm text-gray-600 mt-1">Kelola semua alat yang tersedia untuk sistem peminjaman</p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Search -->
                <div class="relative">
                    <input type="text" 
                           placeholder="Cari alat..." 
                           class="pl-10 pr-4 py-2 w-full md:w-64 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:outline-none transition-all">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                
                <!-- Add Button -->
                <a href="{{ route(Auth::user()->role.'.item-management.create') }}" 
                   class="px-4 py-2 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white rounded-lg shadow-sm hover:shadow-md transition-all flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Alat</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nama Alat
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kode
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kategori
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Stok
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kondisi
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $items = [
                            ['id' => 1, 'code' => 'ITM-001', 'name' => 'Laptop Asus ROG', 'category' => 'Elektronik', 'stock' => 5, 'available' => 3, 'condition' => 'good', 'status' => 'available'],
                            ['id' => 2, 'code' => 'ITM-002', 'name' => 'Proyektor Epson', 'category' => 'Elektronik', 'stock' => 3, 'available' => 1, 'condition' => 'good', 'status' => 'available'],
                            ['id' => 3, 'code' => 'ITM-003', 'name' => 'Bor Listrik', 'category' => 'Perkakas', 'stock' => 8, 'available' => 5, 'condition' => 'fair', 'status' => 'available'],
                            ['id' => 4, 'code' => 'ITM-004', 'name' => 'Scanner Canon', 'category' => 'Elektronik', 'stock' => 2, 'available' => 0, 'condition' => 'good', 'status' => 'borrowed'],
                            ['id' => 5, 'code' => 'ITM-005', 'name' => 'Printer HP', 'category' => 'Elektronik', 'stock' => 4, 'available' => 2, 'condition' => 'good', 'status' => 'maintenance'],
                            ['id' => 6, 'code' => 'ITM-006', 'name' => 'Kamera DSLR', 'category' => 'Multimedia', 'stock' => 3, 'available' => 1, 'condition' => 'good', 'status' => 'available'],
                            ['id' => 7, 'code' => 'ITM-007', 'name' => 'Speaker JBL', 'category' => 'Elektronik', 'stock' => 6, 'available' => 4, 'condition' => 'good', 'status' => 'available'],
                            ['id' => 8, 'code' => 'ITM-008', 'name' => 'Palu Besar', 'category' => 'Perkakas', 'stock' => 10, 'available' => 8, 'condition' => 'fair', 'status' => 'available'],
                        ];
                    @endphp
                    
                    @foreach($items as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- Nama Alat -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                                    <i class="fas fa-box text-amber-600"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $item['name'] }}</div>
                                    <div class="text-sm text-gray-500">
                                        <div class="flex items-center space-x-2 mt-1">
                                            <span>Tersedia: {{ $item['available'] }}</span>
                                            <span class="text-gray-300">•</span>
                                            <span>Total: {{ $item['stock'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Kode -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-blue-600">{{ $item['code'] }}</div>
                        </td>
                        
                        <!-- Kategori -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                {{ $item['category'] }}
                            </span>
                        </td>
                        
                        <!-- Stok -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="w-24">
                                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                                        <span>Tersedia</span>
                                        <span>{{ round(($item['available'] / max($item['stock'], 1)) * 100) }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-emerald-500 h-2 rounded-full" 
                                             style="width: {{ ($item['available'] / max($item['stock'], 1)) * 100 }}%"></div>
                                    </div>
                                </div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $item['available'] }}/{{ $item['stock'] }}
                                </div>
                            </div>
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $item['status'] == 'available' ? 'bg-emerald-100 text-emerald-800' : 
                                   ($item['status'] == 'borrowed' ? 'bg-blue-100 text-blue-800' : 
                                   'bg-red-100 text-red-800') }}">
                                {{ $item['status'] == 'available' ? 'Tersedia' : ($item['status'] == 'borrowed' ? 'Dipinjam' : 'Perbaikan') }}
                            </span>
                        </td>
                        
                        <!-- Kondisi -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $item['condition'] == 'good' ? 'bg-emerald-100 text-emerald-800' : 
                                   ($item['condition'] == 'fair' ? 'bg-amber-100 text-amber-800' : 
                                   'bg-red-100 text-red-800') }}">
                                {{ $item['condition'] == 'good' ? 'Baik' : ($item['condition'] == 'fair' ? 'Cukup' : 'Rusak') }}
                            </span>
                        </td>
                        
                        <!-- Aksi -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-3">
                                <!-- Detail Button -->
                                <a href="{{ route(Auth::user()->role.'.item-management.detail') }}" 
                                   class="text-amber-600 hover:text-amber-700 transition-colors"
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <!-- Edit Button -->
                                <button class="text-blue-600 hover:text-blue-700 transition-colors"
                                        title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <!-- Delete Button -->
                                <button class="text-red-600 hover:text-red-700 transition-colors"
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
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-gray-500 mb-4 sm:mb-0">
                    Menampilkan <span class="font-medium">1-8</span> dari <span class="font-medium">128</span> alat
                </div>
                <div class="flex items-center space-x-2">
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors flex items-center">
                        <i class="fas fa-chevron-left mr-1 text-xs"></i>
                        <span>Sebelumnya</span>
                    </button>
                    
                    <button class="px-3 py-1.5 bg-amber-600 text-white rounded-lg text-sm hover:bg-amber-700 transition-colors">
                        1
                    </button>
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        2
                    </button>
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        3
                    </button>
                    <span class="px-2 text-gray-500">...</span>
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        10
                    </button>
                    
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors flex items-center">
                        <span>Selanjutnya</span>
                        <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>