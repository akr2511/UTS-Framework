<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#CCFF00] leading-tight">
            {{ __('Manajemen User') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('users.create') }}" 
               class="mb-4 inline-block px-4 py-2 bg-[#CCFF00] text-black font-semibold rounded hover:bg-lime-400 transition">
                + Tambah User
            </a>

            <div class="bg-[#0C1B2A]/90 text-white overflow-hidden shadow-lg rounded-2xl p-6 border border-[#CCFF00]/30">
                @if(session('success'))
                    <div class="mb-4 text-green-400">{{ session('success') }}</div>
                @endif

                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[#CCFF00] border-b border-[#CCFF00]/50">
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Email</th>
                            <th class="px-4 py-2">Role</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="border-t border-gray-700 hover:bg-[#1A2E44]/50 transition">
                                <td class="px-4 py-2">{{ $user->name }}</td>
                                <td class="px-4 py-2">{{ $user->email }}</td>
                                <td class="px-4 py-2">{{ ucfirst($user->role) }}</td>
                                <td class="px-4 py-2 space-x-2">
                                    <a href="{{ route('users.edit', $user) }}" 
                                       class="px-3 py-1 bg-yellow-500 text-black rounded hover:bg-yellow-400">
                                        Edit
                                    </a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-500"
                                                onclick="return confirm('Yakin hapus user ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
