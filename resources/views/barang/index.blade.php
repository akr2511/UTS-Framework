<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#CCFF00] leading-tight">
            Daftar Barang
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Box utama -->
            <div class="bg-[#0C1B2A]/90 text-white overflow-hidden shadow-lg rounded-2xl p-6 border border-[#CCFF00]/30">

                {{-- Tombol tambah barang (hanya admin & manajer) --}}
                @if(auth()->user()->role == 'admin' || auth()->user()->role == 'manajer')
                    <div class="mb-4">
                        <a href="{{ route('barang.create') }}"
                           class="inline-block px-5 py-2 bg-[#CCFF00] text-black font-semibold rounded-lg shadow-md hover:bg-lime-400 transition">
                            + Tambah Barang
                        </a>
                    </div>
                @endif

                {{-- Tabel Barang --}}
                <table class="w-full border-collapse border border-[#CCFF00]/40 text-white">
                    <thead>
                        <tr class="bg-[#1A2E44] text-[#CCFF00]">
                            <th class="border border-[#CCFF00]/40 px-4 py-2">ID</th>
                            <th class="border border-[#CCFF00]/40 px-4 py-2">Nama Barang</th>
                            <th class="border border-[#CCFF00]/40 px-4 py-2">Kategori</th>
                            <th class="border border-[#CCFF00]/40 px-4 py-2">Jumlah</th>
                            <th class="border border-[#CCFF00]/40 px-4 py-2">Harga</th>
                            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'manajer')
                                <th class="border border-[#CCFF00]/40 px-4 py-2">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barang as $barang)
                            <tr class="hover:bg-[#1A2E44]/70">
                                <td class="border border-[#CCFF00]/40 px-4 py-2">{{ $barang->id }}</td>
                                <td class="border border-[#CCFF00]/40 px-4 py-2">{{ $barang->nama_barang }}</td>
                                <td class="border border-[#CCFF00]/40 px-4 py-2">{{ $barang->kategori }}</td>
                                <td class="border border-[#CCFF00]/40 px-4 py-2">{{ $barang->jumlah }}</td>
                                <td class="border border-[#CCFF00]/40 px-4 py-2">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                @if(auth()->user()->role == 'admin' || auth()->user()->role == 'manajer')
                                    <td class="border border-[#CCFF00]/40 px-4 py-2 flex gap-2">
                                        <a href="{{ route('barang.edit', $barang->id) }}"
                                           class="px-3 py-1 bg-yellow-400 text-black font-semibold rounded hover:bg-yellow-500 transition">
                                           Edit
                                        </a>
                                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 bg-red-600 text-white font-semibold rounded hover:bg-red-700 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-gray-400">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
