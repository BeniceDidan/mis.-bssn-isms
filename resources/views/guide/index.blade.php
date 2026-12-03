@extends('layouts.app')

@section('title', 'Panduan')

{{--
    Panduan pengguna. Dasar (docs/riset/06-alur-dan-bahasa.md): Permenkomdigi
    6/2025 meminta manual penggunaan serta rancangan alur proses dan integrasi
    aplikasi SPBE. Disederhanakan 29 Nov 2026 atas masukan pengguna ("alurnya
    kurang bagus, buat simpel, hapus tulisan tidak penting"): alur per modul
    dan catatan teknis dihapus karena sudah ada di baris alur tiap modul,
    tombol Alur Data, dan Asisten. Tabel "Setelah disimpan" tetap dari
    App\Support\IntegrationMap, sumber yang sama dengan Asisten.
--}}

@php
    $flow = [
        ['Aset', 'assets.index'], ['Risiko', 'risks.index'],
    ];
    $followUps = [
        ['Keamanan Informasi', 'security-programs.index'], ['Perubahan', 'changes.index'],
        ['Data & Informasi', 'data-information.index'], ['Layanan', 'services.index'],
    ];
    $steps = [
        'Daftarkan perangkat, aplikasi, dan data kantor di <a href="' . route('assets.index') . '" class="font-medium text-brand-700 hover:underline">Manajemen Aset</a>.',
        'Catat risiko di <a href="' . route('risks.index') . '" class="font-medium text-brand-700 hover:underline">Manajemen Risiko</a> dan pilih asetnya. Risiko Tinggi atau Kritis langsung memberi tugas ke modul lain.',
        'Admin tiap modul memeriksa tugas itu. Statusnya Menunggu Verifikasi sampai disetujui.',
        'Simpan SOP di <a href="' . route('knowledge.index') . '" class="font-medium text-brand-700 hover:underline">Manajemen Pengetahuan</a> dan catat orang yang mengurus di <a href="' . route('hr-risks.index') . '" class="font-medium text-brand-700 hover:underline">Manajemen SDM</a>.',
    ];
    $askExamples = [
        'Alur aplikasi ini bagaimana?',
        'Modul mana yang diisi duluan?',
        'Kalau risiko jadi kritis, datanya ke mana saja?',
        'Kode Personil itu apa?',
        'Catat risiko server kepanasan',
    ];
@endphp

@section('content')
    <h1 class="text-xl font-medium text-gray-900">Panduan</h1>

    <section class="glass-panel rounded-2xl p-6">
        <h2 class="text-base font-medium text-gray-900">Alur kerja</h2>
        <div class="mt-3 flex flex-wrap items-center gap-1.5 text-xs">
            @foreach ($flow as [$label, $route])
                <a href="{{ route($route) }}" class="rounded-lg {{ $loop->last ? 'bg-brand-700 font-semibold text-white' : 'border border-slate-200 bg-white text-gray-700 hover:border-brand-300' }} px-3 py-1">{{ $label }}</a>
                <span class="px-0.5 text-gray-400" aria-hidden="true">→</span>
            @endforeach
            @foreach ($followUps as [$label, $route])
                <a href="{{ route($route) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1 text-gray-700 hover:border-brand-300">{{ $label }}</a>
            @endforeach
        </div>
        <ol class="mt-4 list-decimal space-y-2 pl-5 text-sm text-gray-700 marker:text-gray-400">
            @foreach ($steps as $step)
                <li>{!! $step !!}</li>
            @endforeach
        </ol>
    </section>

    <section id="alur" class="glass-panel scroll-mt-24 rounded-2xl p-6">
        <h2 class="text-base font-medium text-gray-900">Setelah disimpan, datanya ke mana</h2>
        <div class="mt-3 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-medium text-gray-500">
                        <th class="py-2 pr-4 font-medium">Yang Anda lakukan</th>
                        <th class="py-2 pr-4 font-medium">Di</th>
                        <th class="py-2 font-medium">Yang terjadi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 align-top">
                    @foreach (\App\Support\IntegrationMap::EVENTS as $event)
                        <tr>
                            <td class="py-3 pr-4 font-medium text-gray-900">{{ $event['action'] }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ $event['where'] }}</td>
                            @php $first = \Illuminate\Support\Str::contains($event['result'], '. ') ? \Illuminate\Support\Str::before($event['result'], '. ') . '.' : $event['result']; @endphp
                            <td class="py-3 text-gray-700" title="{{ $event['result'] }}">{{ $first }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="glass-panel rounded-2xl p-6">
        <h2 class="text-base font-medium text-gray-900">Penghubung antarmodul</h2>
        <dl class="mt-3 grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="font-medium text-gray-900">Kode Aset</dt>
                <dd class="mt-1 text-gray-600">Dipilih lewat kolom Aset Terkait. Semua catatan satu aset terkumpul di detail aset itu.</dd>
            </div>
            <div>
                <dt class="font-medium text-gray-900">Kode Personil</dt>
                <dd class="mt-1 text-gray-600">Kode yang sama berarti orang yang sama. Kosongkan saja, sistem membuatnya.</dd>
            </div>
        </dl>
    </section>

    <section class="glass-panel rounded-2xl p-6">
        <h2 class="text-base font-medium text-gray-900">Peran</h2>
        <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm text-gray-700 marker:text-gray-400">
            <li>Semua pengguna boleh menambah dan mengubah data.</li>
            <li>Setiap admin memegang satu modul dan memeriksa data yang masuk ke modulnya.</li>
        </ul>
    </section>

    <section class="glass-panel rounded-2xl p-6">
        <h2 class="text-base font-medium text-gray-900">Tanya Asisten</h2>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($askExamples as $q)
                <button type="button" x-data @click="$dispatch('assistant-ask', { text: @js($q) })" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-left text-sm text-gray-700 hover:border-brand-300 hover:bg-slate-50">{{ $q }}</button>
            @endforeach
        </div>
    </section>
@endsection
