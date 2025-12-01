<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BacaInAja | Sekolah Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0f1a] text-gray-100">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full z-50 bg-[#0f1424]/80 backdrop-blur-lg border-b border-white/10">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <div class="flex items-center space-x-3">
                <h1 class="text-xl font-bold text-yellow-400">BacaInAja</h1>
            </div>
            <div class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="#fitur" class="hover:text-yellow-400 transition">Fitur</a>
                <a href="#tantangan" class="hover:text-yellow-400 transition">Tantangan</a>
                <a href="#artikel" class="hover:text-yellow-400 transition">Artikel</a>
                <a href="#tentang" class="hover:text-yellow-400 transition">Tentang</a>
            </div>
            <div class="flex items-center space-x-4">
    <a href="{{ route('login') }}" 
       class="text-sm font-semibold hover:text-yellow-400 transition flex items-center h-10">
       Masuk
    </a>
    <a href="{{ route('register') }}" 
       class="bg-yellow-400 text-black font-semibold px-4 h-10 flex items-center justify-center rounded-full hover:bg-yellow-300 transition">
       Daftar
    </a>
</div>

        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center text-center px-6 pt-24">
        <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=80" 
             class="absolute inset-0 w-full h-full object-cover opacity-20" alt="">
        <div class="relative z-10 max-w-3xl mx-auto">
            <h1 class="text-5xl font-extrabold text-yellow-400 mb-4 leading-tight">
                Jadikan Literasi Sebagai Gaya Hidup Digital 🌟
            </h1>
            <p class="text-gray-300 text-lg mb-8">
                Tingkatkan budaya membaca dan menulis digital bersama <span class="text-yellow-400 font-semibold">BacaInAja</span>.  
                Temukan artikel, tantangan, dan ide kreatif dari seluruh siswa.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('login') }}" 
                   class="bg-yellow-400 text-black px-8 py-3 rounded-full font-semibold hover:bg-yellow-300 transition">
                   Mulai Sekarang
                </a>
                <a href="#fitur" 
                   class="border border-yellow-400 text-yellow-400 px-8 py-3 rounded-full font-semibold hover:bg-yellow-400 hover:text-black transition">
                   Jelajahi
                </a>
            </div>
        </div>
    </section>

    <!-- Fitur -->
    <section id="fitur" class="py-24 bg-[#0f1424]">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-yellow-400 mb-12">Fitur Unggulan</h2>
            <div class="grid md:grid-cols-3 gap-10">
                <div class="p-8 bg-white/5 border border-white/10 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                    <div class="bg-yellow-400/10 p-4 rounded-full w-16 h-16 mx-auto mb-6">
                        <svg class="w-8 h-8 text-yellow-400 mx-auto" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24"><path d="M12 20h9"></path><path d="M12 4h9"></path><path d="M4 9h16"></path><path d="M4 15h16"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Artikel Literasi</h3>
                    <p class="text-sm text-gray-400">Baca dan bagikan artikel seputar literasi, teknologi, dan pendidikan modern.</p>
                </div>

                <div class="p-8 bg-white/5 border border-white/10 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                    <div class="bg-yellow-400/10 p-4 rounded-full w-16 h-16 mx-auto mb-6">
                        <svg class="w-8 h-8 text-yellow-400 mx-auto" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Challenge Literasi</h3>
                    <p class="text-sm text-gray-400">Ikuti berbagai tantangan membaca dan menulis untuk raih poin & penghargaan.</p>
                </div>

                <div class="p-8 bg-white/5 border border-white/10 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                    <div class="bg-yellow-400/10 p-4 rounded-full w-16 h-16 mx-auto mb-6">
                        <svg class="w-8 h-8 text-yellow-400 mx-auto" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Perpustakaan Digital</h3>
                    <p class="text-sm text-gray-400">Akses koleksi buku dan e-book sekolah kapan saja dan di mana saja.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tantangan -->
    <section id="tantangan" class="py-24 bg-gradient-to-br from-[#0a0f1a] to-[#12172b] text-center">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-yellow-400 mb-8"> Tantangan Minggu Ini</h2>
            <p class="text-gray-300 mb-10">Uji semangat literasimu dengan challenge terbaru dari Literasi XXI!</p>
            <a href="#" 
               class="bg-yellow-400 text-black px-8 py-3 rounded-full font-semibold hover:bg-yellow-300 transition">
               Lihat Tantangan
            </a>
        </div>
    </section>

    <!-- Artikel -->
    <section id="artikel" class="py-24 bg-[#0f1424] text-center">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-yellow-400 mb-10">📰 Artikel Terbaru</h2>
        <p class="text-gray-300 mb-12">Temukan inspirasi, ide, dan wawasan baru dari rekan-rekan sekolahmu!</p>

        <!-- Grid Artikel -->
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($artikel->take(3) as $a)
                <div class="bg-white/5 border border-white/10 rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition">
                    <img src="{{ $a->gambar ? asset('storage/'.$a->gambar) : 'https://via.placeholder.com/600x400?text=No+Image' }}" 
                         alt="{{ $a->judul }}" 
                         class="w-full h-48 object-cover opacity-90">
                    <div class="p-6 text-left">
                        <h3 class="text-lg font-bold text-yellow-400 mb-2 truncate">{{ $a->judul }}</h3>
                        <p class="text-gray-300 text-sm line-clamp-3 mb-4">{{ Str::limit($a->isi, 100) }}</p>
                        <a href="{{ route('artikel.show', $a->id) }}" 
                           class="text-sm font-semibold text-yellow-400 hover:underline">
                           Baca Selengkapnya →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tombol ke Semua Artikel -->
        <div class="mt-12">
            <a href="{{ route('login') }}" 
               class="inline-block bg-yellow-400 text-black px-8 py-3 rounded-full font-semibold hover:bg-yellow-300 transition">
               Lihat Semua Artikel
            </a>
        </div>
    </div>
</section>


    <!-- Tentang -->
    <section id="tentang" class="py-24 bg-[#0a0f1a] text-center border-t border-white/10">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-yellow-400 mb-6">Tentang BacaInAja</h2>
            <p class="text-gray-300 leading-relaxed">
                BacaInAja adalah platform digital yang dirancang untuk meningkatkan minat baca dan kemampuan literasi siswa di lingkungan sekolah.  
                Melalui artikel, tantangan, dan koleksi digital, kami ingin menciptakan generasi yang cerdas, kreatif, dan melek teknologi 📚💡
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-6 bg-[#0f1424] text-gray-500 text-sm border-t border-white/10">
        &copy; {{ date('Y') }} BacaInAja — Semua Hak Cipta Dilindungi.
    </footer>
</body>
</html>
