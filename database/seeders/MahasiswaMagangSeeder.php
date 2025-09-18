<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MahasiswaMagang;

class MahasiswaMagangSeeder extends Seeder
{
    public function run(): void
    {
        MahasiswaMagang::insert([
            [
                'nama' => 'Andi Pratama',
                'nim' => '19012345',
                'prodi' => 'Teknik Informatika',
                'instansi_tujuan' => 'Dinas Pendidikan',
                'tanggal_mulai' => '2025-07-01',
                'tanggal_selesai' => '2025-09-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Rahma',
                'nim' => '19054321',
                'prodi' => 'Administrasi Publik',
                'instansi_tujuan' => 'Bappeda',
                'tanggal_mulai' => '2025-08-01',
                'tanggal_selesai' => '2025-10-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
