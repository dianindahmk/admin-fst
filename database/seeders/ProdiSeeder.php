<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('prodis')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('prodis')->insert([
            ['id' => 1, 'nama_prodi' => 'Informatika'],
            ['id' => 2, 'nama_prodi' => 'Arsitektur'],
            ['id' => 3, 'nama_prodi' => 'Teknik Industri'],
            ['id' => 4, 'nama_prodi' => 'Pendidikan Vokasional Teknik Otomotif'],
            ['id' => 5, 'nama_prodi' => 'Pendidikan Teknologi Informasi'],
        ]);
    }
}