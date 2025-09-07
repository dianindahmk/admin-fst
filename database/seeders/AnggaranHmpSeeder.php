<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AnggaranHmpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\AnggaranHmp::insert([
            ['hmp' => 'Informatika', 'masa_bakti' => '2025 - 2026', 'limit_dana' => 15000000],
            ['hmp' => 'Pendidikan Teknologi Informasi', 'masa_bakti' => '2025 - 2026', 'limit_dana' => 10000000],
            ['hmp' => 'Arsitektur', 'masa_bakti' => '2025 - 2026', 'limit_dana' => 12000000],
            ['hmp' => 'Teknik Industri', 'masa_bakti' => '2025 - 2026', 'limit_dana' => 9000000],
            ['hmp' => 'Pendidikan Vokasi Teknik Otomotif', 'masa_bakti' => '2025 - 2026', 'limit_dana' => 8000000],
        ]);
    }
}
