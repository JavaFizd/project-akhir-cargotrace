<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Dr. Hendra Wijaya (Admin)',
                'email' => 'admin@cargotrace.id',
                'password' => Hash::make('AdminCargo2026!'),
                'role' => User::ROLE_ADMIN,
                'company_name' => 'Nusantara Global Freight',
                'phone' => '+62-21-5550-1001',
                'country_code' => 'ID',
                'is_active' => true,
                'locale' => 'en',
            ],
            [
                'name' => 'Raka Pratama',
                'email' => 'operator@cargotrace.id',
                'password' => Hash::make('OperatorCargo2026!'),
                'role' => User::ROLE_OPERATOR,
                'company_name' => 'Nusantara Global Freight Ops',
                'phone' => '+62-21-5550-2001',
                'country_code' => 'ID',
                'is_active' => true,
                'locale' => 'en',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.ops@cargotrace.id',
                'password' => Hash::make('OperatorCargo2026!'),
                'role' => User::ROLE_OPERATOR,
                'company_name' => 'Nusantara Global Freight Ops',
                'phone' => '+62-31-5550-2002',
                'country_code' => 'ID',
                'is_active' => true,
                'locale' => 'id',
            ],
            [
                'name' => 'PT Astra Komponen',
                'email' => 'procurement@astrakomponen.co.id',
                'password' => Hash::make('CustomerCargo2026!'),
                'role' => User::ROLE_CUSTOMER,
                'company_name' => 'PT Astra Komponen Indonesia',
                'phone' => '+62-21-8900-3101',
                'country_code' => 'ID',
                'is_active' => true,
                'locale' => 'en',
            ],
            [
                'name' => 'PT TechIndo Elektronik',
                'email' => 'supply@techindoelektronik.co.id',
                'password' => Hash::make('CustomerCargo2026!'),
                'role' => User::ROLE_CUSTOMER,
                'company_name' => 'PT TechIndo Elektronik Tbk',
                'phone' => '+62-21-8900-3202',
                'country_code' => 'ID',
                'is_active' => true,
                'locale' => 'en',
            ],
            [
                'name' => 'PT Medika Farma',
                'email' => 'import@medikafarma.co.id',
                'password' => Hash::make('CustomerCargo2026!'),
                'role' => User::ROLE_CUSTOMER,
                'company_name' => 'PT Medika Farma Nusantara',
                'phone' => '+62-21-8900-3303',
                'country_code' => 'ID',
                'is_active' => true,
                'locale' => 'id',
            ],
        ];

        foreach ($users as $userData) {
            User::query()->updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, ['email_verified_at' => now()]),
            );
        }
    }
}
