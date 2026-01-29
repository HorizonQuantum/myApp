@php
    $borrowings = [
        [
            'id' => 1,
            'borrow_code' => 'BOR-2024-001',
            'borrower' => ['name' => 'John Doe', 'avatar' => 'J'],
            'items' => ['Laptop Asus', 'Proyektor'],
            'quantity' => 2,
            'borrow_date' => '2024-01-20',
            'expect_return_date' => '2024-01-25',
            'actual_return_date' => '2024-01-24',
            'status' => 'returned',
            'officer' => 'Admin Utama',
            'notes' => 'Untuk proyek presentasi',
        ],
        [
            'id' => 2,
            'borrow_code' => 'BOR-2024-002',
            'borrower' => ['name' => 'Jane Smith', 'avatar' => 'J'],
            'items' => ['Scanner Canon'],
            'quantity' => 1,
            'borrow_date' => '2024-01-22',
            'expect_return_date' => '2024-01-24',
            'actual_return_date' => null,
            'status' => 'approved',
            'officer' => 'Petugas 1',
            'notes' => 'Scan dokumen penting',
        ],
        [
            'id' => 3,
            'borrow_code' => 'BOR-2024-003',
            'borrower' => ['name' => 'Robert Johnson', 'avatar' => 'R'],
            'items' => ['Bor Listrik', 'Palu', 'Obeng'],
            'quantity' => 3,
            'borrow_date' => '2024-01-18',
            'expect_return_date' => '2024-01-20',
            'actual_return_date' => null,
            'status' => 'late',
            'officer' => 'Petugas 2',
            'notes' => 'Perbaikan furniture',
        ],
        [
            'id' => 4,
            'borrow_code' => 'BOR-2024-004',
            'borrower' => ['name' => 'Maria Garcia', 'avatar' => 'M'],
            'items' => ['Kamera DSLR', 'Tripod'],
            'quantity' => 2,
            'borrow_date' => '2024-01-25',
            'expect_return_date' => '2024-01-27',
            'actual_return_date' => null,
            'status' => 'approved',
            'officer' => 'Admin Utama',
            'notes' => 'Dokumentasi acara',
        ],
        [
            'id' => 5,
            'borrow_code' => 'BOR-2024-005',
            'borrower' => ['name' => 'David Wilson', 'avatar' => 'D'],
            'items' => ['Speaker JBL'],
            'quantity' => 1,
            'borrow_date' => '2024-01-26',
            'expect_return_date' => '2024-01-28',
            'actual_return_date' => null,
            'status' => 'pending',
            'officer' => null,
            'notes' => 'Meeting besar',
        ],
        [
            'id' => 6,
            'borrow_code' => 'BOR-2024-006',
            'borrower' => ['name' => 'Sarah Miller', 'avatar' => 'S'],
            'items' => ['Printer HP'],
            'quantity' => 1,
            'borrow_date' => '2024-01-15',
            'expect_return_date' => '2024-01-17',
            'actual_return_date' => '2024-01-17',
            'status' => 'returned',
            'officer' => 'Petugas 1',
            'notes' => 'Cetak laporan',
        ],
        [
            'id' => 7,
            'borrow_code' => 'BOR-2024-007',
            'borrower' => ['name' => 'Michael Brown', 'avatar' => 'M'],
            'items' => ['Laptop Asus', 'Mouse', 'HDMI Cable'],
            'quantity' => 3,
            'borrow_date' => '2024-01-23',
            'expect_return_date' => '2024-01-26',
            'actual_return_date' => null,
            'status' => 'partially_returned',
            'officer' => 'Admin Utama',
            'notes' => 'Work from home',
        ],
        [
            'id' => 8,
            'borrow_code' => 'BOR-2024-008',
            'borrower' => ['name' => 'Lisa Taylor', 'avatar' => 'L'],
            'items' => ['Proyektor Epson'],
            'quantity' => 1,
            'borrow_date' => '2024-01-10',
            'expect_return_date' => '2024-01-12',
            'actual_return_date' => null,
            'status' => 'canceled',
            'officer' => 'Petugas 2',
            'notes' => 'Dibatalkan peminjam',
        ],
    ];

    // Helper untuk filter data di PHP (dummy)
    if (!function_exists('collect')) {
        function collect($array)
        {
            return new class ($array) {
                private $items;

                public function __construct($items)
                {
                    $this->items = $items;
                }

                public function where($key, $value)
                {
                    return array_filter($this->items, function ($item) use ($key, $value) {
                        return $item[$key] == $value;
                    });
                }

                public function count()
                {
                    return count($this->items);
                }
            };
        }
    }

    // Untuk alert di akhir
    $borrowingsCollection = collect($borrowings);
@endphp

<div class="space-y-8">
    <!-- Header Card -->
    <div class="bg-gradient-to-br from-cyan-50 to-sky-50 rounded-2xl p-6 shadow-sm border border-cyan-100">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Kelola Peminjaman Alat</h2>
                <p class="text-sm text-gray-600 mt-1">Monitor dan kelola semua transaksi peminjaman alat</p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Search -->
                <div class="relative">
                    <input type="text" placeholder="Cari peminjaman..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 focus:outline-none transition-all">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>

                <a href="{{ route(Auth::user()->role.'.borrowing-management.create') }}"
                            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-lg shadow-sm hover:shadow-md transition-all flex items-center space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>Buat Peminjaman Baru</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter & Tabs -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
        <!-- Borrowings Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kode Peminjaman
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Peminjam
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Alat
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($borrowings as $borrowing)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- Borrowing Code -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-cyan-100 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-hand-holding text-cyan-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-900">{{ $borrowing['borrow_code'] }}
                                        </div>
                                        <div class="text-xs text-gray-500">{{ $borrowing['quantity'] }} item</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Borrower -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div
                                        class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm mr-3">
                                        {{ $borrowing['borrower']['avatar'] }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $borrowing['borrower']['name'] }}</div>
                                        @if ($borrowing['officer'])
                                            <div class="text-xs text-gray-500">
                                                <i class="fas fa-user-tie mr-1"></i>{{ $borrowing['officer'] }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Items -->
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ implode(', ', $borrowing['items']) }}</div>
                                @if ($borrowing['notes'])
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i
                                            class="fas fa-sticky-note mr-1"></i>{{ Str::limit($borrowing['notes'], 30) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Dates -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="space-y-1">
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-calendar-day text-gray-400 mr-2 text-xs"></i>
                                        <span
                                            class="text-gray-900">{{ date('d M Y', strtotime($borrowing['borrow_date'])) }}</span>
                                    </div>
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-calendar-check text-gray-400 mr-2 text-xs"></i>
                                        <span
                                            class="{{ $borrowing['status'] == 'late' ? 'text-red-600' : 'text-gray-900' }}">
                                            {{ date('d M Y', strtotime($borrowing['expect_return_date'])) }}
                                        </span>
                                    </div>
                                    @if ($borrowing['actual_return_date'])
                                        <div class="flex items-center text-sm">
                                            <i class="fas fa-undo-alt text-gray-400 mr-2 text-xs"></i>
                                            <span
                                                class="text-emerald-600">{{ date('d M Y', strtotime($borrowing['actual_return_date'])) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $borrowing['status'] == 'pending'
                                    ? 'bg-amber-100 text-amber-800'
                                    : ($borrowing['status'] == 'approved'
                                        ? 'bg-blue-100 text-blue-800'
                                        : ($borrowing['status'] == 'returned'
                                            ? 'bg-emerald-100 text-emerald-800'
                                            : ($borrowing['status'] == 'late'
                                                ? 'bg-red-100 text-red-800'
                                                : ($borrowing['status'] == 'partially_returned'
                                                    ? 'bg-cyan-100 text-cyan-800'
                                                    : 'bg-gray-100 text-gray-800')))) }}">
                                    @if ($borrowing['status'] == 'pending')
                                        <i class="fas fa-clock mr-1"></i>Pending
                                    @elseif($borrowing['status'] == 'approved')
                                        <i class="fas fa-check-circle mr-1"></i>Approved
                                    @elseif($borrowing['status'] == 'returned')
                                        <i class="fas fa-check-double mr-1"></i>Returned
                                    @elseif($borrowing['status'] == 'late')
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Terlambat
                                    @elseif($borrowing['status'] == 'partially_returned')
                                        <i class="fas fa-exchange-alt mr-1"></i>Partial Return
                                    @else
                                        <i class="fas fa-ban mr-1"></i>Canceled
                                    @endif
                                </span>

                                @if ($borrowing['status'] == 'late')
                                    <div class="mt-1 text-xs text-red-600">
                                        <i class="fas fa-clock mr-1"></i>
                                        @php
                                            $days_late = ceil(
                                                (time() - strtotime($borrowing['expect_return_date'])) / 86400,
                                            );
                                        @endphp
                                        {{ $days_late }} hari terlambat
                                    </div>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <!-- View Button -->
                                    <a href="{{ route(Auth::user()->role.'.borrowing-management.detail') }}"
                                        class="text-gray-400 hover:text-cyan-600 transition-colors p-1 rounded hover:bg-cyan-50"
                                        title="Lihat detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if ($borrowing['status'] == 'pending')
                                        <!-- Approve Button -->
                                        <button
                                            class="text-gray-400 hover:text-emerald-600 transition-colors p-1 rounded hover:bg-emerald-50"
                                            title="Setujui">
                                            <i class="fas fa-check"></i>
                                        </button>

                                        <!-- Reject Button -->
                                        <button
                                            class="text-gray-400 hover:text-red-600 transition-colors p-1 rounded hover:bg-red-50"
                                            title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif

                                    @if (in_array($borrowing['status'], ['approved', 'partially_returned']))
                                        <!-- Return Button -->
                                        <button
                                            class="text-gray-400 hover:text-blue-600 transition-colors p-1 rounded hover:bg-blue-50"
                                            title="Proses Pengembalian">
                                            <i class="fas fa-undo-alt"></i>
                                        </button>
                                    @endif

                                    <!-- More Options -->
                                    <div class="relative" x-data="{ open: false }">
                                        <button @click="open = !open"
                                            class="text-gray-400 hover:text-gray-600 transition-colors p-1 rounded hover:bg-gray-100">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>

                                        <div x-show="open" @click.away="open = false"
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="transform opacity-0 scale-95"
                                            x-transition:enter-end="transform opacity-100 scale-100"
                                            x-transition:leave="transition ease-in duration-75"
                                            x-transition:leave-start="transform opacity-100 scale-100"
                                            x-transition:leave-end="transform opacity-0 scale-95"
                                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                                            <div class="py-1">
                                                <a href="#"
                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                    <i class="fas fa-edit mr-2"></i> Edit
                                                </a>
                                                <a href="#"
                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                    <i class="fas fa-print mr-2"></i> Cetak Invoice
                                                </a>
                                                <a href="#"
                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                    <i class="fas fa-history mr-2"></i> Riwayat
                                                </a>
                                                <div class="border-t border-gray-200 my-1"></div>
                                                <a href="#"
                                                    class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-800">
                                                    <i class="fas fa-trash mr-2"></i> Hapus
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
            <div class="text-sm text-gray-500">
                Menampilkan <span class="font-medium">8</span> dari <span class="font-medium">128</span> peminjaman
            </div>
            <div class="flex items-center space-x-2">
                <button
                    class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled>
                    Sebelumnya
                </button>
                <button class="px-3 py-1 bg-cyan-600 text-white rounded text-sm hover:bg-cyan-700 transition-colors">
                    1
                </button>
                <button
                    class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    2
                </button>
                <button
                    class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    3
                </button>
                <span class="px-2 text-gray-500">...</span>
                <button
                    class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    10
                </button>
                <button
                    class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    Selanjutnya
                </button>
            </div>
        </div>
    </div>
</div>
