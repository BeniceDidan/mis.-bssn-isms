@props(['value' => null, 'empty' => 'Tidak terkait pegawai'])
{{--
    Isian "Pegawai": memilih orang lewat nama, bukan mengetik Kode Personil
    (8 Des 2026). Nilai yang tersimpan tetap kodenya. Kode lama yang tidak ada
    di daftar (dibuat otomatis, tidak tersambung ke siapa pun) tetap dipertahankan
    lewat pilihan pertama, supaya menyimpan ulang tidak mengganti kodenya.
--}}
@php
    $people = \App\Support\Personnel::options();
    $keep = filled($value) && ! array_key_exists($value, $people);
@endphp
<div data-tour="personnel-field">
    <label class="mb-1 block text-sm font-medium text-gray-700">Pegawai</label>
    <select {{ $attributes->merge(['class' => 'w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150']) }}>
        <option value="{{ $keep ? $value : '' }}">{{ $empty }}</option>
        @foreach ($people as $ref => $name)
            <option value="{{ $ref }}">{{ $name }}</option>
        @endforeach
    </select>
</div>
