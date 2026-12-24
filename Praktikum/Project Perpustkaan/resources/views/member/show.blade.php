<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <span
                    style="width: 5px; height: 2.25rem; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
                <div>
                    <h2
                        style="color: #09080f; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.01em; margin: 0;">
                        {{ __('Detail Buku Pustaka') }}
                    </h2>
                    <p style="font-size: 0.8rem; color: #52525b; margin: 0.2rem 0 0 0;">
                        Informasi lengkap buku pustaka untuk anggota.
                    </p>
                </div>
            </div>

            <a href="{{ route('member.catalog') }}"
                style="background-color: #09080f !important; color: #ffffff !important; border: 1px solid #272438; padding: 0.55rem 1.1rem; border-radius: 0.55rem; font-size: 0.875rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem; box-shadow: 0 4px 10px rgba(9, 8, 15, 0.15);">
                &larr; Kembali ke Katalog
            </a>
        </div>
    </x-slot>

    <style>
        header.bg-white,
        header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .detail-card-timbul {
            background-color: #ffffff;
            border-radius: 1.1rem;
            border: 0px solid #09080f3b;
            border-top: 2px solid #7c3aed;
            box-shadow: 0px 5px 2px #5b5b5d6e;
        }
    </style>

    {{-- Latar Belakang Utama Putih Bersih --}}
    <div style="background-color: #ffffff; min-height: calc(100vh - 65px); padding: 2.25rem 1rem; color: #09080f;">
        <div style="max-width: 1000px; margin: 0 auto;">

            {{-- Kartu Detail Buku --}}
            <div class="detail-card-timbul"
                style="padding: 2rem; display: flex; flex-direction: row; flex-wrap: wrap; gap: 2.25rem;">

                {{-- Bagian Cover Buku --}}
                <div style="flex: 0 0 245px; display: flex; flex-direction: column; align-items: center;">
                    <div
                        style="width: 100%; height: 325px; background: linear-gradient(180deg, #f5f3ff 0%, #ede9fe 100%); border: 1.5px solid #ddd6fe; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; padding: 1.15rem; overflow: hidden; box-shadow: inset 0 2px 6px rgba(124, 58, 237, 0.08);">
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                style="max-height: 100%; max-width: 100%; object-fit: contain; border-radius: 0.35rem; box-shadow: 0 12px 24px -4px rgba(9, 8, 15, 0.4), 0 4px 10px rgba(0, 0, 0, 0.2);">
                        @else
                            <div
                                style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                                <div
                                    style="width: 3.75rem; height: 3.75rem; border-radius: 0.85rem; background-color: #ffffff; border: 1px solid #ddd6fe; display: flex; align-items: center; justify-content: center; margin-bottom: 0.6rem; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.12);">
                                    <svg style="width: 2rem; height: 2rem; color: #7c3aed;" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <span style="font-size: 0.78rem; font-weight: 600; color: #6d28d9;">Sampul Tidak
                                    Tersedia</span>
                            </div>
                        @endif
                    </div>

                    {{-- Indikator Ketersediaan Stok --}}
                    <div
                        style="width: 100%; margin-top: 1rem; padding: 0.9rem; border-radius: 0.75rem; text-align: center; background-color: {{ $book->stock > 0 ? '#ffffff' : '#fef2f2' }}; border: 1.5px solid {{ $book->stock > 0 ? '#7c3aed' : '#fecaca' }}; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
                        <span
                            style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: {{ $book->stock > 0 ? '#7c3aed' : '#991b1b' }};">
                            {{ $book->stock > 0 ? 'Status Buku: Tersedia' : 'Status Buku: Habis' }}
                        </span>
                        <h4
                            style="font-size: 1.3rem; font-weight: 800; margin: 0.25rem 0 0 0; color: {{ $book->stock > 0 ? '#09080f' : '#b91c1c' }};">
                            {{ $book->stock }} <span
                                style="font-size: 0.8rem; font-weight: 600; color: #52525b;">Eksemplar di
                                Rak</span>
                        </h4>
                    </div>
                </div>

                {{-- Bagian Metadata & Sinopsis --}}
                <div
                    style="flex: 1; min-width: 300px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <span
                            style="background-color: #f3e8ff; color: #6d28d9; border: 1px solid #ddd6fe; padding: 0.25rem 0.8rem; border-radius: 9999px; font-size: 0.73rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block; margin-bottom: 0.65rem;">
                            {{ $book->category->name ?? 'Umum' }}
                        </span>

                        <h1
                            style="font-size: 1.65rem; font-weight: 800; color: #09080f; margin: 0 0 1rem 0; line-height: 1.35;">
                            {{ $book->title }}
                        </h1>

                        {{-- Grid Metadata Buku --}}
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; padding: 1.1rem; background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e5e7eb; margin-bottom: 1.35rem;">
                            <div>
                                <span
                                    style="font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #71717a; display: block;">Penulis</span>
                                <span
                                    style="font-size: 0.9rem; font-weight: 700; color: #09080f;">{{ $book->author }}</span>
                            </div>
                            <div>
                                <span
                                    style="font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #71717a; display: block;">Penerbit</span>
                                <span
                                    style="font-size: 0.9rem; font-weight: 700; color: #09080f;">{{ $book->publisher }}</span>
                            </div>
                            <div>
                                <span
                                    style="font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #71717a; display: block;">Tahun
                                    Terbit</span>
                                <span
                                    style="font-size: 0.9rem; font-weight: 700; color: #09080f;">{{ $book->year }}</span>
                            </div>
                            <div>
                                <span
                                    style="font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #71717a; display: block;">Nomor
                                    ISBN</span>
                                <span
                                    style="font-size: 0.9rem; font-weight: 700; font-family: monospace; color: #7c3aed;">{{ $book->isbn }}</span>
                            </div>
                        </div>

                        {{-- Sinopsis Buku --}}
                        <div>
                            <h4
                                style="font-size: 0.9rem; font-weight: 800; color: #09080f; margin: 0 0 0.45rem 0; display: flex; align-items: center; gap: 0.4rem;">
                                <span
                                    style="width: 6px; height: 6px; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
                                Sinopsis Buku
                            </h4>
                            <p style="font-size: 0.885rem; color: #3f3f46; line-height: 1.7; margin: 0;">
                                {{ $book->description ?: 'Belum ada ringkasan atau sinopsis untuk buku ini.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Catatan Peminjaman --}}
                    <div
                        style="margin-top: 1.75rem; padding: 1rem 1.15rem; background-color: #09080f; border-radius: 0.75rem; border-left: 4px solid #7c3aed; font-size: 0.82rem; color: #e4e4e7; line-height: 1.55;">
                        <strong style="color: #c4b5fd;">Informasi Peminjaman:</strong>
                        Untuk meminjam fisik buku ini, silakan kunjungi meja layanan perpustakaan dan tunjukkan kode
                        buku
                        atau judul di atas kepada petugas.
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
