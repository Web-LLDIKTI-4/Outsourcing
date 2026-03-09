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
                
                // Hitung data berdasarkan apakah ada pegawai yang di-mentoring
                $jumlahSupervisor = \App\Models\User::where('role', 'supervisor')->count();
                
                if ($hasMentoring) {
                    // Jika ada pegawai yang di-mentoring, hitung data mereka
                    $jumlahPegawai = count($pegawaiIds);
                    
                    // Ambil list pegawai untuk informasi
                    $pegawaiMentoringList = \App\Models\User::whereIn('id', $pegawaiIds)->get();
                    
                    // Hitung kehadiran per status dari pegawai yang di-mentoring (hari ini)
                    $kehadiranHadir = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'hadir')
                        ->count();
                    $kehadiranIzin = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'izin')
                        ->count();
                    $kehadiranSakit = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'sakit')
                        ->count();
                    $kehadiranCuti = Kehadiran::whereIn('user_id', $pegawaiIds)
                        ->where('tanggal', $hariIni)
                        ->where('status', 'cuti')
                        ->count();
                    
                    // Hitung total log harian dari pegawai yang di-mentoring (bulan ini)
                    $jumlahLogHarian = \App\Models\LogHarian::whereIn('user_id', $pegawaiIds)
                        ->whereYear('tanggal', date('Y'))
                        ->whereMonth('tanggal', date('m'))
                        ->count();
                    
                    // Hitung jumlah pegawai yang sudah mengisi log harian hari ini (distinct)
                    $pegawaiSudahLogHarian = \App\Models\LogHarian::whereIn('user_id', $pegawaiIds)
                        ->whereDate('tanggal', $hariIni)
                        ->distinct('user_id')
                        ->count('user_id');
                    
                    // Hitung laporan bulanan (total)
                    $jumlahLaporanBulanan = LaporanBulanan::where('user_id', $user->id)
                        ->count();
                    
                    // Cek apakah sudah mengisi laporan bulan ini
                    $sudahIsiLaporanBulanIni = LaporanBulanan::where('user_id', $user->id)
                        ->where('tahun', date('Y'))
                        ->where('bulan', date('m'))
                        ->exists();
                } else {
                    // Jika belum ada pegawai, set semua ke 0
                    $jumlahPegawai = 0;
                    $jumlahLogHarian = 0;
                }
                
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
                
                // Hitung log harian (bulan ini)
                $jumlahLogHarian = \App\Models\LogHarian::where('user_id', $user->id)
                    ->whereYear('tanggal', date('Y'))
                    ->whereMonth('tanggal', date('m'))
                    ->count();
                
                // Ambil data kehadiran hari ini untuk form datang/pulang
                $data = Kehadiran::where('user_id', $user->id)
                    ->where('tanggal', date('Y-m-d'))
                    ->first();
            } else {
                // Admin
                $jumlahSupervisor = \App\Models\User::where('role', 'supervisor')->count();
                $jumlahPegawai = \App\Models\User::where('role', 'pegawai')->count();
                
                // Hitung laporan bulanan (bulan ini) dari semua supervisor
                $jumlahLaporanBulanan = LaporanBulanan::where('tahun', date('Y'))
                    ->where('bulan', date('m'))
                    ->count();
                
                // Hitung kehadiran per status (hari ini)
                $kehadiranHadir = Kehadiran::where('tanggal', $hariIni)
                    ->where('status', 'hadir')
                    ->count();
                $kehadiranIzin = Kehadiran::where('tanggal', $hariIni)
                    ->where('status', 'izin')
                    ->count();
                $kehadiranSakit = Kehadiran::where('tanggal', $hariIni)
                    ->where('status', 'sakit')
                    ->count();
                $kehadiranCuti = Kehadiran::where('tanggal', $hariIni)
                    ->where('status', 'cuti')
                    ->count();
                
                // Hitung total log harian (bulan ini)
                $jumlahLogHarian = \App\Models\LogHarian::whereYear('tanggal', date('Y'))
                    ->whereMonth('tanggal', date('m'))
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
            'bulanIni',
            'jumlahLaporanBulanan',
            'sudahIsiLaporanBulanIni'
        ));
    }
}
