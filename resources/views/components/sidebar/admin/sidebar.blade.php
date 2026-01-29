<aside id="sidebar" class="bg-gradient-to-b from-gray-50 to-gray-100 w-80 flex-shrink-0 h-screen fixed lg:static transform -translate-x-full lg:translate-x-0 transition-all duration-300 z-40 shadow-sm lg:shadow-sm">
    <!-- Sidebar Header -->
    <div class="p-6">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl flex items-center justify-center shadow">
                <i class="fas fa-toolbox text-white text-lg"></i>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-800 tracking-tight">Admin Panel</h2>
                <p class="text-sm text-gray-500 mt-0.5">Sistem Peminjaman Alat</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="p-4 space-y-1">
        <!-- Dashboard -->
        <a href="{{ route(Auth::user()->role.'.dashboard') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 
                  {{ request()->routeIs('dashboard') ? 
                    'bg-blue-50 border-r-4 border-blue-500 text-blue-700' : 
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
            <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                <i class="fas fa-home text-blue-600 text-sm"></i>
            </div>
            <span class="font-semibold">Dashboard</span>
        </a>

        <!-- Manajemen User -->
        <a href="{{ route(Auth::user()->role.'.user-management') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 
                  {{ request()->routeIs('users.*') ? 
                    'bg-emerald-50 border-r-4 border-emerald-500 text-emerald-700' : 
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
            <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-users text-emerald-600 text-sm"></i>
            </div>
            <span class="font-semibold">Manajemen User</span>
        </a>

        <!-- Manajemen Kategori -->
        <a href="{{ route(Auth::user()->role.'.category-management') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 
                  {{ request()->routeIs('categories.*') ? 
                    'bg-violet-50 border-r-4 border-violet-500 text-violet-700' : 
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
            <div class="w-12 h-12 rounded-lg bg-violet-100 flex items-center justify-center">
                <i class="fas fa-tags text-violet-600 text-sm"></i>
            </div>
            <span class="font-semibold">Manajemen Kategori</span>
        </a>

        <!-- Manajemen Alat -->
        <a href="{{ route(Auth::user()->role.'.item-management') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 
                  {{ request()->routeIs('items.*') ? 
                    'bg-amber-50 border-r-4 border-amber-500 text-amber-700' : 
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
            <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                <i class="fas fa-box text-amber-600 text-sm"></i>
            </div>
            <span class="font-semibold">Manajemen Alat</span>
        </a>

        <!-- Manajemen Peminjaman -->
        <a href="{{ route(Auth::user()->role.'.borrowing-management') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 
                  {{ request()->routeIs('borrowings.*') ? 
                    'bg-cyan-50 border-r-4 border-cyan-500 text-cyan-700' : 
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
            <div class="w-12 h-12 rounded-lg bg-cyan-100 flex items-center justify-center">
                <i class="fas fa-hand-holding text-cyan-600 text-sm"></i>
            </div>
            <span class="font-semibold">Manajemen Peminjaman</span>
        </a>

        <!-- Manajemen Pengembalian -->
        <a href="#" 
           class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 
                  {{ request()->routeIs('returns.*') ? 
                    'bg-rose-50 border-r-4 border-rose-500 text-rose-700' : 
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
            <div class="w-12 h-12 rounded-lg bg-rose-100 flex items-center justify-center">
                <i class="fas fa-undo-alt text-rose-600 text-sm"></i>
            </div>
            <span class="font-semibold">Manajemen Pengembalian</span>
        </a>

        <!-- Log Aktifitas -->
        <a href="#" 
           class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 
                  {{ request()->routeIs('logs.*') ? 
                    'bg-gray-100 border-r-4 border-gray-500 text-gray-800' : 
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
            <div class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center">
                <i class="fas fa-history text-gray-600 text-sm"></i>
            </div>
            <span class="font-semibold">Log Aktifitas</span>
        </a>

        <!-- Separator -->
        <div class="border-t border-gray-200 my-3"></div>

        <!-- Settings -->
        <a href="#" 
           class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all duration-200">
            <div class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center">
                <i class="fas fa-cog text-gray-600 text-sm"></i>
            </div>
            <span class="font-semibold text-sm">Pengaturan</span>
        </a>
    </nav>

    <!-- Sidebar Footer -->
    <div class="absolute bottom-0 left-0 right-0 p-5 border-t border-gray-200 bg-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-br from-gray-700 to-gray-800 rounded-full flex items-center justify-center shadow-sm">
                    <span class="text-white font-semibold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 transition-colors flex items-center justify-center">
                    <i class="fas fa-sign-out-alt text-xs"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Mobile Toggle tanpa JavaScript (Alpine.js) -->
<div x-data="{ sidebarOpen: false }" class="lg:hidden">
    <!-- Mobile Menu Button -->
    <button @click="sidebarOpen = true" 
            class="p-3 rounded-xl bg-white text-gray-600 fixed top-4 left-4 z-40">
        <i class="fas fa-bars text-base"></i>
    </button>

    <!-- Sidebar Mobile -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-x-full"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 -translate-x-full"
         class="fixed inset-0 z-40 flex">
        <!-- Overlay -->
        <div @click="sidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-30"></div>
        
        <!-- Sidebar Content -->
        <div class="relative w-72 h-full bg-gradient-to-b from-gray-50 to-gray-100 shadow-lg">
            <!-- Sidebar Header -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl flex items-center justify-center shadow">
                            <i class="fas fa-toolbox text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800 tracking-tight">Admin Panel</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Sistem Peminjaman Alat</p>
                        </div>
                    </div>
                    <button @click="sidebarOpen = false" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-180px)]">
                <a href="#" 
                   @click="sidebarOpen = false"
                   class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <div class="w-9 h-9 rounded-lg bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-home text-blue-600 text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                <a href="#" 
                   @click="sidebarOpen = false"
                   class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <i class="fas fa-users text-emerald-600 text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Manajemen User</span>
                </a>

                <a href="#" 
                   @click="sidebarOpen = false"
                   class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <div class="w-9 h-9 rounded-lg bg-violet-100 flex items-center justify-center">
                        <i class="fas fa-tags text-violet-600 text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Manajemen Kategori</span>
                </a>

                <a href="#" 
                   @click="sidebarOpen = false"
                   class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <div class="w-9 h-9 rounded-lg bg-amber-100 flex items-center justify-center">
                        <i class="fas fa-box text-amber-600 text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Manajemen Alat</span>
                </a>

                <a href="#" 
                   @click="sidebarOpen = false"
                   class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <div class="w-9 h-9 rounded-lg bg-cyan-100 flex items-center justify-center">
                        <i class="fas fa-hand-holding text-cyan-600 text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Manajemen Peminjaman</span>
                </a>

                <a href="#" 
                   @click="sidebarOpen = false"
                   class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <div class="w-9 h-9 rounded-lg bg-rose-100 flex items-center justify-center">
                        <i class="fas fa-undo-alt text-rose-600 text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Manajemen Pengembalian</span>
                </a>

                <a href="#" 
                   @click="sidebarOpen = false"
                   class="flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <div class="w-9 h-9 rounded-lg bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-history text-gray-600 text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Log Aktifitas</span>
                </a>

                <div class="border-t border-gray-200 my-3"></div>

                <a href="#" 
                   @click="sidebarOpen = false"
                   class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all duration-200">
                    <div class="w-9 h-9 rounded-lg bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-cog text-gray-600 text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Pengaturan</span>
                </a>
            </nav>

            <!-- Footer Mobile -->
            <div class="absolute bottom-0 left-0 right-0 p-5 border-t border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 bg-gradient-to-br from-gray-700 to-gray-800 rounded-full flex items-center justify-center shadow-sm">
                            <span class="text-white font-semibold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 transition-colors flex items-center justify-center">
                            <i class="fas fa-sign-out-alt text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>