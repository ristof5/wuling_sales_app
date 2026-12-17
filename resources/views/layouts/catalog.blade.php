<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Wuling Sales Catalog'))</title>
    <meta name="description" content="@yield('meta_description', 'Katalog digital resmi dealer Wuling Motors — jelajahi model EV, Hybrid, SUV, dan MPV beserta varian, harga OTR, warna, dan spesifikasi lengkap.')">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            }
            .no-scrollbar::-webkit-scrollbar { display: none; }
            .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        </style>
    @endif
</head>
<body class="bg-[#F5F6F8] text-[#111827] font-sans antialiased overflow-x-hidden min-h-screen flex flex-col">
    <header class="bg-white/95 backdrop-blur border-b border-[#E2E8F0] sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-14 md:h-16 flex items-center justify-between gap-3">
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2.5 min-h-[44px]">
                    <span class="inline-block w-1.5 h-6 rounded-full bg-[#D90429]" aria-hidden="true"></span>
                    <span class="text-base md:text-lg font-bold tracking-tight text-[#111827]">WULING</span>
                    <span class="hidden sm:inline-block text-xs font-medium text-[#6B7280] border-l border-[#E2E8F0] pl-2.5">Sales Catalog</span>
                </a>

                <div class="flex items-center gap-2">
                    <form action="{{ route('catalog.index') }}" method="GET" class="hidden md:flex items-center gap-2">
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <div class="relative">
                            <input
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari model Wuling..."
                                class="w-64 h-10 pl-3.5 pr-9 text-sm rounded-lg border border-[#E2E8F0] bg-[#F5F6F8] text-[#111827] placeholder-[#6B7280] focus:outline-none focus:border-[#121417] focus:bg-white transition"
                            >
                            <button type="submit" aria-label="Cari" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#6B7280] hover:text-[#111827]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.05 6.05a7.5 7.5 0 0 0 10.6 10.6Z" />
                                </svg>
                            </button>
                        </div>
                    </form>

                    <button
                        type="button"
                        id="mobile-search-toggle"
                        aria-expanded="false"
                        aria-controls="mobile-search-panel"
                        aria-label="Buka pencarian"
                        class="md:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-lg border border-[#E2E8F0] text-[#111827] hover:bg-[#EEF0F3] transition"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.05 6.05a7.5 7.5 0 0 0 10.6 10.6Z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobile-search-panel" class="{{ request('q') ? '' : 'hidden' }} md:hidden pb-3">
                <form action="{{ route('catalog.index') }}" method="GET" class="flex items-center gap-2">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari model mobil Wuling..."
                        class="flex-1 min-w-0 min-h-[44px] px-3.5 text-sm rounded-lg border border-[#E2E8F0] bg-[#F5F6F8] text-[#111827] placeholder-[#6B7280] focus:outline-none focus:border-[#121417] focus:bg-white"
                    >
                    <button
                        type="submit"
                        class="min-h-[44px] px-4 rounded-lg bg-[#121417] text-white text-sm font-medium shrink-0"
                    >
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-[#121417] text-[#F9FAFB] mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-block w-1.5 h-5 rounded-full bg-[#D90429]" aria-hidden="true"></span>
                    <span class="font-bold tracking-tight">WULING</span>
                    <span class="text-xs text-[#9CA3AF]">Digital Sales Catalog</span>
                </div>
                <p class="text-xs text-[#9CA3AF] mt-1.5">Informasi harga OTR dapat berubah sewaktu-waktu sesuai wilayah &amp; promo dealer.</p>
            </div>

            <div class="flex items-center gap-4 text-xs text-[#9CA3AF]">
                <a href="{{ route('catalog.index') }}" class="hover:text-white transition">Katalog</a>
                <a href="{{ url('/admin') }}" class="hover:text-white transition">Portal Sales</a>
            </div>
        </div>
    </footer>

    <x-whatsapp-bubble />

    <script>
        (function () {
            const toggleButton = document.getElementById('mobile-search-toggle');
            const searchPanel = document.getElementById('mobile-search-panel');

            if (toggleButton && searchPanel) {
                toggleButton.addEventListener('click', function () {
                    const isHidden = searchPanel.classList.toggle('hidden');
                    toggleButton.setAttribute('aria-expanded', String(!isHidden));
                    if (!isHidden) {
                        const input = searchPanel.querySelector('input[type="search"]');
                        if (input) {
                            input.focus();
                        }
                    }
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
