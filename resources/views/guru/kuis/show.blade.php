<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-indigo-100 py-10 px-6">
        <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden">
            <img src="{{ $challenge->gambar ? asset('storage/'.$challenge->gambar) : 'https://via.placeholder.com/800x300?text=No+Image' }}" 
                 class="w-full h-64 object-cover">
            <div class="p-8">
                <span class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full text-sm">{{ ucfirst($challenge->kategori) }}</span>
                <h1 class="text-3xl font-bold mt-3">{{ $challenge->judul }}</h1>
                <p class="text-gray-600 mt-4 leading-relaxed">{{ $challenge->deskripsi }}</p>
                <p class="mt-6 text-yellow-500 font-bold">+{{ $challenge->poin }} Poin</p>
                <div class="mt-8">
                    <a href="{{ route('challenge.index') }}" 
                       class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-2 rounded-xl">← Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
