<?php

namespace App\Services;

class ShippingService
{
    /** Jarak (km) garis lurus Haversine x faktor jalan. */
    public static function km(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 2 * 6371 * asin(sqrt($a)) * (float) config('pidiemart.road_factor', 1.3);
    }

    /** @return array{km: float, fee: int}|null null jika di luar jangkauan */
    public static function fee(array $store, array $address): ?array
    {
        $km = self::km(
            (float) $store['latitude'], (float) $store['longitude'],
            (float) $address['latitude'], (float) $address['longitude']
        );
        if ($km > (float) $store['delivery_max_km']) {
            return null;
        }
        $fee = (float) $store['delivery_base_fee'];
        if ($km > (float) $store['delivery_base_km']) {
            $fee += ($km - (float) $store['delivery_base_km']) * (float) $store['delivery_per_km'];
        }

        return ['km' => round($km, 1), 'fee' => (int) (ceil($fee / 500) * 500)];
    }
}
