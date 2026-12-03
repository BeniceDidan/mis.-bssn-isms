<?php

namespace Tests\Feature;

use App\Models\Risk;
use App\Models\Service;
use App\Models\ServiceTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Daftar "Perlu tindakan" di dashboard: hanya risiko Tinggi/Kritis yang
 * belum Selesai (Kritis di atas) dan tiket P1/P2 yang masih terbuka.
 */
class DashboardNeedsActionTest extends TestCase
{
    use RefreshDatabase;

    /** Level diisi langsung seperti AppAssistantTest; perhitungannya ada di formulir, bukan di model. */
    private function risk(string $code, string $title, string $level, string $status = 'open'): Risk
    {
        return Risk::create([
            'risk_code' => $code, 'title' => $title, 'category' => 'teknis',
            'likelihood' => $level, 'impact' => $level, 'risk_level' => $level, 'status' => $status,
        ]);
    }

    public function test_only_open_high_risks_and_urgent_tickets_are_listed(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']));

        $this->risk('RSK-T-0001', 'Server ruang data kepanasan', 'tinggi');
        $this->risk('RSK-T-0002', 'Portal resmi disusupi iklan judi', 'kritis');
        $this->risk('RSK-T-0003', 'Printer lantai dua macet', 'sedang');               // tidak tampil
        $this->risk('RSK-T-0004', 'Kebocoran data lama sudah ditutup', 'kritis', 'closed'); // tidak tampil

        $service = Service::create(['name' => 'Portal Uji', 'verification_status' => 'tervalidasi', 'dynamic_data' => []]);
        ServiceTicket::create(['service_id' => $service->id, 'legacy_code' => 'TIK-P1', 'issue' => 'Portal tidak bisa diakses warga', 'priority' => 'P1', 'status' => 'baru']);
        ServiceTicket::create(['service_id' => $service->id, 'legacy_code' => 'TIK-P2', 'issue' => 'Login pegawai gagal terus', 'priority' => 'P2', 'status' => 'selesai']);
        ServiceTicket::create(['service_id' => $service->id, 'legacy_code' => 'TIK-P4', 'issue' => 'Minta akun baru untuk magang', 'priority' => 'P4', 'status' => 'baru']);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Risiko yang perlu ditangani')
            ->assertSeeInOrder(['Portal resmi disusupi iklan judi', 'Server ruang data kepanasan'])
            ->assertSee('RSK-T-0002')
            ->assertDontSee('Printer lantai dua macet')
            ->assertDontSee('Kebocoran data lama sudah ditutup')
            ->assertSee('Portal tidak bisa diakses warga')
            ->assertSee('search=TIK-P1', false)
            ->assertDontSee('Login pegawai gagal terus')
            ->assertDontSee('Minta akun baru untuk magang');
    }

    public function test_empty_lists_say_so(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tidak ada risiko Tinggi atau Kritis yang masih terbuka.')
            ->assertSee('Tidak ada tiket P1 atau P2 yang masih terbuka.');
    }
}
