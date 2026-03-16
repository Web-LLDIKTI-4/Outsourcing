<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Mentoring;
use App\Models\Kehadiran;
use App\Models\LaporanBulanan;
use App\Models\LogHarian;

class DashboardController extends Controller
{
    public function index(){
        // Data kehadiran per status (hari ini)
        $kehadiranHadirSupervisor = 0;
        $kehadiranIzinSupervisor = 0;
        $kehadiranSakitSupervisor = 0;
        $kehadiranCutiSupervisor = 0;
        $kehadiranTugasLuarSupervisor = 0;
        $kehadiranTugasKedinasanSupervisor = 0;
        
        $kehadiranHadirPegawai = 0;
        $kehadiranIzinPegawai = 0;
        $kehadiranSakitPegawai = 0;
        $kehadiranCutiPegawai = 0;
        $kehadiranTugasLuarPegawai = 0;
        $kehadiranTugasKedinasanPegawai = 0;

        // Data User
        $jumlahSupervisor = 0;
        $jumlahPegawai = 0;
        $pegawaiMentoringList = [];
        $hasMentoring = false;
        $data = null;
        
        // Data laporan bulanan dan harian
        $jumlahLaporanBulanan = 0;
        $supervisorSudahLaporanBulanan = false;
        $jumlahLogHarian = 0;
        $pegawaiSudahLogHarian = false;

        // Filter bulan ini dan hari ini
        $tahun = (int) date('Y');
        $bulan = (int) date('m');
        $hari = (int) date('d');

        if (auth()->check()) {
            $user = auth()->user();
            
            if ($user->role === 'supervisor') {
                // Cek apakah supervisor sudah punya pegawai yang di-mentoring
                $pegawaiIds = Mentoring::where('supervisor_id', $user->id)
                    ->pluck('pegawai_id')
                    ->toArray();
                $hasMentoring = !empty($pegawaiIds);
                
                // Hitung kehadiran SUPERVISOR SENDIRI per status (bulan ini)
                $kehadiranHadirSupervisor = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzinSupervisor = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakitSupervisor = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCutiSupervisor = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'cuti')
                    ->count();
                $kehadiranTugasLuarSupervisor = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'tugas luar')
                    ->count();
                $kehadiranTugasKedinasanSupervisor = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'tugas kedinasan')
                    ->count();

                $data = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', date('Y-m-d'))
                    ->first();
                
                if ($hasMentoring) {
                    // Jika ada pegawai yang di-mentoring, hitung data mereka
                    $jumlahPegawai = count($pegawaiIds);
                    
                    // Ambil list pegawai untuk informasi
                    $pegawaiMentoringList = User::whereIn('id', $pegawaiIds)->get();
                    
                    // Hitung kehadiran PEGAWAI yang di-mentoring per status (bulan ini)
                    $kehadiranHadirPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', $bulan)
                        ->where('status', 'hadir')
                        ->count();
                    $kehadiranIzinPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', $bulan)
                        ->where('status', 'izin')
                        ->count();
                    $kehadiranSakitPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', $bulan)
                        ->where('status', 'sakit')
                        ->count();
                    $kehadiranCutiPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', $bulan)
                        ->where('status', 'cuti')
                        ->count();
                    $kehadiranTugasLuarPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', $bulan)
                        ->where('status', 'tugas luar')
                        ->count();
                    $kehadiranTugasKedinasanPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', $bulan)
                        ->where('status', 'tugas kedinasan')
                        ->count();
                    
                    // Hitung total log harian dari pegawai yang di-mentoring (bulan ini)
                    $jumlahLogHarian = LogHarian::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', $bulan)
                        ->count();
                    
                    // Hitung laporan bulanan SUPERVISOR (total)
                    $jumlahLaporanBulanan = LaporanBulanan::where('user_id', $user->id)
                        ->count();
                    
                    // Cek apakah sudah mengisi laporan bulan ini
                    $supervisorSudahLaporanBulanan = LaporanBulanan::where('user_id', $user->id)
                        ->where('tahun', $tahun)
                        ->where('bulan', $bulan)
                        ->exists();
                }
            } elseif ($user->role === 'pegawai') {
                // Hitung kehadiran per status (bulan ini)
                $kehadiranHadirPegawai = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzinPegawai = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakitPegawai = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCutiPegawai = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'cuti')
                    ->count();
                $kehadiranTugasLuarPegawai = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'tugas luar')
                    ->count();
                $kehadiranTugasKedinasanPegawai = Kehadiran::where('user_id', $user->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'tugas kedinasan')
                    ->count();
                
                // Hitung log harian (semua data milik pegawai)
                $jumlahLogHarian = LogHarian::where('user_id', $user->id)
                    ->count();
                
                // Ambil data kehadiran hari ini untuk form datang/pulang
                // Untuk petugas keamanan shift malam, cek juga kehadiran kemarin yang belum pulang
                $data = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', date('Y-m-d'))
                    ->first();
                
                // Jika belum ada data hari ini dan user adalah petugas keamanan,
                // cek apakah ada shift kemarin yang belum pulang
                if (!$data && $user->jabatan) {
                    $jabatan = strtolower($user->jabatan->jabatan ?? '');
                    if ($jabatan === 'petugas keamanan') {
                        // Cek kehadiran kemarin yang sudah masuk tapi belum pulang
                        $kemarin = date('Y-m-d', strtotime('-1 day'));
                        $dataKemarin = Kehadiran::where('user_id', $user->id)
                            ->where('tanggal', $kemarin)
                            ->whereNotNull('waktu_masuk')
                            ->whereNull('waktu_pulang')
                            ->first();
                        
                        if ($dataKemarin) {
                            $data = $dataKemarin;
                        }
                    }
                }
            } else {
                // Admin - Hitung data terpisah untuk pegawai dan supervisor
                $jumlahSupervisor = User::where('role', 'supervisor')->count();
                $jumlahPegawai = User::where('role', 'pegawai')->count();
                
                // Ambil ID pegawai dan supervisor terpisah
                $supervisorIds = User::where('role', 'supervisor')->pluck('id')->toArray();
                $pegawaiIds = User::where('role', 'pegawai')->pluck('id')->toArray();
                
                // Hitung kehadiran SUPERVISOR per status (hari ini)
                $kehadiranHadirSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzinSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakitSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCutiSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'cuti')
                    ->count();
                $kehadiranTugasLuarSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'tugas luar')
                    ->count();
                $kehadiranTugasKedinasanSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'tugas kedinasan')
                    ->count();
                
                // Hitung kehadiran PEGAWAI per status (hari ini)
                $kehadiranHadirPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzinPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakitPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCutiPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'cuti')
                    ->count();
                $kehadiranTugasLuarPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'tugas luar')
                    ->count();
                $kehadiranTugasKedinasanPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('status', 'tugas kedinasan')
                    ->count();
                
                // Hitung total log harian (bulan ini) dari semua pegawai
                $jumlahLogHarian = LogHarian::whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->count();
                
                // Hitung jumlah pegawai yang sudah mengisi log harian hari ini (distinct)
                $jumlahLaporanBulanan = LaporanBulanan::where('tahun', $tahun)
                    ->where('bulan', $bulan)
                    ->count();
            }
        }

        return view('dashboard', compact(
            'jumlahSupervisor', 
            'jumlahPegawai', 
            'jumlahLogHarian',
            'pegawaiSudahLogHarian',
            'jumlahLaporanBulanan',
            'supervisorSudahLaporanBulanan',
            'pegawaiMentoringList',
            'hasMentoring',
            'kehadiranHadirSupervisor',
            'kehadiranIzinSupervisor',
            'kehadiranSakitSupervisor',
            'kehadiranCutiSupervisor',
            'kehadiranTugasLuarSupervisor',
            'kehadiranTugasKedinasanSupervisor',
            'kehadiranHadirPegawai',
            'kehadiranIzinPegawai',
            'kehadiranSakitPegawai',
            'kehadiranCutiPegawai',
            'kehadiranTugasLuarPegawai',
            'kehadiranTugasKedinasanPegawai',
            'data',
        ));
    }
}
