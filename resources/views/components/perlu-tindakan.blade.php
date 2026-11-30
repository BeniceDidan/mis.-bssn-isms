@props(['risks', 'riskTotal', 'tickets', 'ticketTotal'])

{{-- "Perlu tindakan" di dashboard (1 Des 2026): risiko Tinggi/Kritis yang
     belum Selesai dan tiket P1/P2 yang masih terbuka. Data dari
     App\Livewire\Dashboard::needsAction(). Tiap baris membuka modulnya
     dengan pencarian kode yang sama dengan tautan Asisten. --}}
<section class="space-y-3" data-tour="perlu-tindakan">
    <h2 class="text-base font-medium text-gray-900">Perlu tindakan</h2>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="glass-panel flex flex-col overflow-hidden rounded-2xl lg:col-span-2">
            <div class="flex items-baseline justify-between gap-3 border-b border-slate-200 px-5 py-3">
                <h3 class="text-sm font-medium text-gray-900">Risiko Tinggi dan Kritis yang belum selesai</h3>
                <span class="font-mono text-xs tabular-nums text-gray-400">{{ $riskTotal }}</span>
            </div>
            <ul class="divide-y divide-slate-200">
                @forelse ($risks as $risk)
                    <li>
                        <a
                            href="{{ route('risks.index', ['search' => $risk->risk_code]) }}"
                            class="flex items-center gap-3 px-5 py-3 transition-colors duration-150 ease-spring hover:bg-slate-50"
                            style="box-shadow: inset 3px 0 0 {{ $risk->risk_level?->accentHex() ?? 'transparent' }}"
                        >
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm text-gray-900">{{ $risk->title }}</p>
                                <p class="mt-0.5 truncate text-xs text-gray-500">
                                    <span class="font-mono text-gray-400">{{ $risk->risk_code }}</span>
                                    &middot; {{ $risk->asset?->name ?? 'Tanpa aset' }}
                                    &middot; {{ $risk->status?->label() }}
                                </p>
                            </div>
                            <span
                                class="shrink-0 rounded-full px-2 py-0.5 text-xs font-medium text-white"
                                style="background-color: {{ $risk->risk_level?->accentHex() }}"
                            >{{ $risk->risk_level?->label() }}</span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-6 text-sm text-gray-500">Tidak ada risiko Tinggi atau Kritis yang masih terbuka.</li>
                @endforelse
            </ul>
            @if ($riskTotal > $risks->count())
                <a href="{{ route('risks.index') }}" class="mt-auto border-t border-slate-200 px-5 py-3 text-sm text-brand-700 transition-colors duration-150 hover:bg-slate-50">
                    {{ $riskTotal - $risks->count() }} lainnya di Manajemen Risiko
                </a>
            @endif
        </div>

        <div class="glass-panel flex flex-col overflow-hidden rounded-2xl">
            <div class="flex items-baseline justify-between gap-3 border-b border-slate-200 px-5 py-3">
                <h3 class="text-sm font-medium text-gray-900">Tiket P1 dan P2 yang masih terbuka</h3>
                <span class="font-mono text-xs tabular-nums text-gray-400">{{ $ticketTotal }}</span>
            </div>
            <ul class="divide-y divide-slate-200">
                @forelse ($tickets as $ticket)
                    @php $p = $ticket->priorityInfo(); @endphp
                    <li>
                        <a
                            href="{{ route('services.index', ['tab' => 'helpdesk', 'statusFilter' => 'terbuka', 'search' => $ticket->legacy_code ?: \Illuminate\Support\Str::limit($ticket->issue, 40, '')]) }}"
                            class="flex items-start gap-3 px-5 py-3 transition-colors duration-150 ease-spring hover:bg-slate-50"
                        >
                            <span
                                class="mt-0.5 shrink-0 rounded-full px-2 py-0.5 font-mono text-xs font-medium text-white"
                                style="background-color: {{ $p['color'] ?? '#64748b' }}"
                            >{{ $ticket->priority }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-2 text-sm text-gray-900">{{ $ticket->issue }}</p>
                                <p class="mt-0.5 truncate text-xs text-gray-500">
                                    {{ $ticket->service?->name ?? 'Tanpa layanan' }}
                                    @if ($ticket->reported_at) &middot; {{ $ticket->reported_at->translatedFormat('d M Y') }} @endif
                                </p>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-6 text-sm text-gray-500">Tidak ada tiket P1 atau P2 yang masih terbuka.</li>
                @endforelse
            </ul>
            @if ($ticketTotal > $tickets->count())
                <a href="{{ route('services.index', ['tab' => 'helpdesk']) }}" class="mt-auto border-t border-slate-200 px-5 py-3 text-sm text-brand-700 transition-colors duration-150 hover:bg-slate-50">
                    {{ $ticketTotal - $tickets->count() }} lainnya di antrean tiket
                </a>
            @endif
        </div>
    </div>
</section>
