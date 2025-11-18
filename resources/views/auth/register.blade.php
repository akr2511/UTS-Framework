<x-guest-layout>
    <div class="max-w-md mx-auto bg-[#0C1B2A]/95 border border-[#CCFF00]/30 text-white p-6 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold text-center text-[#CCFF00] mb-6">Register Akun</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block text-[#CCFF00] font-semibold">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full px-3 py-2 mt-1 rounded bg-[#1A2E44] border border-gray-600 text-white focus:ring-2 focus:ring-[#CCFF00] focus:outline-none">
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
            </div>

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="block text-[#CCFF00] font-semibold">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       class="w-full px-3 py-2 mt-1 rounded bg-[#1A2E44] border border-gray-600 text-white focus:ring-2 focus:ring-[#CCFF00] focus:outline-none">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-[#CCFF00] font-semibold">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="w-full px-3 py-2 mt-1 rounded bg-[#1A2E44] border border-gray-600 text-white focus:ring-2 focus:ring-[#CCFF00] focus:outline-none">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="block text-[#CCFF00] font-semibold">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="w-full px-3 py-2 mt-1 rounded bg-[#1A2E44] border border-gray-600 text-white focus:ring-2 focus:ring-[#CCFF00] focus:outline-none">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('login') }}" 
                   class="text-sm text-gray-400 hover:text-[#CCFF00] transition">
                    Sudah punya akun?
                </a>

                <button type="submit" 
                        class="px-5 py-2 bg-[#CCFF00] text-black font-semibold rounded-lg hover:bg-lime-400 transition">
                    Register
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
