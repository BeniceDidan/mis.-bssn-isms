@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-medium text-gray-900">Dashboard</h1>
            <p class="mt-1 text-sm text-gray-500">{{ now()->translatedFormat('l, j F Y') }}</p>
        </div>
        {{-- Tur lengkap 8 modul. Dulu tombol "Mulai Tutorial" di bilah atas; dipindah ke sini
             (8 Des 2026) supaya setiap halaman hanya punya satu tombol Tutorial. --}}
        <button
            type="button"
            onclick="window.startTour && window.startTour()"
            title="Tur keliling 8 modul"
            class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-sm text-gray-700 transition-colors duration-150 hover:bg-slate-50"
        >
            <x-heroicon-o-play class="h-4 w-4 text-gray-500" />
            Tutorial
        </button>
    </div>

    <livewire:dashboard />
@endsection
