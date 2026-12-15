<?php

namespace App\Support;

use App\Models\HrRisk;
use App\Models\KnowledgeExpert;

/**
 * Daftar orang yang sudah tercatat, untuk isian "Pegawai" di formulir.
 *
 * 8 Des 2026: user bingung dengan Kode Personil (PSN-…). Formulir sekarang
 * memilih orang lewat nama; kodenya tetap disimpan di belakang layar karena
 * kode itulah yang menyambungkan SDM, Peta Keahlian, dan modul lain (lihat
 * GeneratesPersonnelRef). Nama dari Peta Keahlian dipakai bila ada, karena
 * isinya nama saja; selain itu dipakai Subjek di Manajemen SDM.
 */
class Personnel
{
    /** @return array<string, string> kode personil => nama */
    public static function options(): array
    {
        $out = [];

        HrRisk::query()
            ->whereNotNull('personnel_ref')->where('personnel_ref', '!=', '')
            ->get(['personnel_ref', 'subject'])
            ->each(function ($r) use (&$out) {
                $out[$r->personnel_ref] ??= (string) $r->subject;
            });

        KnowledgeExpert::query()
            ->whereNotNull('personnel_ref')->where('personnel_ref', '!=', '')
            ->get(['personnel_ref', 'nama_pegawai'])
            ->each(function ($e) use (&$out) {
                if (filled($e->nama_pegawai)) {
                    $out[$e->personnel_ref] = (string) $e->nama_pegawai;
                }
            });

        asort($out, SORT_NATURAL | SORT_FLAG_CASE);

        return $out;
    }

    public static function name(?string $ref): ?string
    {
        if (blank($ref)) {
            return null;
        }

        return self::options()[$ref] ?? null;
    }
}
