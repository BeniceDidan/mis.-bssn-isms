{{-- Angka ringkas modul dalam satu baris. Panel aktivitas dihapus 8 Des 2026 (isinya sudah ada di Dashboard dan Riwayat Terkait). --}}
<div>
    <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-gray-200 lg:grid-cols-4">
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Total aset</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($totalAssets) }}</dd>
        </div>
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Aset Tinggi/Kritis</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($highCriticalityAssets) }}</dd>
        </div>
        <div class="col-span-2 bg-white px-5 py-4">
            @php $total = $assetsByCriticality->sum(); @endphp
            <dt class="text-sm text-gray-600">Per kritikalitas</dt>
            <dd class="mt-2">
                @if ($total > 0)
                    <ul class="space-y-1 text-sm">
                        @foreach ($levels as $level)
                            @php $count = $assetsByCriticality[$level->value] ?? 0; @endphp
                            @if ($count > 0)
                                <li class="flex items-center justify-between">
                                    <span class="flex items-center gap-2 text-gray-600">
                                        <span class="h-2 w-2 rounded-full" style="background-color: {{ $level->accentHex() }}"></span>
                                        {{ $level->label() }}
                                    </span>
                                    <span class="tabular-nums text-gray-900">{{ $count }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-gray-400">Belum ada data.</p>
                @endif
            </dd>
        </div>
    </dl>
</div>
