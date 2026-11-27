<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Services\EtaService;
use App\Services\NotificationService;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        $operator = User::query()->where('role', User::ROLE_OPERATOR)->first();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();

        $astra = User::query()->where('email', 'procurement@astrakomponen.co.id')->first();
        $techIndo = User::query()->where('email', 'supply@techindoelektronik.co.id')->first();
        $medika = User::query()->where('email', 'import@medikafarma.co.id')->first();

        $carriers = Carrier::query()->pluck('id', 'code');
        $locations = Location::query()->get()->keyBy('code');

        $etaService = app(EtaService::class);
        $notificationService = app(NotificationService::class);

        $definitions = [
            // 1. IN_TRANSIT + MEDIUM DELAY (Germany -> Tanjung Priok, Automotive Components)
            [
                'shipment_number' => 'CT-2026-1001',
                'reference_number' => 'PO-ASTRA-DE-881',
                'customer' => $astra,
                'carrier_code' => 'HLCU',
                'origin_code' => 'DEHAM',
                'destination_code' => 'IDTPP',
                'current_code' => 'SGSIN',
                'cargo_type' => 'Automotive Components',
                'cargo_description' => 'CNC-machined transmission gears & ABS brake actuators (40ft HC Container).',
                'incoterms' => 'CIF',
                'weight_kg' => 18450,
                'volume_cbm' => 54.2,
                'declared_value_usd' => 285000,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'exp_dep_days' => -18,
                'exp_arr_hours' => 36,
                'eta_hours' => 54, // 18h delayed -> MEDIUM severity, >12h threshold
                'items' => [
                    ['sku' => 'AST-TRN-01', 'name' => 'Precision Dual-Clutch Gear Set', 'hs_code' => '8708.40', 'quantity' => 420, 'unit' => 'SET', 'weight_kg' => 11200, 'volume_cbm' => 32.0, 'unit_value_usd' => 450],
                    ['sku' => 'AST-ABS-09', 'name' => 'Hydraulic ABS Control Module', 'hs_code' => '8708.30', 'quantity' => 600, 'unit' => 'UNIT', 'weight_kg' => 7250, 'volume_cbm' => 22.2, 'unit_value_usd' => 160],
                ],
                'events' => [
                    ['code' => 'DEMUC-WH', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'MAN TGX Plate M-NG 4412', 'type' => 'STATUS_UPDATE', 'days_ago' => 19, 'desc' => 'Export packing & quality seal verified at Bavaria Precision Auto Parts Warehouse.'],
                    ['code' => 'DEHAM-SORT', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Altenwerder Rail Shuttle #R-14', 'type' => 'STATUS_UPDATE', 'days_ago' => 18, 'desc' => 'Container consolidated and booked onto Hapag-Lloyd Europe-Asia Express string.'],
                    ['code' => 'DEHAM', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'HHLA Gantry Crane #08', 'type' => 'CHECKPOINT', 'days_ago' => 17, 'desc' => 'Export customs cleared and container gated into Hamburg Terminal.'],
                    ['code' => 'DEHAM', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV Hamburg Express / V.118E', 'type' => 'STATUS_UPDATE', 'days_ago' => 16, 'desc' => 'Vessel departed Hamburg via English Channel and Suez maritime corridor.'],
                    ['code' => 'SGSIN', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV Hamburg Express / V.118E', 'type' => 'CHECKPOINT', 'days_ago' => 1, 'desc' => 'Transshipment berth congestion at PSA Singapore causing +18h schedule shift.'],
                ],
                'exception' => [
                    'type' => 'PORT_CONGESTION',
                    'severity' => 'MEDIUM',
                    'status' => 'INVESTIGATING',
                    'title' => 'Singapore PSA Feeder Berth Queue',
                    'description' => 'Feeder vessel berthing window shifted by 18 hours due to high transshipment density at Pasir Panjang Terminal.',
                ],
            ],

            // 2. IN_TRANSIT + HIGH DELAY + CUSTOMS HOLD (China -> Tanjung Priok, Electronics)
            [
                'shipment_number' => 'CT-2026-1002',
                'reference_number' => 'PO-TECH-CN-402',
                'customer' => $techIndo,
                'carrier_code' => 'EVRG',
                'origin_code' => 'CNSHA',
                'destination_code' => 'IDTPP',
                'current_code' => 'IDTPP',
                'cargo_type' => 'Semiconductors & Display Panels',
                'cargo_description' => 'Industrial OLED controller boards and SMD capacitor reels.',
                'incoterms' => 'FOB',
                'weight_kg' => 9800,
                'volume_cbm' => 38.5,
                'declared_value_usd' => 410000,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'exp_dep_days' => -11,
                'exp_arr_hours' => -10,
                'eta_hours' => 26, // 36h delayed -> HIGH severity
                'items' => [
                    ['sku' => 'TI-OLED-77', 'name' => '15.6" Industrial Touch Display Module', 'hs_code' => '8524.11', 'quantity' => 1200, 'unit' => 'UNIT', 'weight_kg' => 6400, 'volume_cbm' => 24.0, 'unit_value_usd' => 240],
                    ['sku' => 'TI-IC-204', 'name' => 'ARM Microcontroller Tray Reels', 'hs_code' => '8542.31', 'quantity' => 8500, 'unit' => 'PCS', 'weight_kg' => 3400, 'volume_cbm' => 14.5, 'unit_value_usd' => 14.35],
                ],
                'events' => [
                    ['code' => 'CNSZX-SORT', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'FAW J7 Truck Yue-B 77219', 'type' => 'STATUS_UPDATE', 'days_ago' => 13, 'desc' => 'Electronics anti-static pallets collected for Shanghai consolidation.'],
                    ['code' => 'CNSHA', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Yangshan Automated Yard #B12', 'type' => 'STATUS_UPDATE', 'days_ago' => 12, 'desc' => 'Space confirmed on Evergreen Asia-Indonesia Loop.'],
                    ['code' => 'CNSHA', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'Yangshan Crane #22', 'type' => 'CHECKPOINT', 'days_ago' => 11, 'desc' => 'Loaded aboard vessel after brief coastal wind advisory.'],
                    ['code' => 'CNSHA', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV Ever Ace / V.042E', 'type' => 'STATUS_UPDATE', 'days_ago' => 10, 'desc' => 'Sailed south through Taiwan Strait & South China Sea.'],
                    ['code' => 'IDTPP', 'status' => 'IN_TRANSIT', 'mode' => 'CUSTOMS', 'vehicle' => 'JICT Customs Inspection Bay #4', 'type' => 'CUSTOMS', 'days_ago' => 0, 'desc' => 'Arrived at Tanjung Priok anchorage; awaiting supplementary SNI/Postel inspection document.'],
                ],
                'exception' => [
                    'type' => 'CUSTOMS_HOLD',
                    'severity' => 'HIGH',
                    'status' => 'OPEN',
                    'title' => 'Red-Line Customs HS Classification Review',
                    'description' => 'Bea Cukai Tanjung Priok requested harmonized Postel compliance certificate verification before gate-out release.',
                ],
            ],

            // 3. IN_TRANSIT + ON TIME (Australia -> Tanjung Perak Surabaya, Cold-Chain Pharma)
            [
                'shipment_number' => 'CT-2026-1003',
                'reference_number' => 'PO-MED-AU-119',
                'customer' => $medika,
                'carrier_code' => 'CMDU',
                'origin_code' => 'AUSYD',
                'destination_code' => 'IDSUB',
                'current_code' => 'AUSYD',
                'cargo_type' => 'Pharmaceuticals & Cold-Chain',
                'cargo_description' => 'Active pharmaceutical ingredients & diagnostic reagent kits (2°C-8°C Reefer).',
                'incoterms' => 'CIP',
                'weight_kg' => 6420,
                'volume_cbm' => 26.8,
                'declared_value_usd' => 520000,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'exp_dep_days' => -4,
                'exp_arr_hours' => 72,
                'eta_hours' => 68, // On schedule
                'items' => [
                    ['sku' => 'MED-DIAG-12', 'name' => 'Automated PCR Reagent Cartridges', 'hs_code' => '3822.19', 'quantity' => 2400, 'unit' => 'BOX', 'weight_kg' => 3800, 'volume_cbm' => 16.4, 'unit_value_usd' => 155],
                    ['sku' => 'MED-API-03', 'name' => 'Sterile Vaccine Diluent Vials', 'hs_code' => '3004.90', 'quantity' => 5000, 'unit' => 'VIAL', 'weight_kg' => 2620, 'volume_cbm' => 10.4, 'unit_value_usd' => 29.6],
                ],
                'events' => [
                    ['code' => 'AUSYD-WH', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'Volvo FH16 Reefer NSW-884K', 'type' => 'STATUS_UPDATE', 'days_ago' => 6, 'desc' => 'Cold-chain thermal loggers calibrated (+4.1°C) at Alexandria BioPharma Warehouse.'],
                    ['code' => 'AUSYD', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Port Botany Reefer Rack #R3', 'type' => 'STATUS_UPDATE', 'days_ago' => 5, 'desc' => 'Reefer slot confirmed on CMA CGM Australia-Java Express.'],
                    ['code' => 'AUSYD', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'Patrick Terminal Straddle #11', 'type' => 'CHECKPOINT', 'days_ago' => 4, 'desc' => 'Plugged into continuous shore power prior to vessel loading.'],
                    ['code' => 'AUSYD', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV CMA CGM Coral / V.091N', 'type' => 'STATUS_UPDATE', 'days_ago' => 3, 'desc' => 'En route northbound via Coral Sea and Torres Strait toward Tanjung Perak.'],
                ],
            ],

            // 4. DELIVERED + ON TIME (Japan -> Tanjung Priok, Precision Robotics)
            [
                'shipment_number' => 'CT-2026-1004',
                'reference_number' => 'PO-ASTRA-JP-712',
                'customer' => $astra,
                'carrier_code' => 'ONEY',
                'origin_code' => 'JPYOK',
                'destination_code' => 'IDTPP',
                'current_code' => 'IDCKG-WH',
                'cargo_type' => 'Industrial Robotics & Servo Motors',
                'cargo_description' => '6-axis welding robot arms and servo controllers for Cikarang plant.',
                'incoterms' => 'CIF',
                'weight_kg' => 14200,
                'volume_cbm' => 46.0,
                'declared_value_usd' => 640000,
                'status' => Shipment::STATUS_DELIVERED,
                'exp_dep_days' => -16,
                'exp_arr_hours' => -48,
                'eta_hours' => -50,
                'actual_arr_hours' => -50,
                'items' => [
                    ['sku' => 'JP-ROB-6X', 'name' => '6-Axis Industrial Robotic Arm', 'hs_code' => '8479.50', 'quantity' => 8, 'unit' => 'UNIT', 'weight_kg' => 12400, 'volume_cbm' => 40.0, 'unit_value_usd' => 72000],
                    ['sku' => 'JP-SRV-24', 'name' => 'AC Servo Drive Amplifier', 'hs_code' => '8504.40', 'quantity' => 32, 'unit' => 'UNIT', 'weight_kg' => 1800, 'volume_cbm' => 6.0, 'unit_value_usd' => 2000],
                ],
                'events' => [
                    ['code' => 'JPYOK', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'Hino Profia Plate Yokohama 330', 'type' => 'STATUS_UPDATE', 'days_ago' => 17, 'desc' => 'Heavy machinery crated in shock-monitored timber cases.'],
                    ['code' => 'JPYOK', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Minami-Honmoku Terminal', 'type' => 'STATUS_UPDATE', 'days_ago' => 16, 'desc' => 'Container loaded onto ONE Japan-Indonesia Express.'],
                    ['code' => 'JPYOK', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'Yokohama Quay Crane #5', 'type' => 'CHECKPOINT', 'days_ago' => 15, 'desc' => 'Departed Yokohama ahead of schedule.'],
                    ['code' => 'SGSIN', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV ONE Apus / V.019S', 'type' => 'CHECKPOINT', 'days_ago' => 6, 'desc' => 'Cleared Singapore Strait transit smoothly.'],
                    ['code' => 'IDTPP', 'status' => 'IN_TRANSIT', 'mode' => 'LAND', 'vehicle' => 'Nusantara Trailer B-9421-TXL', 'type' => 'CHECKPOINT', 'days_ago' => 3, 'desc' => 'Discharged at Tanjung Priok and dispatched via toll highway to Cikarang.'],
                    ['code' => 'IDCKG-WH', 'status' => 'DELIVERED', 'mode' => 'LAND', 'vehicle' => 'Nusantara Trailer B-9421-TXL', 'type' => 'DELIVERY', 'days_ago' => 2, 'desc' => 'Signed & received intact at Cikarang Industrial Estate Warehouse.'],
                ],
            ],

            // 5. DELIVERED + LOW DELAY (4h) + RESOLVED WEATHER EXCEPTION (China -> Tanjung Perak)
            [
                'shipment_number' => 'CT-2026-1005',
                'reference_number' => 'PO-TECH-CN-398',
                'customer' => $techIndo,
                'carrier_code' => 'MAEU',
                'origin_code' => 'CNNGB',
                'destination_code' => 'IDSUB',
                'current_code' => 'IDSUB-WH',
                'cargo_type' => 'Smart Inverter Power Modules',
                'cargo_description' => 'Solar micro-inverter assemblies and lithium battery management controllers.',
                'incoterms' => 'CIF',
                'weight_kg' => 12100,
                'volume_cbm' => 41.0,
                'declared_value_usd' => 195000,
                'status' => Shipment::STATUS_DELIVERED,
                'exp_dep_days' => -14,
                'exp_arr_hours' => -24,
                'eta_hours' => -20,
                'actual_arr_hours' => -20, // 4h late -> LOW severity
                'items' => [
                    ['sku' => 'TI-INV-5KW', 'name' => 'Hybrid Solar Inverter 5kW', 'hs_code' => '8504.40', 'quantity' => 300, 'unit' => 'UNIT', 'weight_kg' => 12100, 'volume_cbm' => 41.0, 'unit_value_usd' => 650],
                ],
                'events' => [
                    ['code' => 'CNNGB', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'Dongfeng KX Zhe-B 11809', 'type' => 'STATUS_UPDATE', 'days_ago' => 15, 'desc' => 'Order registered at Ningbo Export Consolidation Center.'],
                    ['code' => 'CNNGB', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Beilun Container Hub', 'type' => 'STATUS_UPDATE', 'days_ago' => 14, 'desc' => 'Maersk intra-Asia vessel space verified.'],
                    ['code' => 'CNNGB', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'Beilun Crane #14', 'type' => 'CHECKPOINT', 'days_ago' => 13, 'desc' => 'Container gated into Ningbo berth.'],
                    ['code' => 'CNNGB', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV Maersk Surabaya / V.441S', 'type' => 'STATUS_UPDATE', 'days_ago' => 12, 'desc' => 'Departed Ningbo heading through South China Sea.'],
                    ['code' => 'IDSUB-WH', 'status' => 'DELIVERED', 'mode' => 'LAND', 'vehicle' => 'Nusantara Truck L-8812-UX', 'type' => 'DELIVERY', 'days_ago' => 1, 'desc' => 'Delivered to Gresik Industrial Warehouse with +4h minor weather delay.'],
                ],
                'exception' => [
                    'type' => 'WEATHER_DELAY',
                    'severity' => 'LOW',
                    'status' => 'RESOLVED',
                    'title' => 'South China Sea Squall Slowdown',
                    'description' => 'Vessel reduced cruising speed for 6 hours due to 35-knot gusts in South China Sea.',
                    'resolution_notes' => 'Vessel resumed full sea speed and recovered partial transit time prior to Surabaya berthing.',
                ],
            ],

            // 6. IN_TRANSIT + ON TIME (India -> Belawan Medan, Pharma Raw Materials)
            [
                'shipment_number' => 'CT-2026-1006',
                'reference_number' => 'PO-MED-IN-205',
                'customer' => $medika,
                'carrier_code' => 'MSCU',
                'origin_code' => 'INNSA',
                'destination_code' => 'IDBLW',
                'current_code' => 'INNSA',
                'cargo_type' => 'Medical Consumables & APIs',
                'cargo_description' => 'Sterile surgical sutures, IV infusion sets, and antibiotic powder drums.',
                'incoterms' => 'CIF',
                'weight_kg' => 11400,
                'volume_cbm' => 34.5,
                'declared_value_usd' => 230000,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'exp_dep_days' => -5,
                'exp_arr_hours' => 48,
                'eta_hours' => 46,
                'items' => [
                    ['sku' => 'MED-SUT-88', 'name' => 'Absorbable Surgical Sutures (Sterile)', 'hs_code' => '3006.10', 'quantity' => 15000, 'unit' => 'PACK', 'weight_kg' => 4200, 'volume_cbm' => 14.0, 'unit_value_usd' => 9.5],
                    ['sku' => 'MED-API-50', 'name' => 'Pharmaceutical Grade Excipients', 'hs_code' => '2941.90', 'quantity' => 144, 'unit' => 'DRUM', 'weight_kg' => 7200, 'volume_cbm' => 20.5, 'unit_value_usd' => 607],
                ],
                'events' => [
                    ['code' => 'INNSA', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'Tata Prima MH-46-AB-9021', 'type' => 'STATUS_UPDATE', 'days_ago' => 7, 'desc' => 'Origin pickup arranged from Pune Pharma Park.'],
                    ['code' => 'INNSA', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'JNPT Reefer Buffer Yard', 'type' => 'STATUS_UPDATE', 'days_ago' => 6, 'desc' => 'MSC India-Malacca string space confirmed.'],
                    ['code' => 'INNSA', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'Nhava Sheva Crane #03', 'type' => 'CHECKPOINT', 'days_ago' => 5, 'desc' => 'Container loaded onto vessel at Nhava Sheva Terminal.'],
                    ['code' => 'INNSA', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV MSC Malacca / V.307E', 'type' => 'STATUS_UPDATE', 'days_ago' => 4, 'desc' => 'Crossing Bay of Bengal toward Strait of Malacca & Belawan.'],
                ],
            ],

            // 7. PICKED_UP + ON TIME (Netherlands -> Tanjung Priok, Industrial Precision Hydraulics)
            [
                'shipment_number' => 'CT-2026-1007',
                'reference_number' => 'PO-ASTRA-NL-510',
                'customer' => $astra,
                'carrier_code' => 'MAEU',
                'origin_code' => 'NLRTM',
                'destination_code' => 'IDTPP',
                'current_code' => 'NLRTM',
                'cargo_type' => 'Hydraulic Presses & Valves',
                'cargo_description' => 'High-pressure industrial stamping valves & CNC tooling assemblies.',
                'incoterms' => 'FOB',
                'weight_kg' => 21000,
                'volume_cbm' => 58.0,
                'declared_value_usd' => 345000,
                'status' => Shipment::STATUS_PICKED_UP,
                'exp_dep_days' => 1,
                'exp_arr_hours' => 520,
                'eta_hours' => 520,
                'items' => [
                    ['sku' => 'AST-HYD-90', 'name' => 'Electro-Hydraulic Servo Valve Array', 'hs_code' => '8481.20', 'quantity' => 180, 'unit' => 'UNIT', 'weight_kg' => 21000, 'volume_cbm' => 58.0, 'unit_value_usd' => 1916],
                ],
                'events' => [
                    ['code' => 'NLRTM', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'DAF XF NL-482-TX', 'type' => 'STATUS_UPDATE', 'days_ago' => 3, 'desc' => 'Booking initiated for European industrial stamping equipment.'],
                    ['code' => 'NLRTM', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Maasvlakte II Automated Gate', 'type' => 'STATUS_UPDATE', 'days_ago' => 2, 'desc' => 'Allocated slot on Maersk AE-Asia service.'],
                    ['code' => 'NLRTM', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'Maasvlakte RMG Crane #19', 'type' => 'CHECKPOINT', 'days_ago' => 1, 'desc' => 'Container stacked at Maasvlakte II loading bay awaiting vessel arrival.'],
                ],
            ],

            // 8. BOOKED (Singapore -> Tanjung Priok, Semiconductor Wafer Packaging)
            [
                'shipment_number' => 'CT-2026-1008',
                'reference_number' => 'PO-TECH-SG-912',
                'customer' => $techIndo,
                'carrier_code' => 'SMDR',
                'origin_code' => 'SGSIN',
                'destination_code' => 'IDTPP',
                'current_code' => 'SGSIN',
                'cargo_type' => 'Semiconductor Packaging Materials',
                'cargo_description' => 'Cleanroom PCB substrates and automated optical inspection spares.',
                'incoterms' => 'CIF',
                'weight_kg' => 4500,
                'volume_cbm' => 18.2,
                'declared_value_usd' => 175000,
                'status' => Shipment::STATUS_BOOKED,
                'exp_dep_days' => 2,
                'exp_arr_hours' => 96,
                'eta_hours' => 96,
                'items' => [
                    ['sku' => 'TI-PCB-08', 'name' => 'Multi-Layer High-Density PCB Substrates', 'hs_code' => '8534.00', 'quantity' => 12000, 'unit' => 'SHEET', 'weight_kg' => 4500, 'volume_cbm' => 18.2, 'unit_value_usd' => 14.5],
                ],
                'events' => [
                    ['code' => 'SGSIN', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'Scania SG-YV4812L', 'type' => 'STATUS_UPDATE', 'days_ago' => 2, 'desc' => 'Feeder booking created for Singapore-Jakarta Express.'],
                    ['code' => 'SGSIN', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Samudera Feeder Allocation', 'type' => 'STATUS_UPDATE', 'days_ago' => 1, 'desc' => 'Container booking confirmed on MV Samudera Mas.'],
                ],
            ],

            // 9. CREATED (United States -> Tanjung Priok, Medical Imaging Scanners)
            [
                'shipment_number' => 'CT-2026-1009',
                'reference_number' => 'PO-MED-US-301',
                'customer' => $medika,
                'carrier_code' => 'DHL-GF',
                'origin_code' => 'USLAX',
                'destination_code' => 'IDTPP',
                'current_code' => 'USLAX',
                'cargo_type' => 'Diagnostic Imaging Hardware',
                'cargo_description' => 'Modular MRI helium compressor units & hospital telemetry consoles.',
                'incoterms' => 'DAP',
                'weight_kg' => 3200,
                'volume_cbm' => 14.5,
                'declared_value_usd' => 480000,
                'status' => Shipment::STATUS_CREATED,
                'exp_dep_days' => 4,
                'exp_arr_hours' => 420,
                'eta_hours' => 420,
                'items' => [
                    ['sku' => 'MED-MRI-01', 'name' => 'Cryogenic MRI Compressor Module', 'hs_code' => '9018.13', 'quantity' => 4, 'unit' => 'UNIT', 'weight_kg' => 3200, 'volume_cbm' => 14.5, 'unit_value_usd' => 120000],
                ],
                'events' => [
                    ['code' => 'USLAX', 'status' => 'CREATED', 'mode' => 'AIR', 'vehicle' => 'Pending Carrier Uplift', 'type' => 'STATUS_UPDATE', 'days_ago' => 0, 'desc' => 'Import shipment order registered; awaiting export documentation approval.'],
                ],
            ],

            // 10. IN_TRANSIT + MEDIUM DELAY + DOCUMENTATION ISSUE (Indonesia -> Netherlands Export!)
            [
                'shipment_number' => 'CT-2026-1010',
                'reference_number' => 'EXP-ASTRA-NL-044',
                'customer' => $astra,
                'carrier_code' => 'MAEU',
                'origin_code' => 'IDTPP',
                'destination_code' => 'NLRTM',
                'current_code' => 'SGSIN',
                'cargo_type' => 'Export EV Battery Enclosures',
                'cargo_description' => 'Precision-cast aluminum EV battery housings manufactured in Bekasi for European OEMs.',
                'incoterms' => 'FOB',
                'weight_kg' => 19600,
                'volume_cbm' => 60.0,
                'declared_value_usd' => 312000,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'exp_dep_days' => -8,
                'exp_arr_hours' => 380,
                'eta_hours' => 395, // 15h delayed -> MEDIUM
                'items' => [
                    ['sku' => 'EXP-EV-400', 'name' => 'Die-Cast Aluminum EV Housing', 'hs_code' => '8708.99', 'quantity' => 500, 'unit' => 'UNIT', 'weight_kg' => 19600, 'volume_cbm' => 60.0, 'unit_value_usd' => 624],
                ],
                'events' => [
                    ['code' => 'IDCKG-WH', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'Nusantara Trailer B-9118-XY', 'type' => 'STATUS_UPDATE', 'days_ago' => 10, 'desc' => 'Export pallets picked up from Cikarang Industrial Estate.'],
                    ['code' => 'IDJKT-SORT', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Marunda Export Hub #2', 'type' => 'STATUS_UPDATE', 'days_ago' => 9, 'desc' => 'Container sealed and verified for Rotterdam export sailing.'],
                    ['code' => 'IDTPP', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'JICT Quay Crane #12', 'type' => 'CHECKPOINT', 'days_ago' => 8, 'desc' => 'Loaded aboard feeder vessel at Tanjung Priok.'],
                    ['code' => 'SGSIN', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV Maersk Semarang / V.204W', 'type' => 'CHECKPOINT', 'days_ago' => 2, 'desc' => 'Awaiting EUR.1 Certificate of Origin amendment at Singapore transshipment desk.'],
                ],
                'exception' => [
                    'type' => 'DOCUMENTATION_ISSUE',
                    'severity' => 'MEDIUM',
                    'status' => 'OPEN',
                    'title' => 'EUR.1 Certificate of Origin HS Code Revision',
                    'description' => 'Destination broker requested updated HS 8708.99 tariff declaration on export packing list.',
                ],
            ],

            // 11. DELIVERED + ON TIME (Australia -> Tanjung Priok, Medical Cold Chain)
            [
                'shipment_number' => 'CT-2026-1011',
                'reference_number' => 'PO-MED-AU-098',
                'customer' => $medika,
                'carrier_code' => 'SMDR',
                'origin_code' => 'AUMEL',
                'destination_code' => 'IDTPP',
                'current_code' => 'IDCGK-CUS',
                'cargo_type' => 'Sterile Biologics & Lab Kits',
                'cargo_description' => 'Hospital immunoassay analyzers and calibration solutions.',
                'incoterms' => 'CIF',
                'weight_kg' => 5100,
                'volume_cbm' => 20.4,
                'declared_value_usd' => 290000,
                'status' => Shipment::STATUS_DELIVERED,
                'exp_dep_days' => -12,
                'exp_arr_hours' => -72,
                'eta_hours' => -74,
                'actual_arr_hours' => -74,
                'items' => [
                    ['sku' => 'MED-BIO-31', 'name' => 'Immunoassay Clinical Analyzer', 'hs_code' => '9027.89', 'quantity' => 18, 'unit' => 'UNIT', 'weight_kg' => 5100, 'volume_cbm' => 20.4, 'unit_value_usd' => 16111],
                ],
                'events' => [
                    ['code' => 'AUMEL', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'Kenworth VIC-8904', 'type' => 'STATUS_UPDATE', 'days_ago' => 13, 'desc' => 'Cold-chain export order initiated in Melbourne.'],
                    ['code' => 'AUMEL', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'Melbourne Swanson Dock', 'type' => 'STATUS_UPDATE', 'days_ago' => 12, 'desc' => 'Confirmed reefer slot.'],
                    ['code' => 'AUMEL', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'Swanson Crane #4', 'type' => 'CHECKPOINT', 'days_ago' => 11, 'desc' => 'Loaded at Port of Melbourne.'],
                    ['code' => 'AUMEL', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV Samudera Jaya / V.112N', 'type' => 'STATUS_UPDATE', 'days_ago' => 10, 'desc' => 'Transiting Timor Sea & Lombok Strait.'],
                    ['code' => 'IDCGK-CUS', 'status' => 'DELIVERED', 'mode' => 'LAND', 'vehicle' => 'Nusantara Reefer Van B-9801-MF', 'type' => 'DELIVERY', 'days_ago' => 3, 'desc' => 'Cleared BPOM quarantine and delivered on schedule.'],
                ],
            ],

            // 12. IN_TRANSIT + HIGH DELAY + MISROUTED EXCEPTION (China -> Tanjung Priok)
            [
                'shipment_number' => 'CT-2026-1012',
                'reference_number' => 'PO-TECH-CN-415',
                'customer' => $techIndo,
                'carrier_code' => 'MSCU',
                'origin_code' => 'CNSHA',
                'destination_code' => 'IDTPP',
                'current_code' => 'SGSIN',
                'cargo_type' => 'Industrial Server Racks',
                'cargo_description' => 'Data-center power distribution units and fiber optic transceivers.',
                'incoterms' => 'CIF',
                'weight_kg' => 13800,
                'volume_cbm' => 44.0,
                'declared_value_usd' => 260000,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'exp_dep_days' => -15,
                'exp_arr_hours' => -16,
                'eta_hours' => 18, // 34h delay -> HIGH
                'items' => [
                    ['sku' => 'TI-PDU-42U', 'name' => 'Smart Rack PDU 3-Phase', 'hs_code' => '8537.10', 'quantity' => 220, 'unit' => 'UNIT', 'weight_kg' => 13800, 'volume_cbm' => 44.0, 'unit_value_usd' => 1181],
                ],
                'events' => [
                    ['code' => 'CNSHA', 'status' => 'CREATED', 'mode' => 'LAND', 'vehicle' => 'Shanghai Pudong Fleet #90', 'type' => 'STATUS_UPDATE', 'days_ago' => 16, 'desc' => 'Created export order from Pudong tech park.'],
                    ['code' => 'CNSHA', 'status' => 'BOOKED', 'mode' => 'SORTING', 'vehicle' => 'MSC Yangshan Desk', 'type' => 'STATUS_UPDATE', 'days_ago' => 15, 'desc' => 'Booked on MSC East-Asia string.'],
                    ['code' => 'CNSHA', 'status' => 'PICKED_UP', 'mode' => 'SORTING', 'vehicle' => 'Yangshan Terminal #3', 'type' => 'CHECKPOINT', 'days_ago' => 14, 'desc' => 'Loaded aboard MV MSC Aurora.'],
                    ['code' => 'SGSIN', 'status' => 'IN_TRANSIT', 'mode' => 'SEA', 'vehicle' => 'MV MSC Aurora / V.078S', 'type' => 'CHECKPOINT', 'days_ago' => 1, 'desc' => 'Container mistakenly routed to wrong transshipment stack at Singapore; re-allocated to next Jakarta feeder.'],
                ],
                'exception' => [
                    'type' => 'MISROUTED',
                    'severity' => 'HIGH',
                    'status' => 'INVESTIGATING',
                    'title' => 'Singapore Yard Stack Misallocation',
                    'description' => 'Box temporarily placed in Port Klang feeder bay; reassigned to priority Tanjung Priok barge.',
                ],
            ],
        ];

        $actor = $operator ?? $admin;

        foreach ($definitions as $def) {
            $origin = $locations[$def['origin_code']];
            $destination = $locations[$def['destination_code']];
            $current = $locations[$def['current_code']];

            $expectedDeparture = now()->addDays($def['exp_dep_days']);
            $expectedArrival = now()->addHours($def['exp_arr_hours']);
            $estimatedArrival = now()->addHours($def['eta_hours']);
            $actualArrival = isset($def['actual_arr_hours']) ? now()->addHours($def['actual_arr_hours']) : null;

            $shipment = Shipment::query()->updateOrCreate(
                ['shipment_number' => $def['shipment_number']],
                [
                    'reference_number' => $def['reference_number'],
                    'customer_id' => $def['customer']->id,
                    'created_by' => $actor->id,
                    'carrier_id' => $carriers[$def['carrier_code']],
                    'origin_location_id' => $origin->id,
                    'destination_location_id' => $destination->id,
                    'current_location_id' => $current->id,
                    'current_location_name' => $current->name,
                    'cargo_type' => $def['cargo_type'],
                    'cargo_description' => $def['cargo_description'],
                    'incoterms' => $def['incoterms'],
                    'weight_kg' => $def['weight_kg'],
                    'volume_cbm' => $def['volume_cbm'],
                    'declared_value_usd' => $def['declared_value_usd'],
                    'currency_code' => 'USD',
                    'current_status' => $def['status'],
                    'expected_departure' => $expectedDeparture,
                    'actual_departure' => in_array($def['status'], [Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_DELIVERED], true) ? $expectedDeparture : null,
                    'expected_arrival' => $expectedArrival,
                    'estimated_arrival' => $estimatedArrival,
                    'actual_arrival' => $actualArrival,
                    'created_at' => now()->subDays(abs($def['exp_dep_days']) % 9),
                ],
            );

            $etaService->syncShipmentDelayState($shipment);
            $shipment->save();

            // Replace items & events cleanly on re-seed
            $shipment->items()->delete();
            foreach ($def['items'] as $item) {
                $shipment->items()->create(array_merge($item, ['category' => $def['cargo_type']]));
            }

            $shipment->exceptions()->delete();
            $shipment->trackingEvents()->delete();

            $lastEvent = null;
            foreach ($def['events'] as $idx => $ev) {
                $evLoc = $locations[$ev['code']];
                $lastEvent = TrackingEvent::query()->create([
                    'shipment_id' => $shipment->id,
                    'location_id' => $evLoc->id,
                    'location_name' => $evLoc->name,
                    'event_type' => $ev['type'],
                    'status_snapshot' => $ev['status'],
                    'transport_mode' => $ev['mode'],
                    'vehicle_info' => $ev['vehicle'],
                    'latitude' => $evLoc->latitude,
                    'longitude' => $evLoc->longitude,
                    'description' => $ev['desc'],
                    'is_exception' => false,
                    'recorded_by' => $actor->id,
                    'event_time' => now()->subDays($ev['days_ago'])->addHours($idx),
                ]);
            }

            if (isset($def['exception'])) {
                $ex = $def['exception'];
                $exEvent = TrackingEvent::query()->create([
                    'shipment_id' => $shipment->id,
                    'location_id' => $current->id,
                    'location_name' => $current->name,
                    'event_type' => 'EXCEPTION',
                    'status_snapshot' => $shipment->current_status,
                    'transport_mode' => 'SEA',
                    'vehicle_info' => $lastEvent?->vehicle_info,
                    'latitude' => $current->latitude,
                    'longitude' => $current->longitude,
                    'description' => "[{$ex['type']}] {$ex['title']} - {$ex['description']}",
                    'is_exception' => true,
                    'recorded_by' => $actor->id,
                    'event_time' => now()->subHours(6),
                ]);

                ShipmentException::query()->create([
                    'shipment_id' => $shipment->id,
                    'tracking_event_id' => $exEvent->id,
                    'exception_type' => $ex['type'],
                    'severity' => $ex['severity'],
                    'status' => $ex['status'],
                    'title' => $ex['title'],
                    'description' => $ex['description'],
                    'resolution_notes' => $ex['resolution_notes'] ?? null,
                    'reported_by' => $actor->id,
                    'resolved_by' => $ex['status'] === 'RESOLVED' ? $actor->id : null,
                    'detected_at' => now()->subHours(6),
                    'resolved_at' => $ex['status'] === 'RESOLVED' ? now()->subHours(1) : null,
                ]);
            }

            if ($shipment->is_delayed) {
                $notificationService->notifyShipmentStakeholders(
                    shipment: $shipment,
                    type: 'DELAY_ALERT',
                    title: "Schedule Delay Alert: {$shipment->shipment_number}",
                    message: $shipment->delay_reason ?? 'Shipment ETA exceeds expected arrival.',
                    severity: $shipment->delay_severity === 'HIGH' ? 'CRITICAL' : 'WARNING',
                );
            }
        }

        // Seed Audit Logs
        if (AuditLog::query()->count() === 0 && $admin !== null) {
            AuditLog::query()->create([
                'actor_id' => $admin->id,
                'actor_name' => $admin->name,
                'actor_role' => $admin->role,
                'action' => 'SYSTEM_CONFIG_UPDATED',
                'entity_type' => 'Setting',
                'entity_id' => 1,
                'description' => 'Configured global deterministic delay threshold to 12 hours and activated Weighted Risk Engine.',
                'new_values' => ['delay_threshold_hours' => 12],
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subHours(12),
            ]);

            AuditLog::query()->create([
                'actor_id' => $actor->id,
                'actor_name' => $actor->name,
                'actor_role' => $actor->role,
                'action' => 'EXCEPTION_REPORTED',
                'entity_type' => 'ShipmentException',
                'entity_id' => 2,
                'description' => 'Flagged CUSTOMS_HOLD on CT-2026-1002 at Tanjung Priok Inspection Bay #4.',
                'new_values' => ['exception_type' => 'CUSTOMS_HOLD', 'severity' => 'HIGH'],
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subHours(6),
            ]);
        }
    }
}
