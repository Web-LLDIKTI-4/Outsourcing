<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Jabatan::create([
            'tim_kerja_id' => 1,
            'jabatan' => 'Petugas Kebersihan'
        ]);
        \App\Models\Jabatan::create([
            'tim_kerja_id' => 1,
            'jabatan' => 'Petugas Keamanan'
        ]);
    }
}
