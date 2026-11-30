@extends('layouts.catalog')

@section('title', "{$car->name} — Wuling Motors Sales Catalog")
@section('meta_description', $car->tagline ?: $car->description ?: "Detail spesifikasi, varian, warna, dan harga OTR {$car->name}.")

@section('content')
    @php
        $initialVariant = $variantsPayload[0] ?? null;
        $initialPrice = $initialVariant ? $initialVariant['price_otr'] : $car->starting_price;
        $initialColor = $colorsPayload[0] ?? null;
        $salesContactName = (string) config('services.sales_whatsapp.name', 'William Arios');
        $salesWhatsappNumber = preg_replace('/\D+/', '', (string) config('services.sales_whatsapp.number', '6282129618748')) ?: '';
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-6 pb-24 md:pb-12">
        <div class="mb-4">
            <a
                href="{{ route('catalog.index') }}"
                class="inline-flex items-center gap-2 min-h-[44px] text-sm font-medium text-[#4B5563] hover:text-[#111827] transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                Kembali ke Katalog
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            {{-- Left Column: Interactive Gallery --}}
            <div class="lg:col-span-7 space-y-3">
                <div
                    id="gallery-stage"
                    class="relative aspect-[16/10] bg-[#EEF0F3] rounded-xl border border-[#E2E8F0] overflow-hidden select-none"
                >
                    @if (count($imagesPayload) > 0)
                        <img
                            id="gallery-main-image"
                            src="{{ $imagesPayload[0]['url'] }}"
                            alt="{{ $imagesPayload[0]['caption'] }}"
                            class="w-full h-full object-cover transition duration-300"
                        >

                        <div class="absolute top-3 left-3 flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $car->powertrainBadgeClasses() }}">
                                {{ $car->category }}
                            </span>
                            <span
                                id="gallery-type-badge"
                                class="px-2.5 py-1 rounded-full text-xs font-medium bg-[#121417]/80 text-white capitalize"
                            >
                                {{ $imagesPayload[0]['type'] }}
                            </span>
                        </div>

                        <div
                            id="gallery-counter"
                            class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-medium tabular-nums bg-[#121417]/80 text-white"
                        >
                            1 / {{ count($imagesPayload) }}
                        </div>

                        <button
                            type="button"
                            id="gallery-prev"
                            aria-label="Foto sebelumnya"
                            class="absolute left-3 top-1/2 -translate-y-1/2 min-h-[44px] min-w-[44px] rounded-full bg-white/90 hover:bg-white text-[#111827] shadow-sm border border-[#E2E8F0] inline-flex items-center justify-center transition"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        <button
                            type="button"
                            id="gallery-next"
                            aria-label="Foto berikutnya"
                            class="absolute right-3 top-1/2 -translate-y-1/2 min-h-[44px] min-w-[44px] rounded-full bg-white/90 hover:bg-white text-[#111827] shadow-sm border border-[#E2E8F0] inline-flex items-center justify-center transition"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>

                        <div
                            id="gallery-caption"
                            class="absolute bottom-3 left-3 right-3 px-3 py-1.5 rounded-lg bg-[#121417]/75 text-white text-xs truncate"
                        >
                            {{ $imagesPayload[0]['caption'] }}
                        </div>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-[#6B7280] px-6 text-center">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium mb-3 {{ $car->powertrainBadgeClasses() }}">
                                {{ $car->category }}
                            </span>
                            <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                            <p class="text-sm font-medium text-[#111827]">Galeri foto {{ $car->name }} belum tersedia</p>
                            <p class="text-xs text-[#6B7280] mt-1">Foto unit dapat diunggah melalui panel admin sales.</p>
                        </div>
                    @endif
                </div>

                @if (count($imagesPayload) > 0)
                    <div class="flex items-center justify-between gap-2">
                        <p id="gallery-filter-note" class="text-xs text-[#6B7280]"></p>
                        <button
                            type="button"
                            id="gallery-show-all"
                            class="hidden text-xs font-medium text-[#D90429] hover:underline min-h-[44px] inline-flex items-center px-1"
                        >
                            Tampilkan semua foto
                        </button>
                    </div>

                    <div id="gallery-thumbnails" class="flex gap-2.5 overflow-x-auto pb-1 no-scrollbar"></div>
                @endif
            </div>

            {{-- Right Column: Price, Color Swatches, Variant Pills & Primary CTAs --}}
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-6 space-y-5">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $car->powertrainBadgeClasses() }}">
                                {{ $car->category }}
                            </span>
                            @if ($car->variants->isNotEmpty())
                                <span class="text-xs text-[#6B7280]">{{ $car->variants->count() }} Varian Tersedia</span>
                            @endif
                        </div>

                        <h1 class="text-2xl md:text-3xl font-bold text-[#111827] tracking-tight leading-tight">
                            {{ $car->name }}
                        </h1>

                        @if ($car->tagline)
                            <p class="text-sm text-[#4B5563] mt-1">{{ $car->tagline }}</p>
                        @endif
                    </div>

                    <div class="p-4 rounded-xl bg-[#F5F6F8] border border-[#E2E8F0]">
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-xs font-medium text-[#6B7280]">Harga OTR</span>
                            <span id="active-variant-badge" class="text-xs font-medium text-[#4B5563]">
                                {{ $initialVariant['name'] ?? 'Mulai dari' }}
                            </span>
                        </div>
                        <p id="active-price-display" class="text-xl md:text-2xl font-bold tabular-nums text-[#111827] mt-1">
                            {{ \App\Models\CarModel::formatRupiah($initialPrice) }}
                        </p>
                    </div>

                    {{-- Color Swatches --}}
                    @if (count($colorsPayload) > 0)
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wide text-[#4B5563]">Pilihan Warna</span>
                                <span id="selected-color-name" class="text-xs font-medium text-[#111827]">
                                    {{ $initialColor['name'] ?? '' }}
                                </span>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @foreach ($colorsPayload as $index => $color)
                                    <button
                                        type="button"
                                        data-color-btn
                                        data-color-id="{{ $color['id'] }}"
                                        data-color-name="{{ $color['name'] }}"
                                        aria-label="Pilih warna {{ $color['name'] }}"
                                        aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                                        class="min-h-[44px] min-w-[44px] p-1.5 rounded-full border {{ $index === 0 ? 'border-[#D90429] ring-2 ring-[#D90429]/25' : 'border-[#E2E8F0] hover:border-[#CBD5E1]' }} bg-white inline-flex items-center justify-center transition"
                                    >
                                        <span
                                            class="w-7 h-7 rounded-full border border-[#CBD5E1]"
                                            style="background-color: {{ $color['hex'] }};"
                                        ></span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Variant Pill Selector --}}
                    @if (count($variantsPayload) > 0)
                        <div class="space-y-2.5">
                            <span class="block text-xs font-semibold uppercase tracking-wide text-[#4B5563]">Pilih Tipe / Varian</span>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-2">
                                @foreach ($variantsPayload as $index => $variant)
                                    <button
                                        type="button"
                                        data-variant-btn
                                        data-variant-index="{{ $index }}"
                                        aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border text-left flex items-center justify-between gap-3 transition {{ $index === 0 ? 'border-[#121417] bg-[#121417] text-white' : 'border-[#E2E8F0] bg-white text-[#111827] hover:border-[#CBD5E1]' }}"
                                    >
                                        <span class="text-sm font-medium min-w-0">{{ $variant['name'] }}</span>
                                        <span class="text-xs font-semibold tabular-nums opacity-90 shrink-0">
                                            {{ \App\Models\CarModel::formatRupiah($variant['price_otr']) }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 pt-1 text-xs">
                            <div class="p-3 rounded-lg bg-[#F5F6F8] border border-[#E2E8F0]">
                                <span class="block text-[#6B7280]">Powertrain</span>
                                <span id="spec-powertrain" class="block font-semibold text-[#111827] mt-0.5">{{ $initialVariant['powertrain_detail'] }}</span>
                            </div>
                            <div class="p-3 rounded-lg bg-[#F5F6F8] border border-[#E2E8F0]">
                                <span class="block text-[#6B7280]">Transmisi</span>
                                <span id="spec-transmission" class="block font-semibold text-[#111827] mt-0.5">{{ $initialVariant['transmission'] }}</span>
                            </div>
                            <div class="p-3 rounded-lg bg-[#F5F6F8] border border-[#E2E8F0]">
                                <span class="block text-[#6B7280]">Tenaga / Torsi</span>
                                <span id="spec-power" class="block font-semibold text-[#111827] mt-0.5 tabular-nums">{{ $initialVariant['power_output'] }}</span>
                            </div>
                            <div class="p-3 rounded-lg bg-[#F5F6F8] border border-[#E2E8F0]">
                                <span class="block text-[#6B7280]">Jarak / Efisiensi</span>
                                <span id="spec-range" class="block font-semibold text-[#111827] mt-0.5 tabular-nums">{{ $initialVariant['range_or_efficiency'] }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="pt-1 flex flex-col sm:flex-row gap-2.5">
                        <a
                            href="#simulasi-kredit"
                            class="flex-1 min-h-[44px] px-4 rounded-lg bg-[#D90429] hover:bg-[#B80322] text-white text-sm font-semibold inline-flex items-center justify-center transition"
                        >
                            Simulasi Kredit
                        </a>
                        <a
                            id="whatsapp-share-btn"
                            href="https://wa.me/{{ $salesWhatsappNumber }}?text={{ urlencode("Halo {$salesContactName}, saya tertarik dengan {$car->name}" . ($initialVariant ? " varian {$initialVariant['name']}" : '') . '.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex-1 min-h-[44px] px-4 rounded-lg border border-[#121417] text-[#111827] hover:bg-[#121417] hover:text-white text-sm font-semibold inline-flex items-center justify-center gap-2 transition"
                        >
                            Tanya Sales
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Description & Technical Specification Accordion --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 mt-8">
            <div class="lg:col-span-7 space-y-6">
                @if ($car->description)
                    <section class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-6">
                        <h2 class="text-xl font-semibold text-[#111827] mb-2.5">Tentang {{ $car->name }}</h2>
                        <p class="text-sm md:text-base text-[#4B5563] leading-relaxed whitespace-pre-line">{{ $car->description }}</p>
                    </section>
                @endif

                @if ($groupedSpecifications->isNotEmpty())
                    <section class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">
                        <div class="p-4 sm:p-6 border-b border-[#E2E8F0]">
                            <h2 class="text-xl font-semibold text-[#111827]">Spesifikasi Teknis</h2>
                            <p class="text-xs text-[#6B7280] mt-0.5">Ketuk setiap kategori untuk melihat detail spesifikasi.</p>
                        </div>

                        <div class="divide-y divide-[#E2E8F0]">
                            @foreach ($groupedSpecifications as $groupName => $specs)
                                <div data-accordion-item>
                                    <button
                                        type="button"
                                        data-accordion-trigger
                                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                        class="w-full min-h-[48px] px-4 sm:px-6 py-3 flex items-center justify-between gap-4 text-left hover:bg-[#F5F6F8] transition"
                                    >
                                        <span class="text-sm sm:text-base font-semibold text-[#111827]">{{ $groupName }}</span>
                                        <svg
                                            data-accordion-icon
                                            class="w-5 h-5 text-[#6B7280] shrink-0 transition-transform {{ $loop->first ? 'rotate-180' : '' }}"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>

                                    <div data-accordion-panel class="{{ $loop->first ? '' : 'hidden' }} px-4 sm:px-6 pb-4">
                                        <dl class="divide-y divide-[#E2E8F0] border-t border-[#E2E8F0]">
                                            @foreach ($specs as $spec)
                                                <div class="py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 text-sm">
                                                    <dt class="text-[#6B7280]">{{ $spec->spec_label }}</dt>
                                                    <dd class="font-medium text-[#111827] tabular-nums sm:text-right">{{ $spec->spec_value }}</dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- Lightweight Credit Simulation Calculator --}}
            <div class="lg:col-span-5">
                <section id="simulasi-kredit" class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-6 space-y-4">
                    <div>
                        <h2 class="text-xl font-semibold text-[#111827]">Simulasi Kredit</h2>
                        <p class="text-xs text-[#6B7280] mt-0.5">Estimasi angsuran bulanan (bunga flat) berdasarkan harga OTR varian aktif.</p>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label for="calc-otr" class="block text-xs font-medium text-[#4B5563] mb-1">Harga OTR (Rp)</label>
                            <input
                                id="calc-otr"
                                type="number"
                                min="0"
                                step="1000000"
                                value="{{ $initialPrice }}"
                                class="w-full min-h-[44px] px-3.5 rounded-lg border border-[#E2E8F0] bg-[#F5F6F8] text-sm font-semibold tabular-nums text-[#111827] focus:outline-none focus:border-[#121417] focus:bg-white"
                            >
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="calc-dp-percent" class="block text-xs font-medium text-[#4B5563] mb-1">Uang Muka (DP %)</label>
                                <select
                                    id="calc-dp-percent"
                                    class="w-full min-h-[44px] px-3 rounded-lg border border-[#E2E8F0] bg-white text-sm text-[#111827] focus:outline-none focus:border-[#121417]"
                                >
                                    <option value="15">15%</option>
                                    <option value="20" selected>20%</option>
                                    <option value="25">25%</option>
                                    <option value="30">30%</option>
                                    <option value="40">40%</option>
                                </select>
                            </div>

                            <div>
                                <label for="calc-tenor" class="block text-xs font-medium text-[#4B5563] mb-1">Tenor (Bulan)</label>
                                <select
                                    id="calc-tenor"
                                    class="w-full min-h-[44px] px-3 rounded-lg border border-[#E2E8F0] bg-white text-sm text-[#111827] focus:outline-none focus:border-[#121417]"
                                >
                                    <option value="12">12 Bulan</option>
                                    <option value="24">24 Bulan</option>
                                    <option value="36" selected>36 Bulan</option>
                                    <option value="48">48 Bulan</option>
                                    <option value="60">60 Bulan</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="calc-interest" class="block text-xs font-medium text-[#4B5563] mb-1">Estimasi Bunga Flat (% / tahun)</label>
                            <input
                                id="calc-interest"
                                type="number"
                                min="0"
                                max="30"
                                step="0.1"
                                value="4.5"
                                class="w-full min-h-[44px] px-3.5 rounded-lg border border-[#E2E8F0] bg-white text-sm tabular-nums text-[#111827] focus:outline-none focus:border-[#121417]"
                            >
                        </div>
                    </div>

                    <div class="rounded-xl bg-[#121417] text-[#F9FAFB] p-4 space-y-2.5">
                        <div class="flex items-center justify-between text-xs text-[#9CA3AF]">
                            <span>Estimasi DP</span>
                            <span id="calc-dp-amount" class="font-semibold tabular-nums text-[#F9FAFB]">-</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-[#9CA3AF]">
                            <span>Pokok Pinjaman</span>
                            <span id="calc-principal" class="font-semibold tabular-nums text-[#F9FAFB]">-</span>
                        </div>
                        <div class="pt-2 border-t border-white/10 flex items-baseline justify-between">
                            <span class="text-xs text-[#9CA3AF]">Estimasi Cicilan / Bulan</span>
                            <span id="calc-monthly" class="text-lg font-bold tabular-nums text-white">-</span>
                        </div>
                    </div>

                    <p class="text-[11px] text-[#6B7280] leading-relaxed">
                        * Perhitungan bersifat estimasi awal (belum termasuk asuransi &amp; biaya administrasi leasing). Hubungi sales kami untuk penawaran resmi.
                    </p>
                </section>
            </div>
        </div>
    </div>

    {{-- Mobile Sticky Bottom Bar --}}
    <div class="fixed bottom-0 inset-x-0 md:hidden bg-white/95 backdrop-blur border-t border-[#E2E8F0] px-4 py-3 z-40">
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p id="sticky-variant-name" class="text-[11px] text-[#6B7280] truncate">
                    {{ $initialVariant['name'] ?? $car->name }}
                </p>
                <p id="sticky-price-display" class="text-base font-bold tabular-nums text-[#111827] truncate">
                    {{ \App\Models\CarModel::formatRupiah($initialPrice) }}
                </p>
            </div>

            <a
                href="#simulasi-kredit"
                class="min-h-[44px] px-4 rounded-lg bg-[#D90429] hover:bg-[#B80322] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0 transition"
            >
                Simulasi Kredit
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const carName = @json($car->name);
            const salesContactName = @json($salesContactName);
            const salesWhatsappNumber = @json($salesWhatsappNumber);
            const variants = @json($variantsPayload);
            const images = @json($imagesPayload);

            let selectedColorId = null;
            let selectedColorName = @json($initialColor['name'] ?? null);
            let selectedVariant = variants[0] ?? null;
            let filteredImages = images.slice();
            let currentSlideIndex = 0;

            function formatRupiah(value) {
                const numeric = Math.round(Number(value) || 0);
                return 'Rp ' + numeric.toLocaleString('id-ID');
            }

            // 1. Gallery & Color Filtering
            const mainImg = document.getElementById('gallery-main-image');
            const typeBadge = document.getElementById('gallery-type-badge');
            const counter = document.getElementById('gallery-counter');
            const caption = document.getElementById('gallery-caption');
            const thumbsContainer = document.getElementById('gallery-thumbnails');
            const filterNote = document.getElementById('gallery-filter-note');
            const showAllBtn = document.getElementById('gallery-show-all');
            const stage = document.getElementById('gallery-stage');

            function renderThumbnails() {
                if (!thumbsContainer) {
                    return;
                }

                thumbsContainer.innerHTML = '';

                filteredImages.forEach(function (img, idx) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.setAttribute('aria-label', 'Lihat foto ' + (idx + 1));
                    btn.className = 'shrink-0 w-20 h-14 rounded-lg overflow-hidden border-2 transition ' +
                        (idx === currentSlideIndex ? 'border-[#D90429]' : 'border-[#E2E8F0] opacity-75 hover:opacity-100');

                    const thumbImg = document.createElement('img');
                    thumbImg.src = img.url;
                    thumbImg.alt = img.caption || carName;
                    thumbImg.className = 'w-full h-full object-cover';

                    btn.appendChild(thumbImg);
                    btn.addEventListener('click', function () {
                        showSlide(idx);
                    });
                    thumbsContainer.appendChild(btn);
                });
            }

            function showSlide(index) {
                if (!mainImg || filteredImages.length === 0) {
                    return;
                }

                currentSlideIndex = (index + filteredImages.length) % filteredImages.length;
                const active = filteredImages[currentSlideIndex];

                mainImg.src = active.url;
                mainImg.alt = active.caption || carName;
                if (typeBadge) {
                    typeBadge.textContent = active.type || 'exterior';
                }
                if (counter) {
                    counter.textContent = (currentSlideIndex + 1) + ' / ' + filteredImages.length;
                }
                if (caption) {
                    caption.textContent = active.caption || carName;
                }

                renderThumbnails();
            }

            function filterGalleryByColor(colorId, colorName) {
                if (images.length === 0) {
                    return;
                }

                if (!colorId) {
                    filteredImages = images.slice();
                    if (filterNote) {
                        filterNote.textContent = '';
                    }
                    if (showAllBtn) {
                        showAllBtn.classList.add('hidden');
                    }
                    showSlide(0);
                    return;
                }

                const matched = images.filter(function (img) {
                    return Number(img.color_id) === Number(colorId);
                });

                if (matched.length > 0) {
                    filteredImages = matched;
                    if (filterNote) {
                        filterNote.textContent = 'Menampilkan foto warna ' + colorName;
                    }
                    if (showAllBtn) {
                        showAllBtn.classList.remove('hidden');
                    }
                } else {
                    filteredImages = images.slice();
                    if (filterNote) {
                        filterNote.textContent = 'Belum ada foto khusus warna ' + colorName + ', menampilkan galeri utama.';
                    }
                    if (showAllBtn) {
                        showAllBtn.classList.add('hidden');
                    }
                }

                showSlide(0);
            }

            const prevBtn = document.getElementById('gallery-prev');
            const nextBtn = document.getElementById('gallery-next');
            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    showSlide(currentSlideIndex - 1);
                });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    showSlide(currentSlideIndex + 1);
                });
            }
            if (showAllBtn) {
                showAllBtn.addEventListener('click', function () {
                    filterGalleryByColor(null, '');
                });
            }

            if (stage && images.length > 1) {
                let touchStartX = 0;
                stage.addEventListener('touchstart', function (event) {
                    touchStartX = event.changedTouches[0].screenX;
                }, { passive: true });
                stage.addEventListener('touchend', function (event) {
                    const diffX = event.changedTouches[0].screenX - touchStartX;
                    if (Math.abs(diffX) > 40) {
                        showSlide(diffX < 0 ? currentSlideIndex + 1 : currentSlideIndex - 1);
                    }
                }, { passive: true });
            }

            if (images.length > 0) {
                showSlide(0);
            }

            // 2. Color Swatches
            const colorButtons = document.querySelectorAll('[data-color-btn]');
            const selectedColorLabel = document.getElementById('selected-color-name');

            colorButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    selectedColorId = btn.getAttribute('data-color-id');
                    selectedColorName = btn.getAttribute('data-color-name');

                    colorButtons.forEach(function (other) {
                        const active = other === btn;
                        other.setAttribute('aria-pressed', String(active));
                        other.classList.toggle('border-[#D90429]', active);
                        other.classList.toggle('ring-2', active);
                        other.classList.toggle('ring-[#D90429]/25', active);
                        other.classList.toggle('border-[#E2E8F0]', !active);
                    });

                    if (selectedColorLabel) {
                        selectedColorLabel.textContent = selectedColorName || '';
                    }

                    filterGalleryByColor(selectedColorId, selectedColorName);
                    updateShareLink();
                });
            });

            // 3. Variant Selector & Credit Simulation
            const variantButtons = document.querySelectorAll('[data-variant-btn]');
            const activePriceDisplay = document.getElementById('active-price-display');
            const activeVariantBadge = document.getElementById('active-variant-badge');
            const stickyPriceDisplay = document.getElementById('sticky-price-display');
            const stickyVariantName = document.getElementById('sticky-variant-name');
            const specPowertrain = document.getElementById('spec-powertrain');
            const specTransmission = document.getElementById('spec-transmission');
            const specPower = document.getElementById('spec-power');
            const specRange = document.getElementById('spec-range');
            const whatsappBtn = document.getElementById('whatsapp-share-btn');

            const calcOtr = document.getElementById('calc-otr');
            const calcDpPercent = document.getElementById('calc-dp-percent');
            const calcTenor = document.getElementById('calc-tenor');
            const calcInterest = document.getElementById('calc-interest');
            const calcDpAmount = document.getElementById('calc-dp-amount');
            const calcPrincipal = document.getElementById('calc-principal');
            const calcMonthly = document.getElementById('calc-monthly');

            function updateCreditCalculation() {
                if (!calcOtr || !calcDpPercent || !calcTenor || !calcInterest) {
                    return;
                }

                const otr = Math.max(0, Number(calcOtr.value) || 0);
                const dpPercent = Math.min(90, Math.max(0, Number(calcDpPercent.value) || 0));
                const tenor = Math.max(1, Number(calcTenor.value) || 12);
                const annualRate = Math.max(0, Number(calcInterest.value) || 0);

                const dpAmount = otr * (dpPercent / 100);
                const principal = Math.max(0, otr - dpAmount);
                const totalInterest = principal * (annualRate / 100) * (tenor / 12);
                const monthly = (principal + totalInterest) / tenor;

                if (calcDpAmount) {
                    calcDpAmount.textContent = formatRupiah(dpAmount);
                }
                if (calcPrincipal) {
                    calcPrincipal.textContent = formatRupiah(principal);
                }
                if (calcMonthly) {
                    calcMonthly.textContent = formatRupiah(monthly);
                }
            }

            function updateShareLink() {
                if (!whatsappBtn) {
                    return;
                }

                let text = 'Halo ' + salesContactName + ', saya tertarik dengan ' + carName;
                if (selectedVariant) {
                    text += ' varian ' + selectedVariant.name + ' (' + formatRupiah(selectedVariant.price_otr) + ')';
                }
                if (selectedColorName) {
                    text += ' warna ' + selectedColorName;
                }
                text += '. Mohon info promo & ketersediaan unit.';

                const baseUrl = salesWhatsappNumber ? 'https://wa.me/' + salesWhatsappNumber : 'https://wa.me/';
                whatsappBtn.href = baseUrl + '?text=' + encodeURIComponent(text);
            }

            variantButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const idx = Number(btn.getAttribute('data-variant-index'));
                    selectedVariant = variants[idx] || null;
                    if (!selectedVariant) {
                        return;
                    }

                    variantButtons.forEach(function (other) {
                        const active = other === btn;
                        other.setAttribute('aria-pressed', String(active));
                        other.classList.toggle('border-[#121417]', active);
                        other.classList.toggle('bg-[#121417]', active);
                        other.classList.toggle('text-white', active);
                        other.classList.toggle('border-[#E2E8F0]', !active);
                        other.classList.toggle('bg-white', !active);
                        other.classList.toggle('text-[#111827]', !active);
                    });

                    const formattedPrice = formatRupiah(selectedVariant.price_otr);
                    if (activePriceDisplay) {
                        activePriceDisplay.textContent = formattedPrice;
                    }
                    if (activeVariantBadge) {
                        activeVariantBadge.textContent = selectedVariant.name;
                    }
                    if (stickyPriceDisplay) {
                        stickyPriceDisplay.textContent = formattedPrice;
                    }
                    if (stickyVariantName) {
                        stickyVariantName.textContent = selectedVariant.name;
                    }
                    if (specPowertrain) {
                        specPowertrain.textContent = selectedVariant.powertrain_detail;
                    }
                    if (specTransmission) {
                        specTransmission.textContent = selectedVariant.transmission;
                    }
                    if (specPower) {
                        specPower.textContent = selectedVariant.power_output;
                    }
                    if (specRange) {
                        specRange.textContent = selectedVariant.range_or_efficiency;
                    }
                    if (calcOtr) {
                        calcOtr.value = selectedVariant.price_otr;
                        updateCreditCalculation();
                    }

                    updateShareLink();
                });
            });

            [calcOtr, calcDpPercent, calcTenor, calcInterest].forEach(function (el) {
                if (el) {
                    el.addEventListener('input', updateCreditCalculation);
                    el.addEventListener('change', updateCreditCalculation);
                }
            });

            updateCreditCalculation();
            updateShareLink();

            // 4. Specification Accordion
            const accordionTriggers = document.querySelectorAll('[data-accordion-trigger]');
            accordionTriggers.forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    const item = trigger.closest('[data-accordion-item]');
                    const panel = item ? item.querySelector('[data-accordion-panel]') : null;
                    const icon = trigger.querySelector('[data-accordion-icon]');

                    if (!panel) {
                        return;
                    }

                    const willOpen = panel.classList.contains('hidden');
                    panel.classList.toggle('hidden', !willOpen);
                    trigger.setAttribute('aria-expanded', String(willOpen));
                    if (icon) {
                        icon.classList.toggle('rotate-180', willOpen);
                    }
                });
            });
        })();
    </script>
@endpush
