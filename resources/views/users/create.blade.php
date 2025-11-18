<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#CCFF00] leading-tight">
            {{ __('Tambah User') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <form action="{{ route('users.store') }}" method="POST" 
              class="bg-[#0C1B2A]/90 text-white p-6 rounded-2xl shadow-lg border border-[#CCFF00]/30">
            @csrf

            <div class="mb-4">
                <label class="block text-[#CCFF00]">Nama</label>
                <input type="text" name="name" class="w-full px-3 py-2 rounded bg-[#1A2E44] border border-gray-600 text-white" required>
            </div>

            <div class="mb-4">
                <label class="block text-[#CCFF00]">Email</label>
                <input type="email" name="email" class="w-full px-3 py-2 rounded bg-[#1A2E44] border border-gray-600 text-white" required>
            </div>

            <div class="mb-4">
                <label class="block text-[#CCFF00]">Password</label>
                <input type="password" name="password" class="w-full px-3 py-2 rounded bg-[#1A2E44] border border-gray-600 text-white" required>
            </div>

            <div class="mb-4">
                <label class="block text-[#CCFF00]">Role</label>
                <select name="role" class="w-full px-3 py-2 rounded bg-[#1A2E44] border border-gray-600 text-white" required>
                    <option value="admin">Admin</option>
                    <option value="manajer">Manajer</option>
                    <option value="karyawan">Karyawan</option>
                </select>
            </div>

            <button type="submit" 
                    class="px-4 py-2 bg-[#CCFF00] text-black font-semibold rounded hover:bg-lime-400 transition">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>
