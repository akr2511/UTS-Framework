<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#CCFF00] leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <form action="{{ route('users.update', $user) }}" method="POST" 
              class="bg-[#0C1B2A]/90 text-white p-6 rounded-2xl shadow-lg border border-[#CCFF00]/30">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-[#CCFF00]">Nama</label>
                <input type="text" name="name" value="{{ $user->name }}" 
                       class="w-full px-3 py-2 rounded bg-[#1A2E44] border border-gray-600 text-white" required>
            </div>

            <div class="mb-4">
                <label class="block text-[#CCFF00]">Email</label>
                <input type="email" name="email" value="{{ $user->email }}" 
                       class="w-full px-3 py-2 rounded bg-[#1A2E44] border border-gray-600 text-white" required>
            </div>

            <div class="mb-4">
                <label class="block text-[#CCFF00]">Password (opsional)</label>
                <input type="password" name="password" 
                       class="w-full px-3 py-2 rounded bg-[#1A2E44] border border-gray-600 text-white">
                <small class="text-gray-400">Kosongkan jika tidak ingin mengganti</small>
            </div>

            <div class="mb-4">
                <label class="block text-[#CCFF00]">Role</label>
                <select name="role" class="w-full px-3 py-2 rounded bg-[#1A2E44] border border-gray-600 text-white" required>
                    <option value="admin" @if($user->role=='admin') selected @endif>Admin</option>
                    <option value="manajer" @if($user->role=='manajer') selected @endif>Manajer</option>
                    <option value="karyawan" @if($user->role=='karyawan') selected @endif>Karyawan</option>
                </select>
            </div>

            <button type="submit" 
                    class="px-4 py-2 bg-[#CCFF00] text-black font-semibold rounded hover:bg-lime-400 transition">
                Update
            </button>
        </form>
    </div>
</x-app-layout>
