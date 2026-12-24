<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-lg font-bold text-white">Daftar Akun Anggota</h1>
        <p class="text-xs text-purple-200/70 mt-1">Buat akun untuk mulai meminjam buku di SIMPUS</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Nama Lengkap -->
        <div>
            <label for="name" class="block text-xs font-semibold text-purple-100 uppercase tracking-wider mb-1.5">
                Nama Lengkap
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="Masukkan nama lengkap"
                class="w-full px-4 py-2.5 rounded-xl bg-[#1e1631] border border-purple-500/30 text-white placeholder-purple-300/40 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-rose-400" />
        </div>

        <!-- Alamat Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-purple-100 uppercase tracking-wider mb-1.5">
                Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                placeholder="nama@email.com"
                class="w-full px-4 py-2.5 rounded-xl bg-[#1e1631] border border-purple-500/30 text-white placeholder-purple-300/40 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-400" />
        </div>

        <!-- Kata Sandi -->
        <div>
            <label for="password" class="block text-xs font-semibold text-purple-100 uppercase tracking-wider mb-1.5">
                Kata Sandi
            </label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                class="w-full px-4 py-2.5 rounded-xl bg-[#1e1631] border border-purple-500/30 text-white placeholder-purple-300/40 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-400" />
        </div>

        <!-- Konfirmasi Kata Sandi -->
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-purple-100 uppercase tracking-wider mb-1.5">
                Konfirmasi Kata Sandi
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="Ulangi kata sandi"
                class="w-full px-4 py-2.5 rounded-xl bg-[#1e1631] border border-purple-500/30 text-white placeholder-purple-300/40 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-rose-400" />
        </div>

        <!-- Tombol Daftar -->
        <button type="submit"
            class="w-full py-2.5 px-4 bg-purple-600 hover:bg-purple-500 active:bg-purple-700 text-white font-semibold text-sm rounded-xl shadow-lg shadow-purple-600/30 transition cursor-pointer mt-2">
            Daftar Sekarang
        </button>

        <!-- Link ke Login -->
        <div class="pt-4 mt-4 border-t border-purple-500/20 text-center text-xs text-purple-200/70">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-purple-400 hover:text-purple-300 transition ml-1">
                Masuk di sini
            </a>
        </div>
    </form>
</x-guest-layout>