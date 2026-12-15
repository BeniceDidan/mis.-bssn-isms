@extends('layouts.app')

@section('title', 'Manajemen Data & Informasi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-medium text-gray-900">Manajemen Data & Informasi</h1>
            <x-module-purpose module="data_informasi" />
        </div>
        <div class="flex flex-wrap items-center gap-2" x-data>
            <button
                type="button"
                onclick="window.startModuleTour && window.startModuleTour('data_informasi')"
                title="Tutorial modul ini"
                class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-sm text-gray-700 transition-colors duration-150 hover:bg-slate-50"
            >
                <x-heroicon-o-play class="h-4 w-4 text-gray-500" />
                Tutorial
            </button>
            <x-integration-map module="data_informasi" />
            @if (auth()->user()?->canWrite())
                <button
                    @click="$dispatch('open-data-information-importer')"
                    class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-sm text-gray-700 transition-colors duration-150 hover:bg-slate-50"
                >
                    <x-heroicon-o-arrow-up-tray class="h-4 w-4 text-gray-500" />
                    Impor Excel
                </button>
                <button
                    data-tour="add-button"
                    @click="$dispatch('open-data-information-form')"
                    class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand-700 px-3 text-sm font-medium text-white transition-colors duration-150 hover:bg-brand-800"
                >
                    <x-heroicon-o-plus class="h-4 w-4" />
                    Catatan Baru
                </button>
            @endif
        </div>
    </div>


    @if (auth()->user()?->admin_module === 'data_informasi')
        <livewire:admin-verification-queue />
    @endif

    <livewire:data-information.data-information-stats />
    <livewire:data-information.data-information-table />
    <livewire:data-information.data-information-form-modal />
    <livewire:data-information.data-information-importer />

    @if (request()->boolean('create'))
        <div x-data x-init="$dispatch('open-data-information-form')"></div>
    @endif
@endsection
