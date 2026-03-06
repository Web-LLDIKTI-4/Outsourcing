<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TimKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\TimKerja::create([
            'timkerja' => 'Tata Usaha, Hubungan Masyarakat, dan Kerjasama'
        ]);

        \App\Models\TimKerja::create([
            'timkerja' => 'Penjaminan dan Pengendalian Mutu PT'
        ]);
    }
}
