<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Run admin user seeder first (if users table exists)
        $this->call([
            \Database\Seeders\AdminUserSeeder::class,
            \Database\Seeders\MahasiswaMagangSeeder::class,
        ]);
    }
}
