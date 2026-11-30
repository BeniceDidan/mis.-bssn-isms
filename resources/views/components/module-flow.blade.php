@props(['module'])

{{--
    Alur modul di bawah judul halaman. Dua baris berlabel: modul asal data dan
    modul tujuan (dibuat ulang 1 Des 2026: deretan gelembung tanpa label
    membingungkan karena modul yang sama bisa muncul di kedua sisi panah).
    Hanya 8 modul yang ditampilkan; fitur seperti Analisis tiket ada di Alur Data.
    Isinya dari App\Support\IntegrationMap, sama dengan Alur Data dan Asisten.
--}}
@php
    $map = \App\Support\IntegrationMap::for($module);
    $pages = [
        'SDM' => route('hr-risks.index'),
        'Pengetahuan' => route('knowledge.index'),
        'Aset' => route('assets.index'),
        'Keamanan Informasi' => route('security-programs.index'),
        'Risiko' => route('risks.index'),
        'Perubahan' => route('changes.index'),
        'Layanan' => route('services.index'),
        'Data & Informasi' => route('data-information.index'),
    ];
    $alias = ['Impor Excel' => 'Excel', 'Analisis AI tiket' => 'Analisis tiket'];
    $side = function (string $dir) use ($map, $pages, $alias) {
        $out = [];
        foreach ($map['flows'] as $flow) {
            if ($flow['dir'] !== $dir) {
                continue;
            }
            $names = preg_split('/,\s*|\s+dan\s+/u', preg_replace('/\s*\(.*?\)/u', '', $flow['to']));
            foreach ($names as $name) {
                $name = trim(preg_replace('/^Manajemen\s+/u', '', trim($name)));
                $name = $alias[$name] ?? $name;
                if (! array_key_exists($name, $pages)) {
                    continue;
                }
                $out[$name] ??= ['url' => $pages[$name], 'auto' => false, 'why' => []];
                $out[$name]['auto'] = $out[$name]['auto'] || $flow['type'] === 'auto';
                $out[$name]['why'][] = $flow['text'];
            }
        }

        return $out;
    };
    $from = $map ? $side('in') : [];
    $to = $map ? $side('out') : [];
    $self = $map ? preg_replace('/^Manajemen\s+/u', '', $map['label']) : '';
@endphp

@if ($map && ($from || $to))
    <dl class="grid gap-2 text-sm sm:grid-cols-[7rem_1fr]" data-tour="module-flow">
        @foreach (['Datang dari' => $from, 'Dikirim ke' => $to] as $label => $items)
            @continue(! $items)
            <dt class="pt-1 text-gray-500">{{ $label }}</dt>
            <dd class="flex flex-wrap gap-1.5">
                @foreach ($items as $name => $item)
                    <a
                        href="{{ $item['url'] }}"
                        title="{{ implode(' ', array_unique($item['why'])) }}"
                        class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs text-gray-700 transition-colors duration-150 hover:border-brand-300 hover:text-brand-700"
                    >{{ $name }}</a>
                @endforeach
            </dd>
        @endforeach
    </dl>
@endif
