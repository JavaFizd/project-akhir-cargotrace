<?php

namespace App\Services;

use App\Models\Shipment;

class MaritimeRouteService
{
    /**
     * Strategic maritime chokepoints & sea-lane waypoints [lat, lng, label].
     *
     * @var array<string, array{lat: float, lng: float, label: string}>
     */
    private const SEA_NODES = [
        'MALACCA_WEST' => ['lat' => 5.55, 'lng' => 97.50, 'label' => 'North Malacca Strait'],
        'MALACCA_CENTRAL' => ['lat' => 2.80, 'lng' => 101.30, 'label' => 'Central Malacca Passage'],
        'SINGAPORE_STRAIT' => ['lat' => 1.18, 'lng' => 103.85, 'label' => 'Singapore Strait'],
        'KARIMATA_STRAIT' => ['lat' => -2.20, 'lng' => 107.80, 'label' => 'Karimata Strait'],
        'JAVA_SEA_WEST' => ['lat' => -5.40, 'lng' => 106.85, 'label' => 'Java Sea Approach'],
        'SUNDA_STRAIT' => ['lat' => -6.05, 'lng' => 105.75, 'label' => 'Sunda Strait'],
        'JAVA_SEA_EAST' => ['lat' => -6.40, 'lng' => 112.75, 'label' => 'Madura Strait Approach'],
        'MADURA_STRAIT' => ['lat' => -7.18, 'lng' => 112.72, 'label' => 'Selat Madura Tanjung Perak'],
        'SELAT_MAKASSAR' => ['lat' => -1.25, 'lng' => 118.40, 'label' => 'Selat Makassar'],
        'LAUT_FLORES' => ['lat' => -6.75, 'lng' => 118.80, 'label' => 'Laut Flores'],
        'SELAT_BANGKA' => ['lat' => -2.85, 'lng' => 105.75, 'label' => 'Selat Bangka'],
        'SOUTH_CHINA_SEA' => ['lat' => 14.50, 'lng' => 114.20, 'label' => 'South China Sea Lane'],
        'TAIWAN_STRAIT' => ['lat' => 24.10, 'lng' => 119.50, 'label' => 'Taiwan Strait'],
        'EAST_CHINA_SEA' => ['lat' => 29.80, 'lng' => 124.40, 'label' => 'East China Sea'],
        'SRI_LANKA_SOUTH' => ['lat' => 5.60, 'lng' => 80.50, 'label' => 'Southern Sri Lanka Lane'],
        'ARABIAN_SEA' => ['lat' => 12.20, 'lng' => 60.00, 'label' => 'Arabian Sea Lane'],
        'BAB_EL_MANDEB' => ['lat' => 12.60, 'lng' => 43.35, 'label' => 'Bab-el-Mandeb Strait'],
        'RED_SEA_MID' => ['lat' => 21.50, 'lng' => 38.10, 'label' => 'Red Sea Shipping Corridor'],
        'SUEZ_SOUTH' => ['lat' => 29.93, 'lng' => 32.56, 'label' => 'Suez Canal South Entrance'],
        'SUEZ_NORTH' => ['lat' => 31.26, 'lng' => 32.31, 'label' => 'Port Said / Suez North'],
        'MEDITERRANEAN_CENTRAL' => ['lat' => 35.80, 'lng' => 15.20, 'label' => 'Central Mediterranean'],
        'GIBRALTAR' => ['lat' => 35.95, 'lng' => -5.60, 'label' => 'Strait of Gibraltar'],
        'BAY_OF_BISCAY' => ['lat' => 46.20, 'lng' => -7.80, 'label' => 'Atlantic Bay of Biscay'],
        'ENGLISH_CHANNEL' => ['lat' => 50.10, 'lng' => -2.50, 'label' => 'English Channel'],
        'NORTH_SEA' => ['lat' => 53.50, 'lng' => 4.80, 'label' => 'North Sea Approach'],
        'TORRES_CORAL' => ['lat' => -11.50, 'lng' => 144.20, 'label' => 'Coral Sea Lane'],
        'LOMBOK_STRAIT' => ['lat' => -8.65, 'lng' => 115.70, 'label' => 'Lombok Strait'],
        'TIMOR_SEA' => ['lat' => -11.20, 'lng' => 127.50, 'label' => 'Timor Sea Lane'],
        'TASMAN_APPROACH' => ['lat' => -26.50, 'lng' => 154.20, 'label' => 'Coral / Tasman Sea Lane'],
        'CAPE_GOOD_HOPE' => ['lat' => -34.80, 'lng' => 18.40, 'label' => 'Cape of Good Hope'],
        'PANAMA_PACIFIC' => ['lat' => 8.88, 'lng' => -79.55, 'label' => 'Panama Canal Pacific'],
        'PANAMA_ATLANTIC' => ['lat' => 9.38, 'lng' => -79.92, 'label' => 'Panama Canal Atlantic'],
    ];

    /**
     * Build realistic polyline waypoints based on transport mode:
     * - AIR: Smooth great-circle aerial curvature between airports
     * - LAND: Direct road / dry-port corridor
     * - SEA: Realistic maritime routing traversing actual sea-lanes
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
     * Generate elegant great-circle aerial flight waypoints for air cargo
     *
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
        $steps = 8;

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

            $label = $i === 0 ? $origin->name : ($i === $steps ? $destination->name : "Flight Waypoint {$i}");
            $points[] = [
                'lat' => round($lat, 4),
                'lng' => round($lon, 4),
                'label' => $label,
            ];
        }

        return $points;
    }

    /**
     * Generate land / intermodal trucking waypoints
     *
     * @return list<array{lat: float, lng: float, label: string}>
     */
    private function buildLandWaypoints(object $origin, object $destination): array
    {
        $lat1 = (float) $origin->latitude;
        $lng1 = (float) $origin->longitude;
        $lat2 = (float) $destination->latitude;
        $lng2 = (float) $destination->longitude;

        // Intermediate highway checkpoint
        $midLat = ($lat1 + $lat2) / 2 + 0.04;
        $midLng = ($lng1 + $lng2) / 2 - 0.03;

        return [
            ['lat' => $lat1, 'lng' => $lng1, 'label' => $origin->name],
            ['lat' => round($midLat, 4), 'lng' => round($midLng, 4), 'label' => 'Toll Highway Corridor'],
            ['lat' => $lat2, 'lng' => $lng2, 'label' => $destination->name],
        ];
    }

    /**
     * Generate realistic maritime sea lane waypoints
     *
     * @return list<array{lat: float, lng: float, label: string}>
     */
    private function buildSeaWaypoints(object $origin, object $destination): array
    {
        $originCountry = strtoupper($origin->country_code);
        $destCountry = strtoupper($destination->country_code);

        $waypoints = [
            ['lat' => (float) $origin->latitude, 'lng' => (float) $origin->longitude, 'label' => $origin->name],
        ];

        $corridorKeys = $this->resolveCorridorKeys($originCountry, $destCountry, $destination->code, $origin->code);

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
        $isEastJava = str_contains(strtoupper($destCode), 'SUB') || str_contains(strtoupper($destCode), 'PERAK');
        $isBelawan = str_contains(strtoupper($destCode), 'BLW');

        // Domestic Indonesia Tol Laut (e.g. Jakarta <-> Surabaya, Jakarta <-> Belawan Medan, Surabaya <-> Balikpapan)
        if ($originCountry === 'ID' && $destCountry === 'ID') {
            if (str_contains($destCode, 'SUB') || str_contains($originCode, 'SUB')) {
                return ['JAVA_SEA_WEST', 'JAVA_SEA_EAST', 'MADURA_STRAIT'];
            }
            if (str_contains($destCode, 'BLW') || str_contains($originCode, 'BLW')) {
                return ['JAVA_SEA_WEST', 'KARIMATA_STRAIT', 'SINGAPORE_STRAIT', 'MALACCA_CENTRAL', 'MALACCA_WEST'];
            }
            if (str_contains($destCode, 'BPN') || str_contains($destCode, 'MAKASSAR')) {
                return ['JAVA_SEA_WEST', 'SELAT_MAKASSAR'];
            }
            return ['JAVA_SEA_WEST'];
        }

        // Europe -> Southeast Asia (e.g. Germany / Netherlands -> Indonesia)
        if (in_array($originCountry, ['DE', 'NL', 'GB', 'FR', 'BE', 'IT', 'ES'], true) && $isJavaDest) {
            $nodes = [
                'NORTH_SEA',
                'ENGLISH_CHANNEL',
                'BAY_OF_BISCAY',
                'GIBRALTAR',
                'MEDITERRANEAN_CENTRAL',
                'SUEZ_NORTH',
                'SUEZ_SOUTH',
                'RED_SEA_MID',
                'BAB_EL_MANDEB',
                'ARABIAN_SEA',
                'SRI_LANKA_SOUTH',
                'MALACCA_WEST',
                'MALACCA_CENTRAL',
            ];

            if (! $isBelawan) {
                $nodes[] = 'SINGAPORE_STRAIT';
                $nodes[] = 'KARIMATA_STRAIT';
                $nodes[] = $isEastJava ? 'JAVA_SEA_EAST' : 'JAVA_SEA_WEST';
            }

            return $nodes;
        }

        // East Asia (China / Japan / South Korea) -> Southeast Asia
        if (in_array($originCountry, ['CN', 'JP', 'KR', 'TW'], true) && $isJavaDest) {
            $nodes = ['EAST_CHINA_SEA', 'TAIWAN_STRAIT', 'SOUTH_CHINA_SEA', 'SINGAPORE_STRAIT'];

            if ($isBelawan) {
                $nodes[] = 'MALACCA_CENTRAL';
                $nodes[] = 'MALACCA_WEST';
            } else {
                $nodes[] = 'KARIMATA_STRAIT';
                $nodes[] = $isEastJava ? 'JAVA_SEA_EAST' : 'JAVA_SEA_WEST';
            }

            return $nodes;
        }

        // India / Middle East -> Southeast Asia
        if (in_array($originCountry, ['IN', 'AE', 'SA'], true) && $isJavaDest) {
            $nodes = ['ARABIAN_SEA', 'SRI_LANKA_SOUTH', 'MALACCA_WEST', 'MALACCA_CENTRAL'];

            if (! $isBelawan) {
                $nodes[] = 'SINGAPORE_STRAIT';
                $nodes[] = 'KARIMATA_STRAIT';
                $nodes[] = $isEastJava ? 'JAVA_SEA_EAST' : 'JAVA_SEA_WEST';
            }

            return $nodes;
        }

        // Australia -> Indonesia
        if ($originCountry === 'AU' && $isJavaDest) {
            return ['TASMAN_APPROACH', 'TORRES_CORAL', 'TIMOR_SEA', 'LOMBOK_STRAIT', $isEastJava ? 'JAVA_SEA_EAST' : 'JAVA_SEA_WEST'];
        }

        // Southeast Asia -> Europe (Export)
        if ($originCountry === 'ID' && in_array($destCountry, ['DE', 'NL', 'GB', 'FR', 'BE', 'IT'], true)) {
            return [
                'JAVA_SEA_WEST',
                'KARIMATA_STRAIT',
                'SINGAPORE_STRAIT',
                'MALACCA_CENTRAL',
                'MALACCA_WEST',
                'SRI_LANKA_SOUTH',
                'ARABIAN_SEA',
                'BAB_EL_MANDEB',
                'RED_SEA_MID',
                'SUEZ_SOUTH',
                'SUEZ_NORTH',
                'MEDITERRANEAN_CENTRAL',
                'GIBRALTAR',
                'BAY_OF_BISCAY',
                'ENGLISH_CHANNEL',
                'NORTH_SEA',
            ];
        }

        // North America / Other
        return ['SINGAPORE_STRAIT', 'SOUTH_CHINA_SEA', 'KARIMATA_STRAIT', 'JAVA_SEA_WEST'];
    }
}
