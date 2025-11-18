<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#CCFF00] leading-tight">
            Edit Barang
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#0C1B2A]/90 shadow-lg rounded-2xl p-6 text-white border border-[#CCFF00]/30">
                <form action="{{ route('barang.update', $barang->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[#CCFF00] font-semibold">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}"
                               class="w-full mt-1 p-2 rounded bg-[#1A2E44] text-white border border-[#CCFF00]/30 focus:outline-none focus:ring-2 focus:ring-[#CCFF00]"
                               required>
                    </div>

                    <div>
                        <label class="block text-[#CCFF00] font-semibold">Kategori</label>
                        <input type="text" name="kategori" value="{{ $barang->kategori }}"
                               class="w-full mt-1 p-2 rounded bg-[#1A2E44] text-white border border-[#CCFF00]/30 focus:outline-none focus:ring-2 focus:ring-[#CCFF00]">
                    </div>

                    <div>
                        <label class="block text-[#CCFF00] font-semibold">Jumlah</label>
                        <input type="number" name="jumlah" value="{{ $barang->jumlah }}"
                               class="w-full mt-1 p-2 rounded bg-[#1A2E44] text-white border border-[#CCFF00]/30 focus:outline-none focus:ring-2 focus:ring-[#CCFF00]"
                               required>
                    </div>

                    <div>
                        <label class="block text-[#CCFF00] font-semibold">Harga</label>
                        <input type="number" step="0.01" name="harga" value="{{ $barang->harga }}"
                               class="w-full mt-1 p-2 rounded bg-[#1A2E44] text-white border border-[#CCFF00]/30 focus:outline-none focus:ring-2 focus:ring-[#CCFF00]"
                               required>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('barang.index') }}"
                           class="px-4 py-2 bg-[#1A2E44] text-[#CCFF00] rounded-lg border border-[#CCFF00] hover:bg-[#22384f] transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-yellow-400 text-black font-semibold rounded-lg hover:bg-yellow-500 transition">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
