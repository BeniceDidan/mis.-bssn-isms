@props(['data' => null, 'title' => 'Kolom Tambahan'])
{{--
    Isi dynamic_data di panel detail 9 modul. Kunci internal tidak ditampilkan
    mentah (dulu "auto_generated_from_risk RSK-2026-0006" muncul apa adanya):
    asal-usul dari risiko ditulis sebagai kalimat dengan tautan ke risikonya,
    kunci lain yang diawali "auto_" atau "_" disembunyikan.
--}}
@php
    $data = is_array($data) ? $data : [];
    $fromRisk = $data['auto_generated_from_risk'] ?? null;
    $rest = collect($data)->reject(fn ($value, $key) => str_starts_with((string) $key, 'auto_') || str_starts_with((string) $key, '_'));
@endphp

@if ($fromRisk)
    <p class="border-t border-slate-200 px-5 py-4 text-sm text-gray-700">
        Dibuat otomatis karena risiko
        <a href="{{ route('risks.index', ['search' => $fromRisk]) }}" class="font-mono text-brand-700 hover:underline">{{ $fromRisk }}</a>
        mencapai level Tinggi atau Kritis.
    </p>
@endif

@if ($rest->isNotEmpty())
    <div class="border-t border-slate-200 px-5 py-4">
        <p class="mb-2 text-xs font-medium text-gray-500">{{ $title }}</p>
        <dl class="divide-y divide-slate-200">
            @foreach ($rest as $key => $value)
                <div class="grid grid-cols-2 gap-2 py-2.5 text-sm">
                    <dt class="text-gray-500">{{ $key }}</dt>
                    <dd class="break-words text-gray-900">{{ is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
@endif
