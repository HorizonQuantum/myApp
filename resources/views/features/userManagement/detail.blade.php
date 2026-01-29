<div class="space-y-8">
    <!-- Header dengan Back Button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <!-- Left: Title & Back Button -->
        <div class="flex items-center gap-4">
            <a href="#" 
               class="p-2.5 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 
                      transition-colors duration-200 flex-shrink-0">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail User</h1>
                <p class="text-sm text-gray-500 mt-1">Informasi lengkap pengguna sistem</p>
            </div>
        </div>
        
        <!-- Right: Action Buttons -->
        <div class="flex items-center gap-3">
            <a href="#" 
               class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 
                      hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg 
                      shadow-sm hover:shadow-md transition-all duration-200 
                      flex items-center gap-2 font-medium">
                <i class="fas fa-edit"></i>
                <span>Edit User</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
        <!-- Left Column - User Profile -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex flex-col items-center">
                    <!-- Avatar -->
                    <div class="relative mb-6">
                        <div class="w-32 h-32 rounded-full bg-gradient-to-br from-emerald-500 to-green-600 
                                    flex items-center justify-center shadow-lg">
                            <span class="text-white text-4xl font-bold">A</span>
                        </div>
                        <!-- Online Status Badge -->
                        <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 border-2 
                                    border-white rounded-full"></div>
                    </div>
                    
                    <!-- User Info -->
                    <div class="text-center w-full">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Admin Utama</h3>
                        <div class="flex justify-center gap-2 mb-4">
                            <span class="px-3 py-1.5 bg-blue-100 text-blue-800 
                                       text-sm font-medium rounded-full">
                                Admin
                            </span>
                            <span class="px-3 py-1.5 bg-green-100 text-green-800 
                                       text-sm font-medium rounded-full">
                                Aktif
                            </span>
                        </div>
                        <p class="text-gray-500 text-sm mb-6">User ID: USR001</p>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="w-full space-y-3">
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 hover:bg-gray-100 
                                    transition-colors duration-150">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center 
                                        flex-shrink-0">
                                <i class="fas fa-envelope text-blue-600"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-gray-500 truncate">Email</p>
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    admin@example.com
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 hover:bg-gray-100 
                                    transition-colors duration-150">
                            <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center 
                                        flex-shrink-0">
                                <i class="fas fa-phone text-emerald-600"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-gray-500 truncate">Telepon</p>
                                <p class="text-sm font-medium text-gray-900">081234567890</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 hover:bg-gray-100 
                                    transition-colors duration-150">
                            <div class="w-10 h-10 rounded-lg bg-violet-100 flex items-center justify-center 
                                        flex-shrink-0">
                                <i class="fas fa-calendar-alt text-violet-600"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-gray-500 truncate">Bergabung</p>
                                <p class="text-sm font-medium text-gray-900">15 Januari 2024</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-3 w-full mt-6">
                        <button class="px-4 py-2.5 bg-red-50 text-red-700 border border-red-200 
                                    rounded-lg hover:bg-red-100 transition-colors duration-200 
                                    flex items-center justify-center gap-2">
                            <i class="fas fa-ban"></i>
                            <span class="font-medium">Nonaktifkan</span>
                        </button>
                        <button class="px-4 py-2.5 bg-emerald-50 text-emerald-700 border 
                                    border-emerald-200 rounded-lg hover:bg-emerald-100 
                                    transition-colors duration-200 flex items-center justify-center gap-2">
                            <i class="fas fa-key"></i>
                            <span class="font-medium">Reset Password</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h4 class="font-semibold text-gray-900 mb-6">Statistik User</h4>
                <div class="space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-hand-holding text-blue-600 text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total Peminjaman</p>
                                <p class="text-xl font-bold text-gray-900">24</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                                <i class="fas fa-undo-alt text-emerald-600 text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total Pengembalian</p>
                                <p class="text-xl font-bold text-gray-900">22</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                                <i class="fas fa-clock text-amber-600 text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Terlambat</p>
                                <p class="text-xl font-bold text-gray-900">2</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Details & Activities -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informasi User -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-lg font-semibold text-gray-900">Informasi User</h4>
                    <div class="text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Updated: Today
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Column 1 -->
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Nama Lengkap</label>
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <p class="text-sm font-medium text-gray-900">Admin Utama</p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Email</label>
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <p class="text-sm font-medium text-gray-900">admin@example.com</p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Role</label>
                            <div class="flex gap-2">
                                <span class="px-3 py-1.5 bg-blue-100 text-blue-800 
                                           text-sm font-medium rounded-full">
                                    Administrator
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Column 2 -->
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Nomor Telepon</label>
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <p class="text-sm font-medium text-gray-900">081234567890</p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Status Akun</label>
                            <div class="flex gap-2">
                                <span class="px-3 py-1.5 bg-green-100 text-green-800 
                                           text-sm font-medium rounded-full">
                                    Aktif
                                </span>
                                <span class="px-3 py-1.5 bg-blue-100 text-blue-800 
                                           text-sm font-medium rounded-full">
                                    Verified
                                </span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Terakhir Login</label>
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <p class="text-sm font-medium text-gray-900">Hari ini, 10:30 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Grid for Activities & Borrowings -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                <!-- Recent Activities -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h4>
                        <a href="#" class="text-sm text-blue-600 hover:text-blue-800 
                                          hover:underline font-medium">
                            Lihat semua
                        </a>
                    </div>
                    
                    <div class="space-y-3">
                        @php
                            $activities = [
                                ['action' => 'Login ke sistem', 'time' => '10:30 WIB', 'icon' => 'sign-in-alt', 'color' => 'emerald'],
                                ['action' => 'Menambahkan user baru', 'time' => '09:15 WIB', 'icon' => 'user-plus', 'color' => 'blue'],
                                ['action' => 'Menyetujui peminjaman alat', 'time' => 'Kemarin, 14:20', 'icon' => 'check-circle', 'color' => 'cyan'],
                                ['action' => 'Mengupdate data alat', 'time' => 'Kemarin, 11:45', 'icon' => 'edit', 'color' => 'violet'],
                            ];
                        @endphp
                        
                        @foreach($activities as $activity)
                        <div class="flex items-center gap-4 p-3 rounded-lg border border-gray-100 
                                    hover:bg-gray-50 transition-colors duration-150">
                            <div class="w-10 h-10 rounded-lg bg-{{ $activity['color'] }}-100 
                                        flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $activity['action'] }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $activity['time'] }}
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="text-xs px-2.5 py-1 rounded-full bg-gray-100 
                                            text-gray-700 font-medium">
                                    Sistem
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Show More -->
                    <div class="mt-4 text-center">
                        <button class="text-sm text-gray-600 hover:text-gray-900 
                                    hover:underline font-medium">
                            <i class="fas fa-chevron-down mr-1"></i>
                            Tampilkan lebih banyak
                        </button>
                    </div>
                </div>

                <!-- Active Borrowings -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="text-lg font-semibold text-gray-900">Peminjaman Aktif</h4>
                        <a href="#" class="text-sm text-blue-600 hover:text-blue-800 
                                          hover:underline font-medium">
                            Lihat semua
                        </a>
                    </div>
                    
                    <div class="space-y-3">
                        @foreach([
                            ['code' => 'BOR-001', 'items' => 'Laptop Asus, Proyektor', 'date' => '15 Jan 2024', 'return' => '20 Jan 2024', 'status' => 'active'],
                            ['code' => 'BOR-003', 'items' => 'Scanner, Printer', 'date' => '14 Jan 2024', 'return' => '18 Jan 2024', 'status' => 'late'],
                            ['code' => 'BOR-007', 'items' => 'Kamera DSLR', 'date' => '10 Jan 2024', 'return' => '17 Jan 2024', 'status' => 'active'],
                        ] as $borrowing)
                        <div class="p-4 rounded-lg border border-gray-100 hover:bg-gray-50 
                                    transition-colors duration-150">
                            <div class="flex items-center justify-between mb-2">
                                <p class="font-medium text-gray-900">{{ $borrowing['code'] }}</p>
                                <span class="px-3 py-1 text-xs font-medium rounded-full 
                                    {{ $borrowing['status'] == 'active' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $borrowing['status'] == 'active' ? 'Aktif' : 'Terlambat' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">{{ $borrowing['items'] }}</p>
                            <div class="flex items-center justify-between text-xs text-gray-500">
                                <span>
                                    <i class="far fa-calendar-alt mr-1"></i>
                                    Pinjam: {{ $borrowing['date'] }}
                                </span>
                                <span>
                                    <i class="far fa-calendar-check mr-1"></i>
                                    Kembali: {{ $borrowing['return'] }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="mt-6 pt-5 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Total peminjaman aktif: 3</span>
                            <div class="flex gap-2">
                                <button class="px-3 py-1.5 text-sm bg-gray-100 text-gray-700 
                                            rounded-lg hover:bg-gray-200 transition-colors">
                                    Export
                                </button>
                                <button class="px-3 py-1.5 text-sm bg-blue-600 text-white 
                                            rounded-lg hover:bg-blue-700 transition-colors">
                                    Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>