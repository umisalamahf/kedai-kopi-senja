<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'kasir'],
            ['name' => 'Kasir Senja', 'nomor_hp' => null, 'password' => 'kasir12345',
             'peran' => 'Kasir', 'wajib_ganti' => false]
        );

        User::updateOrCreate(
            ['username' => 'manajer'],
            ['name' => 'Manajer Senja', 'nomor_hp' => null, 'password' => 'manajer12345',
             'peran' => 'Manajer', 'wajib_ganti' => false]
        );
    }
}