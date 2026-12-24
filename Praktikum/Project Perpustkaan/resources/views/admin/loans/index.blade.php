<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <span
                style="width: 5px; height: 2.25rem; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
            <div>
                <h2 style="color: #09080f; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.01em; margin: 0;">
                    {{ __('Transaksi Sirkulasi Peminjaman & Pengembalian') }}
                </h2>
                <p style="font-size: 0.8rem; color: #52525b; margin: 0.2rem 0 0 0;">
                    Pencatatan sirkulasi peminjaman, batas jatuh tempo, dan kalkulasi denda otomatis.
                </p>
            </div>
        </div>
    </x-slot>

    <style>
        header.bg-white,
        header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .panel-loan-timbul {
            background-color: #ffffff;
            border-radius: 1rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 25px -5px rgba(9, 8, 15, 0.08), 0 4px 10px -2px rgba(0, 0, 0, 0.04);
        }

        .select-elegan {
            width: 100%;
            padding: 0.65rem 0.9rem;
            border-radius: 0.6rem;
            border: 1.5px solid #09080f;
            background-color: #ffffff;
            color: #09080f;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .select-elegan:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
        }

        .row-hover:hover {
            background-color: #faf8ff;
        }
    </style>

    {{-- Latar Belakang Utama Putih Bersih --}}
    <div style="background-color: #ffffff; min-height: calc(100vh - 65px); padding: 2.25rem 1rem; color: #09080f;">
        <div style="max-width: 1280px; margin: 0 auto;">

            @if (session('success'))
                <div
                    style="background-color: #ecfdf5; color: #065f46; border: 1.5px solid #10b981; padding: 0.85rem 1.1rem; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 600; margin-bottom: 1.5rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    style="background-color: #fef2f2; color: #991b1b; border: 1.5px solid #ef4444; padding: 0.85rem 1.1rem; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 600; margin-bottom: 1.5rem;">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form Catat Peminjaman Baru --}}
            <div
                style="background-color: #ffffff; padding: 1.5rem; border-radius: 1rem; border: 1.5px solid #d1d5db;  border-top: 3px solid #7c3aed; margin-bottom: 2rem; box-shadow: 0 10px 25px -5px rgba(9, 8, 15, 0.1);">
                <h3
                    style="font-size: 1rem; font-weight: 800; color: #09080f; margin: 0 0 1.1rem 0; display: flex; align-items: center; gap: 0.5rem;">
                    <span
                        style="width: 7px; height: 7px; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
                    Catat Transaksi Peminjaman Baru
                </h3>

                <form action="{{ route('admin.loans.store') }}" method="POST"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; align-items: flex-end;">
                    @csrf
                    <div>
                        <label for="user_id"
                            style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #09080f; margin-bottom: 0.4rem;">
                            Pilih Anggota
                        </label>
                        <select name="user_id" id="user_id" required class="select-elegan"
                            style="border: 1.5px solid #d1d5db;">
                            <option value="">-- Pilih Anggota --</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}">
                                    {{ $member->member_code ? '[' . $member->member_code . '] ' : '' }}{{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="book_id"
                            style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #09080f; margin-bottom: 0.4rem;">
                            Pilih Buku (Stok Tersedia)
                        </label>
                        <select name="book_id" id="book_id" required class="select-elegan"
                            style="border: 1.5px solid #d1d5db;">
                            <option value="">-- Pilih Buku --</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}">
                                    {{ $book->title }} (Sisa Stok: {{ $book->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <button type="submit"
                            style="background-color: #7c3aed !important; color: #ffffff !important; width: 100%; padding: 0.68rem 1.2rem; border-radius: 0.6rem; font-weight: 700; font-size: 0.875rem; border: none; cursor: pointer; box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);">
                            + Simpan Peminjaman
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tabel Riwayat Sirkulasi --}}
            <div class="panel-loan-timbul" style="overflow: hidden;">
                <div
                    style="padding: 1.25rem 1.35rem; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                    <h3 style="font-size: 1.05rem; font-weight: 800; color: #09080f; margin: 0;">
                        Riwayat Seluruh Peminjaman
                    </h3>

                    {{-- Filter Status Cepat --}}
                    <div style="display: flex; gap: 0.45rem; flex-wrap: wrap;">
                        <a href="{{ route('admin.loans.index') }}"
                            style="background-color: {{ !request('status') ? '#7c3aed' : '#f3f4f6' }} !important; color: {{ !request('status') ? '#ffffff' : '#09080f' }} !important; padding: 0.4rem 0.85rem; border-radius: 0.45rem; font-size: 0.75rem; font-weight: 700; text-decoration: none;">
                            Semua
                        </a>
                        <a href="{{ route('admin.loans.index', ['status' => 'dipinjam']) }}"
                            style="background-color: {{ request('status') === 'dipinjam' ? '#09080f' : '#f3f4f6' }} !important; color: {{ request('status') === 'dipinjam' ? '#ffffff' : '#09080f' }} !important; padding: 0.4rem 0.85rem; border-radius: 0.45rem; font-size: 0.75rem; font-weight: 700; text-decoration: none;">
                            Dipinjam
                        </a>
                        <a href="{{ route('admin.loans.index', ['status' => 'dikembalikan']) }}"
                            style="background-color: {{ request('status') === 'dikembalikan' ? '#059669' : '#f3f4f6' }} !important; color: {{ request('status') === 'dikembalikan' ? '#ffffff' : '#09080f' }} !important; padding: 0.4rem 0.85rem; border-radius: 0.45rem; font-size: 0.75rem; font-weight: 700; text-decoration: none;">
                            Dikembalikan
                        </a>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                        <thead>
                            <tr
                                style="background-color: #09080f; border-bottom: 2px solid #7c3aed; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: #ffffff;">
                                <th style="padding: 0.95rem 1rem;">Anggota</th>
                                <th style="padding: 0.95rem 1rem;">Judul Buku</th>
                                <th style="padding: 0.95rem 1rem;">Tgl Pinjam</th>
                                <th style="padding: 0.95rem 1rem;">Batas Kembali</th>
                                <th style="padding: 0.95rem 1rem;">Tgl Kembali</th>
                                <th style="padding: 0.95rem 1rem;">Status</th>
                                <th style="padding: 0.95rem 1rem;">Denda</th>
                                <th style="padding: 0.95rem 1rem; text-align: center; width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody style="color: #27272a;">
                            @forelse ($loans as $loan)
                                <tr class="row-hover" style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.9rem 1rem; font-weight: 700; color: #09080f;">
                                        {{ $loan->user->name ?? '-' }}
                                        @if (isset($loan->user->member_code))
                                            <span
                                                style="display: block; font-size: 0.72rem; color: #7c3aed; font-family: monospace; font-weight: 600;">{{ $loan->user->member_code }}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 0.9rem 1rem; font-weight: 600; color: #27272a;">
                                        {{ $loan->book->title ?? '-' }}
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
                                        style="padding: 0.9rem 1rem; font-family: monospace; font-weight: 700; color: {{ $loan->fine > 0 ? '#dc2626' : '#52525b' }};">
                                        Rp {{ number_format($loan->fine, 0, ',', '.') }}
                                    </td>
                                    <td style="padding: 0.9rem 1rem; text-align: center;">
                                        @if ($loan->status === 'dipinjam')
                                            <form action="{{ route('admin.loans.return', $loan) }}" method="POST"
                                                onsubmit="return confirm('Kembalikan buku ini? Stok fisik buku akan otomatis bertambah.')"
                                                style="margin: 0;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    style="background-color: #09080f !important; color: #ffffff !important; padding: 0.4rem 0.85rem; border-radius: 0.45rem; font-size: 0.75rem; font-weight: 700; border: none; cursor: pointer; box-shadow: 0 3px 8px rgba(9, 8, 15, 0.2);">
                                                    Kembalikan
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8"
                                        style="padding: 3.5rem 1rem; text-align: center; color: #71717a; font-weight: 600;">
                                        Belum ada transaksi peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="padding: 1rem; border-top: 1px solid #f3f4f6;">
                    {{ $loans->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
