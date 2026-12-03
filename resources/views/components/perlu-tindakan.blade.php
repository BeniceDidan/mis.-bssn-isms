@props(['risks', 'riskTotal', 'tickets', 'ticketTotal'])

{{-- Dashboard: risiko Tinggi/Kritis yang belum Selesai dan tiket P1/P2 yang
     masih terbuka (data dari App\Livewire\Dashboard::needsAction()). Merah
     hanya untuk Kritis dan P1, sisanya abu-abu, supaya yang paling mendesak
     langsung terlihat. Tiap baris membuka modulnya dengan pencarian kode
     yang sama dengan tautan Asisten. --}}
<section class="grid grid-cols-1 gap-8 lg:grid-cols-3" data-tour="perlu-tindakan">
    <div class="space-y-3 lg:col-span-2">
        <div class="flex items-baseline justify-between gap-3">
            <h2 class="text-base font-medium text-gray-900">
                Risiko yang perlu ditangani
                <span class="ml-1 font-mono text-sm font-normal tabular-nums text-gray-400">{{ $riskTotal }}</span>
            </h2>
            <a href="{{ route('risks.index') }}" class="text-sm text-brand-700 transition-colors duration-150 hover:text-brand-900">Semua risiko</a>
        </div>

        <ul class="glass-panel divide-y divide-slate-200 overflow-hidden rounded-2xl">
            @forelse ($risks as $risk)
                @php $kritis = $risk->risk_level?->value === 'kritis'; @endphp
                <li>
                    <a
                        href="{{ route('risks.index', ['search' => $risk->risk_code]) }}"
                        class="flex items-center gap-4 px-5 py-3 transition-colors duration-150 ease-spring hover:bg-slate-50"
                    >
                        <span @class([
                            'w-14 shrink-0 rounded-full py-0.5 text-center text-xs font-medium',
                            'bg-red-50 text-red-700' => $kritis,
                            'bg-slate-100 text-gray-700' => ! $kritis,
                        ])>{{ $risk->risk_level?->label() }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm text-gray-900">{{ $risk->title }}</p>
                            <p class="mt-0.5 truncate text-xs text-gray-500">
                                <span class="font-mono text-gray-400">{{ $risk->risk_code }}</span>
                                &middot; {{ $risk->asset?->name ?? 'Tanpa aset' }}
                            </p>
                        </div>
                        <span class="hidden shrink-0 text-xs text-gray-500 sm:block">{{ $risk->status?->label() }}</span>
                    </a>
                </li>
            @empty
                <li class="px-5 py-6 text-sm text-gray-500">Tidak ada risiko Tinggi atau Kritis yang masih terbuka.</li>
            @endforelse
        </ul>
    </div>

    <div class="space-y-3">
        <div class="flex items-baseline justify-between gap-3">
            <h2 class="text-base font-medium text-gray-900">
                Tiket P1 dan P2
                <span class="ml-1 font-mono text-sm font-normal tabular-nums text-gray-400">{{ $ticketTotal }}</span>
            </h2>
            <a href="{{ route('services.index', ['tab' => 'helpdesk']) }}" class="text-sm text-brand-700 transition-colors duration-150 hover:text-brand-900">Antrean</a>
        </div>

        <ul class="glass-panel divide-y divide-slate-200 overflow-hidden rounded-2xl">
            @forelse ($tickets as $ticket)
                <li>
                    <a
                        href="{{ route('services.index', ['tab' => 'helpdesk', 'statusFilter' => 'terbuka', 'search' => $ticket->legacy_code ?: \Illuminate\Support\Str::limit($ticket->issue, 40, '')]) }}"
                        class="flex items-center gap-3 px-5 py-3 transition-colors duration-150 ease-spring hover:bg-slate-50"
                    >
                        <span @class([
                            'shrink-0 rounded-full px-2 py-0.5 font-mono text-xs font-medium',
                            'bg-red-50 text-red-700' => $ticket->priority === 'P1',
                            'bg-slate-100 text-gray-700' => $ticket->priority !== 'P1',
                        ])>{{ $ticket->priority }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm text-gray-900">{{ $ticket->issue }}</p>
                            <p class="mt-0.5 truncate text-xs text-gray-500">
                                {{ $ticket->service?->name ?? 'Tanpa layanan' }}@if ($ticket->reported_at) &middot; {{ $ticket->reported_at->translatedFormat('j M') }}@endif
                            </p>
                        </div>
                    </a>
                </li>
            @empty
                <li class="px-5 py-6 text-sm text-gray-500">Tidak ada tiket P1 atau P2 yang masih terbuka.</li>
            @endforelse
        </ul>
    </div>
</section>
