@php
    // Data dummy untuk contoh
    $item = [
        'id' => 1,
        'name' => 'Laptop Asus ROG Strix',
        'code' => 'ITM-001',
        'category' => 'Elektronik',
        'description' => 'Laptop gaming dengan spesifikasi tinggi untuk kebutuhan desain dan gaming. Dilengkapi dengan processor Intel i7, RAM 16GB, SSD 512GB, dan GPU RTX 3060.',
        'condition' => 'good',
        'stock' => 5,
        'available_stock' => 3,
        'created_at' => '15 Januari 2024',
    ];
@endphp

<div class="space-y-8">
    <!-- Header dengan Back Button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="#" 
               class="p-2.5 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 
                      transition-colors duration-200 flex-shrink-0">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Alat</h1>
                <p class="text-sm text-gray-500 mt-1">Informasi lengkap alat dan riwayat peminjaman</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="#" 
               class="px-4 py-2.5 bg-gradient-to-r from-amber-600 to-orange-600 
                      hover:from-amber-700 hover:to-orange-700 text-white rounded-lg 
                      shadow-sm hover:shadow-md transition-all duration-200 
                      flex items-center gap-2 font-medium">
                <i class="fas fa-edit"></i>
                <span>Edit Alat</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Item Image & Stock -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Image Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="aspect-square rounded-xl bg-gradient-to-br from-amber-50 to-orange-50 
                            border border-amber-200 flex items-center justify-center">
                    <i class="fas fa-box text-amber-400 text-7xl"></i>
                </div>
                
                <!-- Stock Status Card -->
                <div class="mt-6 p-5 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-gray-900">Status Stok</h4>
                        <span class="px-3 py-1.5 text-sm font-medium rounded-full 
                            {{ $item['available_stock'] > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ $item['available_stock'] > 0 ? 'Tersedia' : 'Habis' }}
                        </span>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-3 gap-4">
                            <div class="text-center">
                                <p class="text-sm text-gray-600">Total</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $item['stock'] }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm text-gray-600">Tersedia</p>
                                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $item['available_stock'] }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm text-gray-600">Dipinjam</p>
                                <p class="text-2xl font-bold text-blue-600 mt-1">{{ $item['stock'] - $item['available_stock'] }}</p>
                            </div>
                        </div>
                        
                        <!-- Stock Progress -->
                        <div class="pt-4 border-t border-gray-200">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">Tersedia: {{ $item['available_stock'] }} unit</span>
                                <span class="font-medium text-gray-900">{{ round(($item['available_stock'] / max($item['stock'], 1)) * 100) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-emerald-500 h-2.5 rounded-full" 
                                     style="width: {{ ($item['available_stock'] / max($item['stock'], 1)) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Item Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Main Info Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <!-- Badges & Title -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1.5 bg-amber-100 text-amber-800 text-sm font-medium rounded-full">
                            {{ $item['category'] }}
                        </span>
                        <span class="px-3 py-1.5 
                            {{ $item['condition'] == 'good' ? 'bg-emerald-100 text-emerald-800' : 
                               ($item['condition'] == 'fair' ? 'bg-amber-100 text-amber-800' : 
                               'bg-red-100 text-red-800') }} 
                            text-sm font-medium rounded-full">
                            {{ $item['condition'] == 'good' ? 'Baik' : ($item['condition'] == 'fair' ? 'Cukup' : 'Rusak') }}
                        </span>
                        <span class="px-3 py-1.5 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            {{ $item['code'] }}
                        </span>
                    </div>
                </div>
                
                <!-- Item Name -->
                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $item['name'] }}</h2>
                <p class="text-sm text-gray-500 mb-6">Kode: {{ $item['code'] }}</p>
                
                <!-- Description -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h4>
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <p class="text-gray-700 leading-relaxed">{{ $item['description'] ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                </div>
                
                <!-- Details Grid -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Detail</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-500 mb-1">Kode Alat</p>
                            <p class="font-medium text-gray-900">{{ $item['code'] }}</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-500 mb-1">Kategori</p>
                            <p class="font-medium text-gray-900">{{ $item['category'] }}</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-500 mb-1">Kondisi</p>
                            <p class="font-medium text-gray-900">
                                {{ $item['condition'] == 'good' ? 'Baik' : ($item['condition'] == 'fair' ? 'Cukup' : 'Rusak') }}
                            </p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-500 mb-1">Tanggal Ditambahkan</p>
                            <p class="font-medium text-gray-900">{{ $item['created_at'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>