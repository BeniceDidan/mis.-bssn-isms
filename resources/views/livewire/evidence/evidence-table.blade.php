<div class="space-y-4">
    <div class="glass-panel flex flex-col gap-3 rounded-2xl p-4 shadow-lg md:flex-row md:items-center md:justify-center md:gap-6">
        <div class="relative w-full md:max-w-sm">
            <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari judul, OPD, kode..."
                class="w-full rounded-full border-slate-200 bg-white pl-9 text-sm focus:border-brand-400 focus:bg-white focus:ring-brand-400"
            >
        </div>
        <select wire:model.live="moduleFilter" class="rounded-full border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
            <option value="">Semua Modul</option>
            @foreach ($modules as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="glass-panel overflow-hidden rounded-2xl shadow-lg">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-white">
                    <tr class="text-left text-xs font-medium text-gray-500">
                        <th class="px-4 py-3 font-medium">Dokumen</th>
                        <th class="px-4 py-3 font-medium">Klaim</th>
                        <th class="px-4 py-3 font-medium">Nilai</th>
                        <th class="px-4 py-3 font-medium">Unsur</th>
                        <th class="px-4 py-3 font-medium">Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($records as $record)
                        <tr
                            wire:key="evidence-{{ $record->id }}"
                            wire:click="$dispatch('open-evidence-detail', { id: {{ $record->id }} })"
                            class="cursor-pointer hover:bg-slate-50"
                        >
                            <td class="max-w-sm px-4 py-3">
                                <p class="truncate font-medium text-gray-900">{{ $record->title }}</p>
                                <p class="truncate text-xs text-gray-500">{{ $record->moduleLabel() }}</p>
                            </td>
                            {{-- Gelembung, bukan teks panjang (masukan 30 Nov 2026). Biru = nilai sesuai klaim. --}}
                            @php
                                $decision = $record->reviewer_decision;
                                $decisionClass = match ($decision) {
                                    'diterima' => 'bg-emerald-50 text-emerald-700',
                                    'perlu_perbaikan' => 'bg-amber-50 text-amber-700',
                                    'ditolak' => 'bg-red-50 text-red-700',
                                    default => 'bg-slate-100 text-gray-600',
                                };
                            @endphp
                            <td class="whitespace-nowrap px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-gray-700">Level {{ $record->target_level }}</span></td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($record->valueLabel() !== '—')
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $record->meetsTarget() ? 'bg-brand-700 text-white' : 'bg-brand-50 text-brand-800' }}">{{ $record->valueLabel() }} · {{ $record::levelName($record->achieved_level) }}</span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $record->unsurLabel() }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $decisionClass }}">{{ $decision ? \App\Models\EvidenceDocument::DECISIONS[$decision] : 'Menunggu' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-sm text-gray-500">Belum ada bukti dukung.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $records->links() }}</div>
    </div>
</div>
