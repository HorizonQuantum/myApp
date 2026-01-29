<div class="space-y-8">
    <!-- Header dengan Back Button -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="#" 
               class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Tambah User Baru</h1>
                <p class="text-sm text-gray-500 mt-1">Registrasi pengguna baru ke sistem peminjaman alat</p>
            </div>
        </div>
        
        <div class="flex items-center space-x-3">
            <!-- Cancel Button -->
            <a href="#" 
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </a>
            
            <!-- Save Button -->
            <button type="submit" form="userForm"
                    class="px-4 py-2 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white rounded-lg shadow-sm hover:shadow-md transition-all flex items-center space-x-2">
                <i class="fas fa-save"></i>
                <span>Simpan User</span>
            </button>
        </div>
    </div>

    <!-- Progress Steps -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <!-- Form -->
        <form id="userForm" method="POST" action="#" class="space-y-4">
            @csrf
            
            <!-- Section 1: Personal Information -->
            <div class="border-b border-gray-200 pb-6">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <i class="fas fa-user text-emerald-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Pribadi</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                               placeholder="Masukkan nama lengkap">
                        <p class="text-xs text-gray-500 mt-2">Nama lengkap user sesuai identitas</p>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                               placeholder="user@example.com">
                        <p class="text-xs text-gray-500 mt-2">Email aktif untuk login dan notifikasi</p>
                    </div>
                    
                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">+62</span>
                            </div>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone"
                                   required
                                   class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                                   placeholder="81234567890">
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Nomor WhatsApp atau telepon aktif</p>
                    </div>
                    
                    <!-- Role -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                            Role <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="role" value="admin" class="sr-only peer">
                                <div class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all text-center">
                                    <i class="fas fa-user-shield text-blue-600 text-xl mb-2"></i>
                                    <p class="text-sm font-medium text-gray-900">Admin</p>
                                    <p class="text-xs text-gray-500 mt-1">Akses penuh</p>
                                </div>
                            </label>
                            
                            <label class="relative cursor-pointer">
                                <input type="radio" name="role" value="officer" class="sr-only peer">
                                <div class="p-4 border-2 border-gray-200 rounded-lg hover:border-cyan-500 hover:bg-cyan-50 peer-checked:border-cyan-500 peer-checked:bg-cyan-50 transition-all text-center">
                                    <i class="fas fa-user-tie text-cyan-600 text-xl mb-2"></i>
                                    <p class="text-sm font-medium text-gray-900">Petugas</p>
                                    <p class="text-xs text-gray-500 mt-1">Kelola peminjaman</p>
                                </div>
                            </label>
                            
                            <label class="relative cursor-pointer">
                                <input type="radio" name="role" value="borrower" class="sr-only peer" checked>
                                <div class="p-4 border-2 border-gray-200 rounded-lg hover:border-violet-500 hover:bg-violet-50 peer-checked:border-violet-500 peer-checked:bg-violet-50 transition-all text-center">
                                    <i class="fas fa-user-circle text-violet-600 text-xl mb-2"></i>
                                    <p class="text-sm font-medium text-gray-900">Peminjam</p>
                                    <p class="text-xs text-gray-500 mt-1">Hanya meminjam</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section 2: Account Information -->
            <div class="pb-6">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-lock text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Akun</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password" 
                                   name="password"
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all pr-10"
                                   placeholder="Masukkan password">
                            <button type="button" 
                                    onclick="togglePassword('password')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation"
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all pr-10"
                                   placeholder="Ulangi password">
                            <button type="button" 
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Pastikan password sama dengan di atas</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Toggle password visibility
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const button = input.nextElementSibling;
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>