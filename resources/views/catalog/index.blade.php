@extends('layouts.catalog')

@section('title', 'Wuling Motors — Official Sales Catalog')

@section('content')
    @if ($selectedCategory === '' && $searchQuery === '')
        <section class="bg-gradient-to-br from-[#121417] to-[#1C2026] text-[#F9FAFB]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-[#F9FAFB] border border-white/10">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D90429]" aria-hidden="true"></span>
                        Official Sales Catalog
                    </span>

                    <h1 class="text-2xl md:text-4xl lg:text-5xl font-bold leading-[1.2] tracking-tight text-[#F9FAFB]">
                        Temukan Mobil Wuling Terbaik untuk Setiap Perjalanan
                    </h1>

                    <p class="text-sm md:text-base text-[#9CA3AF] leading-relaxed max-w-2xl">
                        Bandingkan line-up EV, Hybrid, SUV, dan MPV lengkap dengan harga OTR terbaru, pilihan warna, spesifikasi teknis, serta estimasi simulasi kredit.
                    </p>

                    <div class="pt-1 flex flex-col sm:flex-row gap-3">
                        <a
                            href="#katalog-unit"
                            class="w-full sm:w-auto min-h-[44px] px-6 rounded-lg bg-[#D90429] hover:bg-[#B80322] text-white text-sm font-semibold inline-flex items-center justify-center transition"
                        >
                            Jelajahi Line-Up
                        </a>
                        @if ($featuredCar)
                            <a
                                href="{{ route('catalog.show', $featuredCar) }}"
                                class="w-full sm:w-auto min-h-[44px] px-6 rounded-lg border border-white/20 hover:border-white/40 text-[#F9FAFB] text-sm font-medium inline-flex items-center justify-center transition"
                            >
                                Lihat {{ $featuredCar->name }}
                            </a>
                        @endif
                    </div>
                </div>

                @if ($featuredCar)
                    <div class="lg:col-span-5">
                        <a href="{{ route('catalog.show', $featuredCar) }}" class="block group rounded-xl bg-[#1C2026] border border-white/10 overflow-hidden hover:border-white/25 transition">
                            <div class="aspect-[16/10] bg-[#121417] relative overflow-hidden">
                                @if ($featuredCar->primaryImage)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($featuredCar->primaryImage->image_path) }}"
                                        alt="{{ $featuredCar->name }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-[#9CA3AF] px-6 text-center">
                                        <svg class="w-10 h-10 mb-2 opacity-60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                        </svg>
                                        <span class="text-xs">Unit Unggulan • {{ $featuredCar->category }}</span>
                                    </div>
                                @endif
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-medium {{ $featuredCar->powertrainBadgeClasses() }}">
                                    {{ $featuredCar->category }}
                                </span>
                            </div>
                            <div class="p-4 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[#F9FAFB] truncate">{{ $featuredCar->name }}</p>
                                    <p class="text-xs text-[#9CA3AF] truncate">{{ $featuredCar->tagline }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-[11px] text-[#9CA3AF]">Mulai dari</p>
                                    <p class="text-sm font-bold tabular-nums text-[#F9FAFB]">
                                        {{ \App\Models\CarModel::formatRupiah($featuredCar->starting_price) }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif
            </div>
        </div>
        </section>
    @endif

    <section id="katalog-unit" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 md:pt-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h2 class="text-xl md:text-2xl font-semibold text-[#111827]">Katalog Kendaraan</h2>
                <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
                    Menampilkan {{ $cars->count() }} model tersedia
                    @if ($selectedCategory !== '')
                        pada kategori <span class="font-medium text-[#111827]">{{ $selectedCategory }}</span>
                    @endif
                    @if ($searchQuery !== '')
                        untuk pencarian "<span class="font-medium text-[#111827]">{{ $searchQuery }}</span>"
                    @endif
                </p>
            </div>

            @if ($selectedCategory !== '' || $searchQuery !== '')
                <a href="{{ route('catalog.index') }}" class="text-xs font-medium text-[#D90429] hover:underline self-start sm:self-auto">
                    Reset Filter
                </a>
            @endif
        </div>

        <nav aria-label="Filter kategori kendaraan" class="flex gap-2 overflow-x-auto pb-3 mb-5 no-scrollbar">
            @foreach ($categories as $value => $label)
                @php
                    $isActive = $selectedCategory === $value;
                    $url = route('catalog.index', array_filter([
                        'category' => $value !== '' ? $value : null,
                        'q' => $searchQuery !== '' ? $searchQuery : null,
                    ]));
                @endphp
                <a
                    href="{{ $url }}"
                    class="min-h-[44px] px-4 rounded-full text-sm font-medium shrink-0 inline-flex items-center justify-center transition border {{ $isActive ? 'bg-[#121417] text-white border-[#121417]' : 'bg-white text-[#4B5563] border-[#E2E8F0] hover:border-[#CBD5E1]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        @if ($cars->isEmpty())
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-8 text-center">
                <p class="text-base font-semibold text-[#111827]">Model tidak ditemukan</p>
                <p class="text-sm text-[#6B7280] mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a
                    href="{{ route('catalog.index') }}"
                    class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg bg-[#121417] text-white text-sm font-medium"
                >
                    Lihat Semua Mobil
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach ($cars as $car)
                    @php
                        $highlights = $car->keyHighlights();
                        $visibleColors = $car->colors->take(5);
                        $extraColorCount = max(0, $car->colors->count() - 5);
                    @endphp
                    <article class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm hover:shadow-md hover:border-[#CBD5E1] transition flex flex-col">
                        <a href="{{ route('catalog.show', $car) }}" class="block aspect-[16/10] bg-[#EEF0F3] overflow-hidden rounded-t-xl relative">
                            @if ($car->primaryImage)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($car->primaryImage->image_path) }}"
                                    alt="{{ $car->name }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover hover:scale-[1.02] transition duration-300"
                                >
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-[#6B7280] px-4 text-center">
                                    <svg class="w-10 h-10 mb-1.5 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                    </svg>
                                    <span class="text-xs font-medium">Foto belum diunggah</span>
                                </div>
                            @endif

                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-medium {{ $car->powertrainBadgeClasses() }}">
                                {{ $car->category }}
                            </span>
                        </a>

                        <div class="p-4 md:p-5 flex-1 flex flex-col">
                            <div>
                                <h3 class="text-lg font-semibold text-[#111827] leading-[1.3]">
                                    <a href="{{ route('catalog.show', $car) }}" class="hover:text-[#D90429] transition">
                                        {{ $car->name }}
                                    </a>
                                </h3>
                                <p class="line-clamp-1 text-xs text-[#6B7280] mt-1">
                                    {{ $car->tagline ?: 'Katalog resmi Wuling Motors' }}
                                </p>
                            </div>

                            <div class="mt-3">
                                <span class="block text-xs text-[#6B7280]">Mulai dari</span>
                                <span class="text-base md:text-lg font-bold tabular-nums text-[#111827]">
                                    {{ \App\Models\CarModel::formatRupiah($car->starting_price) }}
                                </span>
                            </div>

                            <div class="mt-3 py-2.5 border-y border-[#E2E8F0] text-xs text-[#4B5563] flex flex-wrap items-center gap-x-2 gap-y-1">
                                @foreach ($highlights as $index => $highlight)
                                    @if ($index > 0)
                                        <span class="text-[#CBD5E1]" aria-hidden="true">&bull;</span>
                                    @endif
                                    <span>{{ $highlight }}</span>
                                @endforeach
                            </div>

                            @if ($car->colors->isNotEmpty())
                                <div class="mt-3 flex items-center gap-1.5" aria-label="Pilihan warna">
                                    @foreach ($visibleColors as $color)
                                        <span
                                            title="{{ $color->color_name }}"
                                            class="w-4 h-4 rounded-full border border-[#CBD5E1] shrink-0"
                                            style="background-color: {{ $color->hex_code }};"
                                        ></span>
                                    @endforeach
                                    @if ($extraColorCount > 0)
                                        <span class="text-xs font-medium text-[#6B7280] ml-0.5">+{{ $extraColorCount }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-auto pt-4">
                                <a
                                    href="{{ route('catalog.show', $car) }}"
                                    class="w-full min-h-[44px] rounded-lg border border-[#121417] text-[#111827] hover:bg-[#121417] hover:text-white text-sm font-semibold inline-flex items-center justify-center transition"
                                >
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
