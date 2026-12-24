<nav x-data="{ open: false }" style="background-color: #09080f; border-bottom: 2px solid #7c3aed;">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo Aplikasi -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}"
                        style="font-weight: 800; font-size: 1.25rem; letter-spacing: 0.06em; color: #ffffff; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
                        <span
                            style="width: 10px; height: 10px; background-color: #8b5cf6; border-radius: 2px; display: inline-block; box-shadow: 0 0 10px #8b5cf6;"></span>
                        SIMPUS
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                            style="display: inline-flex; align-items: center; padding: 0 0.25rem; font-size: 0.875rem; text-decoration: none; border-bottom: 3px solid {{ request()->routeIs('admin.dashboard') ? '#8b5cf6' : 'transparent' }}; color: {{ request()->routeIs('admin.dashboard') ? '#ffffff' : '#cbd5e1' }}; font-weight: {{ request()->routeIs('admin.dashboard') ? '700' : '500' }};">
                            {{ __('Dashboard') }}
                        </a>

                        <a href="{{ route('admin.categories.index') }}"
                            style="display: inline-flex; align-items: center; padding: 0 0.25rem; font-size: 0.875rem; text-decoration: none; border-bottom: 3px solid {{ request()->routeIs('admin.categories.*') ? '#8b5cf6' : 'transparent' }}; color: {{ request()->routeIs('admin.categories.*') ? '#ffffff' : '#cbd5e1' }}; font-weight: {{ request()->routeIs('admin.categories.*') ? '700' : '500' }};">
                            {{ __('Kategori') }}
                        </a>

                        <a href="{{ route('admin.books.index') }}"
                            style="display: inline-flex; align-items: center; padding: 0 0.25rem; font-size: 0.875rem; text-decoration: none; border-bottom: 3px solid {{ request()->routeIs('admin.books.*') ? '#8b5cf6' : 'transparent' }}; color: {{ request()->routeIs('admin.books.*') ? '#ffffff' : '#cbd5e1' }}; font-weight: {{ request()->routeIs('admin.books.*') ? '700' : '500' }};">
                            {{ __('Koleksi Buku') }}
                        </a>

                        <a href="{{ route('admin.loans.index') }}"
                            style="display: inline-flex; align-items: center; padding: 0 0.25rem; font-size: 0.875rem; text-decoration: none; border-bottom: 3px solid {{ request()->routeIs('admin.loans.*') ? '#8b5cf6' : 'transparent' }}; color: {{ request()->routeIs('admin.loans.*') ? '#ffffff' : '#cbd5e1' }}; font-weight: {{ request()->routeIs('admin.loans.*') ? '700' : '500' }};">
                            {{ __('Transaksi Sirkulasi') }}
                        </a>
                    @else
                        <a href="{{ route('member.catalog') }}"
                            style="display: inline-flex; align-items: center; padding: 0 0.25rem; font-size: 0.875rem; text-decoration: none; border-bottom: 3px solid {{ request()->routeIs('member.catalog') ? '#8b5cf6' : 'transparent' }}; color: {{ request()->routeIs('member.catalog') ? '#ffffff' : '#cbd5e1' }}; font-weight: {{ request()->routeIs('member.catalog') ? '700' : '500' }};">
                            {{ __('Katalog Buku') }}
                        </a>

                        <a href="{{ route('member.history') }}"
                            style="display: inline-flex; align-items: center; padding: 0 0.25rem; font-size: 0.875rem; text-decoration: none; border-bottom: 3px solid {{ request()->routeIs('member.history') ? '#8b5cf6' : 'transparent' }}; color: {{ request()->routeIs('member.history') ? '#ffffff' : '#cbd5e1' }}; font-weight: {{ request()->routeIs('member.history') ? '700' : '500' }};">
                            {{ __('Riwayat Pinjaman') }}
                        </a>
                    @endif
                </div>
            </div>

            <!-- Tombol Aksi Cepat & Profile Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 sm:gap-4">
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.books.create') }}"
                        style="background-color: #7c3aed; color: #ffffff; padding: 0.45rem 0.9rem; border-radius: 0.45rem; font-size: 0.75rem; font-weight: 700; text-decoration: none; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.45);">
                        + Tambah Buku
                    </a>
                @endif

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            style="background-color: #181624; border: 1px solid #3b335c; color: #ffffff; padding: 0.45rem 0.85rem; border-radius: 0.5rem; font-size: 0.875rem; display: inline-flex; align-items: center; cursor: pointer;">
                            <div>
                                {{ Auth::user()->name }}
                                <span
                                    style="{{ Auth::user()->role === 'admin' ? 'background-color: #7c3aed; color: #ffffff;' : 'background-color: #ffffff; color: #09080f;' }} margin-left: 0.45rem; font-size: 0.7rem; padding: 0.15rem 0.55rem; border-radius: 9999px; font-weight: 700;">
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                            </div>

                            <div style="margin-left: 0.4rem; color: #c4b5fd;">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" style="color: #ffffff;"
                    class="inline-flex items-center justify-center p-2 rounded-md focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden"
        style="background-color: #12101c; border-top: 1px solid #2e2847;">
        <div class="pt-2 pb-3 space-y-1">
            @if (Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    {{ __('Kategori') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.books.index')" :active="request()->routeIs('admin.books.*')">
                    {{ __('Koleksi Buku') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.loans.index')" :active="request()->routeIs('admin.loans.*')">
                    {{ __('Transaksi Sirkulasi') }}
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('member.catalog')" :active="request()->routeIs('member.catalog')">
                    {{ __('Katalog Buku') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('member.history')" :active="request()->routeIs('member.history')">
                    {{ __('Riwayat Pinjaman') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1" style="border-top: 1px solid #2e2847;">
            <div class="px-4">
                <div class="font-medium text-base" style="color: #ffffff;">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm" style="color: #a1a1aa;">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
