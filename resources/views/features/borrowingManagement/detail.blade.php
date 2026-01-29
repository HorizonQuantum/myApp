@php
    // Data dummy untuk contoh
    $borrowing = [
        'id' => 1,
        'borrow_code' => 'BOR-2024-001',
        'borrower' => [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '081234567890',
            'role' => 'borrower',
            'avatar' => 'J'
        ],
        'officer' => [
            'name' => 'Admin Utama',
            'avatar' => 'A'
        ],
        'items' => [
            ['id' => 1, 'name' => 'Laptop Asus ROG', 'code' => 'ITM-001', 'quantity' => 1, 'returned' => 1],
            ['id' => 2, 'name' => 'Proyektor Epson', 'code' => 'ITM-002', 'quantity' => 1, 'returned' => 1],
        ],
        'borrow_date' => '2024-01-20',
        'expect_return_date' => '2024-01-25',
        'actual_return_date' => '2024-01-24',
        'status' => 'returned',
        'notes' => 'Untuk proyek presentasi klien penting. Perlu kabel HDMI tambahan.',
        'created_at' => '2024-01-19 14:30:00',
        'updated_at' => '2024-01-24 10:15:00',
    ];
    
    $activities = [
        ['action' => 'Diajukan oleh peminjam', 'user' => 'John Doe', 'time' => '19 Jan 2024, 14:30'],
        ['action' => 'Disetujui oleh petugas', 'user' => 'Admin Utama', 'time' => '19 Jan 2024, 15:45'],
        ['action' => 'Alat diserahkan', 'user' => 'Petugas 1', 'time' => '20 Jan 2024, 09:00'],
        ['action' => 'Laptop dikembalikan', 'user' => 'John Doe', 'time' => '24 Jan 2024, 10:00'],
        ['action' => 'Proyektor dikembalikan', 'user' => 'John Doe', 'time' => '24 Jan 2024, 10:15'],
        ['action' => 'Peminjaman selesai', 'user' => 'System', 'time' => '24 Jan 2024, 10:15'],
    ];
@endphp

<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="#" 
               class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Peminjaman</h1>
                <p class="text-sm text-gray-500 mt-1">Kode: {{ $borrowing['borrow_code'] }}</p>
            </div>
        </div>
        
        <div class="flex items-center space-x-3">
            <!-- Status Badge -->
            <span class="px-4 py-2 text-sm font-medium rounded-full 
                {{ $borrowing['status'] == 'returned' ? 'bg-emerald-100 text-emerald-800' : 
                   ($borrowing['status'] == 'approved' ? 'bg-blue-100 text-blue-800' : 
                   ($borrowing['status'] == 'pending' ? 'bg-amber-100 text-amber-800' : 
                   'bg-red-100 text-red-800')) }}">
                @if($borrowing['status'] == 'returned')
                    <i class="fas fa-check-double mr-1"></i> Selesai
                @elseif($borrowing['status'] == 'approved')
                    <i class="fas fa-check-circle mr-1"></i> Disetujui
                @elseif($borrowing['status'] == 'pending')
                    <i class="fas fa-clock mr-1"></i> Menunggu
                @else
                    <i class="fas fa-exclamation-triangle mr-1"></i> Terlambat
                @endif
            </span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Borrowing Details Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-cyan-100 flex items-center justify-center">
                        <i class="fas fa-info-circle text-cyan-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Peminjaman</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Borrower Info -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Peminjam</label>
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                    {{ $borrowing['borrower']['avatar'] }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $borrowing['borrower']['name'] }}</p>
                                    <p class="text-sm text-gray-500">{{ $borrowing['borrower']['email'] }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Petugas Penanggung Jawab</label>
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold">
                                    {{ $borrowing['officer']['avatar'] }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $borrowing['officer']['name'] }}</p>
                                    <p class="text-sm text-gray-500">Admin</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dates Info -->
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Tanggal Pinjam</label>
                                <p class="font-medium text-gray-900">{{ date('d M Y', strtotime($borrowing['borrow_date'])) }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Estimasi Kembali</label>
                                <p class="font-medium text-gray-900">{{ date('d M Y', strtotime($borrowing['expect_return_date'])) }}</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Tanggal Kembali</label>
                                @if($borrowing['actual_return_date'])
                                <p class="font-medium text-emerald-600">{{ date('d M Y', strtotime($borrowing['actual_return_date'])) }}</p>
                                @else
                                <p class="font-medium text-amber-600">Belum dikembalikan</p>
                                @endif
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Durasi</label>
                                @php
                                    $start = new DateTime($borrowing['borrow_date']);
                                    $end = new DateTime($borrowing['actual_return_date'] ?? $borrowing['expect_return_date']);
                                    $duration = $start->diff($end)->days;
                                @endphp
                                <p class="font-medium text-gray-900">{{ $duration }} hari</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Notes -->
                @if($borrowing['notes'])
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <label class="block text-sm font-medium text-gray-500 mb-2">Catatan Peminjaman</label>
                    <p class="text-gray-700 bg-gray-50 p-4 rounded-lg">{{ $borrowing['notes'] }}</p>
                </div>
                @endif
            </div>

            <!-- Items List -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                            <i class="fas fa-boxes text-amber-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Daftar Alat</h3>
                    </div>
                    <span class="text-sm font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-800">
                        {{ count($borrowing['items']) }} item
                    </span>
                </div>
                
                <div class="space-y-4">
                    @foreach($borrowing['items'] as $item)
                    <div class="flex items-center justify-between p-4 rounded-lg border border-gray-100 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                                <i class="fas fa-box text-amber-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $item['name'] }}</p>
                                <p class="text-sm text-gray-500">{{ $item['code'] }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-6">
                            <div class="text-center">
                                <p class="text-sm text-gray-500">Dipinjam</p>
                                <p class="font-medium text-gray-900">{{ $item['quantity'] }} unit</p>
                            </div>
                            
                            <div class="text-center">
                                <p class="text-sm text-gray-500">Dikembalikan</p>
                                <p class="font-medium {{ $item['returned'] == $item['quantity'] ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $item['returned'] }} unit
                                </p>
                            </div>
                            
                            <div>
                                @if($item['returned'] == $item['quantity'])
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">
                                    <i class="fas fa-check mr-1"></i>Lengkap
                                </span>
                                @elseif($item['returned'] > 0)
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-cyan-100 text-cyan-800">
                                    <i class="fas fa-exchange-alt mr-1"></i>Partial
                                </span>
                                @else
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-800">
                                    <i class="fas fa-clock mr-1"></i>Belum
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Summary -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-500">Total Dipinjam</p>
                            @php
                                $total_borrowed = array_sum(array_column($borrowing['items'], 'quantity'));
                            @endphp
                            <p class="text-2xl font-bold text-gray-900">{{ $total_borrowed }} unit</p>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-500">Total Dikembalikan</p>
                            @php
                                $total_returned = array_sum(array_column($borrowing['items'], 'returned'));
                            @endphp
                            <p class="text-2xl font-bold {{ $total_returned == $total_borrowed ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ $total_returned }} unit
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Action Buttons -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h4 class="font-semibold text-gray-900 mb-4">Aksi</h4>
                <div class="space-y-3">
                    @if($borrowing['status'] == 'pending')
                    <button class="w-full px-4 py-3 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white rounded-lg transition-all flex items-center justify-center space-x-2">
                        <i class="fas fa-check"></i>
                        <span>Setujui Peminjaman</span>
                    </button>
                    
                    <button class="w-full px-4 py-3 bg-gradient-to-r from-red-600 to-pink-600 hover:from-red-700 hover:to-pink-700 text-white rounded-lg transition-all flex items-center justify-center space-x-2">
                        <i class="fas fa-times"></i>
                        <span>Tolak Peminjaman</span>
                    </button>
                    @endif
                    
                    @if(in_array($borrowing['status'], ['approved', 'partially_returned']))
                    <button class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg transition-all flex items-center justify-center space-x-2">
                        <i class="fas fa-undo-alt"></i>
                        <span>Proses Pengembalian</span>
                    </button>
                    @endif
                    
                    <button class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors flex items-center justify-center space-x-2">
                        <i class="fas fa-edit"></i>
                        <span>Edit Data</span>
                    </button>
                    
                    <button class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors flex items-center justify-center space-x-2">
                        <i class="fas fa-envelope"></i>
                        <span>Hubungi Peminjam</span>
                    </button>
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h4 class="font-semibold text-gray-900 mb-4">Riwayat Aktivitas</h4>
                <div class="space-y-4">
                    @foreach($activities as $activity)
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-circle text-gray-400 text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $activity['action'] }}</p>
                            <div class="flex items-center justify-between mt-1">
                                <p class="text-xs text-gray-500">Oleh: {{ $activity['user'] }}</p>
                                <p class="text-xs text-gray-400">{{ $activity['time'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Info -->
            <div class="bg-gradient-to-r from-cyan-50 to-sky-50 rounded-2xl p-6 border border-cyan-100">
                <h4 class="font-semibold text-gray-900 mb-3">Informasi Cepat</h4>
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Dibuat</span>
                        <span class="font-medium text-gray-900">{{ date('d M Y H:i', strtotime($borrowing['created_at'])) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Terakhir Update</span>
                        <span class="font-medium text-gray-900">{{ date('d M Y H:i', strtotime($borrowing['updated_at'])) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Status</span>
                        <span class="font-medium {{ $borrowing['status'] == 'returned' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ ucfirst($borrowing['status']) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>