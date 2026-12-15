@extends('layouts.app')

@section('title', 'Panduan')

{{--
    Panduan pengguna: satu tabel modul (8 Des 2026, user minta setiap
    manajemen langsung jelas "oh ini buat ini"). Isinya dari
    App\Support\ModulePurpose, sumber yang sama dengan kalimat di bawah judul
    tiap modul. Alur data per modul ada di tombol Alur Data tiap modul dan
    dijawab Asisten. id="alur" tetap dipakai tautan dari tombol Alur Data.
--}}

@section('content')
    <h1 class="text-xl font-medium text-gray-900">Panduan</h1>

    <section id="alur" class="glass-panel scroll-mt-24 overflow-x-auto rounded-2xl">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs font-medium text-gray-500">
                    <th class="px-6 py-3 font-medium">Modul</th>
                    <th class="px-6 py-3 font-medium">Buat apa</th>
                    <th class="px-6 py-3 font-medium">Siapa mengisi</th>
                    <th class="px-6 py-3 font-medium">Siapa memeriksa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 align-top">
                @foreach (\App\Support\ModulePurpose::MODULES as $module)
                    <tr>
                        <td class="min-w-[12rem] px-6 py-3">
                            <a href="{{ route($module['route']) }}" class="font-medium text-brand-700 hover:underline">{{ $module['label'] }}</a>
                        </td>
                        <td class="min-w-[16rem] px-6 py-3 text-gray-700">{{ $module['text'] }}</td>
                        <td class="min-w-[9rem] px-6 py-3 text-gray-600">{{ $module['pengisi'] }}</td>
                        <td class="min-w-[9rem] px-6 py-3 text-gray-600">{{ $module['pemeriksa'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
