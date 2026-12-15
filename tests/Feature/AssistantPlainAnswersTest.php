<?php

namespace Tests\Feature;

use App\Models\HrRisk;
use App\Models\KnowledgeExpert;
use App\Models\Risk;
use App\Services\Ai\AppAssistant;
use App\Support\ModulePurpose;
use App\Support\Personnel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Pertanyaan yang membingungkan pengguna (8 Des 2026): modul buat apa, kenapa
 * admin hanya memeriksa, pemohon, arti awalan kode, dan dasar hukum tiap
 * modul dan isian. Jawabannya tetap (AppFaq, AppCodes, AppBasis), sama
 * dengan PPT, dan tidak bergantung pada LLM (AI_PROVIDER=none).
 */
class AssistantPlainAnswersTest extends TestCase
{
    use RefreshDatabase;

    private function ask(string $question): array
    {
        return (new AppAssistant())->answer($question);
    }

    public function test_every_module_question_is_answered_with_what_the_module_is_for(): void
    {
        $questions = [
            'Manajemen Aset itu buat apa?' => 'Manajemen Aset:',
            'Manajemen SDM itu untuk apa?' => 'Manajemen SDM:',
            'Manajemen Pengetahuan fungsinya apa?' => 'Manajemen Pengetahuan:',
            'Manajemen Keamanan Informasi itu apa?' => 'Manajemen Keamanan Informasi:',
            'Manajemen Risiko buat apa?' => 'Manajemen Risiko:',
            'Manajemen Perubahan itu apa?' => 'Manajemen Perubahan:',
            'Manajemen Layanan untuk apa?' => 'Manajemen Layanan:',
            'Manajemen Data & Informasi buat apa?' => 'Manajemen Data & Informasi:',
            'Evaluasi Bukti Dukung itu apa?' => 'Evaluasi Bukti Dukung:',
        ];
        foreach ($questions as $question => $start) {
            $answer = $this->ask($question);
            $this->assertStringStartsWith($start, $answer['answer'], $question);
            $this->assertSame('Panduan aplikasi', $answer['engine'], $question);
            // Nama peraturan hanya bila ditanya dasar hukumnya.
            $this->assertDoesNotMatchRegularExpression('/Perpres|Pasal|Permen/u', $answer['answer'], $question);
        }
    }

    public function test_why_admins_only_check_and_what_a_requester_is(): void
    {
        foreach (['Kenapa tugas admin hanya menyetujui dan memverifikasi?', 'Kenapa semua modul ada verifikasinya?'] as $question) {
            $answer = $this->ask($question)['answer'];
            $this->assertStringStartsWith('Karena setiap data dikerjakan dua orang', $answer, $question);
            $this->assertStringNotContainsString('Pasal', $answer);
        }
        // "Siapa …" dan "menunggu verifikasi" tetap dijawab cara kerja verifikasi.
        $this->assertStringStartsWith('Setiap modul punya admin sendiri', $this->ask('Siapa yang memverifikasi data risiko?')['answer']);
        $this->assertStringStartsWith('Setiap modul punya admin sendiri', $this->ask('Kenapa data saya masih menunggu verifikasi?')['answer']);

        foreach (['Pemohon itu apa?', 'Siapa yang disebut pemohon di layanan?'] as $question) {
            $this->assertStringStartsWith('Pemohon adalah orang yang melapor', $this->ask($question)['answer'], $question);
        }
    }

    public function test_code_prefixes_are_explained(): void
    {
        $questions = [
            'Kode AST itu apa?' => 'AST adalah awalan kode untuk aset',
            'RSK artinya apa?' => 'RSK adalah awalan kode untuk risiko',
            'CHG itu kode apa?' => 'CHG adalah awalan kode untuk usulan perubahan',
            'MDI itu apa?' => 'MDI adalah awalan kode untuk catatan di Manajemen Data & Informasi',
            'KIN artinya apa?' => 'KIN adalah awalan kode untuk program kerja',
            'KNW itu kode apa?' => 'KNW adalah awalan kode untuk panduan',
            'LYN itu apa?' => 'LYN adalah awalan kode untuk layanan',
            'TKT itu apa?' => 'TKT adalah awalan kode untuk tiket helpdesk',
            'Kode tiket itu apa?' => 'TKT adalah awalan kode untuk tiket helpdesk',
            'Kode SDM itu apa?' => 'SDM adalah awalan kode untuk catatan risiko di Manajemen SDM',
            'PSN itu apa?' => 'PSN adalah awalan kode untuk satu orang',
            'RKM itu apa?' => 'RKM adalah awalan kode untuk catatan di tab Risiko KM',
            'Arti kode-kode di aplikasi ini apa saja?' => 'Setiap data punya kode supaya mudah dicari',
        ];
        foreach ($questions as $question => $start) {
            $this->assertStringStartsWith($start, $this->ask($question)['answer'], $question);
        }

        // Nama modul dan kode lengkap bukan pertanyaan awalan.
        $this->assertStringStartsWith('Manajemen SDM:', $this->ask('Apa itu SDM?')['answer']);
        $this->assertStringStartsWith('Kode Personil adalah kode untuk satu orang', $this->ask('Kode Personil itu apa?')['answer']);
        Risk::create(['risk_code' => 'RSK-2026-0001', 'title' => 'Server mati', 'category' => 'teknis',
            'likelihood' => 'rendah', 'impact' => 'rendah', 'risk_level' => 'rendah', 'status' => 'open']);
        $this->assertStringNotContainsString('awalan kode', $this->ask('RSK-2026-0001 itu apa?')['answer']);
    }

    public function test_legal_basis_of_each_module_quotes_the_rule_and_explains_it(): void
    {
        $questions = [
            'Dasar hukum Manajemen Aset apa?' => 'Pasal 50 ayat (1)',
            'Dasar hukum manajemen risiko apa?' => 'Pasal 47 ayat (1)',
            'Dasar aturan manajemen layanan apa?' => 'Pasal 54 ayat (3)',
            'Dasar hukum Manajemen SDM apa?' => 'Pasal 51 ayat (1)',
            'Dasar hukum manajemen pengetahuan?' => 'Peraturan BRIN 2/2024',
            'Apa dasar aturan manajemen keamanan informasi?' => 'Pasal 48 ayat (1)',
            'Dasar hukum manajemen perubahan apa?' => 'Pasal 53 ayat (1)',
            'Dasar hukum manajemen data dan informasi?' => 'Pasal 49 ayat (1)',
            'Dasar hukum evaluasi bukti dukung?' => 'PermenPANRB 8/2026',
        ];
        foreach ($questions as $question => $rule) {
            $answer = $this->ask($question)['answer'];
            $this->assertStringStartsWith('Dasar ', $answer, $question);
            $this->assertStringContainsString($rule, $answer, $question);
            $this->assertStringContainsString("\nArtinya: ", $answer, $question);
            // Bukan ringkasan riset internal.
            $this->assertStringNotContainsString('Hasil pengecekan', $answer, $question);
        }
        $this->assertCount(9, ModulePurpose::MODULES);
    }

    public function test_legal_basis_of_form_fields(): void
    {
        $questions = [
            'Dasar hukum pilihan kategori aset apa?' => ['Kategori Aset', 'Peraturan BSSN 4/2021'],
            // Pertanyaan dengan anggapan keliru tetap dijawab benar: levelnya 4.
            'Kenapa level risiko ada 5? dasarnya apa?' => ['ada 4 level', '3 level, 4 level, 5 level'],
            'Prioritas tiket dasarnya apa?' => ['Asal pilihan: belum sama dengan aturan', 'Pk, Pe, Pn'],
            'Dasar hukum strategi penanganan risiko?' => ['Mitigasi, Diterima, Dialihkan, Dihindari', 'Eskalasi'],
            'Kenapa kritikalitas aset ambil nilai tertinggi? dasarnya apa?' => ['standar internasional', 'Pasal 46 ayat (4)'],
            'Dasar hukum kategori tiket apa?' => ['Kategori Tiket', 'Pasal 54 ayat (3)'],
            'Dasar hukum jenis pengetahuan?' => ['Dokumen tertulis', 'pengetahuan implisit'],
            'Status tiket dasarnya apa?' => ['Baru, Diproses, Selesai, Ditutup', 'penutupan tiket'],
            'Dasar hukum verifikasi oleh admin apa?' => ['Permenkomdigi 6/2025', 'validasi, otorisasi, dan pencatatan aktivitas'],
            'Dasar hukum pemohon apa?' => ['Nama Pemohon', 'Pengguna SPBE'],
            'Dasar hukum kode personil apa?' => ['keterhubungan fungsi dan basis data', 'UU 27/2022'],
            'Pilihan di formulir itu ada dasar hukumnya?' => ['Ya, sebagian besar', 'prioritas tiket'],
        ];
        foreach ($questions as $question => $parts) {
            $answer = $this->ask($question)['answer'];
            foreach ($parts as $part) {
                $this->assertStringContainsString($part, $answer, $question);
            }
        }

        // Dasar aplikasi secara umum dan daftar sumber tetap jawaban lama.
        $this->assertStringStartsWith('Dasar utamanya Perpres 95/2018', $this->ask('Apa dasar hukum aplikasi ini?')['answer']);
    }

    public function test_personnel_names_come_from_sdm_and_the_expertise_map(): void
    {
        HrRisk::create(['title' => 'Satu-satunya admin server', 'subject' => 'Budi Santoso', 'personnel_ref' => 'PSN-AAA111', 'verification_status' => 'tervalidasi', 'dynamic_data' => []]);
        KnowledgeExpert::create(['nama_pegawai' => 'Siti Rahma', 'personnel_ref' => 'PSN-BBB222', 'verification_status' => 'tervalidasi', 'dynamic_data' => []]);

        $this->assertSame(['PSN-AAA111' => 'Budi Santoso', 'PSN-BBB222' => 'Siti Rahma'], Personnel::options());
        $this->assertSame('Siti Rahma', Personnel::name('PSN-BBB222'));
        $this->assertNull(Personnel::name('PSN-TIDAKADA'));
    }

    public function test_purpose_questions_do_not_open_a_form_when_ai_is_on(): void
    {
        // Rekaman video 8 Des 2026: di halaman Risiko, "Manajemen Risiko buat apa?" membuka
        // formulir berjudul "Manajemen Risiko" karena kata "buat" dan judul dari LLM.
        config(['ai.provider' => 'ollama']);
        Http::fake([
            '*/api/tags' => Http::response(['models' => [['name' => 'llama3.2:latest']]]),
            '*/api/generate' => Http::response(['response' => json_encode(['judul' => 'Manajemen Risiko', 'aset' => '', 'layanan' => ''])]),
        ]);

        $this->assertStringStartsWith('Manajemen Risiko:', (new AppAssistant())->answer('Manajemen Risiko buat apa?', '/risks')['answer']);
        $this->assertStringStartsWith('Manajemen Aset:', (new AppAssistant())->answer('Manajemen Aset itu buat apa?', '/assets')['answer']);
        $this->assertStringStartsWith('Karena setiap data dikerjakan dua orang', (new AppAssistant())->answer('Kenapa admin hanya menyetujui?', '/risks')['answer']);
        // Perintah mencatat tetap menyiapkan formulir.
        $this->assertStringStartsWith('Saya siapkan formulir', (new AppAssistant())->answer('Tolong catat risiko server kepanasan karena AC mati', '/risks')['answer']);
    }
}
