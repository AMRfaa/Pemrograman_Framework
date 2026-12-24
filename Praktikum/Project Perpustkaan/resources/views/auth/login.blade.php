<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-lg font-bold text-white">Selamat Datang Kembali</h1>
        <p class="text-xs text-purple-200/70 mt-1">Masuk untuk mengakses katalog & layanan perpustakaan</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Alamat Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-purple-100 uppercase tracking-wider mb-1.5">
                Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username" placeholder="nama@email.com"
                class="w-full px-4 py-2.5 rounded-xl bg-[#1e1631] border border-purple-500/30 text-white placeholder-purple-300/40 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-400" />
        </div>

        <!-- Kata Sandi -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-purple-100 uppercase tracking-wider">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-xs font-medium text-purple-400 hover:text-purple-300 transition">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="••••••••"
                class="w-full px-4 py-2.5 rounded-xl bg-[#1e1631] border border-purple-500/30 text-white placeholder-purple-300/40 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-400" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember"
                class="w-4 h-4 rounded bg-[#1e1631] border-purple-500/40 text-purple-600 focus:ring-purple-500 focus:ring-offset-[#120d1d]">
            <label for="remember_me" class="ml-2 text-xs text-purple-200/80">
                Ingat saya di perangkat ini
            </label>
        </div>

        <!-- Tombol Login -->
        <button type="submit"
            class="w-full py-2.5 px-4 bg-purple-600 hover:bg-purple-500 active:bg-purple-700 text-white font-semibold text-sm rounded-xl shadow-lg shadow-purple-600/30 transition cursor-pointer mt-2">
            Masuk ke Akun
        </button>

        <!-- Link ke Register -->
        <div class="pt-4 mt-4 border-t border-purple-500/20 text-center text-xs text-purple-200/70">
            Belum memiliki akun anggota?
            <a href="{{ route('register') }}"
                class="font-semibold text-purple-400 hover:text-purple-300 transition ml-1">
                Daftar Sekarang
            </a>
        </div>
    </form>
</x-guest-layout>
