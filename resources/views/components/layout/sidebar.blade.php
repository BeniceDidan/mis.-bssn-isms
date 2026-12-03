@php
    // Urutan mengikuti alur kerja 8 modul (sama dengan $flowSteps di
    // guide/index.blade.php): SDM & Pengetahuan membekali orang dan
    // pengetahuannya, Aset jadi pusat data, lalu Keamanan, Risiko, Perubahan,
    // Layanan, dan Data & Informasi bekerja di atas aset itu.
    // 'short' dipakai di menu: kelompok "Manajemen" sudah menyebut kata
    // depannya, jadi nama panjang tidak turun ke dua baris.
    $groups = [
        null => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'o-home'],
        ],
        'Manajemen' => [
            ['label' => 'SDM', 'route' => 'hr-risks.index', 'icon' => 'o-users'],
            ['label' => 'Pengetahuan', 'route' => 'knowledge.index', 'icon' => 'o-light-bulb'],
            ['label' => 'Aset', 'route' => 'assets.index', 'icon' => 'o-archive-box'],
            ['label' => 'Keamanan Informasi', 'route' => 'security-programs.index', 'icon' => 'o-shield-check'],
            ['label' => 'Risiko', 'route' => 'risks.index', 'icon' => 'o-exclamation-triangle'],
            ['label' => 'Perubahan', 'route' => 'changes.index', 'icon' => 'o-arrow-path'],
            ['label' => 'Layanan', 'route' => 'services.index', 'icon' => 'o-wrench-screwdriver'],
            ['label' => 'Data & Informasi', 'route' => 'data-information.index', 'icon' => 'o-circle-stack'],
        ],
        // Bukan modul ke-9: alat lintas modul untuk menilai PDF bukti dukung
        // evaluasi kinerja pemerintah digital terhadap rubrik level.
        'Penilaian' => [
            ['label' => 'Evaluasi Bukti Dukung', 'route' => 'evidence.index', 'icon' => 'o-document-check'],
        ],
    ];
@endphp

<aside
    class="glass-panel-dark fixed inset-y-0 left-0 z-40 flex w-64 flex-col text-slate-300 transition-transform duration-300 ease-spring md:static md:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
        {{-- Logo Kominfo asli (public/images/kominfo-logo.png); bila berkasnya
             hilang, diganti huruf K polos. --}}
        <img
            src="{{ asset('images/kominfo-logo.png') }}"
            alt="Logo Kominfo"
            class="h-8 w-8 shrink-0 object-contain"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'"
        >
        <div class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-700 text-sm font-semibold text-white">K</div>
        <div class="leading-tight">
            <p class="text-[15px] font-semibold text-white">BSSN ISMS</p>
            <p class="text-xs text-slate-400">Manajemen SPBE</p>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4">
        @foreach ($groups as $heading => $items)
            @if ($heading)
                <p class="mb-2 mt-6 px-3 text-xs text-slate-400">{{ $heading }}</p>
            @endif
            <div class="space-y-0.5">
                @foreach ($items as $item)
                    @php
                        $isRoutable = \Illuminate\Support\Facades\Route::has($item['route']);
                        $isActive = $isRoutable && request()->routeIs($item['route']);
                    @endphp
                    <a
                        href="{{ $isRoutable ? route($item['route']) : '#' }}"
                        @if ($isActive) aria-current="page" @endif
                        @class([
                            'flex h-9 items-center gap-2.5 rounded-lg px-3 text-sm transition-colors duration-150 ease-spring',
                            'bg-white/10 font-medium text-white shadow-[inset_0_1px_0_rgb(255_255_255/0.08)]' => $isActive,
                            'text-slate-300 hover:bg-white/5 hover:text-white' => ! $isActive,
                        ])
                    >
                        <x-dynamic-component
                            :component="'heroicon-' . $item['icon']"
                            class="size-4.5 shrink-0 {{ $isActive ? 'text-white' : 'text-slate-400' }}"
                        />
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="border-t border-white/10 px-5 py-3 font-mono text-xs text-slate-500">
        v1.0.0
    </div>
</aside>

<div
    x-show="sidebarOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-cloak
    @click="sidebarOpen = false"
    class="fixed inset-x-0 bottom-0 top-16 z-30 bg-slate-900/50 md:hidden"
></div>
