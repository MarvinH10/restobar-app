<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Company;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'Empresa Demo',
            'business_name' => 'Empresa Demo S.A.C.',
            'ruc' => '12345678901',
            'address' => 'Av. Siempre Viva 123',
            'phone' => '987654321',
            'email' => 'N5EYK@example.com',
            'timezone' => 'America/Lima',
            'currency' => 'PEN',
            'status' => 'active',
            'subscription_expires_at' => null,
        ]);
    }
}
