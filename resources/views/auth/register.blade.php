<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-yellow-50 via-white to-blue-50 relative overflow-hidden">

        <!-- Background Glow -->
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-1/3 left-1/4 w-[400px] h-[400px] bg-yellow-300/30 blur-[150px] rounded-full"></div>
            <div class="absolute bottom-1/3 right-1/4 w-[400px] h-[400px] bg-blue-400/30 blur-[150px] rounded-full"></div>
        </div>

        <!-- Card -->
        <div class="bg-white/90 backdrop-blur-xl border border-white/20 rounded-3xl shadow-2xl p-10 w-[90%] max-w-xl text-gray-800 relative">

            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold mt-3 text-yellow-500 tracking-wide">Buat Akun BacaInAja </h1>
                <p class="text-gray-500 text-sm mt-1">Isi data dengan benar untuk memulai perjalanan literasimu 📚</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                        class="w-full px-4 py-3 rounded-xl border-gray-300 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                        placeholder="Masukkan nama lengkap" required autofocus>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="w-full px-4 py-3 rounded-xl border-gray-300 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                        placeholder="contoh@email.com" required>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Pilih Role -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Daftar sebagai</label>
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Siswa -->
                        <label class="relative border rounded-2xl p-5 flex flex-col items-center cursor-pointer hover:shadow-lg transition-all peer-checked:ring-2 peer-checked:ring-yellow-400">
                            <input type="radio" name="role" value="siswa" class="peer hidden" {{ old('role','siswa') == 'siswa' ? 'checked' : '' }}>
                            <div class="absolute inset-0 rounded-2xl peer-checked:border-yellow-400 peer-checked:ring-2 peer-checked:ring-yellow-300"></div>
                            <div class="z-10 flex flex-col items-center">
                                <div class="bg-yellow-100 p-3 rounded-full mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-800">Siswa</span>
                                <p class="text-xs text-gray-500 text-center mt-1">Baca dan tambah koleksi literasi digital.</p>
                            </div>
                        </label>

                        <!-- Guru / Admin -->
                        <label class="relative border rounded-2xl p-5 flex flex-col items-center cursor-pointer hover:shadow-lg transition-all peer-checked:ring-2 peer-checked:ring-yellow-400">
                            <input type="radio" name="role" value="guru" class="peer hidden" {{ old('role') == 'admin' ? 'checked' : '' }}>
                            <div class="absolute inset-0 rounded-2xl peer-checked:border-yellow-400 peer-checked:ring-2 peer-checked:ring-yellow-300"></div>
                            <div class="z-10 flex flex-col items-center">
                                <div class="bg-blue-100 p-3 rounded-full mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m-6 0l3-3V8m0 0V4m0 0h8m-8 0H4" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-800">Guru / Admin</span>
                                <p class="text-xs text-gray-500 text-center mt-1">Kelola artikel dan data literasi sekolah.</p>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi</label>
                    <input id="password" type="password" name="password"
                        class="w-full px-4 py-3 rounded-xl border-gray-300 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                        placeholder="Masukkan kata sandi" required>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="w-full px-4 py-3 rounded-xl border-gray-300 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                        placeholder="Ulangi kata sandi" required>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Tombol -->
                <div class="flex items-center justify-between pt-4">
                    <a href="{{ route('login') }}" class="text-sm text-yellow-500 hover:text-yellow-600 font-medium">
                        Sudah punya akun?
                    </a>
                    <button type="submit"
                        class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-6 py-3 rounded-xl shadow-md transition-all duration-300">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <footer class="text-xs text-gray-500 text-center mt-8">
                © 2025 BacaInAja — Semua Hak Cipta Dilindungi.
            </footer>
        </div>
    </div>
</x-guest-layout>
