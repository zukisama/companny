<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class StarterSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HomeThemeSeeder::class,
            // nanti bisa tambah seeder lain di sini, misal UserSeeder::class, RoleSeeder::class, dll.
        ]);
    }
}
