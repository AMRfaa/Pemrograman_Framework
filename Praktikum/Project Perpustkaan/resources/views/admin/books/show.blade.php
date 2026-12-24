<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <span
                    style="width: 5px; height: 2.25rem; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
                <div>
                    <h2
                        style="color: #09080f; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.01em; margin: 0;">
                        {{ __('Detail Koleksi Buku') }}
                    </h2>
                    <p style="font-size: 0.8rem; color: #52525b; margin: 0.2rem 0 0 0;">
                        Informasi lengkap spesifikasi pustaka dan status inventaris.
                    </p>
                </div>
            </div>

            <div style="display: flex; gap: 0.6rem;">
                <a href="{{ route('admin.books.index') }}"
                    style="background-color: #09080f !important; color: #ffffff !important; padding: 0.55rem 1.05rem; border-radius: 0.55rem; font-size: 0.875rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; box-shadow: 0 4px 10px rgba(9, 8, 15, 0.15);">
                    &larr; Kembali
                </a>
                <a href="{{ route('admin.books.edit', $book) }}"
                    style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.55rem 1.05rem; border-radius: 0.55rem; font-size: 0.875rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);">
                    <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Data Buku
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        header.bg-white,
        header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .panel-show-timbul {
            background-color: #ffffff;
            border-radius: 1.1rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 12px 30px -6px rgba(9, 8, 15, 0.08), 0 4px 12px -2px rgba(0, 0, 0, 0.04);
        }

        .row-hover:hover {
            background-color: #faf8ff;
        }
    </style>

    <div style="background-color: #ffffff; min-height: calc(100vh - 65px); padding: 2.25rem 1rem; color: #09080f;">
        <div style="max-width: 1280px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.75rem;">

            {{-- Kartu Utama Informasi Buku --}}
            <div class="panel-show-timbul"
                style="border-top: 3px solid #7c3aed; padding: 2rem; display: flex; flex-direction: row; flex-wrap: wrap; gap: 2.25rem;">

                {{-- Bagian Sampul Buku (Latar Lavender Terang agar Sampul Hitam/Gelap Terlihat Jelas) --}}
                <div style="flex: 0 0 230px; display: flex; flex-direction: column; align-items: center;">
                    <div
                        style="width: 100%; height: 310px; background: linear-gradient(180deg, #f5f3ff 0%, #ede9fe 100%); border: 1.5px solid #ddd6fe; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; padding: 1rem; overflow: hidden;">
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                style="max-height: 100%; max-width: 100%; object-fit: contain; border-radius: 0.35rem; box-shadow: 0 10px 22px -4px rgba(9, 8, 15, 0.35);">
                        @else
                            <div
                                style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                                <div
                                    style="width: 3.5rem; height: 3.5rem; border-radius: 0.85rem; background-color: #ffffff; border: 1px solid #ddd6fe; display: flex; align-items: center; justify-content: center; margin-bottom: 0.55rem;">
                                    <svg style="width: 1.85rem; height: 1.85rem; color: #7c3aed;" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <span style="font-size: 0.75rem; font-weight: 600; color: #6d28d9;">Sampul Tidak
                                    Tersedia</span>
                            </div>
                        @endif
                    </div>

                    {{-- Status Ketersediaan Stok Fisik --}}
                    <div
                        style="width: 100%; margin-top: 1rem; padding: 0.85rem; border-radius: 0.75rem; text-align: center; background-color: {{ $book->stock > 0 ? '#ffffff' : '#fef2f2' }}; border: 1.5px solid {{ $book->stock > 0 ? '#7c3aed' : '#fecaca' }};">
                        <span
                            style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: {{ $book->stock > 0 ? '#7c3aed' : '#991b1b' }};">
                            {{ $book->stock > 0 ? 'Tersedia' : 'Stok Kosong' }}
                        </span>
                        <h4
                            style="font-size: 1.3rem; font-weight: 800; margin: 0.25rem 0 0 0; color: {{ $book->stock > 0 ? '#09080f' : '#b91c1c' }};">
                            {{ $book->stock }} <span
                                style="font-size: 0.8rem; font-weight: 600; color: #52525b;">Eksemplar</span>
                        </h4>
                    </div>
                </div>

                {{-- Bagian Detail & Spesifikasi Buku --}}
                <div
                    style="flex: 1; min-width: 300px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <span
                            style="background-color: #f3e8ff; color: #6d28d9; border: 1px solid #ddd6fe; padding: 0.25rem 0.8rem; border-radius: 9999px; font-size: 0.73rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block; margin-bottom: 0.65rem;">
                            {{ $book->category->name ?? 'Tanpa Kategori' }}
                        </span>

                        <h1
                            style="font-size: 1.6rem; font-weight: 800; color: #09080f; margin: 0 0 1rem 0; line-height: 1.35;">
                            {{ $book->title }}
                        </h1>

                        {{-- Grid Informasi Metadata --}}
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; padding: 1.1rem; background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e5e7eb; margin-bottom: 1.35rem;">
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
                                    Rilis</span>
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

                        {{-- Deskripsi / Sinopsis --}}
                        <div>
                            <h4
                                style="font-size: 0.9rem; font-weight: 800; color: #09080f; margin: 0 0 0.45rem 0; display: flex; align-items: center; gap: 0.4rem;">
                                <span
                                    style="width: 6px; height: 6px; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
                                Deskripsi / Sinopsis
                            </h4>
                            <p style="font-size: 0.885rem; color: #3f3f46; line-height: 1.7; margin: 0;">
                                {{ $book->description ?: 'Belum ada catatan deskripsi atau sinopsis untuk buku ini.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Timestamp Audit --}}
                    <div
                        style="font-size: 0.75rem; color: #71717a; margin-top: 1.5rem; padding-top: 0.85rem; border-top: 1px solid #f3f4f6;">
                        Ditambahkan pada <strong
                            style="color: #09080f;">{{ \Carbon\Carbon::parse($book->created_at)->translatedFormat('d F Y, H:i') }}
                            WITA</strong>
                    </div>
                </div>

            </div>

            {{-- Tabel Riwayat Sirkulasi Buku Ini --}}
            <div class="panel-show-timbul" style="overflow: hidden;">
                <div style="padding: 1.25rem 1.35rem; border-bottom: 1px solid #f3f4f6;">
                    <h3 style="font-size: 1.05rem; font-weight: 800; color: #09080f; margin: 0;">
                        Riwayat Peminjaman Buku Ini
                    </h3>
                    <span style="font-size: 0.78rem; color: #52525b;">Daftar anggota yang pernah atau sedang meminjam
                        buku
                        ini</span>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                        <thead>
                            <tr
                                style="background-color: #09080f; border-bottom: 2px solid #7c3aed; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: #ffffff;">
                                <th style="padding: 0.9rem 1rem;">Nama Anggota</th>
                                <th style="padding: 0.9rem 1rem;">Tgl Pinjam</th>
                                <th style="padding: 0.9rem 1rem;">Batas Kembali</th>
                                <th style="padding: 0.9rem 1rem;">Tgl Kembali</th>
                                <th style="padding: 0.9rem 1rem;">Status</th>
                                <th style="padding: 0.9rem 1rem; text-align: right;">Denda</th>
                            </tr>
                        </thead>
                        <tbody style="color: #27272a;">
                            @forelse ($book->loans ?? [] as $loan)
                                <tr class="row-hover" style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.9rem 1rem; font-weight: 700; color: #09080f;">
                                        {{ $loan->user->name ?? '-' }}
                                        @if (isset($loan->user->member_code))
                                            <span
                                                style="display: block; font-size: 0.72rem; color: #7c3aed; font-family: monospace; font-weight: 600;">{{ $loan->user->member_code }}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 0.9rem 1rem; color: #52525b; font-size: 0.8rem;">
                                        {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d/m/Y') }}
                                    </td>
                                    <td
                                        style="padding: 0.9rem 1rem; color: #09080f; font-size: 0.8rem; font-weight: 700;">
                                        {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d/m/Y') }}
                                    </td>
                                    <td style="padding: 0.9rem 1rem; color: #52525b; font-size: 0.8rem;">
                                        {{ $loan->return_date ? \Carbon\Carbon::parse($loan->return_date)->translatedFormat('d/m/Y') : '-' }}
                                    </td>
                                    <td style="padding: 0.9rem 1rem;">
                                        @if ($loan->status === 'dikembalikan')
                                            <span
                                                style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.22rem 0.7rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700;">
                                                Dikembalikan
                                            </span>
                                        @elseif ($loan->status === 'terlambat' || (\Carbon\Carbon::parse($loan->due_date)->isPast() && $loan->status === 'dipinjam'))
                                            <span
                                                style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.22rem 0.7rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700;">
                                                Terlambat
                                            </span>
                                        @else
                                            <span
                                                style="background-color: #f3e8ff; color: #6d28d9; border: 1px solid #ddd6fe; padding: 0.22rem 0.7rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700;">
                                                Dipinjam
                                            </span>
                                        @endif
                                    </td>
                                    <td
                                        style="padding: 0.9rem 1rem; text-align: right; font-family: monospace; font-weight: 700; color: {{ $loan->fine > 0 ? '#dc2626' : '#52525b' }};">
                                        Rp {{ number_format($loan->fine, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        style="padding: 2.75rem 1rem; text-align: center; color: #71717a; font-weight: 600;">
                                        Buku ini belum pernah dipinjam oleh anggota.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
