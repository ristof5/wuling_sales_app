@php
    $salesContactName = (string) config('services.sales_whatsapp.name', 'William Arios');
    $salesWhatsappNumber = preg_replace('/\D+/', '', (string) config('services.sales_whatsapp.number', '6282129618748')) ?: '';
    $baseWhatsappUrl = $salesWhatsappNumber !== '' ? "https://wa.me/{$salesWhatsappNumber}" : 'https://wa.me/';
    $hasStickyMobileBar = request()->routeIs('catalog.show');
    $positionClasses = $hasStickyMobileBar ? 'bottom-20 md:bottom-6' : 'bottom-5 md:bottom-6';

    $quickPrompts = [
        [
            'label' => 'Tanya Promo & Diskon Terbaru',
            'message' => "Halo {$salesContactName}, saya ingin tanya info promo & diskon Wuling terbaru.",
        ],
        [
            'label' => 'Jadwalkan Test Drive',
            'message' => "Halo {$salesContactName}, saya ingin menjadwalkan test drive unit Wuling.",
        ],
        [
            'label' => 'Minta Simulasi Kredit & DP Ringan',
            'message' => "Halo {$salesContactName}, mohon info simulasi kredit & DP ringan untuk unit Wuling.",
        ],
    ];
@endphp

<div
    id="wa-bubble-root"
    class="fixed {{ $positionClasses }} right-4 sm:right-6 z-50 flex flex-col items-end gap-3"
>
    <div
        id="wa-bubble-panel"
        role="dialog"
        aria-label="Konsultasi WhatsApp Sales"
        class="hidden w-[calc(100vw-2rem)] max-w-xs rounded-xl shadow-xl overflow-hidden border border-[#E2E8F0] bg-white"
    >
        <div class="bg-[#121417] text-[#F9FAFB] px-4 py-3 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-sm font-semibold leading-tight flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0" aria-hidden="true"></span>
                    <span>Konsultasi Sales</span>
                </p>
                <p class="text-[11px] text-[#9CA3AF] mt-0.5 truncate">Respon cepat via WhatsApp</p>
            </div>

            <button
                type="button"
                id="wa-bubble-close"
                aria-label="Tutup popup chat"
                class="min-h-[44px] min-w-[44px] -mr-2 rounded-lg text-[#9CA3AF] hover:text-white hover:bg-white/10 inline-flex items-center justify-center transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-3.5 space-y-2.5">
            <p class="bg-[#F5F6F8] text-[#111827] text-xs rounded-lg p-3 leading-relaxed border border-[#E2E8F0]">
                Halo! Pilih topik di bawah untuk langsung terhubung ke WhatsApp tim sales kami.
            </p>

            <div class="space-y-1.5">
                @foreach ($quickPrompts as $prompt)
                    <a
                        href="{{ $baseWhatsappUrl }}?text={{ urlencode($prompt['message']) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="min-h-[44px] w-full px-3 py-2 rounded-lg border border-[#E2E8F0] hover:border-[#121417] hover:bg-[#F5F6F8] text-xs font-medium text-[#111827] flex items-center justify-between gap-2 transition"
                    >
                        <span>{{ $prompt['label'] }}</span>
                        <svg class="w-3.5 h-3.5 text-[#6B7280] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                @endforeach
            </div>

            <a
                href="{{ $baseWhatsappUrl }}?text={{ urlencode("Halo {$salesContactName}, saya tertarik dengan katalog mobil Wuling.") }}"
                target="_blank"
                rel="noopener noreferrer"
                class="min-h-[44px] w-full px-4 rounded-lg bg-[#D90429] hover:bg-[#B80322] text-white text-xs font-semibold inline-flex items-center justify-center gap-2 transition"
            >
                Mulai Chat WhatsApp
            </a>
        </div>
    </div>

    <button
        type="button"
        id="wa-bubble-toggle"
        aria-expanded="false"
        aria-controls="wa-bubble-panel"
        aria-label="Buka chat WhatsApp sales"
        class="relative min-h-[48px] min-w-[48px] px-3.5 sm:px-4 rounded-full bg-[#121417] hover:bg-[#1C2026] text-white border border-white/15 shadow-lg inline-flex items-center justify-center gap-2 transition cursor-pointer"
    >
        <span class="absolute -top-0.5 -right-0.5 w-3 h-3 rounded-full bg-[#D90429] border-2 border-white" aria-hidden="true"></span>
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
        </svg>
        <span class="hidden sm:inline text-xs font-semibold">Chat Sales</span>
    </button>
</div>

<script>
    (function () {
        const root = document.getElementById('wa-bubble-root');
        const toggleBtn = document.getElementById('wa-bubble-toggle');
        const closeBtn = document.getElementById('wa-bubble-close');
        const panel = document.getElementById('wa-bubble-panel');

        if (!root || !toggleBtn || !panel) {
            return;
        }

        function setOpen(open) {
            panel.classList.toggle('hidden', !open);
            toggleBtn.setAttribute('aria-expanded', String(open));
        }

        toggleBtn.addEventListener('click', function () {
            setOpen(panel.classList.contains('hidden'));
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                setOpen(false);
            });
        }

        document.addEventListener('click', function (event) {
            if (!panel.classList.contains('hidden') && !root.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !panel.classList.contains('hidden')) {
                setOpen(false);
                toggleBtn.focus();
            }
        });
    })();
</script>
