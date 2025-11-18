{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#CCFF00] leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#0C1B2A]/90 text-white overflow-hidden shadow-lg rounded-2xl p-6 border border-[#CCFF00]/30">
                {{-- Pesan Selamat Datang --}}
                <h3 class="text-lg font-bold mb-4 text-[#CCFF00]">
                    Selamat datang, {{ Auth::user()->name }}
                </h3>

                {{-- Konten Berdasarkan Role --}}
                @if(Auth::user()->role == 'admin')
                    <div class="space-x-4">
                        <a href="{{ route('barang.index') }}" 
                           class="inline-block px-4 py-2 bg-[#CCFF00] text-black font-semibold rounded-lg hover:bg-lime-400 transition">
                            Atur Stok Barang
                        </a>
                        <a href="{{ route('users.index') }}" 
                           class="inline-block px-4 py-2 bg-[#0C1B2A] text-[#CCFF00] font-semibold border border-[#CCFF00] rounded-lg hover:bg-[#1A2E44] transition">
                            Atur User
                        </a>
                    </div>
                @elseif(Auth::user()->role == 'manajer')
                    <a href="{{ route('barang.index') }}" 
                       class="inline-block px-4 py-2 bg-[#CCFF00] text-black font-semibold rounded-lg hover:bg-lime-400 transition">
                        Atur Stok Barang
                    </a>
                @else
                    <p class="text-gray-300">Anda login sebagai karyawan, tidak ada akses manajemen.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
