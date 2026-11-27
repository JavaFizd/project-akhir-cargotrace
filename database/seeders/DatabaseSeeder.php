<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CarrierSeeder::class,
            LocationSeeder::class,
            LexiconSeeder::class,
            CurrencyRateSeeder::class,
            CountrySeeder::class,
            PortSeeder::class,
            NewsAndRiskSeeder::class,
            ShipmentSeeder::class,
        ]);
    }
}
