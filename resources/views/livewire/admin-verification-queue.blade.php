<div
    class="space-y-4"
    x-data="{ toast: null, open: {{ $pending->isNotEmpty() ? 'true' : 'false' }} }"
    x-on:toast.window="toast = $event.detail.message; setTimeout(() => toast = null, Math.min(9000, Math.max(3000, $event.detail.message.length * 55)))"
>
    @if ($pending->isEmpty())
        <p class="flex items-center gap-2 text-sm text-gray-500">
            <x-heroicon-o-check-circle class="size-4.5 text-gray-400" />
            Tidak ada data yang menunggu verifikasi.
        </p>
    @else
    <button
        type="button"
        @click="open = !open"
        class="glass-panel flex w-full items-center justify-between rounded-2xl px-4 py-3 text-left transition duration-150 ease-spring hover:bg-slate-50"
    >
        <span class="flex items-center gap-2 text-sm font-medium text-gray-900">
            <x-heroicon-o-clipboard-document-check class="size-4.5 text-gray-500" />
            Menunggu verifikasi
            @if ($pending->isNotEmpty())
                <span class="rounded-full bg-red-50 px-2 py-0.5 font-mono text-xs text-red-700">{{ $pending->count() }}</span>
            @endif
        </span>
        <x-heroicon-o-chevron-down class="h-4 w-4 text-gray-400 transition-transform duration-150 ease-spring" x-bind:class="open ? 'rotate-180' : ''" />
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak
        class="glass-panel overflow-hidden rounded-2xl"
    >
        <div class="max-h-[70vh] overflow-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="sticky top-0 z-10 bg-white ">
                    @php $showModule = $pending->pluck('moduleLabel')->unique()->count() > 1; @endphp
                    <tr>
                        @if ($showModule)
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Bagian</th>
                        @endif
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Judul</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Diajukan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($pending as $item)
                        <tr wire:key="pending-{{ $item['moduleKey'] }}-{{ $item['id'] }}" class="transition duration-200 hover:bg-slate-50">
                            @if ($showModule)
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-gray-600">{{ $item['moduleLabel'] }}</td>
                            @endif
                            <td class="whitespace-nowrap px-4 py-3 align-top font-mono text-xs text-gray-700">{{ $item['code'] }}</td>
                            <td class="min-w-64 px-4 py-3">
                                <p class="line-clamp-2 font-medium text-gray-900" title="{{ $item['title'] }}">{{ $item['title'] }}</p>
                                @if ($item['fromRisk'])
                                    <p class="mt-0.5 text-xs text-gray-500">Otomatis dari risiko <span class="font-mono">{{ $item['fromRisk'] }}</span></p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-gray-500">{{ $item['updatedAt']?->diffForHumans() }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                @if ($decidingModuleKey === $item['moduleKey'] && $decidingId === $item['id'])
                                    <div class="flex items-center justify-end gap-2">
                                        <input
                                            type="text"
                                            wire:model="notes"
                                            placeholder="{{ $decision === 'ditolak' ? 'Catatan koreksi (wajib)...' : 'Catatan (opsional)...' }}"
                                            class="w-56 rounded-lg border-gray-300 text-xs focus:border-brand-500 focus:ring-brand-500"
                                        >
                                        <button wire:click="confirmDecision" class="rounded-lg bg-gray-900 px-3 py-1.5 text-xs font-medium text-white transition duration-150 ease-spring">
                                            Konfirmasi
                                        </button>
                                        <button wire:click="cancelDecision" class="rounded-lg p-1.5 text-gray-400 transition duration-150 ease-spring hover:bg-gray-100 hover:text-gray-600">
                                            <x-heroicon-o-x-mark class="h-4 w-4" />
                                        </button>
                                    </div>
                                    @error('notes') <p class="mt-1 text-right text-xs text-red-600">{{ $message }}</p> @enderror
                                @else
                                    <div class="flex items-center justify-end gap-1">
                                        <button
                                            wire:click="openDecision('{{ $item['moduleKey'] }}', {{ $item['id'] }}, 'tervalidasi')"
                                            title="Setujui"
                                            class="rounded-lg p-1.5 text-gray-500 transition duration-150 ease-spring hover:bg-brand-100 hover:text-brand-600 active:scale-[0.98]"
                                        >
                                            <x-heroicon-o-check-circle class="h-5 w-5" />
                                        </button>
                                        <button
                                            wire:click="openDecision('{{ $item['moduleKey'] }}', {{ $item['id'] }}, 'ditolak')"
                                            title="Tolak / Minta Koreksi"
                                            class="rounded-lg p-1.5 text-gray-500 transition duration-150 ease-spring hover:bg-red-100 hover:text-red-600 active:scale-[0.98]"
                                        >
                                            <x-heroicon-o-x-circle class="h-5 w-5" />
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500">
                                Tidak ada data yang menunggu verifikasi di modul ini saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div
        x-show="toast"
        x-transition:enter="transition ease-spring duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        x-cloak
        class="glass-panel-dark fixed bottom-5 right-5 z-50 max-w-sm rounded-2xl px-4 py-2.5 text-sm leading-snug text-white shadow-2xl"
    >
        <span x-text="toast"></span>
    </div>
</div>
