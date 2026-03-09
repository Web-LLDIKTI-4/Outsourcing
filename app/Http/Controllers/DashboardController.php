<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mentoring;

class DashboardController extends Controller
{
    public function index(){
        $jumlahSupervisor = 0;
        $jumlahPegawai = 0;
        $jumlahKehadiran = 0;
        $jumlahLogHarian = 0;
        $hasMentoring = true; // Default untuk non-supervisor
        $pegawaiMentoringList = []; // List pegawai yang di-mentoring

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
                    
                    // Hitung kehadiran dari pegawai yang di-mentoring
                    $jumlahKehadiran = \App\Models\Kehadiran::whereIn('user_id', $pegawaiIds)->count();
                    
                    // Hitung log harian dari pegawai yang di-mentoring
                    $jumlahLogHarian = \App\Models\LogHarian::whereIn('user_id', $pegawaiIds)->count();
                } else {
                    // Jika belum ada pegawai, set semua ke 0
                    $jumlahPegawai = 0;
                    $jumlahKehadiran = 0;
                    $jumlahLogHarian = 0;
                }
                
            } elseif ($user->role === 'pegawai') {
                $jumlahKehadiran = \App\Models\Kehadiran::where('user_id', $user->id)->count();
                $jumlahLogHarian = \App\Models\LogHarian::where('user_id', $user->id)->count();
            } else {
                // Admin
                $jumlahSupervisor = \App\Models\User::where('role', 'supervisor')->count();
                $jumlahPegawai = \App\Models\User::where('role', 'pegawai')->count();
                $jumlahKehadiran = \App\Models\Kehadiran::count();
                $jumlahLogHarian = \App\Models\LogHarian::count();
            }
        }

        return view('dashboard', compact(
            'jumlahSupervisor', 
            'jumlahPegawai', 
            'jumlahKehadiran', 
            'jumlahLogHarian',
            'hasMentoring',
            'pegawaiMentoringList'
        ));
    }
}
