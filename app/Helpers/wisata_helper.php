<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $value): string
    {
        return 'Rp' . number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    /** "2026-12-24" -> "24 Des 2026" (adds time when given a datetime). */
    function tanggal(?string $value, bool $withTime = false): string
    {
        if (! $value) {
            return '-';
        }

        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t     = strtotime($value);
        $out   = date('j', $t) . ' ' . $bulan[(int) date('n', $t) - 1] . ' ' . date('Y', $t);

        return $withTime ? $out . ', ' . date('H.i', $t) : $out;
    }
}

if (! function_exists('unit_image')) {
    function unit_image(?string $file): ?string
    {
        return $file ? base_url('uploads/unit/' . rawurlencode($file)) : null;
    }
}

if (! function_exists('status_label')) {
    /** @return array{0: string, 1: string} label and badge class */
    function status_label(string $status): array
    {
        return match ($status) {
            'pending'    => ['Menunggu pembayaran', 'badge-warn'],
            'disetujui'  => ['Lunas', 'badge-ok'],
            'ditolak'    => ['Ditolak', 'badge-err'],
            'dibatalkan' => ['Dibatalkan', 'badge-muted'],
            default      => [ucfirst($status), 'badge-muted'],
        };
    }
}

if (! function_exists('jenis_label')) {
    function jenis_label(?string $jenis): string
    {
        return config(\Config\Wisata::class)->jenis[$jenis] ?? ucfirst((string) $jenis);
    }
}
