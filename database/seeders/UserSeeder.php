<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \App\Models\User::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        \App\Models\User::insert([
            [
                'name' => 'Admin Fakultas',
                'username' => 'adminfakultas',
                'npm' => null,
                'role' => 'admin_fakultas',
                'password' => Hash::make('admin123'),
                'prodi_id' => null 
            ],
            [
                'name' => 'Admin Prodi Informatika',
                'username' => 'adminif',
                'npm' => null,
                'role' => 'admin_prodi',
                'password' => Hash::make('admin123'),
                'prodi_id' => 1
            ],
            [
                'name' => 'Admin Prodi Arsitektur',
                'username' => 'adminar',
                'npm' => null,
                'role' => 'admin_prodi',
                'password' => Hash::make('admin123'),
                'prodi_id' => 2
            ],
            [
                'name' => 'Admin Prodi Teknik Industri',
                'username' => 'adminti',
                'npm' => null,
                'role' => 'admin_prodi',
                'password' => Hash::make('admin123'),
                'prodi_id' => 3
            ],
            [
                'name' => 'Admin Prodi Pendidikan Vokasional Teknik Otomotif',
                'username' => 'adminpvo',
                'npm' => null,
                'role' => 'admin_prodi',
                'password' => Hash::make('admin123'),
                'prodi_id' => 4
            ],
            [
                'name' => 'Admin Prodi Pendidikan Teknologi Informasi',
                'username' => 'adminpti',
                'npm' => null,
                'role' => 'admin_prodi',
                'password' => Hash::make('admin123'),
                'prodi_id' => 5
            ],
            [
                'name' => 'HMP Informatika',
                'username' => 'hmpif',
                'npm' => null,
                'role' => 'hmp',
                'password' => Hash::make('hmp123'),
                'prodi_id' => 1
            ],
            [
                'name' => 'HMP Arsitektur',
                'username' => 'hmpar',
                'npm' => null,
                'role' => 'hmp',
                'password' => Hash::make('hmp123'),
                'prodi_id' => 2
            ],
            [
                'name' => 'HMP Teknik Industri',
                'username' => 'hmpti',
                'npm' => null,
                'role' => 'hmp',
                'password' => Hash::make('hmp123'),
                'prodi_id' => 3
            ],
            [
                'name' => 'HMP Pendidikan Vokasional Teknik Otomotif',
                'username' => 'hmppvo',
                'npm' => null,
                'role' => 'hmp',
                'password' => Hash::make('hmp123'),
                'prodi_id' => 4
            ],
            [
                'name' => 'HMP Pendidikan Teknologi Informasi',
                'username' => 'hmppti',
                'npm' => null,
                'role' => 'hmp',
                'password' => Hash::make('hmp123'),
                'prodi_id' => 5
            ],
        ]);
    }
}
