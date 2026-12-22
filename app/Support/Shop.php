<?php

namespace App\Support;

use App\Contracts\DataStore;

/** Pidie Mart hanya punya satu toko: baris pertama di tabel stores. */
class Shop
{
    public static function get(): ?array
    {
        static $shop = null;
        if ($shop === null) {
            $shop = app(DataStore::class)->all('stores')[0] ?? null;
        }

        return $shop;
    }

    /** Parameter tarif + lokasi untuk peta (dipakai JS, server tetap penentu akhir). */
    public static function mapData(array $s): array
    {
        $factor = (float) config('pidiemart.road_factor', 1.3);

        return [
            'name' => $s['name'], 'address' => $s['address'],
            'lat' => (float) $s['latitude'], 'lng' => (float) $s['longitude'],
            'baseFee' => (int) $s['delivery_base_fee'], 'baseKm' => (float) $s['delivery_base_km'],
            'perKm' => (int) $s['delivery_per_km'], 'maxKm' => (float) $s['delivery_max_km'],
            'factor' => $factor, 'radiusM' => round((float) $s['delivery_max_km'] / $factor * 1000),
        ];
    }
}
