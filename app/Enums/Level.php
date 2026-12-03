<?php

namespace App\Enums;

/**
 * Shared Rendah/Sedang/Tinggi/Kritis scale, reused for Asset::criticality_level
 * and Risk::likelihood / impact / risk_level so the whole ISMS speaks one
 * severity vocabulary instead of a different enum per module.
 */
enum Level: string
{
    case Rendah = 'rendah';
    case Sedang = 'sedang';
    case Tinggi = 'tinggi';
    case Kritis = 'kritis';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Rendah => 'green',
            self::Sedang => 'yellow',
            self::Tinggi => 'orange',
            self::Kritis => 'red',
        };
    }

    /**
     * Literal hex (not a Tailwind class) for the colored left-edge accent
     * strip on table rows — an inline style, not a class, since Tailwind's
     * JIT scanner can't discover a runtime-built `border-l-{color}` string.
     */
    public function accentHex(): string
    {
        return match ($this) {
            self::Rendah => '#94a3b8',
            self::Sedang => '#5582bd',
            self::Tinggi => '#183f70',
            self::Kritis => '#b42318',
        };
    }

    /**
     * Whether this level is severe enough to warrant the bold, solid-fill
     * badge treatment instead of the usual soft pastel one — reserving
     * "loud" color for what actually needs attention (iOS-style).
     */
    public function isSevere(): bool
    {
        return $this === self::Tinggi || $this === self::Kritis;
    }

    /**
     * Kelas gelembung level di tabel (unslop 1 Des 2026): semua lembut, merah
     * hanya untuk Kritis, supaya yang paling mendesak menonjol sendirian.
     * Rendah dan Sedang abu-abu, Tinggi biru tua lembut. Kelas ditulis utuh
     * di sini supaya terbaca pemindai Tailwind.
     */
    public function chipClasses(): string
    {
        return match ($this) {
            self::Rendah => 'bg-slate-100 text-gray-500',
            self::Sedang => 'bg-slate-100 text-gray-800',
            self::Tinggi => 'bg-brand-50 text-brand-800',
            self::Kritis => 'bg-red-50 text-red-700',
        };
    }
}
