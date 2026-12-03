<div class="space-y-4">
    {{-- Ringkasan per prioritas dalam satu panel register (unslop 1 Des 2026);
         merah hanya untuk angka P1 yang lebih dari nol. --}}
    <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-gray-200 md:grid-cols-4">
        @foreach (config('helpdesk.priorities') as $code => $p)
            @php $n = $openCounts[$code] ?? 0; @endphp
            <div class="bg-white px-5 py-4">
                <dt class="text-sm text-gray-600">{{ $p['label'] }} terbuka</dt>
                <dd @class(['mt-1 text-2xl font-medium tabular-nums', 'text-red-700' => $code === 'P1' && $n > 0, 'text-gray-900' => ! ($code === 'P1' && $n > 0)])>{{ $n }}</dd>
                <dd class="text-xs text-gray-500">tanggapan ≤ {{ $p['response'] }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="flex flex-col gap-3 md:flex-row md:flex-wrap md:items-center">
        <div class="relative w-full md:max-w-sm">
            <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari isi tiket, pemohon, kode" class="w-full rounded-lg border-slate-200 bg-white pl-9 text-sm focus:border-brand-400 focus:bg-white focus:ring-brand-400">
        </div>
        <select wire:model.live="statusFilter" class="rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
            <option value="terbuka">Terbuka</option>
            <option value="selesai">Selesai / ditutup</option>
            <option value="">Semua status</option>
        </select>
        <select wire:model.live="categoryFilter" class="rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
            <option value="">Semua kategori</option>
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="glass-panel overflow-hidden rounded-2xl shadow-lg">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Prioritas</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Tiket</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Kategori</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Layanan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($tickets as $ticket)
                        @php $p = $ticket->priorityInfo(); @endphp
                        <tr
                            wire:key="ticket-{{ $ticket->id }}"
                            @if (auth()->user()?->canWrite()) @click="$dispatch('open-service-ticket-form', { ticketId: {{ $ticket->id }} })" @endif
                            class="cursor-pointer transition duration-200 hover:bg-slate-50"
                        >
                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($p)
                                    <span @class(['rounded-full px-2 py-0.5 font-mono text-xs font-medium', 'bg-red-50 text-red-700' => $ticket->priority === 'P1', 'bg-slate-100 text-gray-700' => $ticket->priority !== 'P1'])>{{ $ticket->priority }}</span>
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="max-w-md px-4 py-3">
                                <p class="truncate text-gray-900">{{ $ticket->issue }}</p>
                                <p class="text-xs text-gray-500">
                                    <span class="font-mono">{{ $ticket->label() }}</span>
                                    @if ($ticket->requester_name) &middot; {{ $ticket->requester_name }} @endif
                                    @if ($ticket->reported_at) &middot; {{ $ticket->reported_at->translatedFormat('d M Y') }} @endif
                                </p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $ticket->categoryLabel() ?? '—' }}</td>
                            <td class="max-w-[12rem] truncate px-4 py-3 text-gray-700">{{ $ticket->service?->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ ucfirst((string) $ticket->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-sm text-gray-500">Tidak ada tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $tickets->links() }}</div>
    </div>
</div>
