<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Branch::create([
            'company_id' => 1,
            'name' => 'Sucursal 1',
            'address' => 'Av. Principal 456',
            'phone' => '987654321',
            'manager_name' => 'Juan Perez',
            'coordinates' => json_encode(['lat' => -12.0464, 'lng' => -77.0428]),
            'status' => 'active',
        ]);
    }
}
