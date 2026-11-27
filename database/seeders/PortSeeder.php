<?php

namespace Database\Seeders;

use App\Models\Port;
use Illuminate\Database\Seeder;

class PortSeeder extends Seeder
{
    public function run(): void
    {
        // Curated World Port Index (WPI) dataset spanning all continents
        $ports = [
            // Southeast Asia & Indonesia
            ['IDTPP', 'WPI-50920', 'Tanjung Priok (Jakarta)', 'ID', 'Indonesia', 'Southeast Asia', 'LARGE', 'COASTAL_BREAKWATER', -6.1045, 106.8805, 'Asia/Jakarta', 16.0, 'MODERATE', true],
            ['IDSUB', 'WPI-51120', 'Tanjung Perak (Surabaya)', 'ID', 'Indonesia', 'Southeast Asia', 'LARGE', 'RIVER_NATURAL', -7.2028, 112.7347, 'Asia/Jakarta', 14.0, 'LOW', true],
            ['IDBLW', 'WPI-50680', 'Belawan (Medan)', 'ID', 'Indonesia', 'Southeast Asia', 'MEDIUM', 'RIVER_NATURAL', 3.7885, 98.6852, 'Asia/Jakarta', 11.5, 'LOW', true],
            ['IDSRG', 'WPI-51040', 'Tanjung Emas (Semarang)', 'ID', 'Indonesia', 'Southeast Asia', 'MEDIUM', 'COASTAL_BREAKWATER', -6.9494, 110.4222, 'Asia/Jakarta', 10.5, 'LOW', false],
            ['IDMAK', 'WPI-52210', 'Soekarno-Hatta Makassar', 'ID', 'Indonesia', 'Southeast Asia', 'LARGE', 'COASTAL_NATURAL', -5.1112, 119.4060, 'Asia/Makassar', 16.0, 'LOW', true],
            ['IDBPN', 'WPI-51820', 'Semayang (Balikpapan)', 'ID', 'Indonesia', 'Southeast Asia', 'MEDIUM', 'COASTAL_NATURAL', -1.2720, 116.8090, 'Asia/Makassar', 13.0, 'LOW', false],
            ['IDBTH', 'WPI-50050', 'Batu Ampar (Batam)', 'ID', 'Indonesia', 'Southeast Asia', 'MEDIUM', 'COASTAL_NATURAL', 1.1636, 103.9985, 'Asia/Jakarta', 12.0, 'LOW', false],
            ['IDBIT', 'WPI-52080', 'Bitung International Hub', 'ID', 'Indonesia', 'Southeast Asia', 'MEDIUM', 'COASTAL_NATURAL', 1.4404, 125.1886, 'Asia/Makassar', 14.5, 'LOW', false],
            ['SGSIN', 'WPI-50000', 'Port of Singapore (PSA Tuas)', 'SG', 'Singapore', 'Southeast Asia', 'LARGE', 'COASTAL_NATURAL', 1.2644, 103.8220, 'Asia/Singapore', 23.0, 'MODERATE', true],
            ['MYPKG', 'WPI-49930', 'Port Klang', 'MY', 'Malaysia', 'Southeast Asia', 'LARGE', 'COASTAL_NATURAL', 3.0005, 101.3928, 'Asia/Kuala_Lumpur', 17.5, 'LOW', true],
            ['MYTPP', 'WPI-49970', 'Port of Tanjung Pelepas', 'MY', 'Malaysia', 'Southeast Asia', 'LARGE', 'COASTAL_NATURAL', 1.3656, 103.5488, 'Asia/Kuala_Lumpur', 19.0, 'LOW', true],
            ['THLCH', 'WPI-57450', 'Laem Chabang', 'TH', 'Thailand', 'Southeast Asia', 'LARGE', 'COASTAL_BREAKWATER', 13.0844, 100.8819, 'Asia/Bangkok', 16.0, 'LOW', true],
            ['VNSGN', 'WPI-57550', 'Cat Lai (Ho Chi Minh City)', 'VN', 'Vietnam', 'Southeast Asia', 'LARGE', 'RIVER_NATURAL', 10.7611, 106.7915, 'Asia/Ho_Chi_Minh', 12.5, 'MODERATE', true],
            ['VNHPH', 'WPI-57720', 'Lach Huyen (Haiphong)', 'VN', 'Vietnam', 'Southeast Asia', 'LARGE', 'COASTAL_BREAKWATER', 20.8286, 106.8834, 'Asia/Ho_Chi_Minh', 14.0, 'LOW', false],
            ['PHMNL', 'WPI-58360', 'Port of Manila (MICT)', 'PH', 'Philippines', 'Southeast Asia', 'LARGE', 'COASTAL_BREAKWATER', 14.6033, 120.9502, 'Asia/Manila', 14.5, 'HIGH', true],

            // East Asia
            ['CNSHA', 'WPI-59970', 'Port of Shanghai (Yangshan)', 'CN', 'China', 'East Asia', 'LARGE', 'COASTAL_BREAKWATER', 30.6270, 122.0630, 'Asia/Shanghai', 17.5, 'MODERATE', true],
            ['CNNGB', 'WPI-59950', 'Port of Ningbo-Zhoushan', 'CN', 'China', 'East Asia', 'LARGE', 'COASTAL_NATURAL', 29.9333, 121.8833, 'Asia/Shanghai', 22.0, 'MODERATE', true],
            ['CNSZX', 'WPI-57850', 'Port of Shenzhen (Yantian)', 'CN', 'China', 'East Asia', 'LARGE', 'COASTAL_NATURAL', 22.5736, 114.2747, 'Asia/Shanghai', 17.0, 'LOW', true],
            ['CNQIN', 'WPI-60150', 'Port of Qingdao', 'CN', 'China', 'East Asia', 'LARGE', 'COASTAL_NATURAL', 36.0671, 120.3826, 'Asia/Shanghai', 20.0, 'LOW', true],
            ['CNTXG', 'WPI-60210', 'Port of Tianjin', 'CN', 'China', 'East Asia', 'LARGE', 'COASTAL_BREAKWATER', 38.9833, 117.7833, 'Asia/Shanghai', 19.5, 'LOW', false],
            ['CNXMN', 'WPI-57910', 'Port of Xiamen', 'CN', 'China', 'East Asia', 'LARGE', 'COASTAL_NATURAL', 24.4798, 118.0894, 'Asia/Shanghai', 17.0, 'LOW', false],
            ['TWKHH', 'WPI-57940', 'Port of Kaohsiung', 'TW', 'Taiwan', 'East Asia', 'LARGE', 'COASTAL_BREAKWATER', 22.6152, 120.2816, 'Asia/Taipei', 16.5, 'LOW', true],
            ['JPYOK', 'WPI-61390', 'Port of Yokohama', 'JP', 'Japan', 'East Asia', 'LARGE', 'COASTAL_BREAKWATER', 35.4437, 139.6380, 'Asia/Tokyo', 18.0, 'LOW', true],
            ['JPTYO', 'WPI-61380', 'Port of Tokyo', 'JP', 'Japan', 'East Asia', 'LARGE', 'COASTAL_BREAKWATER', 35.6229, 139.7764, 'Asia/Tokyo', 16.0, 'LOW', true],
            ['JPOSA', 'WPI-61550', 'Port of Osaka / Kobe', 'JP', 'Japan', 'East Asia', 'LARGE', 'COASTAL_BREAKWATER', 34.6551, 135.4292, 'Asia/Tokyo', 16.0, 'LOW', true],
            ['JPNGO', 'WPI-61470', 'Port of Nagoya', 'JP', 'Japan', 'East Asia', 'LARGE', 'COASTAL_BREAKWATER', 35.0833, 136.8833, 'Asia/Tokyo', 16.0, 'LOW', false],
            ['KRPUS', 'WPI-60390', 'Port of Busan', 'KR', 'South Korea', 'East Asia', 'LARGE', 'COASTAL_NATURAL', 35.1028, 129.0403, 'Asia/Seoul', 18.0, 'LOW', true],
            ['KRINC', 'WPI-60310', 'Port of Incheon', 'KR', 'South Korea', 'East Asia', 'LARGE', 'COASTAL_BREAKWATER', 37.4563, 126.6052, 'Asia/Seoul', 15.0, 'LOW', false],

            // South Asia & Middle East
            ['INNSA', 'WPI-48840', 'Jawaharlal Nehru Port (Nhava Sheva)', 'IN', 'India', 'South Asia', 'LARGE', 'COASTAL_NATURAL', 18.9499, 72.9512, 'Asia/Kolkata', 15.0, 'MODERATE', true],
            ['INMUN', 'WPI-48620', 'Port of Mundra', 'IN', 'India', 'South Asia', 'LARGE', 'COASTAL_NATURAL', 22.7417, 69.7083, 'Asia/Kolkata', 17.5, 'LOW', true],
            ['INMAA', 'WPI-49450', 'Port of Chennai', 'IN', 'India', 'South Asia', 'LARGE', 'COASTAL_BREAKWATER', 13.0844, 80.2925, 'Asia/Kolkata', 16.5, 'LOW', false],
            ['AEJEA', 'WPI-48270', 'Jebel Ali Port (Dubai)', 'AE', 'United Arab Emirates', 'Middle East', 'LARGE', 'COASTAL_BREAKWATER', 25.0089, 55.0598, 'Asia/Dubai', 17.0, 'LOW', true],
            ['SAJED', 'WPI-48140', 'Jeddah Islamic Port', 'SA', 'Saudi Arabia', 'Middle East', 'LARGE', 'COASTAL_NATURAL', 21.4858, 39.1725, 'Asia/Riyadh', 16.5, 'MODERATE', true],
            ['SADMM', 'WPI-48340', 'King Abdulaziz Port (Dammam)', 'SA', 'Saudi Arabia', 'Middle East', 'LARGE', 'COASTAL_BREAKWATER', 26.4730, 50.1940, 'Asia/Riyadh', 16.0, 'LOW', false],

            // Europe
            ['DEHAM', 'WPI-30780', 'Port of Hamburg (HHLA)', 'DE', 'Germany', 'Europe', 'LARGE', 'RIVER_NATURAL', 53.5413, 9.9841, 'Europe/Berlin', 15.9, 'LOW', true],
            ['DEBRV', 'WPI-30740', 'Port of Bremerhaven', 'DE', 'Germany', 'Europe', 'LARGE', 'RIVER_NATURAL', 53.5488, 8.5767, 'Europe/Berlin', 15.0, 'LOW', true],
            ['NLRTM', 'WPI-31140', 'Port of Rotterdam (Maasvlakte)', 'NL', 'Netherlands', 'Europe', 'LARGE', 'CANAL_OR_LAKE', 51.9550, 4.1390, 'Europe/Amsterdam', 24.0, 'LOW', true],
            ['BEANR', 'WPI-31270', 'Port of Antwerp-Bruges', 'BE', 'Belgium', 'Europe', 'LARGE', 'RIVER_NATURAL', 51.2602, 4.3502, 'Europe/Brussels', 16.0, 'MODERATE', true],
            ['GBFXT', 'WPI-31540', 'Port of Felixstowe', 'GB', 'United Kingdom', 'Europe', 'LARGE', 'COASTAL_NATURAL', 51.9542, 1.3095, 'Europe/London', 16.0, 'LOW', true],
            ['GBSOU', 'WPI-35580', 'Port of Southampton', 'GB', 'United Kingdom', 'Europe', 'LARGE', 'COASTAL_NATURAL', 50.8970, -1.4160, 'Europe/London', 15.0, 'LOW', false],
            ['FRMRS', 'WPI-38810', 'Port of Marseille-Fos', 'FR', 'France', 'Europe', 'LARGE', 'COASTAL_BREAKWATER', 43.3955, 4.8647, 'Europe/Paris', 17.5, 'LOW', true],
            ['FRLEH', 'WPI-35810', 'Port of Le Havre', 'FR', 'France', 'Europe', 'LARGE', 'COASTAL_BREAKWATER', 49.4765, 0.1292, 'Europe/Paris', 17.0, 'LOW', true],
            ['ESALG', 'WPI-38310', 'Port of Algeciras', 'ES', 'Spain', 'Europe', 'LARGE', 'COASTAL_NATURAL', 36.1290, -5.4360, 'Europe/Madrid', 18.5, 'LOW', true],
            ['ESBCN', 'WPI-38530', 'Port of Barcelona', 'ES', 'Spain', 'Europe', 'LARGE', 'COASTAL_BREAKWATER', 41.3510, 2.1640, 'Europe/Madrid', 16.0, 'LOW', false],
            ['ITGOA', 'WPI-39470', 'Port of Genoa', 'IT', 'Italy', 'Europe', 'LARGE', 'COASTAL_BREAKWATER', 44.4056, 8.9180, 'Europe/Rome', 16.0, 'LOW', true],
            ['GRPIR', 'WPI-42230', 'Port of Piraeus', 'GR', 'Greece', 'Europe', 'LARGE', 'COASTAL_NATURAL', 37.9420, 23.6350, 'Europe/Athens', 18.0, 'LOW', true],
            ['DKAAR', 'WPI-30310', 'Port of Aarhus', 'DK', 'Denmark', 'Europe', 'MEDIUM', 'COASTAL_BREAKWATER', 56.1480, 10.2240, 'Europe/Copenhagen', 16.5, 'LOW', false],
            ['SEGOT', 'WPI-24010', 'Port of Gothenburg', 'SE', 'Sweden', 'Europe', 'LARGE', 'COASTAL_NATURAL', 57.6970, 11.8830, 'Europe/Stockholm', 17.5, 'LOW', true],
            ['PLGDN', 'WPI-28710', 'Port of Gdansk (Baltic Hub)', 'PL', 'Poland', 'Europe', 'LARGE', 'COASTAL_BREAKWATER', 54.3950, 18.7180, 'Europe/Warsaw', 17.0, 'LOW', true],
            ['TRIST', 'WPI-44450', 'Ambarli Port (Istanbul)', 'TR', 'Turkey', 'Europe', 'LARGE', 'COASTAL_BREAKWATER', 40.9680, 28.6780, 'Europe/Istanbul', 16.0, 'MODERATE', true],

            // Oceania
            ['AUSYD', 'WPI-53650', 'Port Botany (Sydney)', 'AU', 'Australia', 'Oceania', 'LARGE', 'COASTAL_NATURAL', -33.9720, 151.2165, 'Australia/Sydney', 16.5, 'LOW', true],
            ['AUMEL', 'WPI-54030', 'Port of Melbourne', 'AU', 'Australia', 'Oceania', 'LARGE', 'RIVER_NATURAL', -37.8261, 144.9165, 'Australia/Melbourne', 14.0, 'LOW', true],
            ['AUBNE', 'WPI-53450', 'Port of Brisbane', 'AU', 'Australia', 'Oceania', 'LARGE', 'RIVER_NATURAL', -27.3860, 153.1750, 'Australia/Brisbane', 14.0, 'LOW', false],
            ['AUFRE', 'WPI-54520', 'Port of Fremantle (Perth)', 'AU', 'Australia', 'Oceania', 'LARGE', 'COASTAL_BREAKWATER', -32.0490, 115.7440, 'Australia/Perth', 14.7, 'LOW', false],
            ['NZAKL', 'WPI-55050', 'Ports of Auckland', 'NZ', 'New Zealand', 'Oceania', 'LARGE', 'COASTAL_NATURAL', -36.8420, 174.7750, 'Pacific/Auckland', 14.5, 'LOW', true],
            ['NZTRG', 'WPI-55110', 'Port of Tauranga', 'NZ', 'New Zealand', 'Oceania', 'LARGE', 'COASTAL_NATURAL', -37.6490, 176.1830, 'Pacific/Auckland', 14.5, 'LOW', false],

            // Americas
            ['USLAX', 'WPI-16080', 'Port of Los Angeles', 'US', 'United States', 'North America', 'LARGE', 'COASTAL_BREAKWATER', 33.7405, -118.2719, 'America/Los_Angeles', 16.5, 'MODERATE', true],
            ['USLGB', 'WPI-16070', 'Port of Long Beach', 'US', 'United States', 'North America', 'LARGE', 'COASTAL_BREAKWATER', 33.7540, -118.2160, 'America/Los_Angeles', 16.8, 'MODERATE', true],
            ['USNYC', 'WPI-07640', 'Port of New York & New Jersey', 'US', 'United States', 'North America', 'LARGE', 'COASTAL_NATURAL', 40.6690, -74.1410, 'America/New_York', 15.2, 'LOW', true],
            ['USSAV', 'WPI-08530', 'Port of Savannah', 'US', 'United States', 'North America', 'LARGE', 'RIVER_NATURAL', 32.1280, -81.1500, 'America/New_York', 14.3, 'LOW', true],
            ['CAVAN', 'WPI-18120', 'Port of Vancouver', 'CA', 'Canada', 'North America', 'LARGE', 'COASTAL_NATURAL', 49.2900, -123.1110, 'America/Vancouver', 15.5, 'LOW', true],
            ['MXZLO', 'WPI-15750', 'Port of Manzanillo', 'MX', 'Mexico', 'North America', 'LARGE', 'COASTAL_NATURAL', 19.0543, -104.3030, 'America/Mexico_City', 16.0, 'MODERATE', true],
            ['PABLB', 'WPI-15400', 'Port of Balboa (Panama Pacific)', 'PA', 'Panama', 'Central America', 'LARGE', 'CANAL_OR_LAKE', 8.9510, -79.5660, 'America/Panama', 16.0, 'MODERATE', true],
            ['PACON', 'WPI-09860', 'Port of Colon / MIT (Panama Atlantic)', 'PA', 'Panama', 'Central America', 'LARGE', 'CANAL_OR_LAKE', 9.3590, -79.8820, 'America/Panama', 16.0, 'MODERATE', true],
            ['BRSSZ', 'WPI-12960', 'Port of Santos', 'BR', 'Brazil', 'South America', 'LARGE', 'COASTAL_NATURAL', -23.9580, -46.3080, 'America/Sao_Paulo', 15.0, 'HIGH', true],
            ['CLSAI', 'WPI-14440', 'Port of San Antonio', 'CL', 'Chile', 'South America', 'LARGE', 'COASTAL_BREAKWATER', -33.5910, -71.6220, 'America/Santiago', 15.0, 'LOW', true],

            // Africa
            ['EGPSD', 'WPI-45130', 'Port Said (Suez North)', 'EG', 'Egypt', 'Africa', 'LARGE', 'CANAL_OR_LAKE', 31.2653, 32.3019, 'Africa/Cairo', 18.0, 'MODERATE', true],
            ['EGSUZ', 'WPI-48040', 'Port of Suez / Sokhna', 'EG', 'Egypt', 'Africa', 'LARGE', 'CANAL_OR_LAKE', 29.6620, 32.3690, 'Africa/Cairo', 17.0, 'MODERATE', true],
            ['MAPTM', 'WPI-45710', 'Tanger-Med Port', 'MA', 'Morocco', 'Africa', 'LARGE', 'COASTAL_BREAKWATER', 35.8870, -5.5070, 'Africa/Casablanca', 18.0, 'LOW', true],
            ['ZADUR', 'WPI-46850', 'Port of Durban', 'ZA', 'South Africa', 'Africa', 'LARGE', 'COASTAL_NATURAL', -29.8720, 31.0280, 'Africa/Johannesburg', 14.5, 'HIGH', true],
            ['NGLOS', 'WPI-46160', 'Apapa / Lekki Deep Sea Port', 'NG', 'Nigeria', 'Africa', 'LARGE', 'COASTAL_BREAKWATER', 6.4410, 3.3680, 'Africa/Lagos', 16.5, 'HIGH', true],
            ['KEMBA', 'WPI-47100', 'Port of Mombasa', 'KE', 'Kenya', 'Africa', 'LARGE', 'COASTAL_NATURAL', -4.0610, 39.6440, 'Africa/Nairobi', 15.0, 'MODERATE', true],
        ];

        foreach ($ports as $row) {
            [
                $unlocode, $wpi, $name, $cc, $cname, $region, $size, $type,
                $lat, $lng, $tz, $draft, $congestion, $hub,
            ] = $row;

            Port::query()->updateOrCreate(
                ['unlocode' => $unlocode],
                [
                    'wpi_index' => $wpi,
                    'name' => $name,
                    'country_code' => $cc,
                    'country_name' => $cname,
                    'region' => $region,
                    'harbor_size' => $size,
                    'harbor_type' => $type,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'timezone' => $tz,
                    'max_draft_m' => $draft,
                    'congestion_level' => $congestion,
                    'is_strategic_hub' => $hub,
                    'is_active' => true,
                ],
            );
        }
    }
}
