<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\HrRisk;
use App\Models\KnowledgeAsset;
use App\Models\KnowledgeExpert;
use App\Models\Risk;
use App\Models\Service;
use App\Models\User;
use App\Support\ModulePurpose;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Semua halaman modul terbuka dengan data di dalamnya (8 Des 2026: halaman
 * Aset sempat rusak setelah kolom Terhubung disederhanakan, dan tidak ada
 * tes yang membuka halamannya). Juga memastikan kalimat "buat apa" tampil
 * di bawah judul, nama panjang tidak dipotong, dan Kode Personil dipilih
 * lewat nama.
 */
class ModulePagesRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_module_page_renders_with_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'admin_module' => 'risiko']));

        $longName = 'Server Basis Data Terpusat Sistem Informasi Kepegawaian dan Keuangan Daerah';
        $asset = Asset::create(['asset_code' => 'AST-UJI-0001', 'category' => 'perangkat_keras', 'sub_classification' => 'Server',
            'name' => $longName, 'criticality_level' => 'tinggi', 'verification_status' => 'tervalidasi', 'dynamic_data' => []]);
        Service::create(['name' => 'Layanan Website Resmi', 'verification_status' => 'tervalidasi', 'dynamic_data' => []])
            ->assets()->sync([$asset->id]);
        // Risiko Kritis: tindak lanjut otomatis ikut muncul di Keamanan, Perubahan, Data, dan tiket.
        Risk::create(['risk_code' => 'RSK-UJI-0001', 'title' => 'Kegagalan disk server', 'category' => 'teknis', 'asset_id' => $asset->id,
            'likelihood' => 'kritis', 'impact' => 'kritis', 'risk_level' => 'kritis', 'status' => 'open']);
        HrRisk::create(['title' => 'Satu-satunya admin server', 'subject' => 'Budi Santoso', 'personnel_ref' => 'PSN-AAA111',
            'verification_status' => 'tervalidasi', 'dynamic_data' => []]);
        KnowledgeAsset::create(['title' => 'SOP Pencadangan Data', 'asset_id' => $asset->id, 'verification_status' => 'tervalidasi', 'dynamic_data' => []]);
        KnowledgeExpert::create(['nama_pegawai' => 'Siti Rahma', 'personnel_ref' => 'PSN-BBB222', 'verification_status' => 'tervalidasi', 'dynamic_data' => []]);

        foreach (ModulePurpose::MODULES as $module) {
            $this->get(route($module['route']))->assertOk()->assertSee($module['text']);
        }
        foreach ([route('dashboard'), route('guide.index'), route('services.index', ['tab' => 'helpdesk']),
            route('knowledge.index', ['tab' => 'keahlian']), route('knowledge.index', ['tab' => 'aktivitas']), route('knowledge.index', ['tab' => 'risiko'])] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('assets.index'))->assertSee($longName)->assertDontSee('Aktivitas terbaru')->assertDontSee('Cara kerjanya?');
        $this->get(route('risks.index'))->assertSee('Kegagalan disk server');
    }

    public function test_risk_form_shows_only_the_level_badge_and_picks_people_by_name(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'admin_module' => 'risiko']));
        HrRisk::create(['title' => 'Satu-satunya admin server', 'subject' => 'Budi Santoso', 'personnel_ref' => 'PSN-AAA111',
            'verification_status' => 'tervalidasi', 'dynamic_data' => []]);

        \Livewire\Livewire::test(\App\Livewire\Risks\RiskFormModal::class)
            ->call('open')
            ->assertDontSee('Level Risiko')
            ->assertSee('Budi Santoso')
            ->assertDontSee('Kode Personil')
            ->set('likelihood', 'tinggi')
            ->set('impact', 'tinggi')
            ->assertSee('Level Risiko')
            ->assertSee('Kritis');
    }
}
