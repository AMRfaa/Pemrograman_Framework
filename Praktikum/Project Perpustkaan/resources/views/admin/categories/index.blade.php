<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <span
                    style="width: 5px; height: 2.25rem; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
                <div>
                    <h2
                        style="color: #09080f; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.01em; margin: 0;">
                        {{ __('Kelola Kategori Buku') }}
                    </h2>
                    <p style="font-size: 0.8rem; color: #52525b; margin: 0.2rem 0 0 0;">
                        Daftar klasifikasi bidang dan jenis koleksi pustaka.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.categories.create') }}"
                style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.55rem 1.15rem; border-radius: 0.55rem; font-size: 0.875rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem; box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);">
                <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kategori
            </a>
        </div>
    </x-slot>

    <style>
        header.bg-white,
        header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .panel-cat-timbul {
            background-color: #ffffff;
            border-radius: 1rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 25px -5px rgba(9, 8, 15, 0.08), 0 4px 10px -2px rgba(0, 0, 0, 0.04);
        }

        .row-hover:hover {
            background-color: #faf8ff;
        }
    </style>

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

            {{-- Filter Pencarian (Border Gelap Tegas) --}}
            <div
                style="background-color: #ffffff; padding: 1.25rem; border-radius: 1rem; border: 1.5px solid #d1d5db; margin-bottom: 1.75rem; box-shadow: 0 10px 25px -5px rgba(9, 8, 15, 0.1);">
                <form method="GET" action="{{ route('admin.categories.index') }}"
                    style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama kategori..."
                        style="flex: 1; min-width: 240px; padding: 0.65rem 0.95rem; border-radius: 0.6rem; border: 1.5px solid #09080f; background-color: #ffffff; color: #09080f; font-size: 0.875rem; outline: none;">
                    <button type="submit"
                        style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.65rem 1.4rem; border-radius: 0.6rem; font-weight: 700; font-size: 0.875rem; border: none; cursor: pointer; box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);">
                        Cari
                    </button>
                    <a href="{{ route('admin.categories.index') }}"
                        style="background-color: #09080f !important; color: #ffffff !important; padding: 0.65rem 1.15rem; border-radius: 0.6rem; font-size: 0.875rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center;">
                        Reset
                    </a>
                </form>
            </div>

            {{-- Tabel Kategori --}}
            <div class="panel-cat-timbul" style="overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                        <thead>
                            <tr
                                style="background-color: #09080f; border-bottom: 2px solid #7c3aed; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: #ffffff;">
                                <th style="padding: 0.95rem 1rem; width: 60px;">No</th>
                                <th style="padding: 0.95rem 1rem;">Nama Kategori</th>
                                <th style="padding: 0.95rem 1rem;">Slug URL</th>
                                <th style="padding: 0.95rem 1rem;">Jumlah Judul Buku</th>
                                <th style="padding: 0.95rem 1rem; text-align: center; width: 175px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody style="color: #27272a;">
                            @forelse ($categories as $index => $cat)
                                <tr class="row-hover" style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.95rem 1rem; color: #71717a; font-weight: 600;">
                                        {{ $categories->firstItem() + $index }}
                                    </td>
                                    <td style="padding: 0.95rem 1rem; font-weight: 800; color: #09080f;">
                                        {{ $cat->name }}
                                    </td>
                                    <td
                                        style="padding: 0.95rem 1rem; font-family: monospace; font-size: 0.78rem; font-weight: 600; color: #7c3aed;">
                                        {{ $cat->slug }}
                                    </td>
                                    <td style="padding: 0.95rem 1rem;">
                                        <span
                                            style="background-color: #f3e8ff; color: #6d28d9; border: 1px solid #ddd6fe; padding: 0.22rem 0.7rem; border-radius: 9999px; font-size: 0.73rem; font-weight: 700;">
                                            {{ $cat->books_count }} judul
                                        </span>
                                    </td>
                                    <td style="padding: 0.95rem 1rem; text-align: center;">
                                        <div style="display: inline-flex; gap: 0.4rem;">
                                            <a href="{{ route('admin.categories.edit', $cat) }}"
                                                style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.38rem 0.75rem; border-radius: 0.4rem; font-size: 0.75rem; font-weight: 600; text-decoration: none;">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST"
                                                onsubmit="return confirm('Hapus kategori ini?')" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background-color: #dc2626 !important; color: #ffffff !important; padding: 0.38rem 0.75rem; border-radius: 0.4rem; font-size: 0.75rem; font-weight: 600; border: none; cursor: pointer;">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        style="padding: 3.5rem 1rem; text-align: center; color: #71717a; font-weight: 600;">
                                        Belum ada data kategori yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="padding: 1rem; border-top: 1px solid #f3f4f6;">
                    {{ $categories->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
