<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mentoring;
use App\Models\Kehadiran;
use App\Models\LaporanBulanan;

class DashboardController extends Controller
{
    public function index(){
        $jumlahSupervisor = 0;
        $jumlahPegawai = 0;
        $jumlahLogHarian = 0;
        $pegawaiSudahLogHarian = 0; // Jumlah pegawai yang sudah mengisi log harian hari ini
        $hasMentoring = true; // Default untuk non-supervisor
        $pegawaiMentoringList = []; // List pegawai yang di-mentoring
        $data = null; // Data kehadiran hari ini untuk pegawai
        
        // Data kehadiran per status (hari ini)
        $kehadiranHadir = 0;
        $kehadiranIzin = 0;
        $kehadiranSakit = 0;
        $kehadiranCuti = 0;
        $kehadiranTugasLuar = 0;
        $kehadiranTugasKedinasan = 0;
        $jmlSupervisor = 0; // Total supervisor untuk perhitungan persentase kehadiran supervisor
        
        // Data kehadiran terpisah untuk supervisor dan pegawai (untuk admin)
        $kehadiranHadirSupervisor = 0;
        $kehadiranIzinSupervisor = 0;
        $kehadiranSakitSupervisor = 0;
        $kehadiranCutiSupervisor = 0;
        $kehadiranTugasLuarSupervisor = 0;
        $kehadiranTugasKedinasSupervisor = 0;
        
        $kehadiranHadirPegawai = 0;
        $kehadiranIzinPegawai = 0;
        $kehadiranSakitPegawai = 0;
        $kehadiranCutiPegawai = 0;
        $kehadiranTugasLuarPegawai = 0;
        $kehadiranTugasKedinasPegawai = 0;
        
        // Data laporan bulanan
        $jumlahLaporanBulanan = 0;
        $sudahIsiLaporanBulanIni = false;
        
        // Filter bulan ini dan hari ini
        $bulanIni = date('Y-m');
        $hariIni = date('Y-m-d');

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
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzinSupervisor = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakitSupervisor = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCutiSupervisor = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'cuti')
                    ->count();
                $kehadiranTugasLuarSupervisor = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'tugas luar')
                    ->count();
                $kehadiranTugasKedinasSupervisor = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'tugas kedinasan')
                    ->count();
                
                // Set default untuk backward compatibility (gunakan data supervisor sendiri)
                $kehadiranHadir = $kehadiranHadirSupervisor;
                $kehadiranIzin = $kehadiranIzinSupervisor;
                $kehadiranSakit = $kehadiranSakitSupervisor;
                $kehadiranCuti = $kehadiranCutiSupervisor;
                $kehadiranTugasLuar = $kehadiranTugasLuarSupervisor;
                $kehadiranTugasKedinasan = $kehadiranTugasKedinasSupervisor;
                
                if ($hasMentoring) {
                    // Jika ada pegawai yang di-mentoring, hitung data mereka
                    $jumlahPegawai = count($pegawaiIds);
                    
                    // Ambil list pegawai untuk informasi
                    $pegawaiMentoringList = \App\Models\User::whereIn('id', $pegawaiIds)->get();
                    
                    // Hitung kehadiran PEGAWAI yang di-mentoring per status (hari ini)
                    $kehadiranHadirPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'hadir')
                        ->count();
                    $kehadiranIzinPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'izin')
                        ->count();
                    $kehadiranSakitPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'sakit')
                        ->count();
                    $kehadiranCutiPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'cuti')
                        ->count();
                    $kehadiranTugasLuarPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'tugas luar')
                        ->count();
                    $kehadiranTugasKedinasPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'tugas kedinasan')
                        ->count();
                    
                    // Hitung total log harian dari pegawai yang di-mentoring (bulan ini)
                    $jumlahLogHarian = \App\Models\LogHarian::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', date('Y'))
                        ->whereMonth('tanggal', (int)date('m'))
                        ->count();
                    
                    // Hitung jumlah pegawai yang sudah mengisi log harian hari ini (distinct)
                    $pegawaiSudahLogHarian = \App\Models\LogHarian::whereIn('user_id', $pegawaiIds)
                        ->whereDate('tanggal', $hariIni)
                        ->distinct('user_id')
                        ->count('user_id');
                    
                    // Hitung laporan bulanan SUPERVISOR (total)
                    $jumlahLaporanBulanan = LaporanBulanan::where('user_id', $user->id)
                        ->count();
                    
                    // Cek apakah sudah mengisi laporan bulan ini
                    $sudahIsiLaporanBulanIni = LaporanBulanan::where('user_id', $user->id)
                        ->where('tahun', (int)date('Y'))
                        ->where('bulan', (int)date('m'))
                        ->exists();
                } else {
                    // Jika belum ada pegawai, set semua ke 0
                    $jumlahPegawai = 0;
                    $jumlahLogHarian = 0;
                    $pegawaiSudahLogHarian = 0;
                    $kehadiranHadirPegawai = 0;
                    $kehadiranIzinPegawai = 0;
                    $kehadiranSakitPegawai = 0;
                    $kehadiranCutiPegawai = 0;
                    $kehadiranTugasLuarPegawai = 0;
                    $kehadiranTugasKedinasPegawai = 0;
                    $jumlahLaporanBulanan = LaporanBulanan::where('user_id', $user->id)->count();
                    $sudahIsiLaporanBulanIni = LaporanBulanan::where('user_id', $user->id)
                        ->where('tahun', (int)date('Y'))
                        ->where('bulan', (int)date('m'))
                        ->exists();
                }
                
                // Ambil data kehadiran supervisor hari ini untuk form datang/pulang
                $data = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', date('Y-m-d'))
                    ->first();
                
            } elseif ($user->role === 'pegawai') {
                // Hitung kehadiran per status (bulan ini)
                $kehadiranHadir = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzin = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakit = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCuti = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'cuti')
                    ->count();
                $kehadiranTugasLuar = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'tugas luar')
                    ->count();
                $kehadiranTugasKedinasan = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', 'like', $bulanIni . '%')
                    ->where('status', 'tugas kedinasan')
                    ->count();
                
                // Hitung log harian (semua data milik pegawai)
                $jumlahLogHarian = \App\Models\LogHarian::where('user_id', $user->id)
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
                $jumlahSupervisor = \App\Models\User::where('role', 'supervisor')->count();
                $jumlahPegawai = \App\Models\User::where('role', 'pegawai')->count();
                $jmlSupervisor = $jumlahSupervisor; // Total supervisor untuk perhitungan persentase kehadiran
                
                // Ambil ID pegawai dan supervisor terpisah
                $pegawaiIds = \App\Models\User::where('role', 'pegawai')->pluck('id')->toArray();
                $supervisorIds = \App\Models\User::where('role', 'supervisor')->pluck('id')->toArray();
                
                // Hitung laporan bulanan (bulan ini) dari semua supervisor
                $jumlahLaporanBulanan = LaporanBulanan::where('tahun', (int)date('Y'))
                    ->where('bulan', (int)date('m'))
                    ->count();
                
                // Hitung kehadiran SUPERVISOR per status (hari ini)
                $kehadiranHadirSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzinSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakitSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCutiSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'cuti')
                    ->count();
                $kehadiranTugasLuarSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'tugas luar')
                    ->count();
                $kehadiranTugasKedinasSupervisor = Kehadiran::whereIn('user_id', $supervisorIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'tugas kedinasan')
                    ->count();
                
                // Hitung kehadiran PEGAWAI per status (hari ini)
                $kehadiranHadirPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzinPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakitPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCutiPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'cuti')
                    ->count();
                $kehadiranTugasLuarPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'tugas luar')
                    ->count();
                $kehadiranTugasKedinasPegawai = Kehadiran::whereIn('user_id', $pegawaiIds)
                    ->where('tanggal', $hariIni)
                    ->where('status', 'tugas kedinasan')
                    ->count();
                
                // Set default untuk variabel yang masih digunakan (untuk backward compatibility)
                $kehadiranHadir = $kehadiranHadirSupervisor + $kehadiranHadirPegawai;
                $kehadiranIzin = $kehadiranIzinSupervisor + $kehadiranIzinPegawai;
                $kehadiranSakit = $kehadiranSakitSupervisor + $kehadiranSakitPegawai;
                $kehadiranCuti = $kehadiranCutiSupervisor + $kehadiranCutiPegawai;
                $kehadiranTugasLuar = $kehadiranTugasLuarSupervisor + $kehadiranTugasLuarPegawai;
                $kehadiranTugasKedinasan = $kehadiranTugasKedinasSupervisor + $kehadiranTugasKedinasPegawai;
                
                // Hitung total log harian (bulan ini) dari semua pegawai
                $jumlahLogHarian = \App\Models\LogHarian::whereYear('tanggal', date('Y'))
                    ->whereMonth('tanggal', (int)date('m'))
                    ->count();
                
                // Hitung jumlah pegawai yang sudah mengisi log harian hari ini (distinct)
                $pegawaiSudahLogHarian = \App\Models\LogHarian::whereDate('tanggal', $hariIni)
                    ->distinct('user_id')
                    ->count('user_id');
            }
        }

        return view('dashboard', compact(
            'jumlahSupervisor', 
            'jumlahPegawai', 
            'jumlahLogHarian',
            'pegawaiSudahLogHarian',
            'hasMentoring',
            'pegawaiMentoringList',
            'data',
            'kehadiranHadir',
            'kehadiranIzin',
            'kehadiranSakit',
            'kehadiranCuti',
            'kehadiranTugasLuar',
            'kehadiranTugasKedinasan',
            'kehadiranHadirSupervisor',
            'kehadiranIzinSupervisor',
            'kehadiranSakitSupervisor',
            'kehadiranCutiSupervisor',
            'kehadiranTugasLuarSupervisor',
            'kehadiranTugasKedinasSupervisor',
            'kehadiranHadirPegawai',
            'kehadiranIzinPegawai',
            'kehadiranSakitPegawai',
            'kehadiranCutiPegawai',
            'kehadiranTugasLuarPegawai',
            'kehadiranTugasKedinasPegawai',
            'jmlSupervisor',
            'bulanIni',
            'jumlahLaporanBulanan',
            'sudahIsiLaporanBulanIni'
        ));
    }
}
