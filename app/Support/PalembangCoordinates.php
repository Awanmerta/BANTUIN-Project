<?php

namespace App\Support;

class PalembangCoordinates
{
    /**
     * Titik pusat Kota Palembang sebagai koordinat fallback.
     *
     * @var array{lat: float, lng: float}
     */
    public const DEFAULT_COORDS = [
        'lat' => -2.9761,
        'lng' => 104.7754,
    ];

    /**
     * Daftar kata kunci kecamatan/area Kota Palembang beserta koordinat pusatnya.
     *
     * @var array<string, array{label: string, lat: float, lng: float}>
     */
    private const AREAS = [
        'bukit besar' => ['label' => 'Ilir Barat I', 'lat' => -2.9856, 'lng' => 104.7327],
        'demang lebar daun' => ['label' => 'Ilir Barat I', 'lat' => -2.9831, 'lng' => 104.7365],
        'ilir barat i' => ['label' => 'Ilir Barat I', 'lat' => -2.9831, 'lng' => 104.7365],
        'ilir barat ii' => ['label' => 'Ilir Barat II', 'lat' => -2.9912, 'lng' => 104.7495],
        'ilir timur i' => ['label' => 'Ilir Timur I', 'lat' => -2.9748, 'lng' => 104.7721],
        'sudirman' => ['label' => 'Ilir Timur I', 'lat' => -2.9761, 'lng' => 104.7754],
        'ilir timur ii' => ['label' => 'Ilir Timur II', 'lat' => -2.9617, 'lng' => 104.7834],
        'ilir timur iii' => ['label' => 'Ilir Timur III', 'lat' => -2.9675, 'lng' => 104.7895],
        'kemuning' => ['label' => 'Kemuning', 'lat' => -2.9554, 'lng' => 104.7582],
        'sekip' => ['label' => 'Kemuning', 'lat' => -2.9522, 'lng' => 104.7611],
        'seberang ulu i' => ['label' => 'Seberang Ulu I', 'lat' => -3.0042, 'lng' => 104.7855],
        'jakabaring' => ['label' => 'Jakabaring', 'lat' => -3.0019, 'lng' => 104.7891],
        'seberang ulu ii' => ['label' => 'Seberang Ulu II', 'lat' => -2.9998, 'lng' => 104.8015],
        'alang-alang lebar' => ['label' => 'Alang-Alang Lebar', 'lat' => -2.9317, 'lng' => 104.7214],
        'km 12' => ['label' => 'Alang-Alang Lebar', 'lat' => -2.9317, 'lng' => 104.7214],
        'sukarami' => ['label' => 'Sukarami', 'lat' => -2.9275, 'lng' => 104.7031],
        'sako' => ['label' => 'Sako', 'lat' => -2.9293, 'lng' => 104.7819],
        'sematang borang' => ['label' => 'Sematang Borang', 'lat' => -2.9421, 'lng' => 104.8042],
        'kalidoni' => ['label' => 'Kalidoni', 'lat' => -2.9547, 'lng' => 104.8075],
        'plaju' => ['label' => 'Plaju', 'lat' => -3.0029, 'lng' => 104.8286],
        'kertapati' => ['label' => 'Kertapati', 'lat' => -3.0169, 'lng' => 104.7491],
        'gandus' => ['label' => 'Gandus', 'lat' => -3.0185, 'lng' => 104.6964],
        'bukit kecil' => ['label' => 'Bukit Kecil', 'lat' => -2.9879, 'lng' => 104.7568],
    ];

    /**
     * Label cepat untuk koordinat yang sudah tersimpan pada seeder atau pemetaan.
     *
     * @var array<string, string>
     */
    private const EXACT_LABELS = [
        '-2.9831,104.7365' => 'Ilir Barat I',
        '-2.9856,104.7327' => 'Ilir Barat I',
        '-2.9748,104.7721' => 'Ilir Timur I',
        '-2.9761,104.7754' => 'Ilir Timur I',
        '-2.9554,104.7582' => 'Kemuning',
        '-2.9522,104.7611' => 'Kemuning',
        '-3.0042,104.7855' => 'Seberang Ulu I',
        '-3.0019,104.7891' => 'Jakabaring',
        '-2.9317,104.7214' => 'Alang-Alang Lebar',
    ];

    /**
     * Mengonversi teks kecamatan/area atau string koordinat menjadi format "lat,lng".
     */
    public static function resolveToString(string $lokasi): string
    {
        $coords = self::resolve($lokasi);

        return sprintf('%.4f,%.4f', $coords['lat'], $coords['lng']);
    }

    /**
     * Mengonversi teks kecamatan/area atau string koordinat menjadi array lat/lng.
     *
     * @return array{lat: float, lng: float}
     */
    public static function resolve(string $lokasi): array
    {
        $trimmed = trim($lokasi);

        if (preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', $trimmed, $matches)) {
            $lat = (float) $matches[1];
            $lng = (float) $matches[2];

            if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                return ['lat' => $lat, 'lng' => $lng];
            }
        }

        $normalized = mb_strtolower($trimmed);

        // Urutkan kata kunci terpanjang dulu agar "ilir barat ii" tidak cocok ke "ilir barat i".
        $keys = array_keys(self::AREAS);
        usort($keys, fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        foreach ($keys as $keyword) {
            if (str_contains($normalized, $keyword)) {
                return [
                    'lat' => self::AREAS[$keyword]['lat'],
                    'lng' => self::AREAS[$keyword]['lng'],
                ];
            }
        }

        return self::DEFAULT_COORDS;
    }

    /**
     * Mengembalikan label nama kecamatan yang ramah dibaca dari kolom teknisi.lokasi.
     */
    public static function labelFor(string $lokasi): string
    {
        $trimmed = trim($lokasi);

        if (isset(self::EXACT_LABELS[$trimmed])) {
            return self::EXACT_LABELS[$trimmed];
        }

        if (preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', $trimmed, $matches)) {
            $key = sprintf('%.4f,%.4f', (float) $matches[1], (float) $matches[2]);
            if (isset(self::EXACT_LABELS[$key])) {
                return self::EXACT_LABELS[$key];
            }

            $nearest = 'Kota Palembang';
            $minDistance = INF;
            foreach (self::AREAS as $area) {
                $dist = self::distanceKm((float) $matches[1], (float) $matches[2], $area['lat'], $area['lng']);
                if ($dist < $minDistance) {
                    $minDistance = $dist;
                    $nearest = $area['label'];
                }
            }

            return $minDistance <= 10.0 ? $nearest : 'Kota Palembang';
        }

        return $trimmed !== '' ? $trimmed : 'Kota Palembang';
    }

    /**
     * Menghitung jarak Haversine (kilometer) di antara dua titik koordinat.
     */
    public static function distanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        $a = min(1.0, max(0.0, $a));

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }
}
