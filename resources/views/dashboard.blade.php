<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Dashboard Petugas Perpustakaan') }}
                </h2>
                <p style="font-size: 0.8rem; color: #64748b; margin-top: 0.25rem;">
                    Ringkasan statistik sirkulasi dan aktivitas koleksi buku.
                </p>
            </div>
            
            {{-- Tombol Aksi Cepat --}}
            <div style="display: flex; gap: 0.5rem;">
                <a href="{{ route('admin.books.create') }}" 
                   style="background-color: #4f46e5 !important; color: #ffffff !important; padding: 0.45rem 0.9rem; border-radius: 0.375rem; font-size: 0.8rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                    + Tambah Buku
                </a>
                <a href="{{ route('admin.loans.index') }}" 
                   style="background-color: #059669 !important; color: #ffffff !important; padding: 0.45rem 0.9rem; border-radius: 0.375rem; font-size: 0.8rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                    + Catat Pinjam
                </a>
            </div>
        </div>
    </x-slot>

    <div style="padding: 2rem 1rem; max-width: 1280px; margin: 0 auto;">
        
        {{-- KARTU STATISTIK (4 Kolom Berjejer) --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
            
            {{-- Kartu 1: Total Judul & Stok --}}
            <div style="background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e2e8f0; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Total Judul Buku</span>
                    <h3 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin: 0.25rem 0 0 0;">{{ $totalBooks }}</h3>
                    <span style="font-size: 0.75rem; color: #059669; font-weight: 600;">Stok Fisik: {{ $totalStock }} eksemplar</span>
                </div>
                <div style="width: 3rem; height: 3rem; border-radius: 0.5rem; background-color: #e0e7ff; display: flex; align-items: center; justify-content: center; color: #4338ca;">
                    <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>

            {{-- Kartu 2: Anggota Terdaftar --}}
            <div style="background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e2e8f0; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Anggota Aktif</span>
                    <h3 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin: 0.25rem 0 0 0;">{{ $totalMembers }}</h3>
                    <span style="font-size: 0.75rem; color: #64748b;">Pengguna terverifikasi</span>
                </div>
                <div style="width: 3rem; height: 3rem; border-radius: 0.5rem; background-color: #f0fdf4; display: flex; align-items: center; justify-content: center; color: #15803d;">
                    <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>

            {{-- Kartu 3: Sedang Dipinjam --}}
            <div style="background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e2e8f0; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Sedang Dipinjam</span>
                    <h3 style="font-size: 1.85rem; font-weight: 800; color: #d97706; margin: 0.25rem 0 0 0;">{{ $activeLoans }}</h3>
                    <span style="font-size: 0.75rem; color: #d97706; font-weight: 500;">Buku di tangan anggota</span>
                </div>
                <div style="width: 3rem; height: 3rem; border-radius: 0.5rem; background-color: #fffbeb; display: flex; align-items: center; justify-content: center; color: #b45309;">
                    <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>

            {{-- Kartu 4: Terlambat Pengembalian --}}
            <div style="background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e2e8f0; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Terlambat Kembali</span>
                    <h3 style="font-size: 1.85rem; font-weight: 800; color: #dc2626; margin: 0.25rem 0 0 0;">{{ $overdueLoans }}</h3>
                    <span style="font-size: 0.75rem; color: #dc2626; font-weight: 600;">Perlu tindakan penagihan</span>
                </div>
                <div style="width: 3rem; height: 3rem; border-radius: 0.5rem; background-color: #fef2f2; display: flex; align-items: center; justify-content: center; color: #b91c1c;">
                    <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

        </div>

        {{-- TABEL AKTIVITAS PEMINJAMAN TERBARU --}}
        <div style="background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
            <div style="padding: 1.25rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Peminjaman Terbaru</h3>
                    <span style="font-size: 0.75rem; color: #64748b;">5 transaksi terakhir yang tercatat di sistem</span>
                </div>
                <a href="{{ route('admin.loans.index') }}" 
                   style="font-size: 0.8rem; font-weight: 600; color: #4f46e5; text-decoration: none;">
                    Buka Semua Transaksi &rarr;
                </a>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                    <thead>
                        <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">
                            <th style="padding: 0.75rem 1rem;">Anggota</th>
                            <th style="padding: 0.75rem 1rem;">Judul Buku</th>
                            <th style="padding: 0.75rem 1rem;">Tgl Pinjam</th>
                            <th style="padding: 0.75rem 1rem;">Batas Kembali</th>
                            <th style="padding: 0.75rem 1rem;">Status</th>
                        </tr>
                    </thead>
                    <tbody style="color: #334155;">
                        @forelse ($recentLoans as $loan)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 0.85rem 1rem; font-weight: 600; color: #0f172a;">
                                    {{ $loan->user->name ?? '-' }}
                                    @if(isset($loan->user->member_code))
                                        <span style="display: block; font-size: 0.7rem; color: #94a3b8; font-weight: normal;">{{ $loan->user->member_code }}</span>
                                    @endif
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #334155;">
                                    {{ $loan->book->title ?? '-' }}
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem;">
                                    {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem;">
                                    {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}
                                </td>
                                <td style="padding: 0.85rem 1rem;">
                                    @if ($loan->status === 'dikembalikan')
                                        <span style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600;">
                                            Dikembalikan
                                        </span>
                                    @elseif ($loan->status === 'terlambat' || (\Carbon\Carbon::parse($loan->due_date)->isPast() && $loan->status === 'dipinjam'))
                                        <span style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600;">
                                            Terlambat
                                        </span>
                                    @else
                                        <span style="background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600;">
                                            Dipinjam
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 2.5rem; text-align: center; color: #94a3b8;">
                                    Belum ada data riwayat peminjaman terbaru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>