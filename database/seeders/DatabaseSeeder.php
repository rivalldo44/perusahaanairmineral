<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([

            /*
            |--------------------------------------------------------------------------
            | DATA ADMIN
            |--------------------------------------------------------------------------
            */

            'nama' => 'Administrator',

            'nik' => 'ADM001',

            'email' => 'admin@system.com',

            'password' => Hash::make('admin123'),

            'role' => 'admin',

            'jabatan' => 'Administrator Sistem',

            'umur' => 30,

            'alamat' => 'Batam',

            'no_hp' => '081234567890',

            'status' => 'Aktif',

        ]);

        User::create([

            /*
            |--------------------------------------------------------------------------
            | DATA STAFF GUDANG
            |--------------------------------------------------------------------------
            */

            'nama' => 'Staff Gudang',

            'nik' => 'STF001',

            'email' => 'staff@system.com',

            'password' => Hash::make('staff123'),

            'role' => 'staff',

            'jabatan' => 'Staff Gudang',

            'umur' => 25,

            'alamat' => 'Batam',

            'no_hp' => '081298765432',

            'status' => 'Aktif',

        ]);
    }
}