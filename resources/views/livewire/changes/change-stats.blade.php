{{-- Unslop 1 Des 2026: angka modul dalam satu panel register, bukan kartu-kartu terpisah; aktivitas di sampingnya supaya tabel utama naik. --}}
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    <dl @class([
        'grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-gray-200 lg:grid-cols-1',
        'lg:col-span-3 lg:grid-cols-4' => $recentActivity->isEmpty(),
    ])>
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Total perubahan</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($totalChanges) }}</dd>
        </div>
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Risiko inheren tinggi</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($highRiskChanges) }}</dd>
        </div>
    </dl>
    @if ($recentActivity->isNotEmpty())
        <div class="min-w-0 lg:col-span-2">
            <x-activity-feed :items="$recentActivity" title="Aktivitas perubahan terbaru" />
        </div>
    @endif
</div>
