<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'company_id' => 1,
            'branch_id' => 1,
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
            'first_name' => 'Marvin',
            'last_name' => 'Campos Deza',
        ]);
    }
}
