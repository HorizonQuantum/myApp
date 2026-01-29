<div class="space-y-8">
    <!-- Header Card -->
    <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-6 shadow-sm border border-emerald-100">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Kelola Pengguna</h2>
                <p class="text-sm text-gray-600 mt-1">Kelola pengguna sistem dan hak akses mereka</p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Search -->
                <div class="relative">
                    <input type="text" placeholder="Cari pengguna..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none transition-all">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>

                <!-- Add Button -->
                <a href="#"
                    class="px-4 py-2 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white rounded-lg shadow-sm hover:shadow-md transition-all flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Pengguna</span>
                </a>
            </div>
        </div>
    </div>
    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
        <div
            class="px-6 py-5 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Daftar Pengguna</h3>
            </div>
        </div>

        <!-- Users Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <span>User</span>
                            </div>
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Role
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Email
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Telepon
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
                    @php
                        $users = [
                            [
                                'id' => 1,
                                'name' => 'Admin Utama',
                                'email' => 'admin@example.com',
                                'phone' => '081234567890',
                                'role' => 'admin',
                                'status' => 'active',
                                'avatar' => 'A',
                            ],
                            [
                                'id' => 2,
                                'name' => 'John Doe',
                                'email' => 'john@example.com',
                                'phone' => '081234567891',
                                'role' => 'borrower',
                                'status' => 'active',
                                'avatar' => 'J',
                            ],
                            [
                                'id' => 3,
                                'name' => 'Jane Smith',
                                'email' => 'jane@example.com',
                                'phone' => '081234567892',
                                'role' => 'officer',
                                'status' => 'active',
                                'avatar' => 'J',
                            ],
                            [
                                'id' => 4,
                                'name' => 'Robert Johnson',
                                'email' => 'robert@example.com',
                                'phone' => '081234567893',
                                'role' => 'borrower',
                                'status' => 'inactive',
                                'avatar' => 'R',
                            ],
                            [
                                'id' => 5,
                                'name' => 'Maria Garcia',
                                'email' => 'maria@example.com',
                                'phone' => '081234567894',
                                'role' => 'borrower',
                                'status' => 'active',
                                'avatar' => 'M',
                            ],
                            [
                                'id' => 6,
                                'name' => 'David Wilson',
                                'email' => 'david@example.com',
                                'phone' => '081234567895',
                                'role' => 'admin',
                                'status' => 'active',
                                'avatar' => 'D',
                            ],
                            [
                                'id' => 7,
                                'name' => 'Sarah Miller',
                                'email' => 'sarah@example.com',
                                'phone' => '081234567896',
                                'role' => 'officer',
                                'status' => 'active',
                                'avatar' => 'S',
                            ],
                            [
                                'id' => 8,
                                'name' => 'Michael Brown',
                                'email' => 'michael@example.com',
                                'phone' => '081234567897',
                                'role' => 'borrower',
                                'status' => 'inactive',
                                'avatar' => 'M',
                            ],
                        ];
                    @endphp

                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- User Info -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gradient-to-br 
                                        {{ $user['role'] == 'admin'
                                            ? 'from-blue-500 to-indigo-600'
                                            : ($user['role'] == 'officer'
                                                ? 'from-cyan-500 to-sky-600'
                                                : 'from-violet-500 to-purple-600') }} 
                                        flex items-center justify-center text-white font-bold text-sm">
                                            {{ $user['avatar'] }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $user['name'] }}</div>
                                        <div class="text-sm text-gray-500">ID:
                                            USR{{ str_pad($user['id'], 3, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Role -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $user['role'] == 'admin'
                                    ? 'bg-blue-100 text-blue-800'
                                    : ($user['role'] == 'officer'
                                        ? 'bg-cyan-100 text-cyan-800'
                                        : 'bg-violet-100 text-violet-800') }}">
                                    {{ ucfirst($user['role']) }}
                                </span>
                            </td>

                            <!-- Email -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $user['email'] }}
                            </td>

                            <!-- Phone -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $user['phone'] }}
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $user['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $user['status'] == 'active' ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <!-- View Button -->
                                    <a href="{{ route(Auth::user()->role . '.user-management.detail') }}"
                                        class="text-gray-400 hover:text-blue-600 transition-colors p-1 rounded hover:bg-blue-50"
                                        title="Lihat detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <!-- Edit Button -->
                                    <button
                                        class="text-gray-400 hover:text-blue-600 transition-colors p-1 rounded hover:bg-blue-50"
                                        title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    <button
                                        class="text-gray-400 hover:text-red-600 transition-colors p-1 rounded hover:bg-red-50"
                                        title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>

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
                                            class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                                            <div class="py-1">
                                                <a href="#"
                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                    <i class="fas fa-key mr-2"></i> Reset Password
                                                </a>
                                                <a href="#"
                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                    <i class="fas fa-ban mr-2"></i> Nonaktifkan
                                                </a>
                                                <a href="#"
                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                    <i class="fas fa-history mr-2"></i> Riwayat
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
                Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">8</span> dari <span
                    class="font-medium">42</span> user
            </div>
            <div class="flex items-center space-x-2">
                <button
                    class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled>
                    Sebelumnya
                </button>
                <button
                    class="px-3 py-1 bg-emerald-600 text-white rounded text-sm hover:bg-emerald-700 transition-colors">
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
                    5
                </button>
                <button
                    class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    Selanjutnya
                </button>
            </div>
        </div>
    </div>
</div>
