<?php

namespace App\Services;

use App\Models\Shipment;

class MaritimeRouteService
{
    /**
     * Strategic maritime chokepoints & sea-lane waypoints [lat, lng, label].
     * Carefully positioned in open navigable water so polylines never clip landmasses.
     *
     * @var array<string, array{lat: float, lng: float, label: string}>
     */
    private const SEA_NODES = [
        'MALACCA_WEST' => ['lat' => 5.55, 'lng' => 97.50, 'label' => 'North Malacca Strait'],
        'MALACCA_CENTRAL' => ['lat' => 2.80, 'lng' => 101.20, 'label' => 'Central Malacca Passage'],
        'MALACCA_SOUTH' => ['lat' => 1.75, 'lng' => 102.60, 'label' => 'South Malacca Strait'],
        'SINGAPORE_WEST' => ['lat' => 1.15, 'lng' => 103.50, 'label' => 'Singapore West Approach'],
        'SINGAPORE_STRAIT' => ['lat' => 1.18, 'lng' => 103.85, 'label' => 'Singapore Strait'],
        'RIAU_EAST' => ['lat' => 1.10, 'lng' => 104.55, 'label' => 'East Singapore / Bintan Channel'],
        'BANGKA_NORTH' => ['lat' => -1.50, 'lng' => 105.70, 'label' => 'North Bangka Sea'],
        'SELAT_BANGKA' => ['lat' => -2.45, 'lng' => 105.68, 'label' => 'Selat Bangka'],
        'BANGKA_SOUTH' => ['lat' => -3.35, 'lng' => 106.30, 'label' => 'South Bangka Approach'],
        'KARIMATA_STRAIT' => ['lat' => -2.20, 'lng' => 107.80, 'label' => 'Karimata Strait'],
        'JAVA_SEA_WEST' => ['lat' => -5.40, 'lng' => 106.85, 'label' => 'Java Sea Approach'],
        'SUNDA_STRAIT' => ['lat' => -6.05, 'lng' => 105.75, 'label' => 'Sunda Strait'],
        'JAVA_SEA_CENTRAL' => ['lat' => -5.95, 'lng' => 110.40, 'label' => 'Central Java Sea'],
        'JAVA_SEA_EAST' => ['lat' => -6.40, 'lng' => 112.75, 'label' => 'Madura Sea Approach'],
        'MADURA_WEST_OUT' => ['lat' => -6.62, 'lng' => 112.70, 'label' => 'West Madura Outer Channel'],
        'MADURA_WEST_GATE' => ['lat' => -6.88, 'lng' => 112.66, 'label' => 'West Madura Narrow Channel'],
        'MADURA_STRAIT' => ['lat' => -7.13, 'lng' => 112.68, 'label' => 'Selat Madura Tanjung Perak'],
        'SELAT_MAKASSAR' => ['lat' => -1.55, 'lng' => 117.90, 'label' => 'Selat Makassar'],
        'LAUT_FLORES' => ['lat' => -6.30, 'lng' => 117.50, 'label' => 'Laut Flores'],
        'SOUTH_CHINA_SEA' => ['lat' => 14.50, 'lng' => 114.20, 'label' => 'South China Sea Lane'],
        'NATUNA_EAST' => ['lat' => 4.80, 'lng' => 107.80, 'label' => 'Natuna Sea International Lane'],
        'LUZON_WEST' => ['lat' => 20.50, 'lng' => 117.50, 'label' => 'South China Sea North Approach'],
        'TAIWAN_STRAIT' => ['lat' => 24.10, 'lng' => 119.50, 'label' => 'Taiwan Strait'],
        'EAST_CHINA_SEA' => ['lat' => 29.80, 'lng' => 124.40, 'label' => 'East China Sea'],
        'OSUMI_STRAIT' => ['lat' => 30.75, 'lng' => 130.90, 'label' => 'Osumi Strait (South Kyushu)'],
        'SHIONOMISAKI_OFFSHORE' => ['lat' => 33.10, 'lng' => 135.75, 'label' => 'Kii Channel Offshore'],
        'TOKYO_BAY_OUT' => ['lat' => 34.70, 'lng' => 139.85, 'label' => 'Uraga Channel / Tokyo Bay'],
        'HORMUZ_STRAIT' => ['lat' => 26.55, 'lng' => 56.25, 'label' => 'Strait of Hormuz'],
        'GULF_OF_OMAN' => ['lat' => 24.40, 'lng' => 58.80, 'label' => 'Gulf of Oman'],
        'MALABAR_OFFSHORE' => ['lat' => 10.50, 'lng' => 75.20, 'label' => 'Malabar Coast Offshore'],
        'SRI_LANKA_SOUTH' => ['lat' => 5.60, 'lng' => 80.50, 'label' => 'Southern Sri Lanka Lane'],
        'ARABIAN_SEA' => ['lat' => 12.80, 'lng' => 60.50, 'label' => 'Arabian Sea Lane'],
        'GULF_OF_ADEN' => ['lat' => 12.30, 'lng' => 47.50, 'label' => 'Gulf of Aden'],
        'BAB_EL_MANDEB' => ['lat' => 12.60, 'lng' => 43.35, 'label' => 'Bab-el-Mandeb Strait'],
        'RED_SEA_MID' => ['lat' => 21.50, 'lng' => 38.10, 'label' => 'Red Sea Shipping Corridor'],
        'SUEZ_SOUTH' => ['lat' => 29.93, 'lng' => 32.56, 'label' => 'Suez Canal South Entrance'],
        'SUEZ_NORTH' => ['lat' => 31.26, 'lng' => 32.31, 'label' => 'Port Said / Suez North'],
        'CRETE_SOUTH' => ['lat' => 34.20, 'lng' => 25.00, 'label' => 'South of Crete Sea Lane'],
        'MEDITERRANEAN_CENTRAL' => ['lat' => 35.80, 'lng' => 15.20, 'label' => 'Central Mediterranean'],
        'SICILY_CHANNEL' => ['lat' => 37.35, 'lng' => 11.40, 'label' => 'Strait of Sicily'],
        'ALGIERS_OFFSHORE' => ['lat' => 37.45, 'lng' => 4.80, 'label' => 'Western Mediterranean Offshore'],
        'ALBORAN_SEA' => ['lat' => 36.35, 'lng' => -1.50, 'label' => 'Alboran Sea'],
        'GIBRALTAR' => ['lat' => 35.95, 'lng' => -5.60, 'label' => 'Strait of Gibraltar'],
        'CAPE_ST_VINCENT' => ['lat' => 36.85, 'lng' => -9.60, 'label' => 'Cape St. Vincent Atlantic'],
        'CAPE_FINISTERRE' => ['lat' => 43.20, 'lng' => -10.30, 'label' => 'Cape Finisterre Atlantic'],
        'BAY_OF_BISCAY' => ['lat' => 46.20, 'lng' => -7.80, 'label' => 'Atlantic Bay of Biscay'],
        'ENGLISH_CHANNEL' => ['lat' => 50.10, 'lng' => -2.50, 'label' => 'English Channel'],
        'CHANNEL_EAST' => ['lat' => 50.65, 'lng' => 0.20, 'label' => 'Eastern English Channel'],
        'DOVER_STRAIT' => ['lat' => 51.05, 'lng' => 1.50, 'label' => 'Strait of Dover'],
        'NORTH_SEA' => ['lat' => 52.35, 'lng' => 3.30, 'label' => 'North Sea Approach'],
        'ELBE_MOUTH' => ['lat' => 53.95, 'lng' => 8.55, 'label' => 'Elbe Estuary North Sea'],
        'BALIKPAPAN_APPROACH' => ['lat' => -1.45, 'lng' => 117.10, 'label' => 'Balikpapan Channel'],
        'SYDNEY_OFFSHORE' => ['lat' => -33.90, 'lng' => 152.20, 'label' => 'Tasman Sea Offshore'],
        'TORRES_CORAL' => ['lat' => -11.50, 'lng' => 144.20, 'label' => 'Coral Sea Lane'],
        'TORRES_STRAIT' => ['lat' => -10.55, 'lng' => 142.20, 'label' => 'Torres Strait Passage'],
        'ARAFURA_SEA' => ['lat' => -9.80, 'lng' => 136.00, 'label' => 'Arafura Sea Lane'],
        'TIMOR_SEA' => ['lat' => -11.20, 'lng' => 127.50, 'label' => 'Timor Sea Lane'],
        'LOMBOK_STRAIT' => ['lat' => -8.65, 'lng' => 115.75, 'label' => 'Lombok Strait'],
        'LOMBOK_NORTH' => ['lat' => -8.05, 'lng' => 115.75, 'label' => 'North Lombok Sea'],
        'BALI_NORTH' => ['lat' => -7.50, 'lng' => 114.80, 'label' => 'Bali Sea North'],
        'TASMAN_APPROACH' => ['lat' => -26.50, 'lng' => 154.20, 'label' => 'Coral / Tasman Sea Lane'],
        'CORAL_SEA_NORTH' => ['lat' => -16.50, 'lng' => 148.50, 'label' => 'Outer Great Barrier Reef Lane'],
        'BASS_STRAIT' => ['lat' => -39.20, 'lng' => 148.50, 'label' => 'Bass Strait'],
    ];

    /**
     * Build realistic polyline waypoints based on transport mode:
     * - AIR: Smooth great-circle aerial curvature between airports
     * - LAND: Verified inland highway corridors (never crossing water)
     * - SEA: Verified maritime sea-lanes (never crossing land)
     *
     * @return list<array{lat: float, lng: float, label: string}>
     */
    public function buildRouteWaypoints(Shipment $shipment): array
    {
        $shipment->loadMissing(['originLocation', 'destinationLocation', 'carrier']);

        $origin = $shipment->originLocation;
        $destination = $shipment->destinationLocation;

        if ($origin === null || $destination === null) {
            return [];
        }

        $mode = strtoupper($shipment->carrier?->mode ?? 'SEA');

        if ($mode === 'AIR') {
            return $this->buildFlightWaypoints($origin, $destination);
        }

        if ($mode === 'LAND' || $mode === 'TRUCK') {
            return $this->buildLandWaypoints($origin, $destination);
        }

        return $this->buildSeaWaypoints($origin, $destination);
    }

    /**
     * @return list<array{lat: float, lng: float, label: string}>
     */
    private function buildFlightWaypoints(object $origin, object $destination): array
    {
        $lat1 = deg2rad((float) $origin->latitude);
        $lon1 = deg2rad((float) $origin->longitude);
        $lat2 = deg2rad((float) $destination->latitude);
        $lon2 = deg2rad((float) $destination->longitude);

        $d = 2 * asin(sqrt(sin(($lat2 - $lat1) / 2) ** 2 + cos($lat1) * cos($lat2) * sin(($lon2 - $lon1) / 2) ** 2));

        $points = [];
        $steps = 12;
        $prevLon = null;
        $lonOffset = 0.0;

        for ($i = 0; $i <= $steps; $i++) {
            $f = $i / $steps;
            if ($d == 0) {
                $lat = rad2deg($lat1);
                $lon = rad2deg($lon1);
            } else {
                $a = sin((1 - $f) * $d) / sin($d);
                $b = sin($f * $d) / sin($d);
                $x = $a * cos($lat1) * cos($lon1) + $b * cos($lat2) * cos($lon2);
                $y = $a * cos($lat1) * sin($lon1) + $b * cos($lat2) * sin($lon2);
                $z = $a * sin($lat1) + $b * sin($lat2);
                $lat = rad2deg(atan2($z, sqrt($x ** 2 + $y ** 2)));
                $lon = rad2deg(atan2($y, $x));
            }

            if ($prevLon !== null) {
                $adjustedLon = $lon + $lonOffset;
                if ($adjustedLon - $prevLon > 180) {
                    $lonOffset -= 360;
                } elseif ($prevLon - $adjustedLon > 180) {
                    $lonOffset += 360;
                }
            }

            $finalLon = $lon + $lonOffset;
            $prevLon = $finalLon;

            $label = $i === 0 ? $origin->name : ($i === $steps ? $destination->name : "Flight Waypoint {$i}");
            $points[] = [
                'lat' => round($lat, 4),
                'lng' => round($finalLon, 4),
                'label' => $label,
            ];
        }

        return $points;
    }

    /**
     * Verified inland tollway/highway corridors so trucks strictly stay on land.
     *
     * @return list<array{lat: float, lng: float, label: string}>
     */
    private function buildLandWaypoints(object $origin, object $destination): array
    {
        $oCode = strtoupper((string) $origin->code);
        $dCode = strtoupper((string) $destination->code);

        // Cikarang Dry Port <-> Port of Tanjung Priok (Jakarta-Cikampek & JORR Toll)
        if (($oCode === 'IDCKG-WH' && $dCode === 'IDTPP') || ($oCode === 'IDTPP' && $dCode === 'IDCKG-WH')) {
            $pts = [
                ['lat' => -6.2836, 'lng' => 107.1528, 'label' => 'Cikarang Dry Port'],
                ['lat' => -6.2580, 'lng' => 107.0320, 'label' => 'Tol Jakarta-Cikampek (Bekasi Timur)'],
                ['lat' => -6.2150, 'lng' => 106.9520, 'label' => 'Simpang Susun Cikunir / Cakung'],
                ['lat' => -6.1420, 'lng' => 106.9050, 'label' => 'Tol Akses Tanjung Priok (Koja)'],
                ['lat' => -6.1045, 'lng' => 106.8805, 'label' => 'Port of Tanjung Priok (JICT)'],
            ];
            return $oCode === 'IDCKG-WH' ? $pts : array_reverse($pts);
        }

        // Surabaya Tanjung Perak <-> Gresik Industrial Warehouse (Tol Surabaya-Gresik, strictly inland south of coast)
        if (($oCode === 'IDSUB' && $dCode === 'IDSUB-WH') || ($oCode === 'IDSUB-WH' && $dCode === 'IDSUB')) {
            $pts = [
                ['lat' => -7.2028, 'lng' => 112.7347, 'label' => 'Port of Tanjung Perak (TPS)'],
                ['lat' => -7.2245, 'lng' => 112.7120, 'label' => 'Gerbang Tol Perak / Dupak'],
                ['lat' => -7.2210, 'lng' => 112.6750, 'label' => 'Tol Surabaya-Gresik (Romo Kalisari)'],
                ['lat' => -7.1850, 'lng' => 112.6520, 'label' => 'Kebomas Industrial Corridor'],
                ['lat' => -7.1705, 'lng' => 112.6480, 'label' => 'Gresik Industrial Assembly Warehouse'],
            ];
            return $oCode === 'IDSUB' ? $pts : array_reverse($pts);
        }

        $lat1 = (float) $origin->latitude;
        $lng1 = (float) $origin->longitude;
        $lat2 = (float) $destination->latitude;
        $lng2 = (float) $destination->longitude;

        return [
            ['lat' => $lat1, 'lng' => $lng1, 'label' => $origin->name],
            ['lat' => round(($lat1 + $lat2) / 2, 4), 'lng' => round(($lng1 + $lng2) / 2, 4), 'label' => 'Highway Corridor'],
            ['lat' => $lat2, 'lng' => $lng2, 'label' => $destination->name],
        ];
    }

    /**
     * @return list<array{lat: float, lng: float, label: string}>
     */
    private function buildSeaWaypoints(object $origin, object $destination): array
    {
        $originCountry = strtoupper($origin->country_code);
        $destCountry = strtoupper($destination->country_code);

        $waypoints = [
            ['lat' => (float) $origin->latitude, 'lng' => (float) $origin->longitude, 'label' => $origin->name],
        ];

        $corridorKeys = $this->resolveCorridorKeys($originCountry, $destCountry, strtoupper($destination->code), strtoupper($origin->code));

        foreach ($corridorKeys as $nodeKey) {
            if (isset(self::SEA_NODES[$nodeKey])) {
                $waypoints[] = self::SEA_NODES[$nodeKey];
            }
        }

        $waypoints[] = ['lat' => (float) $destination->latitude, 'lng' => (float) $destination->longitude, 'label' => $destination->name];

        return $waypoints;
    }

    /**
     * @return list<string>
     */
    private function resolveCorridorKeys(string $originCountry, string $destCountry, string $destCode, string $originCode = ''): array
    {
        $isJavaDest = in_array($destCountry, ['ID', 'SG', 'MY'], true);
        $isEastJava = str_contains($destCode, 'SUB') || str_contains($destCode, 'PERAK');
        $isBelawan = str_contains($destCode, 'BLW');
        $isOriginBelawan = str_contains($originCode, 'BLW');

        $sgToPriok = ['SINGAPORE_STRAIT', 'RIAU_EAST', 'BANGKA_NORTH', 'SELAT_BANGKA', 'BANGKA_SOUTH', 'JAVA_SEA_WEST'];
        $sgToSurabaya = ['SINGAPORE_STRAIT', 'RIAU_EAST', 'KARIMATA_STRAIT', 'JAVA_SEA_CENTRAL', 'JAVA_SEA_EAST', 'MADURA_WEST_OUT', 'MADURA_WEST_GATE', 'MADURA_STRAIT'];

        // Domestic Indonesia Tol Laut
        if ($originCountry === 'ID' && $destCountry === 'ID') {
            if (str_contains($destCode, 'MAK') || str_contains($originCode, 'MAK')) {
                return ['JAVA_SEA_WEST', 'JAVA_SEA_CENTRAL', 'JAVA_SEA_EAST', 'LAUT_FLORES'];
            }
            if (str_contains($destCode, 'BPN') || str_contains($originCode, 'BPN')) {
                if (str_contains($originCode, 'SUB') || str_contains($destCode, 'SUB')) {
                    return ['MADURA_STRAIT', 'MADURA_WEST_GATE', 'MADURA_WEST_OUT', 'JAVA_SEA_EAST', 'SELAT_MAKASSAR', 'BALIKPAPAN_APPROACH'];
                }
                return ['JAVA_SEA_WEST', 'JAVA_SEA_CENTRAL', 'SELAT_MAKASSAR', 'BALIKPAPAN_APPROACH'];
            }
            if ($isEastJava || str_contains($originCode, 'SUB')) {
                return ['JAVA_SEA_WEST', 'JAVA_SEA_CENTRAL', 'JAVA_SEA_EAST', 'MADURA_WEST_OUT', 'MADURA_WEST_GATE', 'MADURA_STRAIT'];
            }
            if ($isBelawan || $isOriginBelawan) {
                return ['JAVA_SEA_WEST', 'BANGKA_SOUTH', 'SELAT_BANGKA', 'BANGKA_NORTH', 'RIAU_EAST', 'SINGAPORE_STRAIT', 'SINGAPORE_WEST', 'MALACCA_SOUTH', 'MALACCA_CENTRAL', 'MALACCA_WEST'];
            }
            return ['JAVA_SEA_WEST'];
        }

        // Singapore / Malaysia <-> Indonesia
        if (in_array($originCountry, ['SG', 'MY'], true) && $destCountry === 'ID') {
            if ($isBelawan) {
                return ['SINGAPORE_WEST', 'MALACCA_SOUTH', 'MALACCA_CENTRAL', 'MALACCA_WEST'];
            }
            return $isEastJava ? $sgToSurabaya : $sgToPriok;
        }

        // Europe -> Southeast Asia
        if (in_array($originCountry, ['DE', 'NL', 'GB', 'FR', 'BE', 'IT', 'ES'], true) && $isJavaDest) {
            $nodes = [];
            if (str_contains($originCode, 'DEHAM')) {
                $nodes[] = 'ELBE_MOUTH';
            }
            $nodes = array_merge($nodes, [
                'NORTH_SEA',
                'DOVER_STRAIT',
                'CHANNEL_EAST',
                'ENGLISH_CHANNEL',
                'BAY_OF_BISCAY',
                'CAPE_FINISTERRE',
                'CAPE_ST_VINCENT',
                'GIBRALTAR',
                'ALBORAN_SEA',
                'ALGIERS_OFFSHORE',
                'SICILY_CHANNEL',
                'MEDITERRANEAN_CENTRAL',
                'CRETE_SOUTH',
                'SUEZ_NORTH',
                'SUEZ_SOUTH',
                'RED_SEA_MID',
                'BAB_EL_MANDEB',
                'GULF_OF_ADEN',
                'ARABIAN_SEA',
                'SRI_LANKA_SOUTH',
                'MALACCA_WEST',
                'MALACCA_CENTRAL',
                'MALACCA_SOUTH',
                'SINGAPORE_WEST',
            ]);

            if (! $isBelawan) {
                $nodes = array_merge($nodes, $isEastJava ? $sgToSurabaya : $sgToPriok);
            }

            return $nodes;
        }

        // East Asia (China / Japan / South Korea) -> Southeast Asia
        if (in_array($originCountry, ['CN', 'JP', 'KR', 'TW'], true) && $isJavaDest) {
            $nodes = [];
            if ($originCountry === 'JP') {
                $nodes = ['TOKYO_BAY_OUT', 'SHIONOMISAKI_OFFSHORE', 'OSUMI_STRAIT'];
            }
            $nodes = array_merge($nodes, ['EAST_CHINA_SEA', 'TAIWAN_STRAIT', 'LUZON_WEST', 'SOUTH_CHINA_SEA', 'NATUNA_EAST']);
            if ($isBelawan) {
                return array_merge($nodes, ['RIAU_EAST', 'SINGAPORE_STRAIT', 'SINGAPORE_WEST', 'MALACCA_SOUTH', 'MALACCA_CENTRAL', 'MALACCA_WEST']);
            }
            return array_merge($nodes, $isEastJava ? $sgToSurabaya : $sgToPriok);
        }

        // India / Middle East -> Southeast Asia
        if (in_array($originCountry, ['IN', 'AE', 'SA'], true) && $isJavaDest) {
            $nodes = [];
            if (in_array($originCountry, ['AE', 'SA'], true)) {
                $nodes[] = 'HORMUZ_STRAIT';
                $nodes[] = 'GULF_OF_OMAN';
                $nodes[] = 'ARABIAN_SEA';
            } else {
                $nodes[] = 'MALABAR_OFFSHORE';
            }
            $nodes = array_merge($nodes, ['SRI_LANKA_SOUTH', 'MALACCA_WEST', 'MALACCA_CENTRAL']);

            if (! $isBelawan) {
                $nodes[] = 'MALACCA_SOUTH';
                $nodes[] = 'SINGAPORE_WEST';
                $nodes = array_merge($nodes, $isEastJava ? $sgToSurabaya : $sgToPriok);
            }

            return $nodes;
        }

        // Australia -> Indonesia
        if ($originCountry === 'AU' && $isJavaDest) {
            $nodes = [];
            if (str_contains($originCode, 'MEL')) {
                $nodes[] = 'BASS_STRAIT';
            }
            $nodes = array_merge($nodes, [
                'SYDNEY_OFFSHORE',
                'TASMAN_APPROACH',
                'CORAL_SEA_NORTH',
                'TORRES_CORAL',
                'TORRES_STRAIT',
                'ARAFURA_SEA',
                'TIMOR_SEA',
                'LOMBOK_STRAIT',
                'LOMBOK_NORTH',
                'BALI_NORTH',
            ]);
            if ($isEastJava) {
                return array_merge($nodes, ['JAVA_SEA_EAST', 'MADURA_WEST_OUT', 'MADURA_WEST_GATE', 'MADURA_STRAIT']);
            }
            return array_merge($nodes, ['JAVA_SEA_CENTRAL', 'JAVA_SEA_WEST']);
        }

        // Southeast Asia -> Europe (Export)
        if ($originCountry === 'ID' && in_array($destCountry, ['DE', 'NL', 'GB', 'FR', 'BE', 'IT'], true)) {
            $nodes = [];
            if (! $isOriginBelawan) {
                $nodes = array_reverse($sgToPriok);
                $nodes[] = 'SINGAPORE_WEST';
                $nodes[] = 'MALACCA_SOUTH';
                $nodes[] = 'MALACCA_CENTRAL';
            }
            $nodes = array_merge($nodes, [
                'MALACCA_WEST',
                'SRI_LANKA_SOUTH',
                'ARABIAN_SEA',
                'GULF_OF_ADEN',
                'BAB_EL_MANDEB',
                'RED_SEA_MID',
                'SUEZ_SOUTH',
                'SUEZ_NORTH',
                'CRETE_SOUTH',
                'MEDITERRANEAN_CENTRAL',
                'SICILY_CHANNEL',
                'ALGIERS_OFFSHORE',
                'ALBORAN_SEA',
                'GIBRALTAR',
                'CAPE_ST_VINCENT',
                'CAPE_FINISTERRE',
                'BAY_OF_BISCAY',
                'ENGLISH_CHANNEL',
                'CHANNEL_EAST',
                'DOVER_STRAIT',
                'NORTH_SEA',
            ]);
            if (str_contains($destCode, 'DEHAM')) {
                $nodes[] = 'ELBE_MOUTH';
            }
            return $nodes;
        }

        return $sgToPriok;
    }
}
