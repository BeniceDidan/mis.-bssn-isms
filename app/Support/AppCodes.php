<?php

namespace App\Support;

/**
 * Arti awalan kode data (AST, RSK, TKT, PSN, ...), untuk Asisten.
 *
 * 8 Des 2026: user bingung dengan kode unik, dan uji Asisten memperlihatkan
 * "LYN itu apa?" ditolak, "RSK artinya apa?" dijawab risiko inheren, serta
 * "Arti kode-kode di aplikasi ini" dijawab arti ISMS. Awalan sama dengan
 * codePrefix() tiap model (App\Traits\HasFormattedCode), ServiceTicket
 * (TKT-000123), dan GeneratesPersonnelRef (PSN-XXXXXX).
 */
class AppCodes
{
    /** awalan => [apa yang diberi kode, contoh, arti contoh] */
    public const PREFIXES = [
        'AST' => ['aset di Manajemen Aset', 'AST-2026-0007', 'aset ke-7 yang dicatat tahun 2026'],
        'RSK' => ['risiko di Manajemen Risiko', 'RSK-2026-0012', 'risiko ke-12 yang dicatat tahun 2026'],
        'KIN' => ['program kerja di Manajemen Keamanan Informasi', 'KIN-2026-0003', 'program ke-3 yang dicatat tahun 2026'],
        'CHG' => ['usulan perubahan di Manajemen Perubahan (dari kata Inggris change)', 'CHG-2026-0005', 'perubahan ke-5 yang dicatat tahun 2026'],
        'MDI' => ['catatan di Manajemen Data & Informasi', 'MDI-2026-0004', 'catatan ke-4 yang dicatat tahun 2026'],
        'LYN' => ['layanan di Manajemen Layanan', 'LYN-2026-0002', 'layanan ke-2 yang dicatat tahun 2026'],
        'TKT' => ['tiket helpdesk di Manajemen Layanan', 'TKT-000123', 'tiket nomor 123. Tiket dari Excel lama memakai kode aslinya'],
        'SDM' => ['catatan risiko di Manajemen SDM', 'SDM-2026-0002', 'catatan ke-2 yang dicatat tahun 2026'],
        'KNW' => ['panduan atau dokumen di tab Aset Pengetahuan (dari kata Inggris knowledge)', 'KNW-2026-0006', 'panduan ke-6 yang dicatat tahun 2026'],
        'PKP' => ['orang di tab Peta Keahlian (Manajemen Pengetahuan)', 'PKP-2026-0001', 'orang pertama yang dicatat tahun 2026'],
        'KLB' => ['kegiatan di tab Aktivitas Berbagi (Manajemen Pengetahuan)', 'KLB-2026-0003', 'kegiatan ke-3 yang dicatat tahun 2026'],
        'RKM' => ['catatan di tab Risiko KM, yaitu risiko hilangnya pengetahuan (Manajemen Pengetahuan)', 'RKM-2026-0001', 'catatan pertama yang dicatat tahun 2026'],
        'BKT' => ['dokumen di Evaluasi Bukti Dukung', 'BKT-2026-0008', 'dokumen ke-8 yang diunggah tahun 2026'],
        'PSN' => ['satu orang atau pihak ketiga (Kode Personil)', 'PSN-1A2B3C', 'enam huruf dan angka acak dari sistem. Di formulir cukup pilih namanya di isian Pegawai'],
    ];

    /** "kode risiko itu apa?": kata modul → awalan. */
    private const WORDS = [
        'risiko' => 'RSK', 'tiket' => 'TKT', 'layanan' => 'LYN', 'perubahan' => 'CHG', 'program' => 'KIN', 'keamanan' => 'KIN',
        'data' => 'MDI', 'sdm' => 'SDM', 'pengetahuan' => 'KNW', 'panduan' => 'KNW', 'sop' => 'KNW', 'keahlian' => 'PKP',
        'kegiatan' => 'KLB', 'bukti' => 'BKT', 'bukti dukung' => 'BKT',
    ];

    /** @return array{id: string, answer: string}|null */
    public static function find(string $flat): ?array
    {
        // Pertanyaan data ("berapa risiko RSK…", "cari TKT-000003", "RSK-UJI-0001 memicu apa?") dijawab dari basis data.
        if (preg_match('/\b(berapa|daftar|tampilkan|cari|carikan|temukan|buka)\b|\b[a-z]{2,5}-[a-z0-9-]*\d/u', $flat)) {
            return null;
        }
        $cue = '/\b(itu|apa|arti|artinya|maksud|maksudnya|singkatan|kepanjangan|kode|awalan|bentuk|format)\b/u';

        // Awalan yang disebut sendiri, bukan kode lengkap: "RSK artinya apa?" ya, "RSK-2026-0001 itu apa?" bukan.
        $prefixes = implode('|', array_map('strtolower', array_diff(array_keys(self::PREFIXES), ['SDM'])));
        if (preg_match('/\b(' . $prefixes . ')\b(?![-\s]*\d)/u', $flat, $m) && preg_match($cue, $flat)) {
            return self::one(strtoupper($m[1]));
        }
        // "SDM" juga nama modul: hanya "kode SDM".
        if (preg_match('/\bkode sdm\b(?![-\s]*\d)/u', $flat)) {
            return self::one('SDM');
        }
        // Kode Aset dan Kode Personil punya penjelasan sendiri (AppFaq).
        if (preg_match('/\bkode (aset|personil|personel)\b/u', $flat)) {
            return null;
        }
        if (preg_match('/\b(kode|nomor) (' . implode('|', array_keys(self::WORDS)) . ')\b/u', $flat, $m)
            && preg_match('/\b(itu apa|apa itu|arti|artinya|maksud|maksudnya|bentuk|format|bagaimana)\b/u', $flat)) {
            return self::one(self::WORDS[$m[2]]);
        }
        if (preg_match('/\bkode[- ]kode\b|\bkode unik\b|\bawalan kode\b|\b(arti|maksud|singkatan)\w*\b.*\bkode\b|\bkode\b.*\b(artinya|maksudnya|apa saja|singkatan\w*)\b/u', $flat)) {
            return ['id' => 'kode_semua', 'answer' => self::all()];
        }

        return null;
    }

    private static function one(string $prefix): array
    {
        [$what, $example, $meaning] = self::PREFIXES[$prefix];

        return [
            'id' => 'kode_' . strtolower($prefix),
            'answer' => "{$prefix} adalah awalan kode untuk {$what}. Contohnya {$example}: {$meaning}.\n\n"
                . 'Kode dibuat sendiri oleh sistem saat data disimpan. Kode bisa diketik di kotak Cari di bagian atas halaman.',
        ];
    }

    private static function all(): string
    {
        $lines = [];
        foreach (self::PREFIXES as $prefix => [$what]) {
            $lines[] = "• {$prefix}: " . ucfirst($what);
        }

        return "Setiap data punya kode supaya mudah dicari dan disebut. Bentuknya AWALAN-tahun-nomor urut, misalnya AST-2026-0007 artinya aset ke-7 yang dicatat tahun 2026. Kode dibuat sendiri oleh sistem.\n\n"
            . "Arti awalannya:\n" . implode("\n", $lines) . "\n\n"
            . 'Tiket memakai nomor saja (TKT-000123), dan Kode Personil memakai huruf acak (PSN-1A2B3C).';
    }
}
