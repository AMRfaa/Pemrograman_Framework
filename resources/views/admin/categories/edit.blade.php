<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <span style="width: 5px; height: 1.5rem; background-color: #7c3aed; border-radius: 9999px; display: inline-block;"></span>
            <h2 style="color: #09080f; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.01em; margin: 0;">
                {{ __('Edit Kategori: ') . $category->name }}
            </h2>
        </div>
    </x-slot>

    <style>
        header.bg-white, header {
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
            padding: 0.65rem 0.9rem;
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
        <div style="max-width: 672px; margin: 0 auto;">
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

                <form action="{{ route('admin.categories.update', $category) }}" method="POST"
                    style="display: flex; flex-direction: column; gap: 1.25rem;">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name"
                            style="display: block; font-size: 0.85rem; font-weight: 700; color: #09080f; margin-bottom: 0.45rem;">
                            Nama Kategori
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                            required class="input-elegan">
                    </div>

                    <div
                        style="display: flex; justify-content: flex-end; align-items: center; gap: 0.75rem; padding-top: 1.25rem; border-top: 1px solid #f3f4f6;">
                        {{-- Tombol Batal --}}
                        <a href="{{ route('admin.categories.index') }}"
                            style="background-color: #09080f !important; color: #ffffff !important; padding: 0.55rem 1.35rem; border-radius: 0.55rem; font-size: 0.875rem; font-weight: 600; text-decoration: none; display: inline-block;">
                            Batal
                        </a>

                        {{-- Tombol Perbarui Kategori --}}
                        <button type="submit"
                            style="background-color: #7c3aed !important; color: #ffffff !important; padding: 0.55rem 1.6rem; border-radius: 0.55rem; font-size: 0.875rem; font-weight: 700; border: none; cursor: pointer; box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);">
                            Perbarui Kategori
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>