<x-app-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 to-blue-100 py-10 px-4">
        <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-2xl">
            <h1 class="text-3xl font-bold text-indigo-700 mb-6 text-center">✨ Tambah Challenge Baru</h1>

            <form method="POST" action="{{ route('challenge.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div>
                    <label class="font-semibold text-gray-700">Judul</label>
                    <input type="text" name="judul" class="w-full border rounded-xl p-3 mt-2" required>
                </div>
                <div>
                    <label class="font-semibold text-gray-700">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="w-full border rounded-xl p-3 mt-2" required></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="font-semibold text-gray-700">Kategori</label>
                        <input type="text" name="kategori" class="w-full border rounded-xl p-3 mt-2" required>
                    </div>
                    <div>
                        <label class="font-semibold text-gray-700">Poin</label>
                        <input type="number" name="poin" class="w-full border rounded-xl p-3 mt-2" required>
                    </div>
                </div>
                <div>
                    <label class="font-semibold text-gray-700">Gambar (opsional)</label>
                    <input type="file" name="gambar" class="w-full border rounded-xl p-2 mt-2">
                </div>

                <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition">
                    Simpan Challenge
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
