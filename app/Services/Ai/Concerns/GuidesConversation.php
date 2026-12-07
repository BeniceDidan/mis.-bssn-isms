<?php

namespace App\Services\Ai\Concerns;

use App\Services\Ai\KnowledgeSearch;
use App\Models\Asset;
use App\Models\Change;
use App\Models\DataInformation;
use App\Models\EvidenceDocument;
use App\Models\KnowledgeAsset;
use App\Models\Risk;
use App\Models\SecurityProgram;
use App\Models\ServiceTicket;
use App\Support\AdminModules;
use App\Support\AppBasis;
use App\Support\AppCodes;
use App\Support\AppFaq;
use App\Support\AppFields;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

/**
 * Asisten sebagai teman bicara dan penunjuk jalan. Masukan pengguna 26 Nov
 * 2026: "halo" ditolak, "semuanya" dan "iya kasih ke aku" tidak nyambung ke
 * pertanyaan sebelumnya, "dokumen di manajemen aset" dijawab dengan nama
 * isian formulir, dan pengguna ingin dipandu sampai ke halaman yang terkait.
 *
 * Semua jawaban di sini disusun kode dari data aplikasi, tanpa LLM.
 * Tombol "actions" mengarah ke halaman; "tunjuk" di alamatnya membuat
 * halaman tujuan menyorot tombol yang perlu diklik (resources/js/point.js).
 */
trait GuidesConversation
{
    /**
     * Halaman yang bisa dituju. Urutan penting: yang lebih spesifik dicek dulu.
     * where: letaknya di aplikasi; about: isinya dalam satu-dua kalimat.
     */
    private const PAGES = [
        'tanya' => ['words' => ['tanya dokumen'], 'label' => 'Tanya Dokumen', 'route' => 'knowledge.index', 'params' => ['tab' => 'tanya'],
            'where' => 'di Manajemen Pengetahuan, tab Tanya Dokumen',
            'about' => 'Di sini Anda bisa bertanya tentang isi SOP dan panduan. Jawabannya selalu menyebut dokumen dan halamannya.'],
        'tiket' => ['words' => ['tiket', 'helpdesk', 'aduan'], 'label' => 'Tiket Helpdesk', 'route' => 'services.index', 'params' => ['tab' => 'helpdesk'],
            'where' => 'di Manajemen Layanan, tab Tiket Helpdesk',
            'about' => 'Di sini keluhan dan gangguan dicatat sebagai tiket. Klik Tiket Baru untuk membuat tiket.'],
        'keahlian' => ['words' => ['peta keahlian', 'keahlian'], 'label' => 'Peta Keahlian', 'route' => 'knowledge.index', 'params' => ['tab' => 'keahlian'],
            'where' => 'di Manajemen Pengetahuan, tab Peta Keahlian',
            'about' => 'Berisi daftar pegawai beserta keahliannya, supaya tahu harus bertanya ke siapa.'],
        'bukti' => ['words' => ['bukti dukung', 'evaluasi bukti'], 'label' => 'Evaluasi Bukti Dukung', 'route' => 'evidence.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Di sini PDF bukti dukung diunggah lalu diperiksa: level yang diklaim, nilai yang didapat, dan unsur yang belum ada.'],
        'panduan' => ['words' => ['panduan', 'petunjuk'], 'label' => 'Panduan', 'route' => 'guide.index', 'params' => [],
            'where' => 'di menu nama Anda, pojok kanan atas',
            'about' => 'Berisi urutan kerja dan alur data semua modul.'],
        'profil' => ['words' => ['profil', 'akun saya'], 'label' => 'Profil', 'route' => 'profile.edit', 'params' => [],
            'where' => 'di menu nama Anda, pojok kanan atas',
            'about' => 'Di sini Anda bisa mengganti nama dan kata sandi.'],
        'dashboard' => ['words' => ['dashboard', 'beranda', 'halaman utama', 'home'], 'label' => 'Dashboard', 'route' => 'dashboard', 'params' => [],
            'where' => 'di menu samping paling atas',
            'about' => 'Berisi ringkasan delapan modul. Klik salah satu kotak untuk membuka modulnya.'],
        'sdm' => ['words' => ['manajemen sdm', 'risiko sdm', 'sdm', 'pihak ketiga'], 'label' => 'Manajemen SDM', 'route' => 'hr-risks.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Mencatat orang yang mengurus teknologi dan bahaya yang bisa muncul darinya, misalnya hanya satu orang yang bisa menjalankan server.'],
        'pengetahuan' => ['words' => ['manajemen pengetahuan', 'pengetahuan'], 'label' => 'Manajemen Pengetahuan', 'route' => 'knowledge.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Menyimpan SOP, panduan, dan PDF lain supaya ilmu tidak hilang saat pegawai pindah atau pensiun.'],
        'keamanan' => ['words' => ['keamanan informasi', 'program keamanan', 'program kerja', 'keamanan', 'program'], 'label' => 'Manajemen Keamanan Informasi', 'route' => 'security-programs.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Berisi program kerja supaya data dan layanan kantor tetap aman.'],
        'data_informasi' => ['words' => ['data dan informasi', 'data informasi', 'catatan data'], 'label' => 'Manajemen Data & Informasi', 'route' => 'data-information.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Mencatat masalah pada data, supaya data tetap benar dan aman.'],
        'perubahan' => ['words' => ['perubahan'], 'label' => 'Manajemen Perubahan', 'route' => 'changes.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Mencatat setiap perubahan, supaya tidak asal diubah dan layanan tidak terganggu.'],
        'risiko' => ['words' => ['risiko'], 'label' => 'Manajemen Risiko', 'route' => 'risks.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Mencatat hal buruk yang mungkin terjadi dan cara menanganinya. Levelnya dihitung otomatis.'],
        'layanan' => ['words' => ['layanan'], 'label' => 'Manajemen Layanan', 'route' => 'services.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Berisi daftar layanan kantor beserta tiket keluhan dan gangguannya.'],
        'aset' => ['words' => ['aset', 'inventaris', 'perangkat'], 'label' => 'Manajemen Aset', 'route' => 'assets.index', 'params' => [],
            'where' => 'di menu samping',
            'about' => 'Daftar perangkat, aplikasi, dan data milik kantor. Modul lain menunjuk ke aset di sini.'],
    ];

    /** Tombol tambah di kanan atas tiap halaman (label disalin dari tampilan). */
    private const ADD_BUTTONS = [
        'aset' => 'Aset Baru', 'risiko' => 'Risiko Baru', 'perubahan' => 'Perubahan Baru', 'data_informasi' => 'Catatan Baru',
        'sdm' => 'Risiko Baru', 'pengetahuan' => 'Tambah Baru', 'keamanan' => 'Program Baru', 'layanan' => 'Layanan Baru', 'tiket' => 'Tiket Baru',
    ];

    /** Sebutan data tiap halaman, untuk kalimat "Cara menambah …" dan hitungan. */
    private const NOUNS = [
        'aset' => 'aset', 'risiko' => 'risiko', 'perubahan' => 'catatan perubahan', 'data_informasi' => 'catatan data', 'sdm' => 'risiko SDM',
        'pengetahuan' => 'dokumen pengetahuan', 'keamanan' => 'program keamanan', 'layanan' => 'layanan', 'tiket' => 'tiket',
    ];

    /** Hal yang perlu diingat setelah menambah data (dari aturan aplikasi). */
    private const ADD_NOTES = [
        'aset' => 'Isi nilai Kerahasiaan, Integritas, dan Ketersediaan supaya tingkat pentingnya aset terhitung otomatis.',
        'risiko' => 'Levelnya dihitung otomatis. Kalau hasilnya Tinggi atau Kritis, modul Keamanan Informasi, Perubahan, Data & Informasi, dan Layanan langsung mendapat tindak lanjut.',
        'pengetahuan' => 'Lampirkan PDF-nya supaya isinya bisa ditanya di Tanya Dokumen.',
        'tiket' => 'Sebelum menyimpan, klik Analisis AI untuk melihat saran kategori dan prioritas.',
        'perubahan' => 'Pilih Aset Terkait supaya perubahan ini tercatat di riwayat aset itu.',
        'data_informasi' => 'Pilih Aset Terkait supaya catatan ini tercatat di riwayat aset itu.',
        'keamanan' => 'Pilih Aset Terkait supaya program ini tercatat di riwayat aset itu.',
    ];

    /** Halaman yang bisa langsung membuka formulir lewat ?create=1. */
    private const CREATE_PARAM = ['aset', 'risiko', 'perubahan', 'data_informasi', 'sdm', 'pengetahuan', 'keamanan', 'layanan'];

    private const CAPABILITIES = "Yang bisa saya bantu:\n"
        . "• Menjelaskan cara memakai aplikasi, misalnya cara menambah aset.\n"
        . "• Mencarikan data, misalnya risiko kritis atau tiket yang masih terbuka.\n"
        . "• Mencarikan dokumen dan menjawab dari isinya, misalnya SOP server.\n"
        . "• Mengisikan formulir untuk Anda, misalnya \"catat risiko server kepanasan\".\n"
        . "• Mengantar Anda ke halaman yang dituju dan menunjukkan tombolnya.\n\n"
        . 'Silakan tulis pertanyaannya, atau pilih salah satu contoh di bawah.';

    private const STARTERS = ['Cara menambah aset', 'Berapa risiko kritis?', 'Catat risiko server kepanasan', 'Bawa saya ke Tiket Helpdesk'];

    /** Kolom judul tiap formulir (wire:model), untuk isian yang disiapkan Asisten. */
    private const TITLE_FIELDS = [
        'aset' => 'name', 'risiko' => 'title', 'perubahan' => 'title', 'data_informasi' => 'title', 'sdm' => 'title',
        'pengetahuan' => 'title', 'keamanan' => 'program_kerja', 'layanan' => 'name', 'tiket' => 'issue',
    ];

    /** Kata kerja "lakukan untuk saya" (setelah normalize). */
    private const ACT_VERBS = 'catat|catatkan|tambah|tambahkan|buat|buatkan|bikin|bikinkan|buatin|input|inputkan|masukkan|daftarkan|laporkan|lapor|ajukan|usulkan|rekam';

    /** Pengganti nama tombol "X Baru" dalam kalimat. */
    private const FORM_NAMES = [
        'aset' => 'Aset Baru', 'risiko' => 'Risiko Baru', 'perubahan' => 'Perubahan Baru', 'data_informasi' => 'Catatan Data Baru',
        'sdm' => 'Risiko SDM Baru', 'pengetahuan' => 'Dokumen Pengetahuan Baru', 'keamanan' => 'Program Kerja Baru', 'layanan' => 'Layanan Baru', 'tiket' => 'Tiket Baru',
    ];

    /** Kata yang boleh ada di jawaban "iya / semuanya / kasih ke saya" (setelah normalize). */
    private const YES_WORDS = [
        'iya', 'iyaa', 'ya', 'yaa', 'yap', 'yup', 'yes', 'boleh', 'mau', 'lanjut', 'lanjutkan', 'semua', 'semuanya', 'seluruhnya',
        'tampilkan', 'lihat', 'kasih', 'berikan', 'kirim', 'kirimkan', 'ke', 'saya', 'untuk', 'dong', 'deh', 'saja', 'sekarang',
        'yang', 'lain', 'lainnya', 'selengkapnya', 'lengkapnya', 'lengkap', 'tolong', 'please', 'itu', 'sih', 'juga', 'lagi', 'dan', 'sama',
    ];

    /** Apakah penanya ingin semua hasil, bukan enam teratas. */
    private bool $wantAll = false;

    /** Pertanyaan yang sudah dipahami, dikembalikan sebagai 'topic' untuk riwayat berikutnya. */
    private ?string $resolved = null;

    /** Nama halaman yang sedang dibuka penanya (dari komponen Assistant), mis. "Manajemen Risiko". */
    private ?string $currentPage = null;

    /** Sapaan, terima kasih, "kamu bisa apa?", "oke": dijawab ramah, bukan ditolak. */
    private function smallTalk(string $flat): ?array
    {
        $words = count(preg_split('/\s+/u', $flat, -1, PREG_SPLIT_NO_EMPTY));

        if ($words <= 5 && preg_match('/^(halo+|hallo|hai+|hi|hello|hey|hei|pagi|siang|sore|malam|selamat (pagi|siang|sore|malam)|assalamualaikum|assalamu alaikum|permisi|punten)\b/u', $flat, $m)) {
            $greet = preg_match('/^selamat (pagi|siang|sore|malam)/u', $flat, $time) ? 'Selamat ' . $time[1] . '.' : 'Halo.';

            return $this->chat("{$greet} Saya Asisten BSSN ISMS.\n\n" . self::CAPABILITIES, self::STARTERS);
        }
        if ($words <= 6 && preg_match('/\b(terima kasih|terimakasih|makasih|makasi|thanks|thank you|thx|tq|mksh|suwun|nuhun)\b/u', $flat)) {
            return $this->chat('Sama-sama. Kalau ada yang ingin ditanyakan lagi, tulis saja di sini.');
        }
        if (preg_match('/\b(bisa apa|bisa bantu apa|apa yang bisa (kamu|anda|asisten)|apa saja yang bisa (kamu|anda|asisten)|kamu siapa|siapa kamu|anda siapa|siapa anda|kamu itu apa|kemampuan (kamu|anda|asisten))\b/u', $flat)
            || preg_match('/\b(kamu|anda|asisten)\b.*\b(bisa|dapat)\b.*\b(apa|ngapain)\b/u', $flat)
            || preg_match('/^(bantuan|help|help me|tolong|bantu saya|bantuin saya|tolong bantu|tolong bantu saya|tolong bantuin)$/u', $flat)) {
            return $this->chat("Saya Asisten BSSN ISMS.\n\n" . self::CAPABILITIES, self::STARTERS);
        }
        if ($words <= 3 && preg_match('/^(ok|oke|okay|okey|okee|sip|siap|baik|baiklah|mantap|noted|paham|mengerti|oh begitu|oh gitu|oh oke|oh|wah|keren|bagus)\b/u', $flat)) {
            return $this->chat('Baik. Ada lagi yang bisa saya bantu?', self::STARTERS);
        }

        return null;
    }

    /** "iya", "semuanya", "iya kasih ke aku", "tampilkan semua": jawaban atas tawaran sebelumnya. */
    private static function isContinuation(string $flat): bool
    {
        $words = preg_split('/\s+/u', $flat, -1, PREG_SPLIT_NO_EMPTY);

        return $words !== [] && count($words) <= 6 && array_diff($words, self::YES_WORDS) === [];
    }

    /** Pertanyaan terbaru yang punya pokok bahasan (modul, halaman, atau dokumen). */
    private function topic(array $history): ?string
    {
        foreach (array_reverse($history) as $turn) {
            $q = self::normalize($turn['q'] ?? '');
            if ($this->detectModule($q) !== null || $this->pageKey($q) !== null || preg_match('/\b(berkas|dokumen|pdf|sop)\b/u', $q)) {
                return $q;
            }
        }

        return null;
    }

    /** "bawa saya ke risiko", "buka halaman layanan", "buka halamannya", "ke halaman aset". */
    private static function wantsNavigation(string $flat): bool
    {
        if (preg_match('/\b(bawa|antar|antarkan|arahkan|pergi|pindah|menuju)\b/u', $flat)) {
            return true;
        }
        if (preg_match('/\bbuka\b.*\b(halaman|menu|modul|laman|tab)|\bbuka (sana|situ)\b|\bke (halaman|menu)\b/u', $flat)) {
            return true;
        }

        // "buka layanan", "buka tanya dokumen", bukan "buka berkas SOP server".
        return (bool) preg_match('/^buka\s+\S/u', $flat)
            && ! preg_match('/\b(berkas|pdf|file|lampiran|sop)\b/u', $flat)
            && ! preg_match('/\bdokumen\b/u', str_replace('tanya dokumen', '', $flat));
    }

    /** "Tanya Dokumen di mana?", "menu tiket ada di mana" (tanpa saringan data). */
    private function asksWhere(string $flat): bool
    {
        return (bool) preg_match('/\b(di mana|letak|letaknya)\b/u', $flat)
            && ! preg_match('/\b(kritis|tinggi|sedang|rendah|p[1-4]|berapa|cara|bagaimana|siapa|kapan)\b/u', $flat)
            && ! $this->wantsToAdd($flat);
    }

    private function pageKey(string $text): ?string
    {
        foreach (self::PAGES as $key => $page) {
            foreach ($page['words'] as $word) {
                if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($word, '/') . '(?![\p{L}\p{N}])/u', $text)) {
                    return $key;
                }
            }
        }

        return null;
    }

    private static function pageUrl(string $key, array $extra = []): string
    {
        $page = self::PAGES[$key];

        return route($page['route'], $page['params'] + $extra);
    }

    private function navigationAnswer(string $key, bool $go): array
    {
        $page = self::PAGES[$key];
        $url = self::pageUrl($key);
        $text = $go
            ? "Baik, saya bukakan halaman {$page['label']}."
            : "{$page['label']} ada {$page['where']}. Klik tombol di bawah untuk membukanya.";
        $text .= "\n\n" . $page['about'];

        $actions = [['label' => 'Buka ' . $page['label'], 'url' => $url]];
        if (isset(self::ADD_BUTTONS[$key])) {
            $actions[] = ['label' => 'Tunjukkan tombol ' . self::ADD_BUTTONS[$key], 'url' => self::pageUrl($key, ['tunjuk' => 'add-button']), 'point' => true];
        }

        return ['answer' => $text, 'engine' => 'Asisten', 'links' => [], 'actions' => $actions, 'go' => $go ? $url : null, 'suggestions' => $this->suggestFor($key, 'here')];
    }

    /** "saya mau lapor gangguan website", "mau melaporkan insiden". */
    private static function wantsReport(string $flat): bool
    {
        return (bool) preg_match('/\b(lapor|melapor|laporkan|melaporkan|mengadu|mengadukan|komplain|keluhkan|mengeluhkan)\b/u', $flat)
            && ! preg_match('/\b(berapa|daftar|siapa|kapan|tampilkan)\b/u', $flat);
    }

    private function reportAnswer(string $flat): array
    {
        $text = "Gangguan atau keluhan dicatat sebagai tiket helpdesk:\n"
            . "1. Buka Manajemen Layanan, lalu tab Tiket Helpdesk.\n"
            . "2. Klik Tiket Baru.\n"
            . "3. Pilih layanan yang terganggu, lalu tulis masalahnya.\n"
            . "4. Klik Analisis AI untuk melihat saran kategori, prioritas, dan langkah awal.\n"
            . '5. Periksa isinya, lalu klik Simpan.';

        $links = [];
        if (preg_match('/\b(diretas|retas|peretasan|hack|judi|virus|malware|serangan|insiden|bocor|kebocoran|phishing|disusupi|deface|ransomware|siber)\b/u', $flat)) {
            $doc = KnowledgeAsset::query()->where('title', 'ilike', '%insiden%')->orderBy('title')->first();
            if ($doc) {
                $text .= "\n\nKarena ini menyangkut keamanan, ikuti juga langkah di {$doc->title}.";
                $links = $this->links(collect([$this->describe('pengetahuan', $doc)]), collect(), collect());
            }
        }

        return [
            'answer' => $text,
            'engine' => 'Panduan aplikasi',
            'links' => $links,
            'actions' => [
                ['label' => 'Buat tiket sekarang', 'url' => self::pageUrl('tiket', ['tunjuk' => 'add-button']), 'point' => true],
            ],
        ];
    }

    private function wantsToAdd(string $flat): bool
    {
        return (bool) preg_match('/\b(tambah|menambah|menambahkan|tambahkan|buat|membuat|bikin|input|menginput|masukkan|memasukkan|catat|mencatat|daftarkan|mendaftarkan|mengisi)\b/u', $flat);
    }

    /** "cara menambah aset", "di mana saya menambah aset?", "saya mau mencatat risiko baru". */
    private function howToAddAnswer(string $flat): ?array
    {
        if (! $this->wantsToAdd($flat) || ! preg_match('/\b(cara|caranya|bagaimana|di mana|mau|ingin|pengen|bisa|tombol|langkah)\b/u', $flat)
            || preg_match('/\bevaluasi\b/u', $flat)) {
            return null;
        }
        // "tiket baru" lebih spesifik daripada "layanan"; selebihnya urutan PAGES.
        $key = $this->pageKey($flat);
        if ($key === null || ! isset(self::ADD_BUTTONS[$key])) {
            return null;
        }

        $page = self::PAGES[$key];
        $open = $key === 'tiket' ? 'Buka Manajemen Layanan, lalu tab Tiket Helpdesk.' : "Buka {$page['label']}.";
        $text = 'Cara menambah ' . self::NOUNS[$key] . ":\n1. {$open}\n2. Klik tombol " . self::ADD_BUTTONS[$key] . " di kanan atas.\n3. Isi formulirnya, lalu klik Simpan.";
        if (isset(self::ADD_NOTES[$key])) {
            $text .= "\n\n" . self::ADD_NOTES[$key];
        }
        $text .= "\n\nKlik Tunjukkan tombolnya, saya antar ke halamannya dan tunjukkan tombol yang perlu diklik.";

        $actions = [['label' => 'Tunjukkan tombolnya', 'url' => self::pageUrl($key, ['tunjuk' => 'add-button']), 'point' => true]];
        if (in_array($key, self::CREATE_PARAM, true)) {
            $actions[] = ['label' => 'Langsung isi formulir', 'url' => self::pageUrl($key, ['create' => 1])];
        }

        return ['answer' => $text, 'engine' => 'Panduan aplikasi', 'links' => [], 'actions' => $actions, 'suggestions' => $this->suggestFor($key, 'add')];
    }

    /**
     * "Dokumen di Manajemen Layanan": modul tidak menyimpan PDF sendiri. PDF
     * ada di Manajemen Pengetahuan (menempel ke aset) dan Evaluasi Bukti Dukung
     * (per modul), jadi keduanya dikumpulkan untuk modul itu.
     */
    private function moduleDocumentsAnswer(string $moduleKey): array
    {
        $scope = self::ADMIN_SCOPE[$moduleKey] ?? $moduleKey;
        $label = AdminModules::LABELS[$scope] ?? 'modul ini';

        $evidence = $scope === 'pengetahuan' ? collect() : EvidenceDocument::query()->where('module_key', $scope)->latest()->get();
        $knowledge = $scope === 'pengetahuan'
            ? KnowledgeAsset::query()->orderBy('title')->get()
            : (($ids = $this->moduleAssetIds($scope)) === [] ? collect() : KnowledgeAsset::query()->whereIn('asset_id', $ids)->orderBy('title')->get());

        $total = $evidence->count() + $knowledge->count();
        $pageKey = $scope === 'data_informasi' ? 'data_informasi' : $scope;
        $actions = [['label' => 'Buka ' . $label, 'url' => self::pageUrl($pageKey)]];
        $count = $this->moduleCountSentence($scope);

        if ($total === 0) {
            $text = "Belum ada dokumen yang berhubungan dengan {$label}.\n\n"
                . 'Dokumen seperti SOP bisa ditambahkan di Manajemen Pengetahuan, tab Aset Pengetahuan. Pilih Aset Terkait supaya dokumennya tersambung ke modul yang memakai aset itu.'
                . ($count ? "\n\n{$count}" : '');
            $actions[] = ['label' => 'Tambah dokumen', 'url' => self::pageUrl('pengetahuan', ['tunjuk' => 'add-button']), 'point' => true];

            return ['answer' => $text, 'engine' => 'Pencarian langsung di basis data', 'links' => [], 'actions' => $actions];
        }

        if ($scope === 'pengetahuan') {
            $text = "Ada {$total} dokumen di Manajemen Pengetahuan. Klik nama dokumen di bawah untuk membuka PDF-nya.";
        } else {
            $parts = [];
            if ($knowledge->isNotEmpty()) {
                $parts[] = $scope === 'aset'
                    ? "• {$knowledge->count()} dokumen pengetahuan (SOP dan panduan) yang tersambung ke aset"
                    : "• {$knowledge->count()} dokumen pengetahuan (SOP dan panduan) untuk aset yang dipakai di {$label}";
            }
            if ($evidence->isNotEmpty()) {
                $parts[] = "• {$evidence->count()} bukti dukung yang dinilai untuk {$label}";
            }
            $text = "{$label} tidak menyimpan PDF sendiri. PDF disimpan di Manajemen Pengetahuan dan Evaluasi Bukti Dukung.\n\n"
                . "Yang berhubungan dengan {$label} ada {$total} dokumen:\n" . implode("\n", $parts)
                . "\n\nKlik nama dokumen di bawah untuk membukanya." . ($count ? "\n\n{$count}" : '');
        }

        $rows = $knowledge->map(fn ($doc) => $this->describe('pengetahuan', $doc))
            ->concat($evidence->map(fn ($doc) => $this->describe('bukti', $doc)));

        return [
            'answer' => $text,
            'engine' => 'Pencarian langsung di basis data',
            'links' => $this->links($rows, collect(), collect(), 30),
            'actions' => $actions,
            'expand' => true,
        ];
    }

    /** @return array<int, int> aset yang dipakai data di modul itu */
    private function moduleAssetIds(string $scope): array
    {
        $ids = match ($scope) {
            'aset' => Asset::query()->pluck('id'),
            'layanan' => DB::table('service_assets')->pluck('asset_id'),
            'risiko' => Risk::query()->whereNotNull('asset_id')->pluck('asset_id'),
            'perubahan' => Change::query()->whereNotNull('asset_id')->pluck('asset_id'),
            'data_informasi' => DataInformation::query()->whereNotNull('asset_id')->pluck('asset_id'),
            'keamanan' => SecurityProgram::query()->whereNotNull('asset_id')->pluck('asset_id'),
            default => collect(),
        };

        return $ids->unique()->values()->all();
    }

    /** "Datanya sendiri: 5 layanan dan 14 tiket, ada di halaman Manajemen Layanan." */
    private function moduleCountSentence(string $scope): ?string
    {
        $model = collect(AdminModules::MODELS[$scope] ?? [])->first();
        if (! $model || ! isset(self::NOUNS[$scope])) {
            return null;
        }
        $what = $model::query()->count() . ' ' . self::NOUNS[$scope];
        if ($scope === 'layanan') {
            $what .= ' dan ' . ServiceTicket::query()->count() . ' tiket';
        }

        return 'Datanya sendiri (' . $what . ') ada di halaman ' . AdminModules::LABELS[$scope] . '.';
    }

    /** Penjelasan baku untuk hal yang sering membingungkan (App\Support\AppFaq). */
    private function faqAnswer(string $flat): ?array
    {
        // Arti awalan kode dan dasar hukum (8 Des 2026): jawaban tetap dari PPT,
        // dicek sebelum FAQ umum supaya "dasar hukum level risiko" tidak dijawab arti level.
        if (($code = AppCodes::find($flat)) !== null) {
            return ['answer' => $code['answer'], 'engine' => 'Panduan aplikasi', 'links' => [], 'actions' => []];
        }
        if (($basis = AppBasis::find($flat, $this->pageKey($flat))) !== null) {
            $actions = $basis['module'] !== null && isset(self::PAGES[$basis['module']])
                ? [['label' => 'Buka ' . self::PAGES[$basis['module']]['label'], 'url' => self::pageUrl($basis['module'])]]
                : [];

            return ['answer' => $basis['answer'], 'engine' => 'Panduan aplikasi', 'links' => [], 'actions' => $actions];
        }
        $faq = AppFaq::find($flat);
        // "Kalau aset diarsipkan apa yang terjadi?" dijawab dari peta integrasi, yang lebih rinci.
        if ($faq === null || ($faq['id'] === 'arsip' && self::wantsConnection($flat))) {
            return null;
        }
        $text = str_replace(':chat_model', (string) config('ai.chat_model'), $faq['answer']);
        if ($faq['id'] === 'verifikasi') {
            $text .= "\n\n" . $this->pendingSummary();
        }

        return ['answer' => $text, 'engine' => 'Panduan aplikasi', 'links' => [], 'actions' => $faq['actions']];
    }

    /** "Apa fungsi manajemen perubahan?", "Tanya Dokumen itu apa?": penjelasan seperti di slide. */
    private function moduleExplainAnswer(string $flat): ?array
    {
        if (! preg_match('/\b(apa itu|itu apa|apa fungsi|fungsi|fungsinya|kegunaan|kegunaannya|gunanya|tujuan|tujuannya|untuk apa|buat apa|guna apa|jelaskan|penjelasan|maksud|isinya apa|isinya|tentang)\b/u', $flat)) {
            return null;
        }
        $rest = str_replace('tanya dokumen', '', $flat);
        if (preg_match('/\b(berapa|daftar|tampilkan|cari|carikan|cara|caranya|tambah|menambah|kritis|tinggi|sedang|rendah|kode|riwayat|inheren|sisa|p[1-4]|dokumen|berkas|pdf|alur data|dasar|aturan|regulasi|pasal)\b/u', $rest)) {
            return null;
        }
        $key = $this->pageKey($flat);
        $text = $key !== null ? AppFaq::explain($key) : null;
        if ($text === null) {
            return null;
        }
        $this->resolved = $flat;

        $actions = [['label' => 'Buka ' . self::PAGES[$key]['label'], 'url' => self::pageUrl($key)]];
        if (isset(self::ADD_BUTTONS[$key])) {
            $actions[] = ['label' => 'Tunjukkan tombol ' . self::ADD_BUTTONS[$key], 'url' => self::pageUrl($key, ['tunjuk' => 'add-button']), 'point' => true];
        } elseif ($key === 'bukti') {
            $actions[] = ['label' => 'Tunjukkan tombol Unggah', 'url' => self::pageUrl($key, ['tunjuk' => 'evidence-upload-button']), 'point' => true];
        }

        return ['answer' => $text, 'engine' => 'Panduan aplikasi', 'links' => [], 'actions' => $actions, 'suggestions' => $this->suggestFor($key, 'here')];
    }

    /**
     * "Tolong catat risiko server kepanasan", "laporkan gangguan e-Surat": Asisten
     * menyiapkan formulir yang sudah terisi (judul, aset, layanan). Tidak ada yang
     * disimpan; pengguna memeriksa lalu klik Simpan (resources/js/point.js).
     */
    private function actionAnswer(string $flat, string $raw, ?string $forcedKey = null, ?string $forcedTitle = null): ?array
    {
        if ($forcedKey === null) {
            if (! preg_match('/\b(' . self::ACT_VERBS . ')\b/u', $flat) || preg_match('/\b(cara|caranya|bagaimana|langkah|di mana|apakah|bisakah|bisa tidak)\b/u', $flat)) {
                return null;
            }
            // "Manajemen Risiko buat apa?" bertanya fungsi, bukan menyuruh membuat. Dengan AI
            // menyala, LLM memberi judul "Manajemen Risiko" sehingga formulir sempat terbuka
            // (temuan rekaman video 8 Des 2026); pertanyaan fungsi, arti, dan dasar hukum
            // dijawab penjelasan baku di bawah.
            if (preg_match('/\b(buat apa|untuk apa|guna apa|gunanya|fungsi|fungsinya|apa itu|arti|artinya|maksud|maksudnya|dasar hukum|dasar aturan|dasarnya|landasan|kenapa|mengapa)\b/u', $flat)) {
                return null;
            }
        }
        $isTrouble = (bool) preg_match('/\b(lapor|laporkan|melapor|melaporkan|gangguan|error|rusak|mati|tidak bisa|lambat|keluhan|down)\b/u', $flat);
        $key = $forcedKey ?? $this->pageKey($flat);
        if (($key === null || $key === 'layanan') && $isTrouble && ! preg_match('/\brisiko\b/u', $flat)) {
            $key = 'tiket';
        }
        if ($key === null || ! isset(self::TITLE_FIELDS[$key])) {
            return null;
        }

        $plan = $this->planAction($raw, $key);
        $title = $forcedTitle ?? $plan['judul'];
        // Satu kata ("Website") terlalu tipis untuk judul; jawab dengan langkahnya saja.
        if ($title === null || str_word_count(Str::ascii($title)) < 2) {
            return null;
        }

        $fill = [self::TITLE_FIELDS[$key] => $title];
        $lines = ['• ' . ($key === 'tiket' ? 'Isi laporan' : ($key === 'aset' ? 'Nama aset' : 'Judul')) . ": {$title}"];
        // "… untuk Bidang Humas" pada aset = pemiliknya.
        if ($key === 'aset' && preg_match('/\buntuk\s+((?:bidang|bagian|sub ?bagian|seksi|dinas|kantor|unit|tim|sekretariat)\b[\p{L}\s]{0,40}?)\s*(?:[,.;]|$)/iu', $raw, $m)) {
            $fill['owner'] = Str::title(trim($m[1]));
            $lines[] = "• Pemilik: {$fill['owner']}";
        }
        $asset = in_array($key, ['risiko', 'perubahan', 'data_informasi', 'keamanan', 'pengetahuan'], true) ? $this->matchAsset($plan['aset'] . ' ' . $raw) : null;
        if ($asset) {
            $fill['asset_id'] = (string) $asset->id;
            $lines[] = "• Aset terkait: {$asset->name}";
        }
        $service = $key === 'tiket' ? $this->matchService($plan['layanan'] . ' ' . $raw) : null;
        if ($service) {
            $fill['serviceId'] = (string) $service->id;
            $lines[] = "• Layanan: {$service->name}";
        }

        $create = $key === 'tiket' ? 'tiket' : 1;
        $url = self::pageUrl($key, ['create' => $create, 'isi' => $fill]);
        $next = match ($key) {
            'risiko' => 'Pilih juga Kemungkinan dan Dampak supaya levelnya terhitung.',
            'tiket' => 'Klik Analisis AI di formulir untuk saran kategori dan prioritas.',
            'aset' => 'Isi juga nilai Kerahasiaan, Integritas, dan Ketersediaan.',
            default => null,
        };
        $text = 'Saya siapkan formulir ' . self::FORM_NAMES[$key] . ":\n" . implode("\n", $lines)
            . "\n\nKlik Buka formulir, periksa isiannya, lalu klik Simpan. Belum ada yang tersimpan sebelum Anda klik Simpan."
            . ($next ? "\n\n{$next}" : '');
        $this->resolved = $flat;

        return [
            'answer' => $text,
            'engine' => $plan['ai'] ? $this->llm->chatEngineName() . ' + data aplikasi' : 'Asisten',
            'links' => [],
            'actions' => [['label' => 'Buka formulir', 'url' => $url, 'point' => true]],
        ];
    }

    /**
     * Judul, aset, dan layanan dari kalimat pengguna. LLM lokal dipakai bila ada
     * (lebih paham kalimat bebas); kalau tidak, kata perintah dan nama modul dibuang.
     *
     * @return array{judul: ?string, aset: string, layanan: string, ai: bool}
     */
    private function planAction(string $raw, string $key): array
    {
        $plain = trim(preg_replace('/^.*?\b(' . self::ACT_VERBS . ')\b\s*/iu', '', $raw) ?? $raw);
        $plain = trim(preg_replace('/^(sebuah |satu |data |catatan |)(risiko sdm|risiko|tiket|aset|perubahan|program kerja|program|layanan|dokumen|catatan data|gangguan)?\s*(baru)?\s*(untuk|tentang|soal|mengenai|bahwa|kalau|:|-)?\s*/iu', '', $plain) ?? $plain, " .,!?\t\n");
        $fallback = ['judul' => $plain !== '' ? Str::ucfirst($plain) : null, 'aset' => '', 'layanan' => '', 'ai' => false];
        if (! $this->llm->chatAvailable()) {
            return $fallback;
        }

        $what = ['tiket' => 'isi laporan gangguan (satu kalimat lengkap)', 'aset' => 'nama barangnya saja'][$key] ?? 'judul singkat yang menyebut masalahnya';
        $out = $this->llm->generate(
            "Pesan pengguna: \"{$raw}\"\n\nPengguna ingin mencatat data baru di modul " . self::FORM_NAMES[$key] . ".\n"
            . "Tulis {$what} dalam Bahasa Indonesia yang rapi, tanpa kata perintah seperti \"tolong catat\" dan tanpa nama modul. Jangan menambah fakta yang tidak ada di pesan.\n"
            . "Contoh: \"tambahkan aset laptop baru untuk bidang humas\" -> {\"judul\": \"Laptop Bidang Humas\"}; \"catat risiko server kepanasan, AC mati\" -> {\"judul\": \"Server kepanasan karena AC mati\"}.\n"
            . 'Balas JSON saja: {"judul": "...", "aset": "nama perangkat/aplikasi yang disebut, atau kosong", "layanan": "nama layanan yang disebut, atau kosong"}',
            true,
            'Anda membantu mengisi formulir aplikasi BSSN ISMS. Jawab hanya JSON.'
        );
        $title = is_array($out) ? trim((string) ($out['judul'] ?? '')) : '';
        // Judul umum ("Aset Baru", "Risiko") tidak berguna; pakai kalimat pengguna.
        $title = trim(preg_replace('/^(risiko sdm|risiko|aset|tiket|program kerja|program|catatan|perubahan|layanan|dokumen)\s+(?=\S)/iu', '', $title) ?? $title);
        if ($title === '' || mb_strlen($title) > 200 || preg_match('/^(aset|risiko|tiket|program|data|catatan|perubahan|layanan|dokumen)( (baru|sdm|kerja))*$/iu', $title)) {
            return $fallback;
        }

        return ['judul' => Str::ucfirst($title), 'aset' => (string) ($out['aset'] ?? ''), 'layanan' => (string) ($out['layanan'] ?? ''), 'ai' => true];
    }

    /** Aset yang namanya paling cocok dengan kalimat; null bila tidak ada atau seri. */
    private function matchAsset(string $text): ?Asset
    {
        return $this->bestNameMatch(Asset::query()->get(['id', 'name']), $text, ['aplikasi', 'perangkat', 'pemerintah', 'kota', 'resmi', 'terpusat', 'utama', 'ruang', 'baru', 'bidang']);
    }

    private function matchService(string $text): ?\App\Models\Service
    {
        return $this->bestNameMatch(\App\Models\Service::query()->get(['id', 'name']), $text, ['layanan', 'dan', 'resmi']);
    }

    private function bestNameMatch($rows, string $text, array $generic): ?object
    {
        $hay = self::normalize($text);
        $scored = $rows->map(function ($row) use ($hay, $generic) {
            $words = array_filter(preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($row->name)), fn ($w) => mb_strlen($w) >= 3 && ! in_array($w, $generic, true));
            $hits = count(array_filter($words, fn ($w) => preg_match('/(?<![\p{L}\p{N}])' . preg_quote($w, '/') . '/u', $hay)));

            return ['row' => $row, 'hits' => $hits];
        })->filter(fn ($s) => $s['hits'] > 0)->sortByDesc('hits')->values();

        if ($scored->isEmpty() || ($scored->count() > 1 && $scored[0]['hits'] === $scored[1]['hits'])) {
            return null;
        }

        return $scored[0]['row'];
    }

    /**
     * Pertanyaan bebas yang tidak tertangkap aturan: LLM lokal menebak maksudnya
     * (JSON), lalu kode menjalankan jalur yang sudah ada. LLM tidak menjawab
     * sendiri, jadi data dan angka tetap dari basis data.
     *
     * @return array{maksud: string, modul: string, judul: string, saringan: string, topik: string}|null
     */
    private function guessIntent(string $raw): ?array
    {
        if (! $this->llm->chatAvailable()) {
            return null;
        }
        $out = $this->llm->generate(
            "Pesan pengguna aplikasi BSSN ISMS: \"{$raw}\"\n\n"
            . "Pilih SATU maksud: navigasi (ingin membuka halaman), tambah_data (ingin mencatat data baru), cari_data (ingin melihat atau menghitung data), cara_pakai (bertanya cara memakai fitur), penjelasan (bertanya arti atau alasan), tanya_dokumen (bertanya isi SOP atau panduan kerja), lain.\n"
            . "Modul: aset, risiko, perubahan, layanan, tiket, data_informasi, sdm, pengetahuan, keamanan, bukti_dukung, atau kosong.\n"
            // Contoh membantu model 9B (uji 29 Nov 2026: tanpa contoh, "catat risiko …" ditebak tanya_dokumen).
            . "Contoh:\n"
            . "- \"tolong catat risiko server kepanasan\" -> {\"maksud\": \"tambah_data\", \"modul\": \"risiko\", \"judul\": \"Server kepanasan\"}\n"
            . "- \"aku mau lihat tiket yang belum beres\" -> {\"maksud\": \"cari_data\", \"modul\": \"tiket\", \"saringan\": \"terbuka\"}\n"
            . "- \"gimana biar data excel aset masuk\" -> {\"maksud\": \"cara_pakai\", \"modul\": \"aset\", \"topik\": \"impor excel aset\"}\n"
            . "- \"tempat ngurus keluhan warga di mana\" -> {\"maksud\": \"navigasi\", \"modul\": \"tiket\"}\n"
            . "- \"ruang server bocor kena hujan harus ngapain\" -> {\"maksud\": \"tanya_dokumen\", \"topik\": \"penanganan insiden ruang server\"}\n"
            . 'Balas JSON saja: {"maksud": "...", "modul": "...", "judul": "judul data baru bila tambah_data", "saringan": "kata saringan seperti kritis, terbuka, minggu ini", "topik": "pokok pertanyaan dalam 3-8 kata"}',
            true,
            'Anda memahami maksud pengguna aplikasi. Jawab hanya JSON.'
        );
        if (! is_array($out) || ! isset($out['maksud'])) {
            return null;
        }

        return [
            'maksud' => (string) $out['maksud'],
            'modul' => str_replace(['bukti_dukung', 'data informasi'], ['bukti', 'data_informasi'], mb_strtolower((string) ($out['modul'] ?? ''))),
            'judul' => trim((string) ($out['judul'] ?? '')),
            'saringan' => trim((string) ($out['saringan'] ?? '')),
            'topik' => trim((string) ($out['topik'] ?? '')),
        ];
    }

    /**
     * Kejadian nyata tanpa panduan di dokumen ("ruang server bocor, harus ngapain?"):
     * jangan menebak isi SOP, tawarkan mencatatnya sebagai tiket atau risiko yang
     * sudah terisi (uji 29 Nov 2026: jawaban lama berupa potongan SOP server yang tidak nyambung).
     */
    private function incidentAnswer(string $raw): ?array
    {
        $flat = self::normalize($raw);
        if (! preg_match('/\b(bocor|banjir|kebakaran|terbakar|rusak|mati|hilang|dicuri|diretas|dihack|kena hack|dibobol|kebobolan|disusupi|tersusupi|judi|deface|diserang|serangan|phishing|malware|ransomware|terinfeksi|kena virus|virus|error|gangguan|tidak bisa|tidak dapat|lambat|down|kepanasan|korslet|jebol)\b/u', $flat)) {
            return null;
        }
        $event = trim(preg_replace('/[,.;]?\s*(lalu|terus|jadi|trus)?\s*(saya |kita |kami )?(harus|perlu|sebaiknya)?\s*(ngapain|gimana|bagaimana|apa yang harus dilakukan|apa yang harus saya lakukan|dicatat di ?mana|dilaporkan ke ?mana|lapor ke ?mana).*$/iu', '', $raw) ?? $raw, " ,.?!\t\n");
        if (str_word_count(Str::ascii($event)) < 2) {
            return null;
        }
        $event = Str::ucfirst($event);
        $risk = $this->actionAnswer($flat, $event, 'risiko', null);
        $ticket = $this->actionAnswer($flat, $event, 'tiket', $event);
        if ($risk === null && $ticket === null) {
            return null;
        }

        // Uji 30 Nov 2026: "Website kita disusupi iklan judi, apa yang harus dilakukan?" ditolak,
        // padahal Prosedur Penanganan Insiden Siber cocok (skor 0,496, di bawah ambang umum 0,5).
        // Untuk kejadian, SOP yang cukup dekat dipakai dulu, lalu tawarkan tiket dan risiko.
        [$guide, $links] = $this->incidentGuide($flat);
        $text = ($guide ?? 'Belum ada panduan khusus untuk kejadian ini di dokumen pengetahuan.') . "\n\n"
            . "Supaya tercatat dan ditangani:\n"
            . "1. Laporkan sebagai tiket, supaya petugas layanan segera menanganinya.\n"
            . "2. Catat sebagai risiko, supaya penyebabnya dicegah dan modul lain ikut menindaklanjuti.\n\n"
            . 'Isiannya sudah saya siapkan. Pilih salah satu tombol, periksa, lalu klik Simpan.';
        $actions = [];
        if ($ticket) {
            $actions[] = ['label' => 'Laporkan sebagai tiket', 'url' => $ticket['actions'][0]['url'], 'point' => true];
        }
        if ($risk) {
            $actions[] = ['label' => 'Catat sebagai risiko', 'url' => $risk['actions'][0]['url'], 'point' => true];
        }
        $this->resolved = $flat;

        return ['answer' => $text, 'engine' => $guide ? 'Dokumen pengetahuan + Asisten' : 'Asisten', 'links' => $links, 'actions' => $actions];
    }

    /**
     * Panduan dari dokumen pengetahuan untuk sebuah kejadian: ringkasan LLM dari
     * potongan SOP yang cocok (ambang 0,45), atau nama dokumennya saja bila LLM
     * tidak tersedia atau jawabannya mengarang.
     *
     * @return array{0: ?string, 1: array<int, array<string, mixed>>}
     */
    private function incidentGuide(string $flat): array
    {
        try {
            $hits = (new KnowledgeSearch($this->llm))->retrieve($flat, 3);
        } catch (\Throwable) {
            return [null, []];
        }
        $best = $hits->first()['score'] ?? 0;
        $chunks = $hits->filter(fn ($hit) => $hit['score'] >= 0.45 && $hit['score'] >= $best - 0.04)->values();
        if ($chunks->isEmpty()) {
            return [null, []];
        }
        $files = $this->filesFromChunks($chunks);
        $summary = $this->compose($flat, $this->currentPage, [], collect(), $chunks, $files);
        // LLM membaca SOP-nya dan tidak menemukan jawaban: dokumen itu bukan panduan kejadian ini.
        if ($summary !== null && preg_match('/\b(belum|tidak) (di)?temukan|belum menemukan|tidak menemukan/iu', $summary)) {
            return [null, []];
        }
        if ($summary === null) {
            // LLM mati atau jawabannya mengarang: sebut dokumennya hanya bila cukup dekat.
            if ($best < 0.49) {
                return [null, []];
            }
            $summary = 'Ada panduan yang cocok: ' . $files->first()['title'] . '. Buka dokumennya untuk langkah lengkapnya.';
        } else {
            $summary = 'Menurut ' . $files->first()['title'] . ":\n" . $summary;
        }

        return [$summary, $this->links(collect(), $files, collect())];
    }

    /** Halaman yang sedang dibuka (label dari komponen Assistant) → kunci PAGES. */
    private function currentPageKey(): ?string
    {
        if ($this->currentPage === null) {
            return null;
        }
        if ($this->currentPage === 'Evaluasi Bukti Dukung') {
            return 'bukti';
        }
        foreach (self::PAGES as $key => $page) {
            if ($page['label'] === $this->currentPage) {
                return $key;
            }
        }

        return null;
    }

    /** "Kerentanan diisi apa?", "Strategi Penanganan itu apa?", "kolom Kode Personil buat apa?". */
    private function fieldAnswer(string $flat): ?array
    {
        $cue = (bool) preg_match('/\b(itu apa|apa itu|apa maksud|maksudnya|maksud|arti|artinya|diisi apa|isi apa|diisi dengan apa|harus diisi|contoh|contohnya|pilihan|pilihannya|pilih apa|bedanya|kolom|isian|untuk apa|buat apa|cara mengisi|cara isi|wajib|bingung|atau)\b/u', $flat);
        $words = count(preg_split('/\s+/u', $flat, -1, PREG_SPLIT_NO_EMPTY));
        if ((! $cue && $words > 6) || preg_match('/\b(berapa|daftar|tampilkan|carikan|cara menambah|tambahkan|catat)\b/u', $flat)) {
            return null;
        }
        // Halaman yang sedang dibuka lebih kuat daripada modul yang kebetulan disebut
        // ("Kategori aset data diisi apa?" di Data & Informasi bukan Kategori aset).
        $here = $this->currentPageKey();
        $module = $here ?? $this->pageKey($flat);
        $entry = AppFields::find($flat, array_values(array_filter([$here, $here === 'layanan' ? 'tiket' : null, $this->pageKey($flat)])));
        // Tanpa kata tanya ("peran admin dan user") hanya dijawab bila kolomnya ada di halaman ini.
        if ($entry === null || (! $cue && ($here === null || ! in_array($here, $entry['modules'], true) || mb_strlen($flat) > 40))) {
            return null;
        }
        $this->resolved = $flat;
        $key = collect($entry['modules'])->first(fn ($m) => $m === $module) ?? $entry['modules'][0];
        $actions = isset(self::ADD_BUTTONS[$key]) ? [['label' => 'Buka formulir ' . self::FORM_NAMES[$key], 'url' => self::pageUrl($key, ['create' => $key === 'tiket' ? 'tiket' : 1]), 'point' => true]] : [];

        return [
            'answer' => "{$entry['label']}: {$entry['text']}",
            'engine' => 'Panduan aplikasi',
            'links' => [],
            'actions' => $key === 'layanan' && str_contains($entry['label'], 'Tiket') ? [] : $actions,
            'suggestions' => $this->suggestFor($key, 'field'),
        ];
    }

    /** "Formulir risiko isinya apa saja?", "kolom apa saja di aset?". */
    private function formFieldsAnswer(string $flat): ?array
    {
        if (! preg_match('/^(isian|kolom|isi)\s+(formulir|form)\b|\b(formulir|form|isian|kolom|field)\w*\b.*\b(apa saja|isinya|daftar|semua|ada apa)\b/u', $flat)) {
            return null;
        }
        $key = $this->pageKey($flat) ?? $this->currentPageKey();
        if ($key === null || ($fields = AppFields::forModule($key)) === []) {
            return null;
        }
        $lines = collect($fields)
            ->reject(fn ($f) => in_array($f['label'], ['Pegawai', 'Kolom Tambahan', 'Isian lain'], true))
            ->map(fn ($f) => '• ' . $f['label'] . ': ' . Str::before(str_replace("\n", ' ', $f['text']), '. ') . '.')
            ->unique()->values();
        $this->resolved = $flat;

        return [
            'answer' => 'Isian di formulir ' . (self::FORM_NAMES[$key] ?? self::PAGES[$key]['label']) . ":\n" . $lines->implode("\n")
                . "\n\nPegawai dan Kolom Tambahan ada di bagian Isian lain dan boleh dikosongkan.",
            'engine' => 'Panduan aplikasi',
            'links' => [],
            'actions' => isset(self::ADD_BUTTONS[$key]) ? [['label' => 'Buka formulirnya', 'url' => self::pageUrl($key, ['create' => $key === 'tiket' ? 'tiket' : 1]), 'point' => true]] : [],
            'suggestions' => $this->suggestFor($key, 'form'),
        ];
    }

    /** "Ini halaman apa?", "di sini bisa ngapain?", "saya bingung": jelaskan halaman yang sedang dibuka. */
    private function hereAnswer(string $flat): ?array
    {
        if (! preg_match('/\b(halaman ini|menu ini|modul ini|fitur ini|di sini|disini|saya bingung|bingung|ini apa|ini halaman apa|bisa ngapain|bisa apa saja di sini)\b/u', $flat)) {
            return null;
        }
        $key = $this->pageKey($flat) ?? $this->currentPageKey();
        if ($key === null) {
            // Di Dashboard "saya bingung" dijawab dengan urutan kerja, bukan tebakan.
            if (! preg_match('/\bbingung\b/u', $flat) || ($faq = AppFaq::find('mulai dari mana')) === null) {
                return null;
            }

            return ['answer' => $faq['answer'], 'engine' => 'Panduan aplikasi', 'links' => [], 'actions' => $faq['actions'], 'suggestions' => array_slice(self::STARTERS, 0, 3)];
        }
        $text = AppFaq::explain($key) ?? (self::PAGES[$key]['label'] . ': ' . self::PAGES[$key]['about']);
        $this->resolved = self::PAGES[$key]['label'];
        $actions = isset(self::ADD_BUTTONS[$key]) ? [['label' => 'Tunjukkan tombol ' . self::ADD_BUTTONS[$key], 'url' => self::pageUrl($key, ['tunjuk' => 'add-button']), 'point' => true]] : [];

        return ['answer' => $text, 'engine' => 'Panduan aplikasi', 'links' => [], 'actions' => $actions, 'suggestions' => $this->suggestFor($key, 'here')];
    }

    /**
     * Saran pertanyaan lanjutan supaya percakapan terus jalan. Setiap saran
     * sudah diuji bisa dijawab (tests/Feature/AssistantConversationTest).
     *
     * @return array<int, string>
     */
    private function suggestFor(?string $key, string $after): array
    {
        if ($key === null || ! isset(self::PAGES[$key])) {
            return array_slice(self::STARTERS, 0, 3);
        }
        $label = self::PAGES[$key]['label'];
        $noun = self::NOUNS[$key] ?? null;
        $all = array_values(array_filter([
            $after !== 'form' && isset(self::ADD_BUTTONS[$key]) ? 'Isian formulir ' . Str::lower(self::FORM_NAMES[$key]) : null,
            $after !== 'add' && $noun ? 'Cara menambah ' . $noun : null,
            $after !== 'here' && isset(AppFaq::MODULES[$key]) ? 'Apa fungsi ' . $label . '?' : null,
            \App\Support\IntegrationMap::for($key) !== null ? 'Alur data ' . $label : null,
        ]));

        return array_slice($all, 0, 3);
    }

    /** Jawaban percakapan biasa, dengan contoh pertanyaan yang bisa diklik. */
    private function chat(string $text, array $suggestions = []): array
    {
        return ['answer' => $text, 'engine' => 'Asisten', 'links' => [], 'suggestions' => $suggestions];
    }

    /** Tombol ke halaman modul untuk jawaban data ("Buka Manajemen Risiko"). */
    private function moduleAction(?string $moduleKey): array
    {
        $key = match ($moduleKey) {
            null => null,
            'keahlian' => 'keahlian',
            default => isset(self::PAGES[$moduleKey]) ? $moduleKey : null,
        };

        return $key === null ? [] : [['label' => 'Buka ' . self::PAGES[$key]['label'], 'url' => self::pageUrl($key)]];
    }

    private static function wantsAll(string $flat): bool
    {
        return (bool) preg_match('/\b(semua|semuanya|seluruhnya|selengkapnya|lengkapnya|lainnya|yang lain)\b/u', $flat);
    }
}
