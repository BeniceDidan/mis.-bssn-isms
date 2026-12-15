{{-- Angka ringkas modul dalam satu baris. Panel aktivitas dihapus 8 Des 2026 (isinya sudah ada di Dashboard dan Riwayat Terkait). --}}
<div>
    <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-gray-200">
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Total perubahan</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($totalChanges) }}</dd>
        </div>
        <div class="flex flex-col justify-center bg-white px-5 py-4">
            <dt class="text-sm text-gray-600">Risiko inheren tinggi</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($highRiskChanges) }}</dd>
        </div>
    </dl>
</div>
