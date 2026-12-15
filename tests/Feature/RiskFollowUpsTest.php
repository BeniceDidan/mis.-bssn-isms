<?php

namespace Tests\Feature;

use App\Livewire\Changes\ChangeTable;
use App\Livewire\Risks\RiskTable;
use App\Models\Asset;
use App\Models\Change;
use App\Models\Risk;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Evaluasi ulang 7 Des 2026: alur antarmodul harus terlihat di layar.
 * Detail risiko menampilkan tindak lanjut yang dibuatnya, dan detail
 * tindak lanjut menyebut risiko asalnya dengan kalimat, bukan kunci
 * teknis "auto_generated_from_risk".
 */
class RiskFollowUpsTest extends TestCase
{
    use RefreshDatabase;

    private function criticalRiskOnServedAsset(): Risk
    {
        $asset = Asset::create(['asset_code' => 'AST-UJI-0001', 'category' => 'perangkat_lunak', 'sub_classification' => 'Aplikasi',
            'name' => 'Portal Uji', 'criticality_level' => 'sedang', 'verification_status' => 'tervalidasi', 'dynamic_data' => []]);
        $service = Service::create(['name' => 'Layanan Portal', 'verification_status' => 'tervalidasi', 'dynamic_data' => []]);
        $service->assets()->sync([$asset->id]);

        return Risk::create(['risk_code' => 'RSK-UJI-0001', 'title' => 'Portal diretas', 'asset_id' => $asset->id, 'category' => 'teknis',
            'likelihood' => 'kritis', 'impact' => 'kritis', 'risk_level' => 'kritis', 'status' => 'open', 'verification_status' => 'tervalidasi']);
    }

    public function test_a_critical_risk_lists_its_follow_ups(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']));
        $risk = $this->criticalRiskOnServedAsset();

        $rows = $risk->followUps();

        $this->assertSame(['Keamanan Informasi', 'Perubahan', 'Data & Informasi', 'Tiket Layanan Portal'], $rows->pluck('module')->all());
        $this->assertSame(['Menunggu verifikasi', 'Menunggu verifikasi', 'Menunggu verifikasi', 'Baru'], $rows->pluck('status')->all());

        Livewire::test(RiskTable::class)
            ->call('viewDetail', $risk->id)
            ->assertSee('Tindak lanjut otomatis')
            ->assertSee('Tiket Layanan Portal')
            ->assertDontSee('auto_generated_from_risk');
    }

    public function test_a_follow_up_names_its_source_risk_in_words(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']));
        $this->criticalRiskOnServedAsset();
        $change = Change::where('dynamic_data->auto_generated_from_risk', 'RSK-UJI-0001')->firstOrFail();

        Livewire::test(ChangeTable::class)
            ->call('viewDetail', $change->id)
            ->assertSee('Dibuat otomatis karena risiko')
            ->assertSee('RSK-UJI-0001')
            ->assertDontSee('auto_generated_from_risk');
    }
}
