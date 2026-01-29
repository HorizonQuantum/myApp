<div class="space-y-8">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Alat -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 shadow-sm border border-blue-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-700">Total Alat</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">128</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl flex items-center justify-center shadow-sm">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Peminjaman Aktif -->
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-6 shadow-sm border border-amber-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-amber-700">Peminjaman Aktif</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">24</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-amber-100 to-amber-200 rounded-xl flex items-center justify-center shadow-sm">
                    <i class="fas fa-hand-holding text-amber-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total User -->
        <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-6 shadow-sm border border-emerald-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-emerald-700">Total User</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">42</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-xl flex items-center justify-center shadow-sm">
                    <i class="fas fa-users text-emerald-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Alat Tersedia -->
        <div class="bg-gradient-to-br from-violet-50 to-purple-50 rounded-2xl p-6 shadow-sm border border-violet-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-violet-700">Alat Tersedia</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">96</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-violet-100 to-violet-200 rounded-xl flex items-center justify-center shadow-sm">
                    <i class="fas fa-check-circle text-violet-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid untuk Aksi Cepat dan Aktivitas Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Aksi Cepat -->
        <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Aksi Cepat</h3>
                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bolt text-blue-600 text-sm"></i>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route(Auth::user()->role.'.item-management.create') }}" class="flex flex-col items-center justify-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-xl hover:border-blue-400 hover:shadow-md transition-all duration-300 group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-md">
                        <i class="fas fa-plus text-blue-600 text-xl group-hover:text-blue-700"></i>
                    </div>
                    <p class="text-sm font-semibold text-gray-800 group-hover:text-blue-800">Tambah Alat Baru</p>
                    <p class="text-xs text-gray-500 mt-1">Tambahkan alat baru ke sistem</p>
                </a>
                
                <a href="{{ route(Auth::user()->role.'.borrowing-management.create') }}" class="flex flex-col items-center justify-center p-6 bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200 rounded-xl hover:border-emerald-400 hover:shadow-md transition-all duration-300 group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-md">
                        <i class="fas fa-hand-holding text-emerald-600 text-xl group-hover:text-emerald-700"></i>
                    </div>
                    <p class="text-sm font-semibold text-gray-800 group-hover:text-emerald-800">Buat Peminjaman</p>
                    <p class="text-xs text-gray-500 mt-1">Proses peminjaman alat</p>
                </a>
                
                <a href="#" class="flex flex-col items-center justify-center p-6 bg-gradient-to-br from-amber-50 to-amber-100 border border-amber-200 rounded-xl hover:border-amber-400 hover:shadow-md transition-all duration-300 group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-md">
                        <i class="fas fa-undo-alt text-amber-600 text-xl group-hover:text-amber-700"></i>
                    </div>
                    <p class="text-sm font-semibold text-gray-800 group-hover:text-amber-800">Proses Pengembalian</p>
                    <p class="text-xs text-gray-500 mt-1">Terima pengembalian alat</p>
                </a>
                
                <a href="{{ route(Auth::user()->role.'.user-management.create') }}" class="flex flex-col items-center justify-center p-6 bg-gradient-to-br from-violet-50 to-violet-100 border border-violet-200 rounded-xl hover:border-violet-400 hover:shadow-md transition-all duration-300 group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-md">
                        <i class="fas fa-user-plus text-violet-600 text-xl group-hover:text-violet-700"></i>
                    </div>
                    <p class="text-sm font-semibold text-gray-800 group-hover:text-violet-800">Tambah User Baru</p>
                    <p class="text-xs text-gray-500 mt-1">Registrasi user baru</p>
                </a>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-gradient-to-br from-slate-50 to-white rounded-2xl p-6 shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h3>
            </div>
            
            <div class="space-y-4">
                @php
                    $activities = [
                        ['user' => 'John Doe', 'action' => 'meminjam', 'item' => 'Laptop Asus', 'time' => '5 menit lalu', 'color' => 'blue'],
                        ['user' => 'Jane Smith', 'action' => 'mengembalikan', 'item' => 'Proyektor Epson', 'time' => '1 jam lalu', 'color' => 'emerald'],
                        ['user' => 'Robert Johnson', 'action' => 'mengajukan', 'item' => '3 alat perkakas', 'time' => '3 jam lalu', 'color' => 'amber'],
                        ['user' => 'Maria Garcia', 'action' => 'menambahkan', 'item' => 'Scanner baru', 'time' => '5 jam lalu', 'color' => 'violet'],
                        ['user' => 'Admin System', 'action' => 'memverifikasi', 'item' => 'user baru', 'time' => '1 hari lalu', 'color' => 'gray'],
                    ];
                @endphp
                
                @foreach($activities as $activity)
                <div class="flex items-start space-x-3 p-3 rounded-xl border border-gray-100 hover:bg-gray-50 transition-colors">
                    <div class="w-8 h-8 bg-{{ $activity['color'] }}-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                        <i class="fas fa-{{ $activity['action'] == 'meminjam' ? 'hand-holding' : ($activity['action'] == 'mengembalikan' ? 'undo-alt' : 'check-circle') }} text-{{ $activity['color'] }}-600 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">
                            <span class="font-semibold">{{ $activity['user'] }}</span>
                            <span class="font-normal"> {{ $activity['action'] }}</span>
                            <span class="font-semibold"> {{ $activity['item'] }}</span>
                        </p>
                        <div class="flex items-center mt-1">
                            <span class="text-xs text-gray-500">
                                <i class="far fa-clock mr-1"></i>{{ $activity['time'] }}
                            </span>
                            <span class="ml-3 text-xs px-2 py-1 rounded-full bg-{{ $activity['color'] }}-50 text-{{ $activity['color'] }}-700">
                                {{ ucfirst($activity['action']) }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>