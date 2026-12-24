<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <span
                style="width: 5px; height: 1.5rem; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
            <h2 style="color: #09080f; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.01em; margin: 0;">
                {{ __('Katalog Buku') }}
            </h2>
        </div>
    </x-slot>

    <style>
        header.bg-white,
        header {
            background-color: #ffffff !important;
            border-bottom: 2px solid #09080f !important;
        }

        /* Kotak Pencarian 2D */
        .search-box-2d {
            background-color: #ffffff;
            padding: 1.25rem;
            border-radius: 1rem;
            border: 1px solid #09080f;
            /* Ubah angka ini untuk mengatur jarak ke bawah */
            margin-bottom: 3.5rem;

        }

        /* Kartu Buku 2D - Lebih Tegas & Kontras */
        .card-timbul-modern {
            background-color: #0d0b14;
            border-radius: 1rem;
            border: 1.5px solid #09080f;
            box-shadow: 5px 5px 1px #656467a9;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        /* Saat disentuh kursor: terangkat lebih tinggi & bayangan berubah hitam pekat */
        .card-timbul-modern:hover {
            transform: translate(-4px, -4px);
            border-color: #7c3aed;
            box-shadow: 5px 5px 0px #09080f;
        }

        /* Saat diklik: turun menempel ke bayangan */
        .card-timbul-modern:active {
            transform: translate(4px, 4px);
            box-shadow: 2px 2px 0px #09080f;
        }

        /* Efek 2D untuk tombol */
        .btn-2d {
            border: 2px solid #09080f !important;
            box-shadow: 3px 3px 0px #09080f;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }

        .btn-2d:hover {
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0px #09080f;
        }

        .btn-2d:active {
            transform: translate(2px, 2px);
            box-shadow: 0px 0px 0px #09080f;
        }
    </style>

    {{-- Latar Belakang Utama Putih Bersih --}}
    <div style="background-color: #ffffff; min-height: calc(100vh - 65px); padding: 2.25rem 1rem; color: #09080f;">
        <div style="max-width: 1280px; margin: 0 auto;">

            {{-- Form Pencarian & Filter --}}
            <div class="search-box-2d">
                <form method="GET" action="{{ url()->current() }}" style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul, penulis..."
                        style="flex: 1; min-width: 220px; padding: 0.65rem 0.95rem; border-radius: 0.6rem; border: 2px solid #09080f; background-color: #ffffff; color: #09080f; font-size: 0.875rem; outline: none;">

                    <select name="category"
                        style="min-width: 190px; padding: 0.65rem 0.95rem; border-radius: 0.6rem; border: 2px solid #09080f; background-color: #ffffff; color: #09080f; font-size: 0.875rem; outline: none;">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}"
                                {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn-2d"
                        style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.65rem 1.5rem; border-radius: 0.6rem; font-weight: 700; font-size: 0.875rem; cursor: pointer;">
                        Cari
                    </button>
                    <a href="{{ url()->current() }}" class="btn-2d"
                        style="background-color: #09080f !important; color: #ffffff !important; padding: 0.65rem 1.2rem; border-radius: 0.6rem; font-size: 0.875rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center;">
                        Reset
                    </a>
                </form>
            </div>

            {{-- GRID BUKU BERJEJER KE SAMPING --}}
            @if ($books->isEmpty())
                <div
                    style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 1rem; padding: 3.5rem 2rem; text-align: center; color: #52525b;">
                    <p style="font-size: 0.95rem; font-weight: 600; margin: 0;">Tidak ada koleksi buku yang ditemukan.
                    </p>
                </div>
            @else
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fill, minmax(215px, 1fr)); gap: 1.5rem; align-items: stretch;">
                    @foreach ($books as $book)
                        <div class="card-timbul-modern"
                            style="overflow: hidden; display: flex; flex-direction: column;">

                            {{-- Bingkai Sampul Buku (Terang Lembut agar Sampul Hitam/Gelap Terlihat Jelas) --}}
                            <a href="{{ route('member.catalog.show', $book) }}"
                                style="height: 200px; background: linear-gradient(180deg, #f5f3ff 0%, #ede9fe 100%); display: flex; align-items: center; justify-content: center; padding: 1rem; border-bottom: 2px solid #7c3aed; text-decoration: none;">
                                @if ($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                        style="max-height: 100%; max-width: 100%; object-fit: contain; border-radius: 0.35rem; box-shadow: 0 10px 20px -4px rgba(9, 8, 15, 0.35), 0 4px 8px rgba(0, 0, 0, 0.15);">
                                @else
                                    <div
                                        style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                                        <div
                                            style="width: 3.25rem; height: 3.25rem; border-radius: 0.75rem; background-color: #ffffff; border: 1px solid #ddd6fe; display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem; box-shadow: 0 4px 10px rgba(124, 58, 237, 0.1);">
                                            <svg style="width: 1.65rem; height: 1.65rem; color: #7c3aed;" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                        <span style="font-size: 0.73rem; font-weight: 600; color: #6d28d9;">Sampul Belum
                                            Ada</span>
                                    </div>
                                @endif
                            </a>

                            {{-- Area Bawah Kartu (Warna Gelap Hitam-Ungu + Teks Putih Kontras) --}}
                            <div
                                style="background: linear-gradient(180deg, #13111c 0%, #09080f 100%); padding: 1.1rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                <div>
                                    <span
                                        style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #e9d5ff; background-color: rgba(124, 58, 237, 0.28); border: 1px solid rgba(167, 139, 250, 0.45); padding: 0.18rem 0.6rem; border-radius: 9999px; display: inline-block; margin-bottom: 0.55rem;">
                                        {{ $book->category->name ?? 'Umum' }}
                                    </span>

                                    {{-- Judul Buku --}}
                                    <h3 style="font-size: 0.95rem; font-weight: 700; margin: 0 0 0.4rem 0; line-height: 1.38; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"
                                        title="{{ $book->title }}">
                                        <a href="{{ route('member.catalog.show', $book) }}"
                                            style="color: #ffffff; text-decoration: none;">
                                            {{ $book->title }}
                                        </a>
                                    </h3>

                                    <p
                                        style="font-size: 0.78rem; color: #d4d4d8; font-weight: 500; margin: 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $book->author }}
                                    </p>

                                    <p style="font-size: 0.72rem; color: #a1a1aa; margin-top: 0.2rem;">
                                        {{ $book->publisher }} ({{ $book->year }})
                                    </p>
                                </div>

                                {{-- Footer Kartu: Stok dan Tombol Detail --}}
                                <div
                                    style="margin-top: 0.95rem; padding-top: 0.7rem; border-top: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: space-between; font-size: 0.75rem;">
                                    <span
                                        style="font-weight: 700; color: {{ $book->stock > 0 ? '#4ade80' : '#f87171' }};">
                                        Stok: {{ $book->stock }}
                                    </span>

                                    <a href="{{ route('member.catalog.show', $book) }}" class="btn-2d"
                                        style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.35rem 0.8rem; border-radius: 0.45rem; font-size: 0.725rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center;">
                                        Detail &rarr;
                                    </a>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- Link Pagination --}}
                <div style="margin-top: 2.25rem;">
                    {{ $books->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
