<x-app-layout>
    <section class="min-h-screen bg-gradient-to-br from-[#0a0f1a] via-[#10172b] to-[#0a0f1a] py-40 px-9 ">
        <div class="max-w-7xl mx-auto text-center mb-12">
            <h1 class="text-4xl font-extrabold text-yellow-400 mb-4">
                🎯 Tantangan Literasi Minggu Ini
            </h1>
            <p class="text-gray-300 text-lg max-w-2xl mx-auto">
                Uji semangat literasimu dengan tantangan seru setiap minggu!  
                Dapatkan poin, badge, dan penghargaan dari sekolahmu 📚✨
            </p>
        </div>

        <!-- Card Grid -->
        <div class="grid md:grid-cols-3 sm:grid-cols-2 gap-8 max-w-6xl mx-auto">
            <!-- Challenge 1 -->
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-left shadow-lg hover:-translate-y-2 transition">
                <div class="bg-yellow-400/10 p-4 rounded-full w-14 h-14 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-yellow-400" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6 1a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h2 class="text-xl font-bold text-yellow-400 mb-2">Baca 3 Artikel Literasi</h2>
                <p class="text-gray-300 mb-4">Selesaikan membaca 3 artikel literasi pilihan minggu ini untuk menambah wawasanmu.</p>
                <button class="bg-yellow-400 text-black px-4 py-2 rounded-full font-semibold hover:bg-yellow-300 transition">
                    Lihat Detail
                </button>
            </div>

            <!-- Challenge 2 -->
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-left shadow-lg hover:-translate-y-2 transition">
                <div class="bg-yellow-400/10 p-4 rounded-full w-14 h-14 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-yellow-400" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4" /></svg>
                </div>
                <h2 class="text-xl font-bold text-yellow-400 mb-2">Tulis Ringkasan Artikel</h2>
                <p class="text-gray-300 mb-4">Buat ringkasan dari artikel yang kamu baca dan bagikan pandanganmu.</p>
                <button class="bg-yellow-400 text-black px-4 py-2 rounded-full font-semibold hover:bg-yellow-300 transition">
                    Lihat Detail
                </button>
            </div>

            <!-- Challenge 3 -->
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-left shadow-lg hover:-translate-y-2 transition">
                <div class="bg-yellow-400/10 p-4 rounded-full w-14 h-14 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-yellow-400" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h11M9 21V3m12 8h-4a2 2 0 01-2-2V3" /></svg>
                </div>
                <h2 class="text-xl font-bold text-yellow-400 mb-2">Tantangan Menulis Opini</h2>
                <p class="text-gray-300 mb-4">Tulis opini singkat tentang tema minggu ini: “Membaca di Era Digital”.</p>
                <button class="bg-yellow-400 text-black px-4 py-2 rounded-full font-semibold hover:bg-yellow-300 transition">
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center mt-16">
            <p class="text-gray-400 mb-4">Tunggu tantangan baru setiap minggu! 🚀</p>
            <a href="{{ route('siswa.index') }}" 
               class="bg-yellow-400 text-black px-6 py-3 rounded-full font-semibold hover:bg-yellow-300 transition">
               Kembali ke Dashboard
            </a>
        </div>
    </section>
</x-app-layout>
