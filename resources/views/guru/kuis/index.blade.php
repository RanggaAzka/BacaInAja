<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-indigo-100 py-10 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-extrabold text-indigo-700">🎯 Daftar Challenge Literasi</h1>
                <a href="{{ route('challenge.create') }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl shadow-md font-semibold transition">
                    + Tambah Challenge
                </a>
            </div>

            <div class="grid md:grid-cols-3 sm:grid-cols-2 gap-8">
                @foreach($challenges as $challenge)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition">
                        <img src="{{ $challenge->gambar ? asset('storage/'.$challenge->gambar) : 'https://via.placeholder.com/400x200?text=No+Image' }}" 
                             class="w-full h-40 object-cover">
                        <div class="p-5">
                            <span class="text-sm bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full">{{ ucfirst($challenge->kategori) }}</span>
                            <h2 class="font-bold text-lg mt-2">{{ $challenge->judul }}</h2>
                            <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $challenge->deskripsi }}</p>
                            <div class="flex justify-between items-center mt-4">
                                <span class="text-yellow-500 font-bold">+{{ $challenge->poin }} Poin</span>
                                <a href="{{ route('challenge.show', $challenge->id) }}" 
                                   class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
