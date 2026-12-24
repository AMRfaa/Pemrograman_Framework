<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <span
                    style="width: 5px; height: 2.25rem; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
                <div>
                    <h2
                        style="color: #09080f; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.01em; margin: 0;">
                        {{ __('Dashboard Petugas Perpustakaan') }}
                    </h2>
                    <p style="font-size: 0.8rem; color: #52525b; margin: 0.2rem 0 0 0;">
                        Ringkasan statistik sirkulasi dan aktivitas koleksi buku.
                    </p>
                </div>
            </div>

            {{-- Tombol Aksi Cepat --}}
            <div style="display: flex; gap: 0.6rem;">
                <a href="{{ route('admin.books.create') }}"
                    style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.55rem 1.05rem; border-radius: 0.55rem; font-size: 0.8rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);">
                    + Tambah Buku
                </a>
                <a href="{{ route('admin.loans.index') }}"
                    style="background-color: #09080f !important; color: #ffffff !important; padding: 0.55rem 1.05rem; border-radius: 0.55rem; font-size: 0.8rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; box-shadow: 0 4px 10px rgba(9, 8, 15, 0.2);">
                    + Catat Pinjam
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

        .panel-dash-timbul {
            background-color: #ffffff;
            border-radius: 1rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 25px -5px rgba(9, 8, 15, 0.08), 0 4px 10px -2px rgba(0, 0, 0, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .stat-card-dash:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 30px -6px rgba(9, 8, 15, 0.14);
        }

        .row-hover:hover {
            background-color: #faf8ff;
        }
    </style>

    {{-- Latar Belakang Utama Putih Bersih --}}
    <div style="background-color: #ffffff; min-height: calc(100vh - 65px); padding: 2.25rem 1rem; color: #09080f;">
        <div style="max-width: 1280px; margin: 0 auto;">

            {{-- KARTU STATISTIK (4 Kolom Berjejer) --}}
            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 2.25rem;">

                {{-- Kartu 1: Total Judul & Stok --}}
                <div class="panel-dash-timbul stat-card-dash"
                    style="padding: 1.25rem 1.35rem; display: flex; align-items: center; justify-content: space-between; border-left: 4px solid #7c3aed;">
                    <div>
                        <span
                            style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #71717a;">Total
                            Judul Buku</span>
                        <h3 style="font-size: 1.85rem; font-weight: 800; color: #09080f; margin: 0.25rem 0 0 0;">
                            {{ $totalBooks }}</h3>
                        <span style="font-size: 0.75rem; color: #059669; font-weight: 700;">Stok Fisik:
                            {{ $totalStock }}
                            eksemplar</span>
                    </div>
                    <div
                        style="width: 3rem; height: 3rem; border-radius: 0.75rem; background-color: #f3e8ff; display: flex; align-items: center; justify-content: center; color: #7c3aed;">
                        <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>

                {{-- Kartu 2: Anggota Terdaftar --}}
                <div class="panel-dash-timbul stat-card-dash"
                    style="padding: 1.25rem 1.35rem; display: flex; align-items: center; justify-content: space-between; border-left: 4px solid #09080f;">
                    <div>
                        <span
                            style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #71717a;">Anggota
                            Aktif</span>
                        <h3 style="font-size: 1.85rem; font-weight: 800; color: #09080f; margin: 0.25rem 0 0 0;">
                            {{ $totalMembers }}</h3>
                        <span style="font-size: 0.75rem; color: #52525b; font-weight: 500;">Pengguna
                            terverifikasi</span>
                    </div>
                    <div
                        style="width: 3rem; height: 3rem; border-radius: 0.75rem; background-color: #09080f; display: flex; align-items: center; justify-content: center; color: #c4b5fd;">
                        <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>

                {{-- Kartu 3: Sedang Dipinjam --}}
                <div class="panel-dash-timbul stat-card-dash"
                    style="padding: 1.25rem 1.35rem; display: flex; align-items: center; justify-content: space-between; border-left: 4px solid #d97706;">
                    <div>
                        <span
                            style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #71717a;">Sedang
                            Dipinjam</span>
                        <h3 style="font-size: 1.85rem; font-weight: 800; color: #d97706; margin: 0.25rem 0 0 0;">
                            {{ $activeLoans }}</h3>
                        <span style="font-size: 0.75rem; color: #b45309; font-weight: 600;">Buku di tangan
                            anggota</span>
                    </div>
                    <div
                        style="width: 3rem; height: 3rem; border-radius: 0.75rem; background-color: #fef3c7; display: flex; align-items: center; justify-content: center; color: #b45309;">
                        <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>

                {{-- Kartu 4: Terlambat Pengembalian --}}
                <div class="panel-dash-timbul stat-card-dash"
                    style="padding: 1.25rem 1.35rem; display: flex; align-items: center; justify-content: space-between; border-left: 4px solid #dc2626;">
                    <div>
                        <span
                            style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #71717a;">Terlambat
                            Kembali</span>
                        <h3 style="font-size: 1.85rem; font-weight: 800; color: #dc2626; margin: 0.25rem 0 0 0;">
                            {{ $overdueLoans }}</h3>
                        <span style="font-size: 0.75rem; color: #dc2626; font-weight: 700;">Perlu tindakan
                            penagihan</span>
                    </div>
                    <div
                        style="width: 3rem; height: 3rem; border-radius: 0.75rem; background-color: #fee2e2; display: flex; align-items: center; justify-content: center; color: #b91c1c;">
                        <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

            </div>

            {{-- TABEL AKTIVITAS PEMINJAMAN TERBARU --}}
            <div class="panel-dash-timbul" style="overflow: hidden;">
                <div
                    style="padding: 1.25rem 1.35rem; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 800; color: #09080f; margin: 0;">Peminjaman Terbaru
                        </h3>
                        <span style="font-size: 0.78rem; color: #52525b;">5 transaksi terakhir yang tercatat di
                            sistem</span>
                    </div>
                    <a href="{{ route('admin.loans.index') }}"
                        style="background-color: #f3e8ff; color: #6d28d9; border: 1px solid #ddd6fe; padding: 0.45rem 0.9rem; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 700; text-decoration: none;">
                        Buka Semua Transaksi &rarr;
                    </a>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                        <thead>
                            <tr
                                style="background-color: #09080f; border-bottom: 2px solid #7c3aed; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: #ffffff;">
                                <th style="padding: 0.9rem 1rem;">Anggota</th>
                                <th style="padding: 0.9rem 1rem;">Judul Buku</th>
                                <th style="padding: 0.9rem 1rem;">Tgl Pinjam</th>
                                <th style="padding: 0.9rem 1rem;">Batas Kembali</th>
                                <th style="padding: 0.9rem 1rem;">Status</th>
                            </tr>
                        </thead>
                        <tbody style="color: #27272a;">
                            @forelse ($recentLoans as $loan)
                                <tr class="row-hover" style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.9rem 1rem; font-weight: 700; color: #09080f;">
                                        {{ $loan->user->name ?? '-' }}
                                        @if (isset($loan->user->member_code))
                                            <span
                                                style="display: block; font-size: 0.72rem; color: #7c3aed; font-family: monospace; font-weight: 600;">{{ $loan->user->member_code }}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 0.9rem 1rem; color: #27272a; font-weight: 600;">
                                        {{ $loan->book->title ?? '-' }}
                                    </td>
                                    <td style="padding: 0.9rem 1rem; color: #52525b; font-size: 0.8rem;">
                                        {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td
                                        style="padding: 0.9rem 1rem; color: #09080f; font-size: 0.8rem; font-weight: 700;">
                                        {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        style="padding: 3rem 1rem; text-align: center; color: #71717a; font-weight: 600;">
                                        Belum ada data riwayat peminjaman terbaru.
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
