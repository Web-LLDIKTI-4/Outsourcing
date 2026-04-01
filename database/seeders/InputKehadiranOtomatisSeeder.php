<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InputKehadiranOtomatisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Januari 2026, untuk semua user kecuali admin (id=1)
        $users = User::where('id', '!=', 1)->pluck('id');
        $startDateJanuari = Carbon::create(2026, 1, 1);
        $endDateJanuari = Carbon::create(2026, 1, 31);

        foreach ($users as $userId) {
            $date = $startDateJanuari->copy();
            while ($date->lte($endDateJanuari)) {
                // waktu_masuk antara 06:00–07:59
                $waktuMasuk = $date->copy()->setTime(rand(6, 7), rand(0, 59), rand(0, 59));
                // waktu_pulang antara 15:00–17:59
                $waktuPulang = $date->copy()->setTime(rand(15, 17), rand(0, 59), rand(0, 59));
                DB::table('kehadiran')->insert([
                    'user_id' => $userId,
                    'tanggal' => $date->toDateString(),
                    'status' => 'hadir',
                    'waktu_masuk' => $waktuMasuk->toDateTimeString(),
                    'waktu_pulang' => $waktuPulang->toDateTimeString(),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    // tambahkan kolom lain jika perlu
                ]);
                $date->addDay();
            }
        }

        // Februari 2026
        $startDateFebruari = Carbon::create(2026, 2, 1);
        $endDateFebruari = Carbon::create(2026, 2, 28);

        foreach ($users as $userId) {
            $date = $startDateFebruari->copy();
            while ($date->lte($endDateFebruari)) {
                // waktu_masuk antara 06:00–07:59
                $waktuMasuk = $date->copy()->setTime(rand(6, 7), rand(0, 59), rand(0, 59));
                // waktu_pulang antara 15:00–17:59
                $waktuPulang = $date->copy()->setTime(rand(15, 17), rand(0, 59), rand(0, 59));

                DB::table('kehadiran')->insert([
                    'user_id' => $userId,
                    'tanggal' => $date->toDateString(),
                    'status' => 'hadir',
                    'waktu_masuk' => $waktuMasuk->toDateTimeString(),
                    'waktu_pulang' => $waktuPulang->toDateTimeString(),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    // tambahkan kolom lain jika perlu
                ]);
                $date->addDay();
            }
        }

        // Isi Bulang Maret 2026 dengan data kehadiran otomatis, tapi hanya untuk tanggal 1-9 Maret
        $startDateMaret = Carbon::create(2026, 3, 1);
        $endDateMaret = Carbon::create(2026, 3, 9);

        foreach ($users as $userId) {
            $date = $startDateMaret->copy();
            while ($date->lte($endDateMaret)) {
                // Cek apakah sudah ada data kehadiran untuk user dan tanggal ini
                $exists = DB::table('kehadiran')
                    ->where('user_id', $userId)
                    ->whereDate('tanggal', $date->toDateString())
                    ->exists();

                if (!$exists) {
                    $waktuMasuk = $date->copy()->setTime(rand(6, 7), rand(0, 59), rand(0, 59));
                    $waktuPulang = $date->copy()->setTime(rand(15, 17), rand(0, 59), rand(0, 59));

                    DB::table('kehadiran')->insert([
                        'user_id' => $userId,
                        'tanggal' => $date->toDateString(),
                        'status' => 'hadir',
                        'waktu_masuk' => $waktuMasuk->toDateTimeString(),
                        'waktu_pulang' => $waktuPulang->toDateTimeString(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        // tambahkan kolom lain jika perlu
                    ]);
                }
                $date->addDay();
            }
        }

        // Ambil semua kehadiran Maret 2026 dengan status 'hadir' dan waktu_masuk atau waktu_pulang null
        $kehadiranMaret = DB::table('kehadiran')
            ->whereMonth('tanggal', 3)
            ->whereYear('tanggal', 2026)
            ->where('status', 'hadir')
            ->where(function($query) {
                $query->whereNull('waktu_masuk')
                    ->orWhereNull('waktu_pulang');
            })
            ->get();

        foreach ($kehadiranMaret as $row) {
            $tanggal = Carbon::parse($row->tanggal);

            $waktuMasuk = $row->waktu_masuk ?? $tanggal->copy()->setTime(rand(6, 7), rand(0, 59), rand(0, 59))->toDateTimeString();
            $waktuPulang = $row->waktu_pulang ?? $tanggal->copy()->setTime(rand(15, 17), rand(0, 59), rand(0, 59))->toDateTimeString();

            DB::table('kehadiran')
                ->where('id', $row->id)
                ->update([
                    'waktu_masuk' => $waktuMasuk,
                    'waktu_pulang' => $waktuPulang,
                ]);
        }
    }
}
