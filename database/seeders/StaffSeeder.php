<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['nomor_hp' => '081200000001'],             // kunci pencarian
            ['name' => 'Kasir Senja', 'password' => 'kasir12345',
             'peran' => 'Kasir', 'wajib_ganti' => false]
        );

        User::updateOrCreate(
            ['nomor_hp' => '081200000002'],
            ['name' => 'Manajer Senja', 'password' => 'manajer12345',
             'peran' => 'Manajer', 'wajib_ganti' => false]
        );
    }
}
