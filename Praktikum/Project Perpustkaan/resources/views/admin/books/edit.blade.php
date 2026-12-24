<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <span
                style="width: 5px; height: 1.5rem; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
            <h2 style="color: #09080f; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.01em; margin: 0;">
                {{ __('Edit Data Buku: ') . $book->title }}
            </h2>
        </div>
    </x-slot>

    <style>
        header.bg-white,
        header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .form-card-timbul {
            background-color: #ffffff;
            border-radius: 1.1rem;
            border: 1px solid #e5e7eb;
            border-top: 3px solid #7c3aed;
            box-shadow: 0 12px 30px -6px rgba(9, 8, 15, 0.08), 0 4px 12px -2px rgba(0, 0, 0, 0.04);
        }

        .input-elegan {
            width: 100%;
            padding: 0.6rem 0.85rem;
            border-radius: 0.55rem;
            border: 1.5px solid #09080f;
            background-color: #ffffff;
            color: #09080f;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-elegan:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
        }
    </style>

    <div style="background-color: #ffffff; min-height: calc(100vh - 65px); padding: 2.25rem 1rem; color: #09080f;">
        <div style="max-width: 896px; margin: 0 auto;">
            <div class="form-card-timbul" style="padding: 2rem;">

                @if ($errors->any())
                    <div
                        style="background-color: #fef2f2; color: #991b1b; border: 1.5px solid #ef4444; padding: 0.85rem 1.1rem; border-radius: 0.65rem; font-size: 0.875rem; margin-bottom: 1.5rem;">
                        <ul style="list-style-type: disc; list-style-position: inside; margin: 0; padding: 0;">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data"
                    style="display: flex; flex-direction: column; gap: 1.15rem;">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title"
                            style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                            Judul Buku
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}"
                            required class="input-elegan">
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                        <div>
                            <label for="category_id"
                                style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                                Kategori
                            </label>
                            <select name="category_id" id="category_id" required class="input-elegan">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="isbn"
                                style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                                ISBN
                            </label>
                            <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}"
                                required class="input-elegan">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                        <div>
                            <label for="author"
                                style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                                Penulis
                            </label>
                            <input type="text" name="author" id="author"
                                value="{{ old('author', $book->author) }}" required class="input-elegan">
                        </div>

                        <div>
                            <label for="publisher"
                                style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                                Penerbit
                            </label>
                            <input type="text" name="publisher" id="publisher"
                                value="{{ old('publisher', $book->publisher) }}" required class="input-elegan">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                        <div>
                            <label for="year"
                                style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                                Tahun Terbit
                            </label>
                            <input type="number" name="year" id="year" value="{{ old('year', $book->year) }}"
                                required min="1900" max="{{ date('Y') + 1 }}" class="input-elegan">
                        </div>

                        <div>
                            <label for="stock"
                                style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                                Jumlah Stok
                            </label>
                            <input type="number" name="stock" id="stock"
                                value="{{ old('stock', $book->stock) }}" required min="0" class="input-elegan">
                        </div>

                        <div>
                            <label for="cover"
                                style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                                Ganti Cover
                            </label>
                            <input type="file" name="cover" id="cover" accept="image/*"
                                style="width: 100%; font-size: 0.78rem; color: #3f3f46; padding: 0.35rem; border: 1.5px dashed #7c3aed; border-radius: 0.55rem; background-color: #faf8ff;"
                                class="file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-purple-600 file:text-white">
                            @if ($book->cover)
                                <span
                                    style="font-size: 0.72rem; color: #7c3aed; font-weight: 600; margin-top: 0.3rem; display: block;">
                                    &bull; Cover saat ini tersimpan
                                </span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label for="description"
                            style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.4rem;">
                            Deskripsi Singkat / Sinopsis
                        </label>
                        <textarea name="description" id="description" rows="3" class="input-elegan">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div
                        style="display: flex; justify-content: flex-end; align-items: center; gap: 0.75rem; padding-top: 1.25rem; border-top: 1px solid #f3f4f6;">
                        {{-- Tombol Batal --}}
                        <a href="{{ route('admin.books.index') }}"
                            style="background-color: #09080f !important; color: #ffffff !important; padding: 0.55rem 1.35rem; border-radius: 0.55rem; font-size: 0.875rem; font-weight: 600; text-decoration: none; display: inline-block;">
                            Batal
                        </a>

                        {{-- Tombol Perbarui Buku --}}
                        <button type="submit"
                            style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.55rem 1.6rem; border-radius: 0.55rem; font-size: 0.875rem; font-weight: 700; border: none; cursor: pointer; display: inline-block; box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);">
                            Perbarui Buku
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
