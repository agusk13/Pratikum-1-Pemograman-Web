<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Insert admin user into users table if it exists.
        if (schema()->hasTable('users')) {
            DB::table('users')->insert([
                'name' => 'Admin Politeknik',
                'email' => 'admin@politeknik.test',
                'password' => Hash::make('admin123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

// helper to check schema in seeder without importing Schema facade directly
function schema() {
    return \Illuminate\Support\Facades\Schema::getFacadeRoot();
}
