<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Tambahkan user admin jika belum ada
        \App\Models\User::firstOrCreate([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('123'),
            'role' => 'admin',
        ]);

        // Tambahkan user Super Visor jika belum ada
        \App\Models\User::firstOrCreate([
            'tim_kerja_id' => 1, // Sesuaikan dengan jabatan yang ada
            'name' => 'Supervisor',
            'email' => 'supervisor@mail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('123'),
            'role' => 'supervisor',
        ]);

        // Tambahkan user pegawai jika belum ada
        \App\Models\User::firstOrCreate([
            'jabatan_id' => 1, // Sesuaikan dengan jabatan yang ada
            'name' => 'Pegawai',
            'email' => 'pegawai@mail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('123'),
            'role' => 'pegawai',
        ]);
    }
}
