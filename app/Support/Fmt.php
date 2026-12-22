<?php

namespace App\Support;

class Fmt
{
    public const STATUS = [
        'menunggu_konfirmasi' => ['Menunggu konfirmasi', 'warning'],
        'diterima' => ['Diterima', 'info'],
        'diproses' => ['Diproses', 'info'],
        'siap' => ['Siap', 'primary'],
        'diantar' => ['Sedang diantar', 'primary'],
        'selesai' => ['Selesai', 'success'],
        'ditolak' => ['Ditolak', 'danger'],
        'dibatalkan' => ['Dibatalkan', 'secondary'],
        'belum_bayar' => ['Belum bayar', 'warning'],
        'menunggu_verifikasi' => ['Menunggu verifikasi', 'warning'],
        'lunas' => ['Lunas', 'success'],
        'ditugaskan' => ['Ditugaskan', 'warning'],
    ];

    public static function rp(int|float|string|null $n): string
    {
        return 'Rp '.number_format((float) $n, 0, ',', '.');
    }

    public static function img(?string $path): ?string
    {
        return $path ? asset('storage/'.$path) : null;
    }

    public static function label(string $status): string
    {
        return self::STATUS[$status][0] ?? $status;
    }

    public static function color(string $status): string
    {
        return self::STATUS[$status][1] ?? 'secondary';
    }

    public static function isOpen(array $store): bool
    {
        if (! ($store['is_open_manual'] ?? true)) {
            return false;
        }
        $now = now('Asia/Jakarta')->format('H:i');
        $open = $store['open_time'] ?? '00:00';
        $close = $store['close_time'] ?? '23:59';

        return $open <= $close
            ? ($now >= $open && $now <= $close)
            : ($now >= $open || $now <= $close);
    }

    /**
     * Tentukan ikon Font Awesome + warna berdasarkan nama kategori.
     * Mengembalikan array: [nama_ikon_fa, warna].
     */
    public static function kategoriIkon(string $nama, array $map): array
    {
        $n = strtolower($nama);

        foreach ($map as $key => $val) {
            if (str_contains($n, $key)) {
                return $val;
            }
        }

        return ['fa-tag', 'green'];
    }
}