<x-guest-layout>
    <div class="max-w-md mx-auto bg-[#0C1B2A]/95 border border-[#CCFF00]/30 text-white p-6 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold text-center text-[#CCFF00] mb-6">Login</h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-green-400" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="block text-[#CCFF00] font-semibold">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full px-3 py-2 mt-1 rounded bg-[#1A2E44] border border-gray-600 text-white focus:ring-2 focus:ring-[#CCFF00] focus:outline-none">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-[#CCFF00] font-semibold">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full px-3 py-2 mt-1 rounded bg-[#1A2E44] border border-gray-600 text-white focus:ring-2 focus:ring-[#CCFF00] focus:outline-none">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center mb-4">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded bg-[#1A2E44] border-gray-600 text-[#CCFF00] focus:ring-[#CCFF00]">
                <label for="remember_me" class="ml-2 text-sm text-gray-300">Ingat saya</label>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" 
                       class="text-sm text-gray-400 hover:text-[#CCFF00] transition">
                        Lupa password?
                    </a>
                @endif

                <button type="submit" 
                        class="px-5 py-2 bg-[#CCFF00] text-black font-semibold rounded-lg hover:bg-lime-400 transition">
                    Login
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
