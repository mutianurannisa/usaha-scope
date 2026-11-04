<?php

namespace App\Support;

use Carbon\Carbon;

class Fmt
{
    public static function rp($n): string
    {
        $n = (float) $n;
        return ($n < 0 ? '-Rp ' : 'Rp ') . number_format(abs($n), 0, ',', '.');
    }

    /** $ratio 0.153 => "15,3%" */
    public static function pct($ratio, int $dec = 1): string
    {
        return number_format($ratio * 100, $dec, ',', '.') . '%';
    }

    public static function tgl($date): string
    {
        return Carbon::parse($date)->locale('id')->translatedFormat('j M Y');
    }

    /** Perubahan dibanding periode sebelumnya; null jika tidak ada pembanding. */
    public static function delta($cur, $prev): ?array
    {
        if ($prev <= 0) {
            return null;
        }
        $p = ($cur - $prev) / $prev;
        return ['pct' => $p, 'naik' => $p >= 0];
    }
}
