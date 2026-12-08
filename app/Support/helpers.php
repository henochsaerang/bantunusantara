<?php

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    /**
     * Format angka menjadi Rupiah penuh: Rp 312.750.000
     */
    function rupiah(float|int|string|null $value, bool $withPrefix = true): string
    {
        $formatted = number_format((float) $value, 0, ',', '.');

        return $withPrefix ? 'Rp '.$formatted : $formatted;
    }
}

if (! function_exists('rupiah_compact')) {
    /**
     * Format Rupiah ringkas untuk kartu statistik: Rp 312,7 juta
     */
    function rupiah_compact(float|int|string|null $value): string
    {
        $value = (float) $value;

        $trim = static fn (string $number): string => rtrim(rtrim($number, '0'), ',');

        return match (true) {
            $value >= 1_000_000_000 => 'Rp '.$trim(number_format($value / 1_000_000_000, 1, ',', '.')).' miliar',
            $value >= 1_000_000 => 'Rp '.$trim(number_format($value / 1_000_000, 1, ',', '.')).' juta',
            $value >= 1_000 => 'Rp '.number_format($value / 1_000, 0, ',', '.').' rb',
            default => rupiah($value),
        };
    }
}

if (! function_exists('angka')) {
    /**
     * Format angka dengan pemisah ribuan Indonesia.
     */
    function angka(float|int|string|null $value, int $decimals = 0): string
    {
        return number_format((float) $value, $decimals, ',', '.');
    }
}

if (! function_exists('persen')) {
    function persen(float|int|string|null $value): string
    {
        return number_format((float) $value, 1, ',', '.').'%';
    }
}

if (! function_exists('tanggal')) {
    /**
     * Tanggal berbahasa Indonesia, contoh: 08 Des 2026.
     */
    function tanggal(CarbonInterface|string|null $date, string $format = 'd M Y'): string
    {
        if (! $date) {
            return '—';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('tanggal_waktu')) {
    /**
     * Tanggal + jam lokal (WITA), contoh: 08 Des 2026, 14:35 WITA.
     */
    function tanggal_waktu(CarbonInterface|string|null $date, bool $withZone = true): string
    {
        if (! $date) {
            return '—';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('d M Y, H:i').($withZone ? ' WITA' : '');
    }
}

if (! function_exists('waktu_relatif')) {
    function waktu_relatif(CarbonInterface|string|null $date): string
    {
        if (! $date) {
            return '—';
        }

        return Carbon::parse($date)->locale('id')->diffForHumans();
    }
}

if (! function_exists('inisial')) {
    function inisial(?string $name, int $limit = 2): string
    {
        $words = preg_split('/\s+/', trim((string) $name)) ?: [];

        $ignored = ['dr', 'dr.', 'drs', 'drs.', 'prof', 'prof.', 'ir', 'ir.', 'h', 'h.', 'hj', 'hj.'];

        $initials = collect($words)
            ->filter()
            ->reject(fn (string $word) => in_array(mb_strtolower($word), $ignored, true))
            ->take($limit)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'BN';
    }
}

if (! function_exists('sisa_hari')) {
    function sisa_hari(CarbonInterface|string|null $date): int
    {
        if (! $date) {
            return 0;
        }

        $target = Carbon::parse($date);

        return max(0, (int) ceil(now()->diffInDays($target, false)));
    }
}
