<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-6">
            <x-input-label for="email" :value="__('Alamat Email')" class="mb-2" />
            <x-text-input 
                id="email" 
                class="block mt-1 w-full input-focus border-gray-300 rounded-lg py-3 px-4" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus 
                autocomplete="email"
                placeholder="nama@email.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-6">
            <x-input-label for="password" :value="__('Kata Sandi')" class="mb-2" />
            <x-text-input 
                id="password" 
                class="block mt-1 w-full input-focus border-gray-300 rounded-lg py-3 px-4" 
                type="password" 
                name="password" 
                required 
                autocomplete="current-password"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    name="remember" 
                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                >
                <span class="ml-2 text-sm text-gray-600">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a 
                    class="text-sm text-indigo-600 hover:text-indigo-900 hover:underline transition-colors" 
                    href="{{ route('password.request') }}"
                >
                    {{ __('Lupa kata sandi?') }}
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="mb-6">
            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                {{ __('Masuk ke Sistem') }}
            </button>
        </div>

        <!-- Demo Accounts (Development Only) -->
        @env('local')
        <div class="mt-8 pt-6 border-t border-gray-200">
            <p class="text-sm font-medium text-gray-500 mb-3">Akun Demo (Development):</p>
            <div class="space-y-2 text-xs text-gray-500">
                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                    <span class="font-medium">Admin</span>
                    <code class="text-indigo-600">admin@example.com</code>
                    <span>password123</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                    <span class="font-medium">Petugas</span>
                    <code class="text-indigo-600">officer@example.com</code>
                    <span>password123</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                    <span class="font-medium">Peminjam</span>
                    <code class="text-indigo-600">borrower@example.com</code>
                    <span>password123</span>
                </div>
            </div>
        </div>
        @endenv

        <!-- Quick Links -->
        <div class="text-center mt-8 pt-6 border-t border-gray-200">
            <p class="text-sm text-gray-600">
                {{ __('Belum punya akun?') }}
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-900 hover:underline font-medium">
                    {{ __('Daftar disini') }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>