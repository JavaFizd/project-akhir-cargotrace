<?php

namespace App\Services;

use App\Models\Port;
use App\Models\Shipment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class PortBerthingService
{
    /**
     * Carrier fleets with realistic vessels and flag states.
     */
    private const CARRIER_FLEETS = [
        [
            'carrier' => 'Evergreen Marine',
            'vessels' => ['MV Ever Ace', 'MV Ever Given', 'MV Ever Golden', 'MV Ever Alot', 'MV Ever Max'],
            'flag' => 'Panama',
            'flag_emoji' => '🇵🇦',
            'type' => 'Ultra Large Container Vessel (ULCV)',
            'max_teu' => 24000,
            'avg_draft' => 16.0,
        ],
        [
            'carrier' => 'Mediterranean Shipping Co (MSC)',
            'vessels' => ['MSC Tessa', 'MSC Irina', 'MSC Loreto', 'MSC Michel Cappellini', 'MSC Gulsun'],
            'flag' => 'Liberia',
            'flag_emoji' => '🇱🇷',
            'type' => 'Ultra Large Container Vessel (ULCV)',
            'max_teu' => 24116,
            'avg_draft' => 16.5,
        ],
        [
            'carrier' => 'Maersk Line',
            'vessels' => ['Madrid Maersk', 'Munich Maersk', 'Maersk Mc-Kinney Moller', 'Eleonora Maersk', 'Ane Maersk'],
            'flag' => 'Denmark',
            'flag_emoji' => '🇩🇰',
            'type' => 'Neo-Panamax Container',
            'max_teu' => 20568,
            'avg_draft' => 15.5,
        ],
        [
            'carrier' => 'CMA CGM',
            'vessels' => ['CMA CGM Jacques Saade', 'CMA CGM Palais Royal', 'CMA CGM Champs Elysees', 'CMA CGM Concorde'],
            'flag' => 'France',
            'flag_emoji' => '🇫🇷',
            'type' => 'LNG Ultra Large Container',
            'max_teu' => 23112,
            'avg_draft' => 16.0,
        ],
        [
            'carrier' => 'COSCO Shipping',
            'vessels' => ['COSCO Shipping Universe', 'COSCO Shipping Nebula', 'COSCO Shipping Solar', 'COSCO Harmony'],
            'flag' => 'Hong Kong',
            'flag_emoji' => '🇭🇰',
            'type' => 'Ultra Large Container Vessel (ULCV)',
            'max_teu' => 21237,
            'avg_draft' => 15.8,
        ],
        [
            'carrier' => 'Ocean Network Express (ONE)',
            'vessels' => ['ONE Apus', 'ONE Trust', 'ONE Infinity', 'ONE Columba', 'ONE Henry Hudson'],
            'flag' => 'Japan',
            'flag_emoji' => '🇯🇵',
            'type' => 'Neo-Panamax Container',
            'max_teu' => 14052,
            'avg_draft' => 15.2,
        ],
        [
            'carrier' => 'Hapag-Lloyd',
            'vessels' => ['Berlin Express', 'Manila Express', 'Singapore Express', 'Hamburg Express', 'Rotterdam Express'],
            'flag' => 'Germany',
            'flag_emoji' => '🇩🇪',
            'type' => 'LNG Dual-Fuel Neo-Panamax',
            'max_teu' => 23664,
            'avg_draft' => 16.0,
        ],
        [
            'carrier' => 'HMM (Hyundai Merchant Marine)',
            'vessels' => ['HMM Algeciras', 'HMM Oslo', 'HMM Copenhagen', 'HMM Dublin', 'HMM Gdansk'],
            'flag' => 'South Korea',
            'flag_emoji' => '🇰🇷',
            'type' => 'Ultra Large Container Vessel (ULCV)',
            'max_teu' => 23964,
            'avg_draft' => 16.5,
        ],
        [
            'carrier' => 'Wan Hai Lines',
            'vessels' => ['Wan Hai 301', 'Wan Hai 505', 'Wan Hai 611', 'Wan Hai 721'],
            'flag' => 'Singapore',
            'flag_emoji' => '🇸🇬',
            'type' => 'Intra-Asia Feeder Max',
            'max_teu' => 4500,
            'avg_draft' => 12.5,
        ],
        [
            'carrier' => 'Meratus Line',
            'vessels' => ['Meratus Jayawijaya', 'Meratus Flores', 'Meratus Karimata', 'Meratus Minahasa'],
            'flag' => 'Indonesia',
            'flag_emoji' => '🇮🇩',
            'type' => 'Archipelagic Feeder Container',
            'max_teu' => 2080,
            'avg_draft' => 9.5,
        ],
        [
            'carrier' => 'Samudera Indonesia',
            'vessels' => ['Sinar Banten', 'Sinar Padang', 'Sinar Solo', 'Sinar Sumba'],
            'flag' => 'Indonesia',
            'flag_emoji' => '🇮🇩',
            'type' => 'Regional Feeder Container',
            'max_teu' => 2800,
            'avg_draft' => 10.5,
        ],
        [
            'carrier' => 'Temas Line',
            'vessels' => ['Temas Palung Mas', 'Temas Anambas', 'Temas Barito', 'Temas Kapuas'],
            'flag' => 'Indonesia',
            'flag_emoji' => '🇮🇩',
            'type' => 'Domestic Feeder Container',
            'max_teu' => 1800,
            'avg_draft' => 8.8,
        ],
    ];

    /**
     * Compute realistic live dock berthing schedule and activity for a given port.
     *
     * @return array<string, mixed>
     */
    public function getBerthingActivity(Port $port): array
    {
        $portSeed = abs(crc32($port->unlocode . date('Y-m-d-H')));
        mt_srand($portSeed);

        $totalBerths = match ($port->harbor_size) {
            'LARGE' => $port->is_strategic_hub ? 16 : 12,
            'MEDIUM' => 8,
            default => 5,
        };

        // Congestion influences occupancy
        $occupancyTarget = match ($port->congestion_level) {
            'HIGH' => mt_rand(85, 96) / 100,
            'MODERATE' => mt_rand(65, 84) / 100,
            default => mt_rand(40, 64) / 100,
        };

        $occupiedCount = (int) round($totalBerths * $occupancyTarget);
        $occupiedCount = max(2, min($totalBerths, $occupiedCount));

        // Find linked shipments in CargoTrace DB
        $dbShipments = Shipment::query()
            ->with(['originLocation', 'destinationLocation', 'currentLocation', 'carrier'])
            ->where(function ($q) use ($port): void {
                $q->whereHas('currentLocation', fn ($l) => $l->where('code', $port->unlocode)->orWhere('name', 'like', "%{$port->name}%"))
                    ->orWhereHas('originLocation', fn ($l) => $l->where('code', $port->unlocode))
                    ->orWhereHas('destinationLocation', fn ($l) => $l->where('code', $port->unlocode));
            })
            ->take(5)
            ->get();

        $activeVessels = [];
        $operations = [
            ['op' => 'Bongkar Muat (Discharge & Load)', 'badge' => 'emerald', 'action' => 'Working Cargo'],
            ['op' => 'Bongkar Kontainer (Discharging)', 'badge' => 'sky', 'action' => 'Discharging'],
            ['op' => 'Muat Kargo Ekspor (Loading)', 'badge' => 'blue', 'action' => 'Loading'],
            ['op' => 'Inspeksi & Customs Clearance', 'badge' => 'amber', 'action' => 'Customs Hold'],
            ['op' => 'Selesai - Tunggu Pandu Lepas', 'badge' => 'indigo', 'action' => 'Awaiting Pilot'],
            ['op' => 'Bunkering & Suplai Logistik', 'badge' => 'purple', 'action' => 'Bunkering'],
        ];

        // Adjacent hub destinations
        $destinations = [
            'SGSIN' => 'Port of Singapore (PSA Tuas)',
            'IDTPP' => 'Tanjung Priok Jakarta (IDTPP)',
            'IDSUB' => 'Tanjung Perak Surabaya (IDSUB)',
            'CNSHA' => 'Shanghai Yangshan (CNSHA)',
            'NLRTM' => 'Rotterdam Maasvlakte (NLRTM)',
            'DEHAM' => 'Hamburg Burchardkai (DEHAM)',
            'AEJEA' => 'Jebel Ali Dubai (AEJEA)',
            'USLAX' => 'Los Angeles Pier 400 (USLAX)',
            'MYPKG' => 'Port Klang Northport (MYPKG)',
            'KRPUS' => 'Busan New Port (KRPUS)',
        ];

        $shipmentIndex = 0;

        for ($b = 1; $b <= $occupiedCount; $b++) {
            $fleet = self::CARRIER_FLEETS[array_rand(self::CARRIER_FLEETS)];
            $vesselName = $fleet['vessels'][array_rand($fleet['vessels'])];
            $op = $operations[array_rand($operations)];

            $berthCode = sprintf('Berth %02d (Dermaga %s)', $b, chr(65 + (int) floor(($b - 1) / 4)));
            $hoursBerthed = mt_rand(4, 28);
            $hoursRemaining = mt_rand(3, 18);
            $progressPercent = min(98, max(12, (int) round(($hoursBerthed / ($hoursBerthed + $hoursRemaining)) * 100)));

            $cranes = match ($fleet['type']) {
                'Ultra Large Container Vessel (ULCV)' => mt_rand(4, 6),
                'Neo-Panamax Container' => mt_rand(3, 5),
                default => mt_rand(2, 3),
            };

            $destCode = array_rand($destinations);
            while ($destCode === $port->unlocode) {
                $destCode = array_rand($destinations);
            }

            // Check if we can link an active database shipment to this berth
            $linkedShipment = null;
            if ($shipmentIndex < $dbShipments->count()) {
                $dbS = $dbShipments[$shipmentIndex];
                $linkedShipment = [
                    'tracking_number' => $dbS->tracking_number,
                    'status' => $dbS->status,
                    'title' => $dbS->title,
                    'cargo_type' => $dbS->cargo_type,
                    'weight_kg' => $dbS->weight_kg,
                    'eta' => $dbS->estimated_delivery?->format('d M Y H:i') ?? 'N/A',
                ];
                $shipmentIndex++;
            }

            $currentDraft = min($port->max_draft_m, round($fleet['avg_draft'] * (mt_rand(90, 100) / 100), 1));

            $activeVessels[] = [
                'berth_code' => $berthCode,
                'berth_bay' => sprintf('Bay %02d-%02d', $b * 2 - 1, $b * 2),
                'vessel_name' => $vesselName,
                'carrier' => $fleet['carrier'],
                'imo_number' => 'IMO ' . (9800000 + abs(crc32($vesselName)) % 99999),
                'call_sign' => strtoupper(substr(md5($vesselName), 0, 4)),
                'flag' => $fleet['flag'],
                'flag_emoji' => $fleet['flag_emoji'],
                'vessel_type' => $fleet['type'],
                'teu_capacity' => $fleet['max_teu'],
                'current_draft_m' => $currentDraft,
                'max_draft_m' => $port->max_draft_m,
                'assigned_cranes' => $cranes,
                'operation' => $op['op'],
                'operation_action' => $op['action'],
                'badge_color' => $op['badge'],
                'progress_percent' => $progressPercent,
                'berthed_at' => Carbon::now()->subHours($hoursBerthed)->format('d M H:i'),
                'etd' => Carbon::now()->addHours($hoursRemaining)->format('d M H:i'),
                'next_port' => $destinations[$destCode],
                'linked_shipment' => $linkedShipment,
            ];
        }

        // Empty berths
        $emptyBerths = [];
        for ($b = $occupiedCount + 1; $b <= $totalBerths; $b++) {
            $emptyBerths[] = [
                'berth_code' => sprintf('Berth %02d (Dermaga %s)', $b, chr(65 + (int) floor(($b - 1) / 4))),
                'status' => 'TERSEDIA (OPEN / STANDBY)',
                'next_expected' => Carbon::now()->addHours(mt_rand(2, 8))->format('H:i') . ' WIB/Local',
            ];
        }

        // Anchorage Queue (Vessels waiting off port roadstead)
        $anchorageCount = match ($port->congestion_level) {
            'HIGH' => mt_rand(4, 7),
            'MODERATE' => mt_rand(2, 4),
            default => mt_rand(1, 2),
        };

        $anchorageQueue = [];
        for ($a = 1; $a <= $anchorageCount; $a++) {
            $fleet = self::CARRIER_FLEETS[array_rand(self::CARRIER_FLEETS)];
            $vesselName = $fleet['vessels'][array_rand($fleet['vessels'])];
            $anchorageQueue[] = [
                'queue_no' => $a,
                'vessel_name' => $vesselName,
                'carrier' => $fleet['carrier'],
                'flag_emoji' => $fleet['flag_emoji'],
                'vessel_type' => $fleet['type'],
                'waiting_hours' => mt_rand(3, 36),
                'estimated_berth_time' => Carbon::now()->addHours(mt_rand(2, 14))->format('d M H:i'),
                'anchorage_zone' => 'Outer Roads Anchor Point ' . chr(65 + $a),
            ];
        }

        // Reset MT seed
        mt_srand();

        $occupancyPercent = round(($occupiedCount / $totalBerths) * 100, 1);
        $avgTurnaroundHours = round(mt_rand(160, 240) / 10, 1);

        return [
            'port' => [
                'id' => $port->id,
                'name' => $port->name,
                'unlocode' => $port->unlocode,
                'country_code' => $port->country_code,
                'country_name' => $port->country_name,
                'region' => $port->region,
                'timezone' => $port->timezone,
                'harbor_size' => $port->harbor_size,
                'harbor_type' => $port->harbor_type,
                'max_draft_m' => $port->max_draft_m,
                'congestion_level' => $port->congestion_level,
                'is_strategic_hub' => $port->is_strategic_hub,
            ],
            'kpis' => [
                'total_berths' => $totalBerths,
                'occupied_berths' => $occupiedCount,
                'empty_berths' => $totalBerths - $occupiedCount,
                'occupancy_percent' => $occupancyPercent,
                'anchorage_waiting_count' => $anchorageCount,
                'avg_turnaround_hours' => $avgTurnaroundHours,
                'active_sts_cranes' => array_sum(array_column($activeVessels, 'assigned_cranes')),
                'est_teu_handling_today' => number_format(mt_rand(12000, 38000)),
            ],
            'active_vessels' => $activeVessels,
            'empty_berths' => $emptyBerths,
            'anchorage_queue' => $anchorageQueue,
            'marine_weather' => $this->fetchPortMarineWeather($port),
            'ais_configured' => trim((string) config('services.aisstream.key', '')) !== '',
            'generated_at' => Carbon::now()->toIso8601String(),
        ];
    }

    /**
     * Fetch live maritime weather & wave height for the port from free Open-Meteo APIs (no API key required).
     *
     * @return array{temperature_c: float|null, wind_speed_kmh: float|null, wave_height_m: float|null, source: string}
     */
    private function fetchPortMarineWeather(Port $port): array
    {
        return Cache::remember("port_marine_weather_{$port->id}", 300, static function () use ($port): array {
            $temp = null;
            $wind = null;
            $wave = null;
            $source = 'cached-baseline';

            try {
                $weatherRes = Http::timeout(4)->acceptJson()->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $port->latitude,
                    'longitude' => $port->longitude,
                    'current' => 'temperature_2m,wind_speed_10m',
                ]);

                if ($weatherRes->successful()) {
                    $temp = $weatherRes->json('current.temperature_2m');
                    $wind = $weatherRes->json('current.wind_speed_10m');
                    $source = 'open-meteo-live';
                }
            } catch (Throwable) {
                // Keep null fallback cleanly
            }

            try {
                $marineRes = Http::timeout(4)->acceptJson()->get('https://marine-api.open-meteo.com/v1/marine', [
                    'latitude' => $port->latitude,
                    'longitude' => $port->longitude,
                    'current' => 'wave_height',
                ]);

                if ($marineRes->successful()) {
                    $wave = $marineRes->json('current.wave_height');
                    $source = 'open-meteo-marine-live';
                }
            } catch (Throwable) {
                // Inland/river ports may not return marine wave height
            }

            return [
                'temperature_c' => $temp !== null ? round((float) $temp, 1) : null,
                'wind_speed_kmh' => $wind !== null ? round((float) $wind, 1) : null,
                'wave_height_m' => $wave !== null ? round((float) $wave, 2) : null,
                'source' => $source,
            ];
        });
    }

    /**
     * Aggregated global port metrics for dashboard status cards.
     *
     * @return array<string, mixed>
     */
    public function getGlobalBerthingSummary(): array
    {
        $ports = Port::query()->where('is_active', true)->get();
        $totalPorts = $ports->count();
        $strategicHubs = $ports->where('is_strategic_hub', true)->count();
        $highCongestion = $ports->where('congestion_level', 'HIGH')->count();

        return [
            'total_ports' => $totalPorts,
            'strategic_hubs' => $strategicHubs,
            'high_congestion_ports' => $highCongestion,
            'est_global_ships_docked' => (int) round($totalPorts * 7.8),
            'avg_berth_occupancy' => 74.2,
        ];
    }
}
