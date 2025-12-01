 <nav class="fixed top-6 left-1/2 transform -translate-x-1/2 z-50 w-fit">
    <div class="bg-gradient-to-r from-[#111827cc] to-[#1f2937cc] backdrop-blur-2xl border border-white/10 
                shadow-[0_8px_30px_rgb(0,0,0,0.3)] rounded-full flex items-center space-x-8 px-8 py-3 transition-all duration-500 hover:shadow-[0_8px_40px_rgb(59,130,246,0.3)]">

        <!-- 🌙 Logo -->
        <a class="flex items-center space-x-2">
            <span class="hidden md:block font-bold text-yellow-400 tracking-wide">BacaInAja</span>
        </a>

        <!-- 🧭 Navigation Links -->
        <div class="hidden md:flex items-center space-x-8 font-medium text-sm tracking-wide">
            <a href="{{ route('siswa.index') }}" class="text-gray-200 hover:text-yellow-400 hover:drop-shadow-md transition">Dashboard</a>
            <a href="{{ route('kuissiswa.index') }}" class="text-gray-200 hover:text-yellow-400 hover:drop-shadow-md transition">Challenge</a>
        </div>

        <!-- Spacer -->
        <div class="flex-1"></div>

        <!-- 👤 Email + Profile -->
        @auth
        <div class="flex items-center space-x-4">
            <div class="bg-white text-gray-900 px-5 py-1.5 rounded-full text-sm font-semibold shadow-md border border-gray-200">
                {{ Auth::user()->name }}
            </div>

            <!-- Avatar + Dropdown -->
            <div class="relative group">
                <button class="focus:outline-none">
                    <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
                         alt="Profile" 
                         class="h-9 w-9 rounded-full border border-yellow-400/40 ring-2 ring-transparent group-hover:ring-yellow-400/70 transition-all duration-300">
                </button>

                <!-- Dropdown -->
                <div class="absolute right-0 mt-3 w-52 bg-[#0f1424] text-gray-200 rounded-2xl shadow-2xl opacity-0 scale-95 group-hover:opacity-100 group-hover:scale-100 
                            transform origin-top-right transition-all duration-300 border border-white/10 overflow-hidden backdrop-blur-xl">
                    <a href="{{ route('profile.edit') }}" 
                       class="block px-5 py-3 hover:bg-yellow-400/10 hover:text-yellow-300 transition"> Profil Saya</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="w-full text-left px-5 py-3 hover:bg-red-500/10 hover:text-red-400 transition">
                             Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endauth
    </div>
</nav>