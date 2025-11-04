<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsersTableSeeder::class,
            StarterSeeder::class,
            HomeThemeSeeder::class,
            HomeContentSeeder::class,
        ]);
    }
}
