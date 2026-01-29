<div class="flex flex-col lg:flex-row gap-8">
    <!-- Main Content (Left) -->
    <div class="flex-1 space-y-8">
        <!-- Header Card -->
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-6 shadow-sm border border-amber-100">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Pilih Alat untuk Dipinjam</h2>
                    <p class="text-sm text-gray-600 mt-1">Pilih alat yang tersedia dan tambahkan ke daftar peminjaman</p>
                </div>
                <div class="flex items-center space-x-3">
                    <!-- Search -->
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Cari alat..."
                            class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:outline-none transition-all"
                            onkeyup="filterItems()">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>

                    <!-- Category Filter -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors flex items-center space-x-2">
                            <i class="fas fa-filter text-gray-400"></i>
                            <span>Filter</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>

                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                            <div class="p-2">
                                @foreach (['Semua', 'Elektronik', 'Perkakas', 'Alat Tulis', 'Furniture', 'Multimedia'] as $category)
                                    <label
                                        class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded cursor-pointer">
                                        <input type="checkbox" value="{{ $category == 'Semua' ? '' : $category }}"
                                            class="rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                                            onchange="filterItems()" {{ $category == 'Semua' ? 'checked' : '' }}>
                                        <span class="text-sm text-gray-700">{{ $category }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Grid View -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="itemsGrid">
            @php
                $items = [
                    [
                        'id' => 1,
                        'code' => 'ITM-001',
                        'name' => 'Laptop Asus ROG',
                        'category' => 'Elektronik',
                        'stock' => 5,
                        'available' => 3,
                        'condition' => 'good',
                        'max_borrow' => 2,
                    ],
                    [
                        'id' => 2,
                        'code' => 'ITM-002',
                        'name' => 'Proyektor Epson',
                        'category' => 'Elektronik',
                        'stock' => 3,
                        'available' => 1,
                        'condition' => 'good',
                        'max_borrow' => 1,
                    ],
                    [
                        'id' => 3,
                        'code' => 'ITM-003',
                        'name' => 'Bor Listrik',
                        'category' => 'Perkakas',
                        'stock' => 8,
                        'available' => 5,
                        'condition' => 'fair',
                        'max_borrow' => 3,
                    ],
                    [
                        'id' => 4,
                        'code' => 'ITM-004',
                        'name' => 'Scanner Canon',
                        'category' => 'Elektronik',
                        'stock' => 2,
                        'available' => 2,
                        'condition' => 'good',
                        'max_borrow' => 1,
                    ],
                    [
                        'id' => 5,
                        'code' => 'ITM-005',
                        'name' => 'Printer HP',
                        'category' => 'Elektronik',
                        'stock' => 4,
                        'available' => 2,
                        'condition' => 'good',
                        'max_borrow' => 1,
                    ],
                    [
                        'id' => 6,
                        'code' => 'ITM-006',
                        'name' => 'Kamera DSLR',
                        'category' => 'Multimedia',
                        'stock' => 3,
                        'available' => 1,
                        'condition' => 'good',
                        'max_borrow' => 1,
                    ],
                    [
                        'id' => 7,
                        'code' => 'ITM-007',
                        'name' => 'Speaker JBL',
                        'category' => 'Elektronik',
                        'stock' => 6,
                        'available' => 4,
                        'condition' => 'good',
                        'max_borrow' => 2,
                    ],
                    [
                        'id' => 8,
                        'code' => 'ITM-008',
                        'name' => 'Palu Besar',
                        'category' => 'Perkakas',
                        'stock' => 10,
                        'available' => 8,
                        'condition' => 'fair',
                        'max_borrow' => 5,
                    ],
                ];
            @endphp

            @foreach ($items as $item)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow item-card"
                    data-category="{{ $item['category'] }}" data-name="{{ strtolower($item['name']) }}"
                    data-code="{{ strtolower($item['code']) }}">
                    <!-- Item Header -->
                    <div class="p-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <span
                                    class="text-xs font-medium px-2 py-1 rounded-full 
                                {{ $item['condition'] == 'good'
                                    ? 'bg-emerald-100 text-emerald-800'
                                    : ($item['condition'] == 'fair'
                                        ? 'bg-amber-100 text-amber-800'
                                        : 'bg-red-100 text-red-800') }}">
                                    {{ $item['condition'] == 'good' ? 'Baik' : ($item['condition'] == 'fair' ? 'Cukup' : 'Rusak') }}
                                </span>
                            </div>
                            <span class="text-xs font-medium px-2 py-1 rounded-full bg-blue-100 text-blue-800">
                                {{ $item['category'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Item Content -->
                    <div class="p-4">
                        <!-- Icon & Name -->
                        <div class="flex items-start space-x-3 mb-4">
                            <div
                                class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-box text-amber-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $item['name'] }}</h4>
                                <p class="text-sm text-gray-500">{{ $item['code'] }}</p>
                            </div>
                        </div>

                        <!-- Stock Info -->
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Tersedia:</span>
                                <span class="font-medium text-gray-900">{{ $item['available'] }} unit</span>
                            </div>

                            <!-- Progress Bar -->
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full"
                                    style="width: {{ ($item['available'] / max($item['stock'], 1)) * 100 }}%"></div>
                            </div>
                        </div>

                        <!-- Quantity Selector -->
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pinjam</label>
                            <div class="flex items-center space-x-2">
                                <button
                                    class="w-8 h-8 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 transition-colors quantity-minus"
                                    data-id="{{ $item['id'] }}" onclick="updateQuantity({{ $item['id'] }}, -1)">
                                    <i class="fas fa-minus"></i>
                                </button>

                                <input type="number" id="quantity-{{ $item['id'] }}"
                                    data-max="{{ $item['max_borrow'] }}" data-available="{{ $item['available'] }}"
                                    min="0" max="{{ min($item['max_borrow'], $item['available']) }}"
                                    value="0"
                                    class="w-16 text-center px-2 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                                    onchange="updateQuantityInput({{ $item['id'] }}, this.value)">

                                <button
                                    class="w-8 h-8 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 transition-colors quantity-plus"
                                    data-id="{{ $item['id'] }}" onclick="updateQuantity({{ $item['id'] }}, 1)">
                                    <i class="fas fa-plus"></i>
                                </button>

                                <span class="text-xs text-gray-500 ml-2">
                                    Maks: {{ min($item['max_borrow'], $item['available']) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Item Footer -->
                    <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                        <button onclick="addToOrder({{ $item['id'] }})"
                            class="w-full px-4 py-2 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white rounded-lg transition-all flex items-center justify-center space-x-2 add-to-order-btn"
                            data-id="{{ $item['id'] }}">
                            <i class="fas fa-cart-plus"></i>
                            <span>Tambah ke Pesanan</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="hidden text-center py-12">
            <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada alat yang ditemukan</h3>
            <p class="text-gray-500">Coba ubah kata kunci pencarian atau filter kategori</p>
        </div>

        <!-- Pagination -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-500">
                    Menampilkan <span class="font-medium">8</span> dari <span class="font-medium">128</span> alat
                </div>
                <div class="flex items-center space-x-2">
                    <button
                        class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        Sebelumnya
                    </button>
                    <button
                        class="px-3 py-1 bg-amber-600 text-white rounded text-sm hover:bg-amber-700 transition-colors">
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

    <!-- Order Sidebar (Right) -->
    <div class="lg:w-96 space-y-8">
        <!-- Quick Stats -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h4 class="font-semibold text-gray-900 mb-4">Statistik Cepat</h4>
            <div class="flex justify-between">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                            <i class="fas fa-box text-amber-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Alat Tersedia</p>
                            <p class="text-xl font-bold text-gray-900">96</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-emerald-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Dalam Pesanan</p>
                            <p class="text-xl font-bold text-gray-900" id="statsInOrder">0</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Order Summary Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 sticky top-8">
            <!-- Order Header -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-amber-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Daftar Pesanan</h3>
                            <p class="text-sm text-gray-500">Peminjaman alat</p>
                        </div>
                    </div>
                    <span class="text-sm font-medium px-3 py-1 rounded-full bg-amber-100 text-amber-800"
                        id="orderCount">0 item</span>
                </div>
            </div>

            <!-- Order Items -->
            <div class="p-4 max-h-[calc(100vh-300px)] overflow-y-auto" id="orderItems">
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-clipboard text-3xl mb-3 text-gray-300"></i>
                    <p>Belum ada pesanan</p>
                    <p class="text-sm mt-1">Tambahkan alat dari daftar di sebelah kiri</p>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="p-6 border-t border-gray-200 bg-gray-50">
                <!-- Date Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pengembalian</label>
                    <input type="date" id="returnDate"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        value="{{ date('Y-m-d', strtotime('+7 days')) }}">
                    <p class="text-xs text-gray-500 mt-2">Estimasi tanggal pengembalian alat</p>
                </div>

                <!-- Summary Details -->
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total Alat</span>
                        <span class="font-medium text-gray-900" id="summaryTotalItems">0</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total Unit</span>
                        <span class="font-medium text-gray-900" id="summaryTotalUnits">0</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Durasi</span>
                        <span class="font-medium text-gray-900" id="summaryDuration">7 hari</span>
                    </div>
                    <div class="border-t border-gray-200 pt-3">
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-900">Total Pesanan</span>
                            <span class="text-lg font-bold text-amber-600" id="summaryTotal">0 alat</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <button onclick="submitBorrowing()"
                        class="w-full px-4 py-3 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white rounded-lg shadow-sm hover:shadow-md transition-all flex items-center justify-center space-x-2">
                        <i class="fas fa-paper-plane"></i>
                        <span>Ajukan Peminjaman</span>
                    </button>

                    <button onclick="clearOrder()"
                        class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-trash mr-2"></i>
                        Kosongkan Pesanan
                    </button>
                </div>

                <!-- Quick Notes -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (opsional)</label>
                    <textarea id="orderNotes" rows="2"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm"
                        placeholder="Tambahkan catatan untuk peminjaman ini..."></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Order System -->
<script>
    // Order Data
    let order = {};
    const orderKey = 'borrowing_order';

    // Save order to localStorage
    function saveOrder() {
        localStorage.setItem(orderKey, JSON.stringify(order));
        updateOrderUI();
        updateSummary();
        showNotification('Pesanan disimpan', 'success');
    }

    // Add item to order
    function addToOrder(itemId) {
        const quantityInput = document.getElementById(`quantity-${itemId}`);
        const quantity = parseInt(quantityInput.value);

        if (quantity <= 0) {
            showNotification('Pilih jumlah terlebih dahulu!', 'error');
            return;
        }

        // Get item data
        const itemCard = document.querySelector(`[data-id="${itemId}"]`).closest('.item-card');
        const itemName = itemCard.querySelector('h4').textContent;
        const itemCode = itemCard.querySelector('p').textContent;
        const itemCategory = itemCard.querySelector('span.bg-blue-100').textContent;
        const maxQuantity = parseInt(quantityInput.dataset.max);
        const available = parseInt(quantityInput.dataset.available);

        if (quantity > maxQuantity) {
            showNotification(`Maksimal peminjaman untuk alat ini adalah ${maxQuantity} unit`, 'error');
            return;
        }

        if (quantity > available) {
            showNotification(`Stok tersedia hanya ${available} unit`, 'error');
            return;
        }

        // Add to order
        if (order[itemId]) {
            const newTotal = order[itemId].quantity + quantity;
            if (newTotal > maxQuantity) {
                showNotification(`Total peminjaman untuk alat ini tidak boleh melebihi ${maxQuantity} unit`, 'error');
                return;
            }
            order[itemId].quantity = newTotal;
        } else {
            order[itemId] = {
                id: itemId,
                name: itemName,
                code: itemCode,
                category: itemCategory,
                quantity: quantity,
                max: maxQuantity,
                available: available
            };
        }

        // Reset quantity input
        quantityInput.value = 0;
        updateButtonStates(itemId, 0, maxQuantity);

        // Save and update UI
        updateOrderUI();
        updateSummary();

        // Show success notification
        showNotification(`${itemName} ditambahkan ke pesanan`, 'success');
    }

    // Update quantity with buttons
    function updateQuantity(itemId, change) {
        const input = document.getElementById(`quantity-${itemId}`);
        let current = parseInt(input.value) || 0;
        const max = parseInt(input.dataset.max);
        const available = parseInt(input.dataset.available);

        let newValue = current + change;
        if (newValue < 0) newValue = 0;
        if (newValue > max) newValue = max;
        if (newValue > available) newValue = available;

        input.value = newValue;

        // Update button states
        updateButtonStates(itemId, newValue, max);
    }

    // Update quantity with input
    function updateQuantityInput(itemId, value) {
        const input = document.getElementById(`quantity-${itemId}`);
        const max = parseInt(input.dataset.max);
        const available = parseInt(input.dataset.available);

        let newValue = parseInt(value) || 0;
        if (newValue < 0) newValue = 0;
        if (newValue > max) newValue = max;
        if (newValue > available) newValue = available;

        input.value = newValue;

        // Update button states
        updateButtonStates(itemId, newValue, max);
    }

    // Update button states
    function updateButtonStates(itemId, value, max) {
        const minusBtn = document.querySelector(`.quantity-minus[data-id="${itemId}"]`);
        const plusBtn = document.querySelector(`.quantity-plus[data-id="${itemId}"]`);

        if (minusBtn) minusBtn.disabled = value <= 0;
        if (plusBtn) plusBtn.disabled = value >= max;

        if (minusBtn) {
            if (value <= 0) {
                minusBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                minusBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        if (plusBtn) {
            if (value >= max) {
                plusBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                plusBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
    }

    // Update order UI
    function updateOrderUI() {
        const orderCount = Object.keys(order).length;
        const totalUnits = Object.values(order).reduce((sum, item) => sum + item.quantity, 0);

        // Update counters
        document.getElementById('orderCount').textContent = `${orderCount} item`;
        document.getElementById('statsInOrder').textContent = totalUnits;

        // Update order items list
        const orderItemsContainer = document.getElementById('orderItems');
        orderItemsContainer.innerHTML = '';

        if (orderCount === 0) {
            orderItemsContainer.innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-clipboard text-3xl mb-3 text-gray-300"></i>
                    <p>Belum ada pesanan</p>
                    <p class="text-sm mt-1">Tambahkan alat dari daftar di sebelah kiri</p>
                </div>
            `;
            return;
        }

        Object.values(order).forEach(item => {
            const orderItem = document.createElement('div');
            orderItem.className = 'mb-4 p-4 rounded-lg border border-gray-200 bg-white';
            orderItem.innerHTML = `
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <p class="font-medium text-gray-900">${item.name}</p>
                        <p class="text-sm text-gray-500">${item.code} • ${item.category}</p>
                    </div>
                    <button onclick="removeFromOrder(${item.id})" 
                            class="text-red-500 hover:text-red-700 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <button onclick="updateOrderItemQuantity(${item.id}, -1)" 
                                class="w-8 h-8 rounded border border-gray-300 text-gray-600 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-minus text-xs"></i>
                        </button>
                        <span class="w-12 text-center font-medium">${item.quantity}</span>
                        <button onclick="updateOrderItemQuantity(${item.id}, 1)" 
                                class="w-8 h-8 rounded border border-gray-300 text-gray-600 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-plus text-xs"></i>
                        </button>
                        <span class="text-sm text-gray-500 ml-2">unit</span>
                    </div>
                    <span class="text-sm text-gray-500">Maks: ${item.max}</span>
                </div>
            `;
            orderItemsContainer.appendChild(orderItem);
        });
    }

    // Update order item quantity
    function updateOrderItemQuantity(itemId, change) {
        if (!order[itemId]) return;

        let newQuantity = order[itemId].quantity + change;

        if (newQuantity <= 0) {
            removeFromOrder(itemId);
            return;
        }

        if (newQuantity > order[itemId].max) {
            showNotification(`Maksimal peminjaman untuk alat ini adalah ${order[itemId].max} unit`, 'error');
            return;
        }

        if (newQuantity > order[itemId].available) {
            showNotification(`Stok tersedia hanya ${order[itemId].available} unit`, 'error');
            return;
        }

        order[itemId].quantity = newQuantity;
        updateOrderUI();
        updateSummary();
    }

    // Remove item from order
    function removeFromOrder(itemId) {
        if (confirm('Hapus alat dari pesanan?')) {
            delete order[itemId];
            updateOrderUI();
            updateSummary();
            showNotification('Alat dihapus dari pesanan', 'info');
        }
    }

    // Clear order
    function clearOrder() {
        if (Object.keys(order).length === 0) return;

        if (confirm('Kosongkan seluruh pesanan?')) {
            order = {};
            updateOrderUI();
            updateSummary();
            showNotification('Pesanan dikosongkan', 'info');
        }
    }

    // Update summary
    function updateSummary() {
        const totalItems = Object.keys(order).length;
        const totalUnits = Object.values(order).reduce((sum, item) => sum + item.quantity, 0);

        // Update summary
        document.getElementById('summaryTotalItems').textContent = totalItems;
        document.getElementById('summaryTotalUnits').textContent = totalUnits;
        document.getElementById('summaryTotal').textContent = `${totalUnits} unit`;

        // Calculate duration
        const returnDate = document.getElementById('returnDate').value;
        if (returnDate) {
            const today = new Date().toISOString().split('T')[0];
            const diffTime = new Date(returnDate) - new Date(today);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            document.getElementById('summaryDuration').textContent = `${diffDays} hari`;
        }
    }

    // Submit borrowing
    function submitBorrowing() {
        const totalItems = Object.keys(order).length;

        if (totalItems === 0) {
            showNotification('Pesanan masih kosong!', 'error');
            return;
        }

        const returnDate = document.getElementById('returnDate').value;
        const notes = document.getElementById('orderNotes').value;

        if (!returnDate) {
            showNotification('Harap pilih tanggal pengembalian', 'error');
            return;
        }

        // Prepare data for submission
        const formData = {
            items: order,
            expect_return_date: returnDate,
            notes: notes,
            total_items: totalItems,
            total_units: Object.values(order).reduce((sum, item) => sum + item.quantity, 0),
            duration: document.getElementById('summaryDuration').textContent
        };

        // Show confirmation
        const confirmation = confirm(
            `Ajukan peminjaman ${formData.total_units} unit alat?\nDurasi: ${formData.duration}`);

        if (confirmation) {
            // Here you would typically send data to server
            console.log('Submitting borrowing:', formData);

            // Simulate success
            showNotification('Peminjaman berhasil diajukan! Menunggu verifikasi.', 'success');

            // Clear order after successful submission
            setTimeout(() => {
                order = {};
                updateOrderUI();
                updateSummary();
                document.getElementById('orderNotes').value = '';
            }, 2000);
        }
    }

    // Filter items
    function filterItems() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const selectedCategories = Array.from(document.querySelectorAll('input[type="checkbox"]:checked'))
            .map(cb => cb.value.toLowerCase());

        const items = document.querySelectorAll('.item-card');
        let visibleCount = 0;

        items.forEach(item => {
            const name = item.dataset.name;
            const code = item.dataset.code;
            const category = item.dataset.category.toLowerCase();

            // Search filter
            const matchesSearch = !searchTerm ||
                name.includes(searchTerm) ||
                code.includes(searchTerm);

            // Category filter
            const matchesCategory = selectedCategories.length === 0 ||
                selectedCategories.includes('') ||
                selectedCategories.includes(category);

            if (matchesSearch && matchesCategory) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Show/hide empty state
        const emptyState = document.getElementById('emptyState');
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }

    // Show notification
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-4 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 ${
            type === 'success' ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' :
            type === 'error' ? 'bg-red-50 border border-red-200 text-red-800' :
            'bg-blue-50 border border-blue-200 text-blue-800'
        }`;
        notification.innerHTML = `
            <div class="flex items-center space-x-3">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 3000);
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        loadOrder();

        // Initialize button states
        document.querySelectorAll('input[type="number"]').forEach(input => {
            const itemId = input.id.split('-')[1];
            updateButtonStates(itemId, parseInt(input.value) || 0, parseInt(input.dataset.max));
        });

        // Update duration when date changes
        document.getElementById('returnDate').addEventListener('change', updateSummary);

        // Initial summary calculation
        updateSummary();
    });
</script>

<style>
    /* Custom scrollbar for order items */
    #orderItems::-webkit-scrollbar {
        width: 6px;
    }

    #orderItems::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    #orderItems::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    #orderItems::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }
</style>
