<?php

namespace App\Support;

/**
 * Satu kalimat "modul ini buat apa", tampil di bawah judul halaman modul dan
 * di tabel halaman Panduan. Kalimatnya diambil dari slide modul di PPT
 * "Rancangan BSSN ISMS" (8 Des 2026: user minta setiap manajemen langsung
 * jelas "oh ini buat ini", menggantikan baris Datang dari / Dikirim ke).
 *
 * pengisi/pemeriksa dipakai tabel Panduan.
 */
class ModulePurpose
{
    /** @var array<string, array{label: string, text: string, pengisi: string, pemeriksa: string, route: string}> */
    public const MODULES = [
        'sdm' => [
            'label' => 'Manajemen SDM',
            'text' => 'Mencatat orang yang mengurus teknologi dan risikonya bila orang itu tidak ada',
            'pengisi' => 'Petugas OPD',
            'pemeriksa' => 'Admin SDM',
            'route' => 'hr-risks.index',
        ],
        'pengetahuan' => [
            'label' => 'Manajemen Pengetahuan',
            'text' => 'Menyimpan panduan kerja dan keahlian pegawai supaya tidak hilang saat pegawai pindah atau pensiun',
            'pengisi' => 'Petugas OPD',
            'pemeriksa' => 'Admin Pengetahuan',
            'route' => 'knowledge.index',
        ],
        'aset' => [
            'label' => 'Manajemen Aset',
            'text' => 'Daftar semua perangkat, aplikasi, dan data milik kantor',
            'pengisi' => 'Petugas OPD',
            'pemeriksa' => 'Admin Aset',
            'route' => 'assets.index',
        ],
        'keamanan' => [
            'label' => 'Manajemen Keamanan Informasi',
            'text' => 'Rencana kerja supaya data dan layanan kantor tetap aman',
            'pengisi' => 'Petugas OPD dan sistem',
            'pemeriksa' => 'Admin Keamanan',
            'route' => 'security-programs.index',
        ],
        'risiko' => [
            'label' => 'Manajemen Risiko',
            'text' => 'Mencatat hal buruk yang mungkin terjadi dan cara menanganinya',
            'pengisi' => 'Petugas OPD',
            'pemeriksa' => 'Admin Risiko',
            'route' => 'risks.index',
        ],
        'perubahan' => [
            'label' => 'Manajemen Perubahan',
            'text' => 'Mencatat setiap perubahan pada aset supaya layanan tidak terganggu',
            'pengisi' => 'Petugas OPD dan sistem',
            'pemeriksa' => 'Admin Perubahan',
            'route' => 'changes.index',
        ],
        'layanan' => [
            'label' => 'Manajemen Layanan',
            'text' => 'Daftar layanan kantor beserta keluhan dan permintaan penggunanya',
            'pengisi' => 'Petugas OPD dan sistem',
            'pemeriksa' => 'Admin Layanan',
            'route' => 'services.index',
        ],
        'data_informasi' => [
            'label' => 'Manajemen Data & Informasi',
            'text' => 'Mencatat masalah pada data supaya data tetap benar dan aman',
            'pengisi' => 'Petugas OPD dan sistem',
            'pemeriksa' => 'Admin Data',
            'route' => 'data-information.index',
        ],
        'bukti' => [
            'label' => 'Evaluasi Bukti Dukung',
            'text' => 'Memeriksa dokumen bukti sebelum dinilai asesor',
            'pengisi' => 'Petugas OPD',
            'pemeriksa' => 'Admin modul terkait',
            'route' => 'evidence.index',
        ],
    ];

    public static function text(string $module): ?string
    {
        return self::MODULES[$module]['text'] ?? null;
    }
}
