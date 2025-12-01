<x-app-layout>
    <div class="min-h-screen bg-[#0a0f1a] text-gray-100 pt-28 px-6 md:px-16">
        <div class="max-w-3xl mx-auto bg-white/5 border border-white/10 rounded-3xl p-8 shadow-xl">
            <h1 class="text-3xl font-bold text-yellow-400 mb-6">Tambah Artikel Baru</h1>

            @if ($errors->any())
                <div class="mb-4 bg-red-600/20 border border-red-500/30 rounded-lg p-3">
                    <ul class="text-red-300 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('guru.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold mb-1">Judul Artikel</label>
                    <input type="text" name="judul" class="w-full rounded-lg bg-gray-900 border border-gray-700 text-white p-3 focus:ring-2 focus:ring-yellow-400" placeholder="Masukkan judul artikel">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Kategori</label>
                    <input type="text" name="kategori" class="w-full rounded-lg bg-gray-900 border border-gray-700 text-white p-3" placeholder="Misal: Literasi Digital, Etika Online, dll">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Isi Artikel</label>
                    <textarea name="isi" rows="6" class="w-full rounded-lg bg-gray-900 border border-gray-700 text-white p-3" placeholder="Tulis isi artikel di sini..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Gambar (opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full text-gray-300">
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('dashboard') }}" class="bg-gray-600 px-5 py-2 rounded-lg hover:bg-gray-500 transition">Batal</a>
                    <button type="submit" class="bg-yellow-400 text-black font-semibold px-6 py-2 rounded-lg hover:bg-yellow-300 transition">
                        Simpan Artikel
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
