{{-- Unslop 1 Des 2026: angka modul dalam satu panel register, bukan kartu-kartu terpisah; aktivitas di sampingnya supaya tabel utama naik. --}}
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    <dl @class([
        'grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-gray-200',
        'lg:col-span-3 lg:grid-cols-4' => $recentActivity->isEmpty(),
    ])>
        <div class="flex flex-col justify-center bg-white px-5 py-4 col-span-2">
            <dt class="text-sm text-gray-600">Program kerja</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($totalRecords) }}</dd>
        </div>
        {{-- Modul ini tidak punya asset_id per baris (sumbernya rencana kerja),
             jadi angka hidup dari modul lain jadi bukti rencana dijalankan. --}}
        <div class="col-span-2 bg-white px-5 pb-1 pt-3 text-xs text-gray-500">Dari modul lain</div>
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Aset terdaftar</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($assetCount) }}</dd>
        </div>
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Risiko tercatat</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($riskCount) }}</dd>
        </div>
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Risiko Tinggi/Kritis</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($severeRiskCount) }}</dd>
        </div>
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Sosialisasi &amp; pelatihan</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($sharingActivityCount) }}</dd>
        </div>
    </dl>
    @if ($recentActivity->isNotEmpty())
        <div class="min-w-0 lg:col-span-2">
            <x-activity-feed :items="$recentActivity" title="Aktivitas terbaru" />
        </div>
    @endif
</div>
