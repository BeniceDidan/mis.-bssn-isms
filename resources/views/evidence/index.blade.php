@extends('layouts.app')

@section('title', 'Evaluasi Bukti Dukung')

@section('content')
    <div
        x-data="{ tab: new URLSearchParams(window.location.search).get('tab') || 'hasil', toast: null }"
        x-on:toast.window="toast = $event.detail.message; setTimeout(() => toast = null, Math.min(9000, Math.max(3000, $event.detail.message.length * 55)))"
        class="space-y-4"
    >
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold text-gray-900">Evaluasi Bukti Dukung</h1>
            <div class="flex flex-wrap items-center gap-2">
                <x-ai-guide feature="bukti" />
                @if (auth()->user()?->canWrite())
                    <button
                        x-ripple
                        data-tour="evidence-upload-button"
                        @click="$dispatch('open-evidence-upload')"
                        class="inline-flex items-center gap-1.5 rounded-full bg-brand-700 px-4 py-2 text-sm font-medium text-white"
                    >
                        <x-heroicon-o-arrow-up-tray class="h-4 w-4" />
                        Unggah
                    </button>
                @endif
            </div>
        </div>

        <div class="glass-panel flex flex-wrap gap-1 rounded-2xl p-1.5 shadow-lg">
            @foreach ([['key' => 'hasil', 'label' => 'Hasil'], ['key' => 'rubrik', 'label' => 'Rubrik (draf)']] as $t)
                <button
                    x-ripple
                    @click="tab = '{{ $t['key'] }}'"
                    :class="tab === '{{ $t['key'] }}' ? 'bg-brand-700 text-white shadow-md' : 'text-gray-600 hover:bg-slate-50'"
                    class="rounded-xl px-3 py-2 text-sm font-medium transition-all duration-300 ease-spring"
                >{{ $t['label'] }}</button>
            @endforeach
        </div>

        <div x-show="tab === 'hasil'" x-cloak>
            <livewire:evidence.evidence-table />
        </div>

        {{-- Rubrik: pilih satu modul lewat gelembung, unsur tiap level juga gelembung (masukan 30 Nov 2026). --}}
        <div x-show="tab === 'rubrik'" x-cloak class="space-y-4" x-data="{ mod: '{{ array_key_first(config('bukti_dukung.modules')) }}' }">
            <div class="flex flex-wrap gap-2">
                @foreach (config('bukti_dukung.modules') as $key => $module)
                    <button
                        type="button"
                        @click="mod = '{{ $key }}'"
                        :class="mod === '{{ $key }}' ? 'bg-brand-700 text-white' : 'bg-white text-gray-700 hover:bg-slate-50'"
                        class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium"
                    >{{ \App\Support\AdminModules::label($key) }}</button>
                @endforeach
            </div>
            @foreach (config('bukti_dukung.modules') as $key => $module)
                <div x-show="mod === '{{ $key }}'" class="glass-panel divide-y divide-slate-200 overflow-hidden rounded-2xl">
                    @foreach ($module['levels'] as $no => $level)
                        <div class="grid gap-2 px-5 py-3 md:grid-cols-[11rem_1fr] md:items-center">
                            <p class="text-sm font-medium text-gray-900">Level {{ $no }} <span class="font-normal text-gray-500">· {{ \App\Models\EvidenceDocument::levelName($no) }}</span></p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($level['unsur'] as $unsur)
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-gray-700">{{ $unsur['label'] }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <livewire:evidence.evidence-upload-modal />
        <livewire:evidence.evidence-detail />

        <div
            x-show="toast"
            x-transition
            x-cloak
            class="fixed bottom-6 right-6 z-[60] max-w-sm rounded-2xl bg-slate-900 px-4 py-2 text-sm leading-snug text-white shadow-xl"
            x-text="toast"
        ></div>
    </div>
@endsection
