<?php

namespace App\Livewire;

use App\Enums\Level;
use App\Enums\RiskStatus;
use App\Models\Asset;
use App\Models\Change;
use App\Models\DataInformation;
use App\Models\HrRisk;
use App\Models\KnowledgeAsset;
use App\Models\Risk;
use App\Models\SecurityProgram;
use App\Models\Service;
use App\Models\ServiceTicket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Livewire\Component;

/**
 * The Dashboard is a pure module hub — one tile per ISMS module, active
 * ones showing a live record count and linking to their own page (which
 * carries its own stats/activity widgets), inactive ones marked "Segera
 * Hadir". Per-module metrics used to live here directly; they moved into
 * each module's own index page so this stays a launcher, not a duplicate
 * of every module's content.
 *
 * Tile order follows the "Alur Korelasi 8 Manajemen" flowchart (the
 * benang merah/common thread the user described): SDM feeds Pengetahuan,
 * which informs Aset, which is assessed for Keamanan and Risiko, which
 * triggers Perubahan, which updates Layanan and, in turn, Data & Informasi
 * — not alphabetical or build order.
 */
class Dashboard extends Component
{
    public function render()
    {
        $modules = [
            ['label' => 'Manajemen SDM', 'route' => 'hr-risks.index', 'icon' => 'o-users', 'color' => 'slate', 'description' => 'risiko pegawai & pihak ketiga', 'count' => HrRisk::count()],
            ['label' => 'Manajemen Pengetahuan', 'route' => 'knowledge.index', 'icon' => 'o-light-bulb', 'color' => 'amber', 'description' => 'dokumen SOP & manual', 'count' => KnowledgeAsset::count()],
            ['label' => 'Manajemen Aset', 'route' => 'assets.index', 'icon' => 'o-archive-box', 'color' => 'teal', 'description' => 'aset TIK terdaftar', 'count' => Asset::count()],
            ['label' => 'Manajemen Keamanan Informasi', 'route' => 'security-programs.index', 'icon' => 'o-shield-check', 'color' => 'emerald', 'description' => 'program kerja keamanan', 'count' => SecurityProgram::count()],
            ['label' => 'Manajemen Risiko', 'route' => 'risks.index', 'icon' => 'o-exclamation-triangle', 'color' => 'purple', 'description' => 'risiko TIK tercatat', 'count' => Risk::count()],
            ['label' => 'Manajemen Perubahan', 'route' => 'changes.index', 'icon' => 'o-arrow-path', 'color' => 'indigo', 'description' => 'perubahan aset TIK', 'count' => Change::count()],
            ['label' => 'Manajemen Layanan', 'route' => 'services.index', 'icon' => 'o-wrench-screwdriver', 'color' => 'rose', 'description' => 'layanan TIK', 'count' => Service::count()],
            ['label' => 'Manajemen Data & Informasi', 'route' => 'data-information.index', 'icon' => 'o-circle-stack', 'color' => 'sky', 'description' => 'catatan pengelolaan data', 'count' => DataInformation::count()],
        ];

        foreach ($modules as &$module) {
            $module['enabled'] = $module['route'] && Route::has($module['route']);
        }

        return view('livewire.dashboard', [
            'modules' => $modules,
            'activeCount' => count(array_filter($modules, fn ($m) => $m['enabled'])),
            ...$this->needsAction(),
        ]);
    }

    /**
     * "Perlu tindakan" (ditambah 1 Des 2026 atas permintaan pengguna, bagian
     * dari unslop: dashboard butuh satu isi yang berguna, bukan hanya ubin).
     * Risiko Tinggi/Kritis yang belum Selesai dan tiket P1/P2 yang masih
     * terbuka, paling mendesak di atas. Untuk membatalkan: hapus metode ini,
     * baris ...$this->needsAction() di atas, dan <x-perlu-tindakan> di view.
     *
     * @return array{urgentRisks: \Illuminate\Support\Collection, urgentRiskTotal: int, urgentTickets: \Illuminate\Support\Collection, urgentTicketTotal: int}
     */
    private function needsAction(): array
    {
        $risks = fn (): Builder => Risk::query()
            ->whereIn('risk_level', [Level::Kritis->value, Level::Tinggi->value])
            ->where('status', '!=', RiskStatus::Closed->value);
        $tickets = fn (): Builder => ServiceTicket::query()
            ->whereIn('priority', ['P1', 'P2'])
            ->where(fn ($q) => $q->whereNull('status')->orWhereNotIn(DB::raw('lower(status)'), ['selesai', 'ditutup']));

        return [
            'urgentRisks' => $risks()->with('asset')
                ->orderByRaw("case when risk_level = 'kritis' then 0 else 1 end")
                ->latest('id')->take(5)->get(),
            'urgentRiskTotal' => $risks()->count(),
            'urgentTickets' => $tickets()->with('service')
                ->orderBy('priority')->latest('id')->take(5)->get(),
            'urgentTicketTotal' => $tickets()->count(),
        ];
    }
}
