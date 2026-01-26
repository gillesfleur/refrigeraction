<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            GlobalSettingsSeeder::class,
            ServicesSeeder::class,
            ProjectSeeder::class,
            PostSeeder::class,
        ]);
    }
}
