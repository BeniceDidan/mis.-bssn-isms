<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk &mdash; BSSN ISMS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="h-full bg-slate-100 font-sans text-gray-900 antialiased">
    {{-- Dua panel: kiri isi aplikasinya (hanya layar lebar), kanan formulir.
         Gumpalan warna, kanvas partikel, ikon melayang, dan ilustrasi perisai
         beranimasi dihapus 1 Des 2026 (unslop): halaman ini cukup menyebut
         aplikasi apa ini, lalu formulir masuk. --}}
    <div class="flex min-h-full items-center justify-center p-4 sm:p-8">
        <div
            class="glass-panel flex w-full max-w-4xl overflow-hidden rounded-2xl"
            x-data="{ mode: 'signin' }"
        >
            <section class="hidden min-h-[560px] w-1/2 shrink-0 flex-col justify-between gap-12 bg-brand-900 p-10 text-slate-300 lg:flex">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/kominfo-logo.png') }}" alt="Logo Kominfo" class="h-9 w-9 object-contain">
                    <div class="leading-tight">
                        <p class="text-[15px] font-semibold text-white">BSSN ISMS</p>
                        <p class="text-xs text-slate-400">Manajemen SPBE</p>
                    </div>
                </div>

                <div>
                    <h1 class="max-w-[18ch] text-3xl font-medium leading-tight text-white text-balance">
                        Aset, risiko, dan layanan TIK dalam satu catatan
                    </h1>
                    <p class="mt-4 max-w-[38ch] text-sm leading-6 text-slate-400">
                        Delapan manajemen SPBE saling tersambung lewat kode aset dan kode personil.
                        Risiko besar langsung sampai ke bagian yang harus menangani.
                    </p>
                </div>

                <ul class="grid grid-cols-2 gap-x-6 gap-y-2 border-t border-white/10 pt-6 text-sm">
                    @foreach (['SDM', 'Pengetahuan', 'Aset', 'Keamanan Informasi', 'Risiko', 'Perubahan', 'Layanan', 'Data & Informasi'] as $modul)
                        <li class="flex items-center gap-2 text-slate-300">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-slate-500"></span>
                            {{ $modul }}
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="flex w-full items-center justify-center bg-white p-6 sm:p-10 lg:w-1/2">
                <div x-show="mode === 'signin'" class="w-full max-w-sm">
                    <livewire:auth.login />
                </div>
                <div x-show="mode === 'forgot'" x-cloak class="w-full max-w-sm">
                    <livewire:auth.forgot-password />
                </div>
            </section>
        </div>
    </div>

    @livewireScripts
</body>
</html>
