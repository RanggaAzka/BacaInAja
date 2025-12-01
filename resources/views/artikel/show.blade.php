<x-app-layout>
    <div class="min-h-screen bg-[#0a0f1a] text-gray-100 pt-24">

        <!-- 🎬 Hero Section -->
        <div class="relative w-full h-[400px] mb-16">
            <img 
                src="{{ $artikel->gambar ? asset('storage/'.$artikel->gambar) : 'https://via.placeholder.com/1200x600?text=No+Image' }}"
                class="absolute inset-0 w-full h-full object-cover brightness-75 blur-[1px]"
                alt="{{ $artikel->judul }}"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-[#0a0f1a] via-[#0a0f1ad0] to-transparent"></div>
            
            <div class="relative z-10 flex flex-col justify-end items-start h-full px-8 md:px-20 pb-10">
                <h1 class="text-5xl md:text-6xl font-extrabold text-yellow-400 drop-shadow-lg">
                    {{ $artikel->judul }}
                </h1>
                <p class="text-gray-300 text-lg mt-3 tracking-wide">
                    {{ $artikel->kategori ?? 'Tanpa Kategori' }}
                </p>
            </div>
        </div>

        <!-- 📖 Konten Artikel -->
        <div class="max-w-5xl mx-auto bg-[#101827]/60 border border-white/10 rounded-3xl shadow-2xl p-10 md:p-14 backdrop-blur-sm">
            <div class="prose prose-invert max-w-none">
                <p class="text-gray-200 leading-relaxed text-lg md:text-xl tracking-wide">
                    {!! nl2br(e($artikel->isi)) !!}
                </p>
            </div>

            <div class="mt-10 flex justify-between items-center">
                <p class="text-gray-400 text-sm italic">
                    Diterbitkan oleh <span class="text-yellow-400 font-medium">Literasi XXI</span> · 
                    {{ $artikel->created_at ? $artikel->created_at->format('d M Y') : now()->format('d M Y') }}
                </p>

                <a href="{{ route('dashboard') }}" 
                   class="inline-flex items-center bg-gradient-to-r from-yellow-400 to-yellow-300 text-black font-semibold px-6 py-2 rounded-full hover:scale-105 transition duration-300 shadow-md">
                    ← Kembali
                </a>
            </div>
        </div>

        <!-- 🎞️ Footer -->
        <footer class="text-center text-gray-500 text-sm py-10 mt-20 border-t border-white/10">
            <p>&copy; {{ date('Y') }} <span class="text-yellow-400">Literasi XXI</span> · Semua Hak Cipta Dilindungi.</p>
        </footer>
    </div>
</x-app-layout>
