@extends('layouts.app')

@section('title', 'Manajemen Layanan')

@section('content')
    <div x-data="{ tab: new URLSearchParams(window.location.search).get('tab') || 'katalog' }" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-medium text-gray-900">Manajemen Layanan</h1>
                <x-module-purpose module="layanan" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    onclick="window.startModuleTour && window.startModuleTour('layanan')"
                    title="Tutorial modul ini"
                    class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-sm text-gray-700 transition-colors duration-150 hover:bg-slate-50"
                >
                    <x-heroicon-o-play class="h-4 w-4 text-gray-500" />
                    Tutorial
                </button>
                <x-integration-map module="layanan" />
                <div x-show="tab === 'helpdesk'" x-cloak><x-ai-guide feature="triase" /></div>
                @if (auth()->user()?->canWrite())
                    <button
                        x-show="tab === 'katalog'"
                        @click="$dispatch('open-service-importer')"
                        class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-sm text-gray-700 transition-colors duration-150 hover:bg-slate-50"
                    >
                        <x-heroicon-o-arrow-up-tray class="h-4 w-4 text-gray-500" />
                        Impor Excel
                    </button>
                    <button
                        data-tour="add-button"
                        @click="tab === 'helpdesk' ? $dispatch('open-service-ticket-form') : $dispatch('open-service-form')"
                        class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand-700 px-3 text-sm font-medium text-white transition-colors duration-150 hover:bg-brand-800"
                    >
                        <x-heroicon-o-plus class="h-4 w-4" />
                        <span x-text="tab === 'helpdesk' ? 'Tiket Baru' : 'Layanan Baru'">Layanan Baru</span>
                    </button>
                @endif
            </div>
        </div>

        <div class="glass-panel flex flex-wrap gap-1 rounded-2xl p-1.5 shadow-lg">
            @foreach ([
                ['key' => 'katalog', 'label' => 'Katalog Layanan', 'icon' => 'o-wrench-screwdriver'],
                ['key' => 'helpdesk', 'label' => 'Tiket Helpdesk', 'icon' => 'o-inbox-stack'],
            ] as $t)
                <button
                    data-tour="tab-{{ $t['key'] }}"
                    @click="tab = '{{ $t['key'] }}'"
                    :class="tab === '{{ $t['key'] }}' ? 'bg-brand-700 text-white shadow-md' : 'text-gray-600 hover:bg-slate-50'"
                    class="flex items-center gap-1.5 rounded-xl px-3 py-2 text-sm font-medium transition duration-150 ease-spring"
                >
                    <x-dynamic-component :component="'heroicon-' . $t['icon']" class="h-4 w-4" />
                    {{ $t['label'] }}
                </button>
            @endforeach
        </div>


        @if (auth()->user()?->admin_module === 'layanan')
            <livewire:admin-verification-queue />
        @endif

        <div x-show="tab === 'katalog'" x-cloak class="space-y-6">
            <livewire:services.service-stats />
            <livewire:services.service-table />
        </div>

        <div
            x-show="tab === 'helpdesk'"
            x-cloak
            data-tour="helpdesk-panel"
            x-data="{ toast: null }"
            x-on:toast.window="toast = $event.detail.message; setTimeout(() => toast = null, Math.min(9000, Math.max(3000, $event.detail.message.length * 55)))"
        >
            <livewire:services.helpdesk-queue />
            <div x-show="toast" x-transition x-cloak class="fixed bottom-6 right-6 z-[60] max-w-sm rounded-2xl bg-slate-900 px-4 py-2 text-sm leading-snug text-white shadow-xl" x-text="toast"></div>
        </div>

        <livewire:services.service-form-modal />
        <livewire:services.service-ticket-form-modal />
        <livewire:services.service-evaluation-form-modal />
        <livewire:services.service-importer />

        @if (request()->boolean('create'))
            <div x-data x-init="$dispatch('open-service-form')"></div>
        @elseif (request('create') === 'tiket')
            {{-- Asisten: "catat gangguan …" membuka Tiket Baru yang sudah terisi (resources/js/point.js). --}}
            <div x-data x-init="$dispatch('open-service-ticket-form')"></div>
        @endif
    </div>
@endsection
