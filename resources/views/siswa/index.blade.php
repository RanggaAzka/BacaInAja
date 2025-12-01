<x-app-layout>
   

    <div class="min-h-screen bg-[#0a0f1a] text-gray-100 pt-28 px-6 md:px-12">

        <!-- Hero -->
        <div
            class="relative bg-gradient-to-r from-[#0a0f1a] via-[#101726] to-[#0a0f1a] rounded-3xl overflow-hidden mb-14">
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1600&q=80"
                class="w-full h-[320px] object-cover opacity-40" alt="literasi hero">
            <div class="absolute inset-0 flex flex-col justify-center px-10 md:px-16">
                <h1 class="text-4xl md:text-5xl font-bold text-white drop-shadow-lg">
                    Selamat Datang di <span class="text-yellow-400">BacaInAja</span>
                </h1>
                <p class="text-gray-300 text-lg mt-3 max-w-2xl">
                    Eksplorasi dunia literasi digital modern baca, dan pelajari pengetahuan layaknya menonton film
                    terbaik.
                </p>
               
            </div>
        </div>
             <h2 class="text-2xl font-bold text-white p-8">Artikel Populer</h2>
        <!-- Artikel Populer -->
        <div class="mb-12">

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($artikel as $a)
                    <a href="{{ route('artikel.show', $a->id) }}"
                        class="group bg-white/5 border border-white/10 rounded-2xl overflow-hidden hover:scale-105 hover:border-yellow-400/40 transition-transform duration-300">
                        <div class="relative">
                            <img src="{{ asset('storage/' . $a->gambar) }}" alt="artikel"
                                class="h-44 w-full object-cover opacity-80 group-hover:opacity-100 transition">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent"></div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-white group-hover:text-yellow-400 transition">
                                {{ $a['judul'] }}
                            </h3>
                            <p class="text-xs text-gray-400 mt-1">Klik untuk baca →</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <footer class="text-center text-gray-500 text-sm py-6 border-t border-white/10">
            &copy; {{ date('Y') }} BacaInAja · SMK PESAT
        </footer>
    </div>
</x-app-layout>