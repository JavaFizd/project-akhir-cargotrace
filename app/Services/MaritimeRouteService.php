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
        'SINGAPORE_STRAIT' => ['lat' => 1.18, 'lng' => 103.85, 'label' => 'Singapore Strait'],
        'KARIMATA_STRAIT' => ['lat' => -2.20, 'lng' => 107.80, 'label' => 'Karimata Strait'],
        'JAVA_SEA_WEST' => ['lat' => -5.40, 'lng' => 106.85, 'label' => 'Java Sea Approach'],
        'SUNDA_STRAIT' => ['lat' => -6.05, 'lng' => 105.75, 'label' => 'Sunda Strait'],
        'JAVA_SEA_EAST' => ['lat' => -6.40, 'lng' => 112.75, 'label' => 'Madura Strait Approach'],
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
     * Build a realistic sea-lane polyline array of [lat, lng, label] waypoints
     * so Leaflet shipment routes traverse maritime straits and canals rather than overland.
     *
     * @return list<array{lat: float, lng: float, label: string}>
     */
    public function buildRouteWaypoints(Shipment $shipment): array
    {
        $shipment->loadMissing(['originLocation', 'destinationLocation', 'trackingEvents']);

        $origin = $shipment->originLocation;
        $destination = $shipment->destinationLocation;

        if ($origin === null || $destination === null) {
            return [];
        }

        $originCountry = strtoupper($origin->country_code);
        $destCountry = strtoupper($destination->country_code);

        $waypoints = [
            ['lat' => (float) $origin->latitude, 'lng' => (float) $origin->longitude, 'label' => $origin->name],
        ];

        $seaCorridor = $this->resolveCorridorKeys($originCountry, $destCountry, $destination->code);

        foreach ($seaCorridor as $nodeKey) {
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
    private function resolveCorridorKeys(string $originCountry, string $destCountry, string $destCode): array
    {
        $isJavaDest = in_array($destCountry, ['ID', 'SG', 'MY'], true);
        $isEastJava = str_contains(strtoupper($destCode), 'SUB') || str_contains(strtoupper($destCode), 'PERAK');
        $isBelawan = str_contains(strtoupper($destCode), 'BLW');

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
                $nodes[] = 'MALACCA_WEST';
            } else {
                $nodes[] = 'KARIMATA_STRAIT';
                $nodes[] = $isEastJava ? 'JAVA_SEA_EAST' : 'JAVA_SEA_WEST';
            }

            return $nodes;
        }

        // India / Middle East -> Southeast Asia
        if (in_array($originCountry, ['IN', 'AE', 'SA'], true) && $isJavaDest) {
            $nodes = ['SRI_LANKA_SOUTH', 'MALACCA_WEST'];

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

        // North America -> Asia/ID via Panama or Pacific
        if ($originCountry === 'US' && $isJavaDest) {
            return ['PANAMA_ATLANTIC', 'PANAMA_PACIFIC', 'SOUTH_CHINA_SEA', 'SINGAPORE_STRAIT', 'KARIMATA_STRAIT', 'JAVA_SEA_WEST'];
        }

        return ['SINGAPORE_STRAIT', 'SOUTH_CHINA_SEA'];
    }
}
