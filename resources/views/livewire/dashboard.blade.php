<div class="space-y-8">
    <div
        x-data="{ show: false }"
        x-init="show = ! localStorage.getItem('kominfo_isms_guide_seen')"
        x-show="show"
        x-cloak
        class="glass-panel flex flex-col gap-3 rounded-2xl px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <p class="text-sm font-medium text-gray-900">Baru pertama kali di sini?</p>
        <div class="flex shrink-0 items-center gap-2 self-end sm:self-center">
            <a href="{{ route('guide.index') }}" class="rounded-lg bg-brand-700 px-4 py-1.5 text-sm font-medium text-white transition-colors duration-150 hover:bg-brand-800">Buka Panduan</a>
            <button
                type="button"
                title="Tutup"
                @click="localStorage.setItem('kominfo_isms_guide_seen', '1'); show = false"
                class="rounded-lg p-1.5 text-gray-400 transition-colors duration-150 hover:bg-slate-50 hover:text-gray-600"
            >
                <x-heroicon-o-x-mark class="h-4 w-4" />
            </button>
        </div>
    </div>

    {{-- Register 8 manajemen: satu panel bergaris tipis, bukan 8 kartu yang
         sama (unslop, 1 Des 2026). Kata "Manajemen" tidak diulang di tiap
         sel. Penanda tur tiles-grid dan tile-sdm tetap di sini. --}}
    <section class="glass-panel overflow-hidden rounded-2xl" data-tour="tiles-grid">
        <div class="grid grid-cols-2 gap-px bg-gray-200 sm:grid-cols-4">
            @foreach ($modules as $index => $module)
                @php $short = \Illuminate\Support\Str::after($module['label'], 'Manajemen '); @endphp
                @if ($module['enabled'])
                    <a
                        href="{{ route($module['route']) }}"
                        @if ($index === 0) data-tour="tile-sdm" @endif
                        class="flex flex-col gap-1 bg-white px-5 py-4 transition-colors duration-150 ease-spring hover:bg-slate-50"
                    >
                        {{-- Ikon garis set yang sama dengan sidebar, 18 px, warna
                             teks redup, tanpa kotak berwarna (permintaan pengguna
                             1 Des 2026: ikon tiap manajemen tetap ada). --}}
                        <span class="flex items-center gap-2 text-sm text-gray-600">
                            <x-dynamic-component :component="'heroicon-' . $module['icon']" class="size-4.5 shrink-0 text-gray-400" />
                            <span class="truncate">{{ $short }}</span>
                        </span>
                        <span class="text-2xl font-medium tabular-nums text-gray-900">{{ number_format($module['count']) }}</span>
                        <span class="line-clamp-2 text-xs text-gray-500">{{ $module['description'] }}</span>
                    </a>
                @else
                    <div class="flex flex-col gap-1 bg-white px-5 py-4 text-gray-400">
                        <span class="flex items-center gap-2 text-sm">
                            <x-dynamic-component :component="'heroicon-' . $module['icon']" class="size-4.5 shrink-0" />
                            {{ $short }}
                        </span>
                        <span class="text-xs">Belum tersedia</span>
                    </div>
                @endif
            @endforeach
        </div>
    </section>

    <x-perlu-tindakan
        :risks="$urgentRisks"
        :risk-total="$urgentRiskTotal"
        :tickets="$urgentTickets"
        :ticket-total="$urgentTicketTotal"
    />
</div>
