@props(['module'])

@php
    $map = \App\Support\IntegrationMap::for($module);
    $groups = $map ? [
        'Datang dari modul lain' => collect($map['flows'])->where('dir', 'in')->values(),
        'Dikirim ke modul lain' => collect($map['flows'])->where('dir', 'out')->values(),
    ] : [];
@endphp

@if ($map)
    <div x-data="{ open: false }" @keydown.escape.window="open = false">
        <button
            type="button"
            @click="open = true"
            data-tour="integration-map"
            class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-sm text-gray-700 transition-colors duration-150 hover:bg-slate-50"
        >
            <x-heroicon-o-arrows-right-left class="h-4 w-4 text-gray-500" />
            Alur Data
        </button>

        <div
            x-show="open"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-[65] flex items-start justify-center overflow-y-auto bg-slate-900/40 px-4 pb-10 pt-[8vh]"
            @click.self="open = false"
        >
            <div x-show="open" x-transition class="glass-panel h-fit w-full max-w-2xl overflow-hidden rounded-2xl shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-6 py-4">
                    <div class="min-w-0">
                        <h2 class="text-base font-medium text-gray-900">Alur data {{ $map['label'] }}</h2>
                        <p class="mt-1 text-xs text-gray-500">Penghubung: {{ implode(' dan ', $map['keys']) }}</p>
                    </div>
                    <button type="button" @click="open = false" class="shrink-0 rounded-lg p-1.5 text-gray-400 hover:bg-slate-50 hover:text-gray-600">
                        <x-heroicon-o-x-mark class="h-5 w-5" />
                    </button>
                </div>

                <div class="max-h-[66vh] space-y-4 overflow-y-auto px-6 py-4">
                    @foreach ($groups as $heading => $flows)
                        @continue($flows->isEmpty())
                        <div>
                            <h3 class="text-sm text-gray-500">{{ $heading }}</h3>
                            <ul class="mt-1 divide-y divide-slate-200">
                                @foreach ($flows as $flow)
                                    @php $first = \Illuminate\Support\Str::contains($flow['text'], '. ') ? \Illuminate\Support\Str::before($flow['text'], '. ') . '.' : $flow['text']; @endphp
                                    <li class="py-3" title="{{ $flow['text'] }}">
                                        <div class="flex flex-wrap items-baseline justify-between gap-x-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $flow['to'] }}</p>
                                            <span @class(['rounded-full px-2 py-0.5 text-xs', 'bg-brand-50 text-brand-800' => $flow['type'] === 'auto', 'bg-slate-100 text-gray-600' => $flow['type'] !== 'auto'])>{{ $flow['type'] === 'auto' ? 'Otomatis' : 'Bila diisi' }}</span>
                                        </div>
                                        <p class="mt-0.5 text-sm text-gray-600">{{ $first }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    @if (! empty($map['warning']))
                        <p class="rounded-lg bg-slate-100 px-4 py-3 text-sm text-gray-700">{{ $map['warning'] }}</p>
                    @endif
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-slate-200 px-6 py-3">
                    <a href="{{ route('guide.index') }}#alur" class="inline-flex items-center gap-1 text-sm text-brand-700 hover:text-brand-900">
                        Alur semua modul
                        <x-heroicon-o-arrow-right class="h-3.5 w-3.5" />
                    </a>
                    <button type="button" @click="open = false" class="h-9 rounded-lg border border-slate-200 bg-white px-4 text-sm text-gray-700 transition-colors duration-150 hover:bg-slate-50">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
