<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#CCFF00] leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Box utama -->
            <div class="bg-[#0C1B2A]/90 text-white overflow-hidden shadow-lg rounded-2xl p-6 border border-[#CCFF00]/30">
                <h1 class="text-lg font-bold text-[#CCFF00]">
                    Selamat datang, {{ Auth::user()->name }}
                </h1>

                <ul class="mt-4 space-y-3">
                    <li>
                        <a href="{{ route('barang.index') }}" 
                           class="block px-4 py-2 rounded-lg bg-[#CCFF00] text-black font-semibold hover:bg-lime-400 transition">
                            Atur Stok Barang
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('users.index') }}" 
                           class="block px-4 py-2 rounded-lg bg-[#0C1B2A] text-[#CCFF00] font-semibold border border-[#CCFF00] hover:bg-[#1A2E44] transition">
                            Atur User
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
