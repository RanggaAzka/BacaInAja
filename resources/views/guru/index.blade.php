<x-app-layout>
    <div class="min-h-screen bg-[#0b0f1d] text-gray-100 pt-40 px-6 md:px-16">
        <h1 class="text-4xl font-bold text-yellow-400 mb-10 text-center drop-shadow-lg">
            Dashboard Guru · BacaInAja
        </h1>

        <!-- Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-[#10172a] p-6 rounded-2xl shadow-lg border border-white/10">
                <p class="text-gray-400 text-sm">Total Artikel</p>
                <h2 class="text-3xl font-bold text-yellow-400 mt-1">{{ $artikel->count() }}</h2>
            </div>
            <div class="bg-[#10172a] p-6 rounded-2xl shadow-lg border border-white/10">
                <p class="text-gray-400 text-sm">Artikel Terbaru</p>
                <h2 class="text-lg font-semibold text-gray-200 mt-1">
                    {{ optional($artikel->first())->judul ?? 'Belum ada artikel' }}
                </h2>
            </div>
            <div class="bg-[#10172a] p-6 rounded-2xl shadow-lg border border-white/10">
                <p class="text-gray-400 text-sm">Tanggal Hari Ini</p>
                <h2 class="text-2xl font-bold text-yellow-400 mt-1">{{ now()->translatedFormat('d F Y') }}</h2>
            </div>
        </div>

        <!-- Daftar Artikel -->
        <div class="bg-[#10172a]/70 border border-white/10 rounded-3xl shadow-2xl p-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-yellow-400">Daftar Artikel</h2>
                <a href="{{ route('guru.create') }}"
                   class="bg-yellow-400 text-black font-semibold px-5 py-2 rounded-full hover:bg-yellow-300 transition">
                    + Tambah Artikel
                </a>
            </div>

            @if ($artikel->isEmpty())
                <p class="text-gray-400 text-center py-10">Belum ada artikel yang dipublikasikan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border-separate border-spacing-y-2">
                        <thead>
                            <tr class="text-gray-400">
                                <th class="text-left px-4 py-2">Judul</th>
                                <th class="text-left px-4 py-2">Kategori</th>
                                <th class="text-left px-4 py-2">Tanggal</th>
                                <th class="text-center px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($artikel as $a)
                                <tr class="bg-[#141b2e] hover:bg-[#19223a] transition">
                                    <td class="px-4 py-3 rounded-l-xl font-semibold text-gray-200">{{ $a->judul }}</td>
                                    <td class="px-4 py-3 text-gray-400">{{ $a->kategori }}</td>
                                    <td class="px-4 py-3 text-gray-400">{{ $a->created_at->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-center space-x-2 rounded-r-xl">
                                        <a href="#"
                                           class="text-blue-400 hover:text-blue-300 font-semibold">Lihat</a>
                                        <a href="#"
                                           class="text-yellow-400 hover:text-yellow-300 font-semibold">Edit</a>
                                        <form action="#" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-500 hover:text-red-400 font-semibold"
                                                    onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        <footer class="text-center text-gray-500 text-sm py-10 mt-12 border-t border-white/10">
            &copy; {{ date('Y') }} BacaInAja · Halaman Admin Guru.
        </footer>
    </div>
</x-app-layout>