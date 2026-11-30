<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [
            ['code' => 'EVRG', 'name' => 'Evergreen Marine Corp.', 'mode' => 'SEA', 'service_level' => 'Ocean Container Liner', 'contact_email' => 'cs@evergreen-marine.com', 'contact_phone' => '+886-2-2505-7766', 'website' => 'https://www.evergreen-marine.com', 'country_name' => 'Taiwan'],
            ['code' => 'MAEU', 'name' => 'A.P. Moller - Maersk', 'mode' => 'MULTIMODAL', 'service_level' => 'Integrated Ocean & Inland', 'contact_email' => 'support@maersk.com', 'contact_phone' => '+45-3363-3363', 'website' => 'https://www.maersk.com', 'country_name' => 'Denmark'],
            ['code' => 'MSCU', 'name' => 'Mediterranean Shipping Company (MSC)', 'mode' => 'SEA', 'service_level' => 'Global Container Freight', 'contact_email' => 'info@msc.com', 'contact_phone' => '+41-22-703-8888', 'website' => 'https://www.msc.com', 'country_name' => 'Switzerland'],
            ['code' => 'CMDU', 'name' => 'CMA CGM Group', 'mode' => 'SEA', 'service_level' => 'Priority Reefer & Container', 'contact_email' => 'ops@cma-cgm.com', 'contact_phone' => '+33-4-8891-9000', 'website' => 'https://www.cma-cgm.com', 'country_name' => 'France'],
            ['code' => 'SMDR', 'name' => 'Samudera Indonesia Lines', 'mode' => 'MULTIMODAL', 'service_level' => 'Regional Sea & Port Logistics', 'contact_email' => 'cargo@samudera.id', 'contact_phone' => '+62-21-5795-0000', 'website' => 'https://www.samudera.id', 'country_name' => 'Indonesia'],
            ['code' => 'HLCU', 'name' => 'Hapag-Lloyd AG', 'mode' => 'SEA', 'service_level' => 'Europe-Asia Express', 'contact_email' => 'desk@hapag-lloyd.com', 'contact_phone' => '+49-40-3001-0', 'website' => 'https://www.hapag-lloyd.com', 'country_name' => 'Germany'],
            ['code' => 'ONEY', 'name' => 'Ocean Network Express (ONE)', 'mode' => 'SEA', 'service_level' => 'Trans-Asia Container Service', 'contact_email' => 'service@one-line.com', 'contact_phone' => '+65-6950-5500', 'website' => 'https://www.one-line.com', 'country_name' => 'Singapore'],
            ['code' => 'NGF-LAND', 'name' => 'Nusantara Inland Trucking Fleet', 'mode' => 'LAND', 'service_level' => 'Dedicated Container Haulage', 'contact_email' => 'dispatch@nusantarafreight.id', 'contact_phone' => '+62-21-8910-4400', 'website' => 'https://nusantarafreight.id', 'country_name' => 'Indonesia'],
            ['code' => 'DHL-GF', 'name' => 'DHL Global Forwarding Air/Pharma', 'mode' => 'AIR', 'service_level' => 'Cold-Chain Air Express', 'contact_email' => 'pharma@dhl.com', 'contact_phone' => '+49-228-182-0', 'website' => 'https://www.dhl.com', 'country_name' => 'Germany'],
            ['code' => 'EK-SKY', 'name' => 'Emirates SkyCargo Priority', 'mode' => 'AIR', 'service_level' => 'Heavy Aviation Air Cargo', 'contact_email' => 'skycargo@emirates.com', 'contact_phone' => '+971-4-214-4444', 'website' => 'https://www.skycargo.com', 'country_name' => 'United Arab Emirates'],
            ['code' => 'GA-CARGO', 'name' => 'Garuda Indonesia Cargo Express', 'mode' => 'AIR', 'service_level' => 'Domestic & Regional Air Freight', 'contact_email' => 'cargo@garuda-indonesia.com', 'contact_phone' => '+62-21-2560-1234', 'website' => 'https://cargo.garuda-indonesia.com', 'country_name' => 'Indonesia'],
        ];

        foreach ($carriers as $carrier) {
            Carrier::query()->updateOrCreate(['code' => $carrier['code']], array_merge($carrier, ['is_active' => true]));
        }
    }
}
