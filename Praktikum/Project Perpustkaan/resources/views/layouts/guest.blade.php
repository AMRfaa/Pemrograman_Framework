<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIMPUS') }} - Layanan Perpustakaan</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="font-sans antialiased bg-[#f5f3ff] text-slate-900 min-h-screen flex flex-col items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Card Utama -->
        <div
            class="bg-[#120d1d] border border-purple-500/20 shadow-2xl shadow-purple-950/30 rounded-2xl overflow-hidden">
            <!-- Header Card (Logo SIMPUS) -->
            <div class="pt-8 pb-4 px-8 text-center">
                <a href="/" class="inline-flex items-center justify-center gap-2.5 group">
                    <div
                        class="w-10 h-10 rounded-xl bg-purple-600 flex items-center justify-center shadow-lg shadow-purple-600/40 group-hover:scale-105 transition">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-white">SIMPUS</span>
                </a>
            </div>

            <!-- Isi Form (Login / Register) -->
            <div class="px-8 pb-8">
                {{ $slot }}
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-500 mt-6">
            &copy; {{ date('Y') }} Sistem Informasi Manajemen Perpustakaan.
        </p>
    </div>

</body>

</html>
