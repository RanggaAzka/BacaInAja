<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#0b0f1d] relative overflow-hidden">

        
        <!-- Login Card -->
        <div class="relative bg-white/10 backdrop-blur-2xl border border-white/20 rounded-3xl shadow-2xl p-10 w-[95%] max-w-md text-gray-100">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold mt-3 text-yellow-400 tracking-wide">Masuk ke BacaInAja</h1>
                <p class="text-gray-400 text-sm mt-1">Selamat datang kembali di ruang literasi digital</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-gray-300" />
                    <x-text-input 
                        id="email" 
                        class="block mt-1 w-full bg-white/10 border border-white/20 text-gray-100 rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-transparent placeholder-gray-400" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autofocus 
                        autocomplete="username" 
                        placeholder="contoh@email.com"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-gray-300" />
                    <x-text-input 
                        id="password" 
                        class="block mt-1 w-full bg-white/10 border border-white/20 text-gray-100 rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-transparent placeholder-gray-400" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="••••••••"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mt-5">
                    <label for="remember_me" class="flex items-center">
                        <input id="remember_me" type="checkbox" 
                               class="rounded border-gray-700 bg-gray-800 text-yellow-400 focus:ring-yellow-400 focus:ring-offset-0"
                               name="remember">
                        <span class="ml-2 text-sm text-gray-400">{{ __('Ingat saya') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-yellow-400 hover:text-yellow-300 transition">
                            Lupa Password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div class="mt-8">
                    <button 
                        type="submit" 
                        class="w-full bg-yellow-400 text-black font-semibold py-2.5 rounded-full hover:bg-yellow-300 transition duration-300 shadow-lg hover:shadow-yellow-500/30">
                        Masuk
                    </button>
                </div>

                <!-- Register link -->
                <p class="text-center text-sm text-gray-400 mt-6">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-yellow-400 hover:text-yellow-300 transition">
                        Daftar sekarang
                    </a>
                </p>
            </form>
        </div>

        <!-- Footer -->
        <footer class="absolute bottom-6 text-gray-500 text-xs">
            © {{ date('Y') }} BacaInAja — Semua Hak Cipta Dilindungi.
        </footer>
    </div>
</x-guest-layout>
