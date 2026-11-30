<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            // Indonesia Destination Hubs
            ['code' => 'IDTPP', 'name' => 'Port of Tanjung Priok (JICT)', 'type' => 'PORT', 'city' => 'Jakarta', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -6.1045, 'longitude' => 106.8805, 'timezone' => 'Asia/Jakarta', 'address' => 'Jl. Raya Pelabuhan No. 9, Tanjung Priok, Jakarta Utara'],
            ['code' => 'IDSUB', 'name' => 'Port of Tanjung Perak (TPS)', 'type' => 'PORT', 'city' => 'Surabaya', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -7.2028, 'longitude' => 112.7347, 'timezone' => 'Asia/Jakarta', 'address' => 'Jl. Perak Timur No. 610, Surabaya'],
            ['code' => 'IDBLW', 'name' => 'Port of Belawan Container Terminal', 'type' => 'PORT', 'city' => 'Medan', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => 3.7885, 'longitude' => 98.6852, 'timezone' => 'Asia/Jakarta', 'address' => 'Belawan, Medan, Sumatera Utara'],
            ['code' => 'IDCKG-WH', 'name' => 'Cikarang Dry Port & Industrial Warehouse', 'type' => 'WAREHOUSE', 'city' => 'Bekasi', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -6.2836, 'longitude' => 107.1528, 'timezone' => 'Asia/Jakarta', 'address' => 'Jababeka Industrial Estate, Cikarang'],
            ['code' => 'IDJKT-SORT', 'name' => 'Nusantara North Jakarta Sorting Hub', 'type' => 'SORTING_HUB', 'city' => 'Jakarta', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -6.1355, 'longitude' => 106.8992, 'timezone' => 'Asia/Jakarta', 'address' => 'Marunda Logistics Park, Jakarta'],
            ['code' => 'IDCGK-CUS', 'name' => 'Soekarno-Hatta Customs & Cold-Chain Gate', 'type' => 'CUSTOMS', 'city' => 'Tangerang', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -6.1256, 'longitude' => 106.6559, 'timezone' => 'Asia/Jakarta', 'address' => 'Cargo Area Bandara Soekarno-Hatta'],
            ['code' => 'IDSUB-WH', 'name' => 'Gresik Industrial Assembly Warehouse', 'type' => 'WAREHOUSE', 'city' => 'Surabaya', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -7.1705, 'longitude' => 112.6480, 'timezone' => 'Asia/Jakarta', 'address' => 'Kawasan Industri Gresik, Jawa Timur'],

            // Germany
            ['code' => 'DEHAM', 'name' => 'Port of Hamburg (HHLA Container Terminal)', 'type' => 'PORT', 'city' => 'Hamburg', 'country_code' => 'DE', 'country_name' => 'Germany', 'latitude' => 53.5413, 'longitude' => 9.9841, 'timezone' => 'Europe/Berlin', 'address' => 'Bei St. Annen 1, 20457 Hamburg'],
            ['code' => 'DEMUC-WH', 'name' => 'Bavaria Precision Auto Parts Warehouse', 'type' => 'WAREHOUSE', 'city' => 'Munich', 'country_code' => 'DE', 'country_name' => 'Germany', 'latitude' => 48.1351, 'longitude' => 11.5820, 'timezone' => 'Europe/Berlin', 'address' => 'Industriepark München Nord'],
            ['code' => 'DEHAM-SORT', 'name' => 'Hamburg Elbe Multimodal Sorting Hub', 'type' => 'SORTING_HUB', 'city' => 'Hamburg', 'country_code' => 'DE', 'country_name' => 'Germany', 'latitude' => 53.5050, 'longitude' => 9.9410, 'timezone' => 'Europe/Berlin', 'address' => 'Altenwerder Cargo Hub, Hamburg'],

            // China
            ['code' => 'CNSHA', 'name' => 'Port of Shanghai (Yangshan Deepwater)', 'type' => 'PORT', 'city' => 'Shanghai', 'country_code' => 'CN', 'country_name' => 'China', 'latitude' => 31.2304, 'longitude' => 121.4737, 'timezone' => 'Asia/Shanghai', 'address' => 'Yangshan Port, Pudong, Shanghai'],
            ['code' => 'CNNGB', 'name' => 'Port of Ningbo-Zhoushan', 'type' => 'PORT', 'city' => 'Ningbo', 'country_code' => 'CN', 'country_name' => 'China', 'latitude' => 29.8683, 'longitude' => 121.5440, 'timezone' => 'Asia/Shanghai', 'address' => 'Beilun Port District, Ningbo'],
            ['code' => 'CNSZX-SORT', 'name' => 'Shenzhen Electronics Consolidation Hub', 'type' => 'SORTING_HUB', 'city' => 'Shenzhen', 'country_code' => 'CN', 'country_name' => 'China', 'latitude' => 22.5431, 'longitude' => 114.0579, 'timezone' => 'Asia/Shanghai', 'address' => 'Yantian Free Trade Logistics Zone'],

            // Australia
            ['code' => 'AUSYD', 'name' => 'Port Botany Sydney', 'type' => 'PORT', 'city' => 'Sydney', 'country_code' => 'AU', 'country_name' => 'Australia', 'latitude' => -33.9720, 'longitude' => 151.2165, 'timezone' => 'Australia/Sydney', 'address' => 'Port Botany NSW 2036, Sydney'],
            ['code' => 'AUMEL', 'name' => 'Port of Melbourne', 'type' => 'PORT', 'city' => 'Melbourne', 'country_code' => 'AU', 'country_name' => 'Australia', 'latitude' => -37.8261, 'longitude' => 144.9165, 'timezone' => 'Australia/Melbourne', 'address' => 'Docklands VIC 3008, Melbourne'],
            ['code' => 'AUSYD-WH', 'name' => 'Sydney BioPharma Cold-Chain Warehouse', 'type' => 'WAREHOUSE', 'city' => 'Sydney', 'country_code' => 'AU', 'country_name' => 'Australia', 'latitude' => -33.9173, 'longitude' => 151.1960, 'timezone' => 'Australia/Sydney', 'address' => 'Alexandria Cold Logistics Park'],

            // Japan, India, Singapore, Netherlands, USA
            ['code' => 'JPYOK', 'name' => 'Port of Yokohama', 'type' => 'PORT', 'city' => 'Yokohama', 'country_code' => 'JP', 'country_name' => 'Japan', 'latitude' => 35.4437, 'longitude' => 139.6380, 'timezone' => 'Asia/Tokyo', 'address' => 'Minami-Honmoku Terminal, Yokohama'],
            ['code' => 'INNSA', 'name' => 'Jawaharlal Nehru Port (Nhava Sheva)', 'type' => 'PORT', 'city' => 'Mumbai', 'country_code' => 'IN', 'country_name' => 'India', 'latitude' => 18.9499, 'longitude' => 72.9512, 'timezone' => 'Asia/Kolkata', 'address' => 'Navi Mumbai, Maharashtra'],
            ['code' => 'SGSIN', 'name' => 'Port of Singapore (PSA Tuas Mega Port)', 'type' => 'PORT', 'city' => 'Singapore', 'country_code' => 'SG', 'country_name' => 'Singapore', 'latitude' => 1.2644, 'longitude' => 103.8220, 'timezone' => 'Asia/Singapore', 'address' => 'Pasir Panjang / Tuas Terminal'],
            ['code' => 'NLRTM', 'name' => 'Port of Rotterdam (Maasvlakte II)', 'type' => 'PORT', 'city' => 'Rotterdam', 'country_code' => 'NL', 'country_name' => 'Netherlands', 'latitude' => 51.9244, 'longitude' => 4.4777, 'timezone' => 'Europe/Amsterdam', 'address' => 'Europaweg 875, Rotterdam'],
            ['code' => 'USLAX', 'name' => 'Port of Los Angeles', 'type' => 'PORT', 'city' => 'Los Angeles', 'country_code' => 'US', 'country_name' => 'United States', 'latitude' => 33.7405, 'longitude' => -118.2719, 'timezone' => 'America/Los_Angeles', 'address' => 'San Pedro, CA 90731'],
            ['code' => 'IDMAK', 'name' => 'Port of Soekarno-Hatta Makassar', 'type' => 'PORT', 'city' => 'Makassar', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -5.1215, 'longitude' => 119.4124, 'timezone' => 'Asia/Makassar', 'address' => 'Jl. Nusantara No. 329, Makassar'],
            ['code' => 'IDBPN', 'name' => 'Port of Semayang Balikpapan', 'type' => 'PORT', 'city' => 'Balikpapan', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -1.2782, 'longitude' => 116.8124, 'timezone' => 'Asia/Makassar', 'address' => 'Jl. Yos Sudarso, Pelabuhan Semayang'],
            ['code' => 'AEJEA', 'name' => 'Port of Jebel Ali (DP World)', 'type' => 'PORT', 'city' => 'Dubai', 'country_code' => 'AE', 'country_name' => 'United Arab Emirates', 'latitude' => 24.9857, 'longitude' => 55.0273, 'timezone' => 'Asia/Dubai', 'address' => 'Jebel Ali Free Zone, Dubai'],
            ['code' => 'DEFRA-AIR', 'name' => 'Frankfurt CargoCity South Hub', 'type' => 'AIRPORT', 'city' => 'Frankfurt', 'country_code' => 'DE', 'country_name' => 'Germany', 'latitude' => 50.0379, 'longitude' => 8.5622, 'timezone' => 'Europe/Berlin', 'address' => 'Flughafen Frankfurt CargoCity Süd'],
            ['code' => 'AEDXB-AIR', 'name' => 'Dubai International Cargo Mega Terminal', 'type' => 'AIRPORT', 'city' => 'Dubai', 'country_code' => 'AE', 'country_name' => 'United Arab Emirates', 'latitude' => 25.2532, 'longitude' => 55.3657, 'timezone' => 'Asia/Dubai', 'address' => 'Airport Road, Garhoud, Dubai'],
        ];

        foreach ($locations as $loc) {
            Location::query()->updateOrCreate(['code' => $loc['code']], array_merge($loc, ['is_active' => true]));
        }
    }
}
