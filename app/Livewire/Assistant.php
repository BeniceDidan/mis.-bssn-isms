<?php

namespace App\Livewire;

use App\Services\Ai\AppAssistant;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Tombol "Asisten" di pojok kanan bawah setiap halaman (layouts/app).
 * Percakapan disimpan di sesi supaya tetap ada saat pengguna pindah halaman
 * lewat tautan jawaban. Isi jawabannya dari App\Services\Ai\AppAssistant.
 */
class Assistant extends Component
{
    /** Nama halaman yang sedang dibuka, sebagai konteks pertanyaan seperti "di halaman ini". */
    private const PAGES = [
        'dashboard' => 'Dashboard',
        'assets.index' => 'Manajemen Aset',
        'risks.index' => 'Manajemen Risiko',
        'changes.index' => 'Manajemen Perubahan',
        'data-information.index' => 'Manajemen Data & Informasi',
        'hr-risks.index' => 'Manajemen SDM',
        'knowledge.index' => 'Manajemen Pengetahuan',
        'services.index' => 'Manajemen Layanan',
        'security-programs.index' => 'Manajemen Keamanan Informasi',
        'evidence.index' => 'Evaluasi Bukti Dukung',
        'profile.edit' => 'Profil',
        'guide.index' => 'Panduan Penggunaan',
    ];

    private const SESSION_KEY = 'assistant.messages';

    public const EXAMPLES = [
        'Alur aplikasi ini bagaimana?',
        'Modul mana yang diisi duluan?',
        'Berapa risiko kritis?',
        'Catat risiko server kepanasan',
    ];

    /**
     * Sapaan pembuka sesuai halaman (masukan pengguna 29 Nov 2026: "beri sapaan
     * yang relevan, buat interaktif"). Setiap contoh sudah diuji bisa dijawab.
     */
    private const PAGE_EXAMPLES = [
        'Manajemen Aset' => ['Ini halaman apa?', 'Kerahasiaan, Integritas, Ketersediaan itu apa?', 'Berapa aset kritis?', 'Tambahkan aset laptop baru untuk Bidang Humas'],
        'Manajemen Risiko' => ['Cara menghitung level risiko', 'Kerentanan diisi apa?', 'Risiko yang masih terbuka', 'Catat risiko server kepanasan'],
        'Manajemen Perubahan' => ['Ini halaman apa?', 'Jenis perubahan positif atau negatif?', 'Perubahan yang menunggu verifikasi', 'Isian formulir perubahan baru'],
        'Manajemen Data & Informasi' => ['Ini halaman apa?', 'Kategori aset data diisi apa?', 'Data & informasi yang menunggu verifikasi', 'Alur data Manajemen Data & Informasi'],
        'Manajemen SDM' => ['Ini halaman apa?', 'Kode Personil itu apa?', 'Apa bedanya risiko dan risiko SDM?', 'Isian formulir risiko sdm baru'],
        'Manajemen Pengetahuan' => ['Cari SOP permohonan server', 'Tacit dan explicit itu apa?', 'Cara menambah dokumen pengetahuan', 'Bedanya Tanya Dokumen dengan Asisten?'],
        'Manajemen Keamanan Informasi' => ['Ini halaman apa?', 'Target & realisasi tahunan diisi apa?', 'Kenapa ada program yang dibuat otomatis?', 'Buatkan program pelatihan phishing untuk pegawai'],
        'Manajemen Layanan' => ['P1 itu apa?', 'Tiket yang masih terbuka', 'Laporkan gangguan e-surat tidak bisa dibuka', 'Target ketersediaan itu apa?'],
        'Evaluasi Bukti Dukung' => ['Nilai bukti dukung dari mana?', 'Level 1 sampai 5 artinya apa?', 'Cara unggah bukti dukung', 'Apakah nilainya resmi?'],
        'Profil' => ['Cara ganti kata sandi', 'Alur aplikasi ini bagaimana?', 'Modul mana yang diisi duluan?'],
    ];

    /** @return array<int, string> */
    public function examples(): array
    {
        return self::PAGE_EXAMPLES[$this->page] ?? self::EXAMPLES;
    }

    #[Locked]
    public array $messages = [];

    #[Locked]
    public ?string $page = null;

    public function mount(): void
    {
        $this->messages = session(self::SESSION_KEY, []);
        $this->page = self::PAGES[request()->route()?->getName()] ?? null;
    }

    public function send(string $text = ''): void
    {
        $text = trim($text);
        if (mb_strlen($text) < 2) {
            return;
        }

        $key = 'assistant:' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 20)) {
            $this->messages[] = ['role' => 'user', 'text' => $text];
            $this->messages[] = ['role' => 'assistant', 'text' => 'Terlalu banyak pertanyaan. Coba lagi sebentar lagi.', 'links' => []];
            return;
        }
        RateLimiter::hit($key, 60);

        $history = [];
        $pending = null;
        foreach ($this->messages as $message) {
            if ($message['role'] === 'user') {
                $pending = $message['text'];
            } elseif ($pending !== null) {
                // 'topic': pertanyaan yang sudah dipahami Asisten ("yang tinggi?" → risiko tinggi).
                $history[] = ['q' => $message['topic'] ?? $pending, 'a' => $message['text']];
                $pending = null;
            }
        }

        // Empat tanya-jawab terakhir: cukup untuk "semuanya", "iya", "buka halamannya"
        // yang merujuk ke pokok bahasan beberapa pesan sebelumnya.
        $result = app(AppAssistant::class)->answer(mb_substr($text, 0, 500), $this->page, array_slice($history, -4));

        $this->messages[] = ['role' => 'user', 'text' => mb_substr($text, 0, 500)];
        $this->messages[] = [
            'role' => 'assistant',
            'text' => $result['answer'],
            'links' => $result['links'],
            'quote' => $result['quote'] ?? null,
            'ai' => $result['ai'] ?? null,
            'draft' => $result['draft'] ?? null,
            'actions' => $result['actions'] ?? [],
            'suggestions' => $result['suggestions'] ?? [],
            'expand' => $result['expand'] ?? false,
            'topic' => $result['topic'] ?? null,
        ];
        $this->messages = array_slice($this->messages, -20);
        session([self::SESSION_KEY => $this->messages]);

        // "Bawa saya ke …": jawaban tampil dulu, lalu halaman berpindah (lihat assistant.blade.php).
        if (! empty($result['go'])) {
            $this->dispatch('assistant-go', url: $result['go']);
        }
    }

    public function clear(): void
    {
        $this->messages = [];
        session()->forget(self::SESSION_KEY);
    }

    public function render()
    {
        return view('livewire.assistant', ['examples' => $this->examples()]);
    }
}
