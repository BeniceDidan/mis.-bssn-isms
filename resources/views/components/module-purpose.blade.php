@props(['module'])

{{-- Satu kalimat "modul ini buat apa" di bawah judul. Isinya dari App\Support\ModulePurpose. --}}
@if ($text = \App\Support\ModulePurpose::text($module))
    <p class="mt-1 text-sm text-gray-500">{{ $text }}</p>
@endif
