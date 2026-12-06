{{-- Angka ringkas modul dalam satu baris. Panel aktivitas dihapus 8 Des 2026 (isinya sudah ada di Dashboard dan Riwayat Terkait). --}}
<div>
    <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-gray-200 lg:grid-cols-5">
        <div class="col-span-2 flex flex-col justify-center bg-white px-5 py-4 lg:col-span-1">
            <dt class="text-sm text-gray-600">Program kerja</dt>
            <dd class="mt-1 text-2xl font-medium tabular-nums text-gray-900">{{ number_format($totalRecords) }}</dd>
        </div>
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
</div>
