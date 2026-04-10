<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kehadiran;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use App\Exports\LogKehadiranExport;
use Session;
use DataTables;

class LogKehadiranController extends Controller
{
    public function index()
    {  
        return view('kehadiran.index');
    }
    public function indexspv()
    {  
        return view('kehadiran.indexspv');
    }

    public function listdata()
    {
        return view('kehadiran.listdata');
    }

    public function listdataserver(Request $request)
    {
        if ($request->ajax()) {
            $data = [];

            if (Auth::user()->role == 'pegawai') {
                $data = Kehadiran::with('user')
                                    ->where("user_id", Auth::user()->id)
                                    ->orderBy('tanggal', 'desc')->get();
            } elseif (Auth::user()->role == 'supervisor') {
                // Ambil data kehadiran pegawai yang di-mentoring
                $pegawaiIds = \App\Models\Mentoring::where('supervisor_id', Auth::user()->id)
                                    ->pluck('pegawai_id')
                                    ->toArray();
                
                $data = Kehadiran::join('users', 'kehadiran.user_id', '=', 'users.id')
                                    ->select('kehadiran.*')
                                    ->whereIn('kehadiran.user_id', $pegawaiIds)
                                    ->where('users.role', 'pegawai')
                                    ->with('user')
                                    ->orderBy('kehadiran.tanggal', 'desc')
                                    ->orderBy('users.name', 'asc')
                                    ->get();
            } else {
                $data = Kehadiran::join('users', 'kehadiran.user_id', '=', 'users.id')
                                    ->select('kehadiran.*')
                                    ->where('users.role', 'pegawai')
                                    ->with('user')
                                    ->orderBy('kehadiran.tanggal', 'desc')
                                    ->orderBy('users.name', 'asc')
                                    ->get();
            }

            $datatable = Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('tanggal', function($row){
                    return date("d-m-Y",strtotime($row->tanggal));
                });
            
            // Tambahkan kolom nama_pegawai untuk admin dan supervisor
            if (in_array(Auth::user()->role, ['admin', 'supervisor'])) {
                $datatable->addColumn('nama_pegawai', function ($row) {
                    return $row->user->name ?? '-';
                });
            }
            
            $datatable->addColumn('status', function($row){
                    if ($row->status == 'tugas luar'){
                        return '<span class="badge bg-primary">Tugas Luar</span>';
                    }  elseif($row->status == 'tugas kedinasan'){
                        return '<span class="badge bg-secondary">Tugas Kedinasan</span>';
                    } elseif($row->status == 'hadir'){
                        return '<span class="badge bg-success">Hadir</span>';
                    } elseif($row->status == 'sakit'){
                        return '<span class="badge bg-warning">Sakit</span>';
                    } elseif($row->status == 'izin'){
                        return '<span class="badge bg-info">Izin</span>';
                    } elseif($row->status == 'cuti'){
                        return '<span class="badge bg-danger">Cuti</span>';
                    } elseif($row->status == 'libur nasional'){
                        return '<span class="badge bg-danger">Libur Nasional</span>';
                    } else {
                        return '<span class="badge bg-secondary">-</span>';
                    }
                })
                ->addColumn('waktu_masuk', function($row){
                    return $row->waktu_masuk ? date("H:i:s",strtotime($row->waktu_masuk)) : '-';
                })
                ->addColumn('waktu_pulang', function($row){
                    return $row->waktu_pulang ? date("H:i:s",strtotime($row->waktu_pulang)) : '-';
                });
            
            return $datatable
                ->rawColumns(['status'])
                ->make(true);
        }
    }

    public function listdataspv()
    {
        return view('kehadiran.listdataspv');
    }

    public function listdataserverspv(Request $request)
    {
        if ($request->ajax()) {
            $data = [];
            
            if (Auth::user()->role === 'supervisor') {
                $data = Kehadiran::with('user')
                                        ->where("user_id", Auth::id())
                                        ->orderBy('tanggal', 'desc')->get();
            } else {
                $data = Kehadiran::with('user')
                                        ->join('users', 'kehadiran.user_id', '=', 'users.id')
                                        ->where('users.role', 'supervisor')
                                        ->orderBy('tanggal', 'desc')
                                        ->get();
            }

            $datatable = Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('tanggal', function($row){
                    return date("d-m-Y",strtotime($row->tanggal));
                });
            
            // Tambahkan kolom nama_pegawai untuk admin dan supervisor
            if (in_array(Auth::user()->role, ['admin'])) {
                $datatable->addColumn('nama_pegawai', function ($row) {
                    return $row->user->name ?? '-';
                });
            }
            
            $datatable->addColumn('status', function($row){
                    if ($row->status == 'tugas luar'){
                        return '<span class="badge bg-primary">Tugas Luar</span>';
                    }  elseif($row->status == 'tugas kedinasan'){
                        return '<span class="badge bg-secondary">Tugas Kedinasan</span>';
                    } elseif($row->status == 'hadir'){
                        return '<span class="badge bg-success">Hadir</span>';
                    } elseif($row->status == 'sakit'){
                        return '<span class="badge bg-warning">Sakit</span>';
                    } elseif($row->status == 'izin'){
                        return '<span class="badge bg-info">Izin</span>';
                    } elseif($row->status == 'cuti'){
                        return '<span class="badge bg-danger">Cuti</span>';
                    } elseif($row->status == 'libur nasional'){
                        return '<span class="badge bg-danger">Libur Nasional</span>';
                    } else {
                        return '<span class="badge bg-secondary">-</span>';
                    }
                })
                ->addColumn('waktu_masuk', function($row){
                    return $row->waktu_masuk ? date("H:i:s",strtotime($row->waktu_masuk)) : '-';
                })
                ->addColumn('waktu_pulang', function($row){
                    return $row->waktu_pulang ? date("H:i:s",strtotime($row->waktu_pulang)) : '-';
                });
            
            return $datatable
                ->rawColumns(['status'])
                ->make(true);
        }
    }

    public function add(){
        $data = Kehadiran::where("user_id", Auth::id())->where("tanggal",date("Y-m-d"))->first();
        return view('kehadiran.tambah',compact('data'));
    }

    public function store(Request $request)
    {
        $mode = $request->mode;

        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ], [
            'latitude.required' => 'Lokasi tidak terdeteksi. Aktifkan GPS Anda.',
            'longitude.required' => 'Lokasi tidak terdeteksi. Aktifkan GPS Anda.',
        ]);

        $validator->after(function($validator) use ($request, $mode) {
            // Validasi waktu berdasarkan jabatan - hanya untuk pegawai dan bukan user id 12
            $user = Auth::user();
            if ($user && $user->role === 'pegawai' && $user->jabatan) {
                $jabatan = strtolower($user->jabatan->jabatan ?? '');
                
                // Jika bukan petugas keamanan dan bukan user id 12, validasi rentang waktu 7-20 WIB
                if ($jabatan !== 'petugas keamanan' && Auth::id() !== 12) {
                    $currentHour = (int) date('H');
                    $currentTime = date('H:i:s');
                    
                    // Waktu kerja: 06:00:00 sampai 20:00:00
                    if ($currentTime < '06:00:00' || $currentTime > '20:00:00') {
                        $validator->errors()->add('waktu', 'Absensi hanya dapat dilakukan antara jam 06:00 WIB sampai 20:00 WIB.');
                    }
                }
            }
            
            // Validasi jarak dari kantor - kecuali untuk user id 12 SAJA
            $user = Auth::user();
            $isExemptFromLocationCheck = false;
            
            // Pengecualian HANYA untuk user id 12 untuk validasi lokasi
            if (Auth::id() === 12 || (Auth::user()->sistem_kerja === 'BDH' || Auth::user()->sistem_kerja === 'BDS')) {
                $isExemptFromLocationCheck = true;
            }
            
            if ($request->latitude && $request->longitude && !$isExemptFromLocationCheck) {
                // Gunakan method isWithinOfficeRadius untuk cek jarak
                $isWithinRange = $this->isWithinOfficeRadius(
                    $request->latitude, 
                    $request->longitude
                );
                
                if (!$isWithinRange) {
                    // Hitung kantor terdekat untuk pesan error
                    $offices = $this->getOfficeLocations();
                    $closestOffice = null;
                    $closestDistance = PHP_INT_MAX;
                    
                    foreach ($offices as $office) {
                        $distance = $this->calculateDistance(
                            $request->latitude,
                            $request->longitude,
                            $office['latitude'],
                            $office['longitude']
                        );
                        
                        if ($distance < $closestDistance) {
                            $closestDistance = $distance;
                            $closestOffice = $office['name'];
                        }
                    }
                    
                    $validator->errors()->add('lokasi', 'Anda berada di luar jangkauan kantor. Jarak terdekat ke ' . $closestOffice . ': ' . round($closestDistance) . ' meter.');
                }
            }

            // Validasi data sudah ada
            $cekdata = Kehadiran::where("user_id", Auth::user()->id)
                        ->where("tanggal",date("Y-m-d"))
                        ->where("status","!=","hadir")
                        ->exists();
            if ($cekdata) {
                $validator->errors()->add('tanggal', 'Data pada tanggal tersebut terisi!');
            }
        });

        if ($validator->fails()) {
            $errors = $validator->errors();
            
            // Ambil error lokasi untuk ditampilkan di response message
            $lokasiError = $errors->first('lokasi');
            
            // Buat message: prioritas lokasi > waktu > latitude > default
            if ($lokasiError) {
                $message = $lokasiError;
            } elseif ($errors->has('waktu')) {
                $message = $errors->first('waktu');
            } elseif ($errors->has('latitude')) {
                $message = $errors->first('latitude');
            } elseif ($errors->has('tanggal')) {
                $message = $errors->first('tanggal');
            } else {
                $message = 'Data gagal disimpan!';
            }
            
            return redirect()->back()->with('error', $message);
        }
        $cekdata = Kehadiran::where("user_id", Auth::user()->id)
                            ->where("tanggal", date("Y-m-d"))
                            ->first();
        
        // Untuk petugas keamanan shift malam, cek juga data kemarin yang belum pulang
        if (!$cekdata && $mode === "pulang") {
            $user = Auth::user();
            if ($user->jabatan) {
                $jabatan = strtolower($user->jabatan->jabatan ?? '');
                if ($jabatan === 'petugas keamanan') {
                    // Cek kehadiran kemarin yang sudah masuk tapi belum pulang
                    $kemarin = date('Y-m-d', strtotime('-1 day'));
                    $cekdata = Kehadiran::where("user_id", Auth::user()->id)
                        ->where("tanggal", $kemarin)
                        ->whereNotNull('waktu_masuk')
                        ->whereNull('waktu_pulang')
                        ->first();
                }
            }
        }
                            
        if($cekdata) {
            // Absensi pulang - update data yang sudah ada
            if($mode === "datang") {
                $data = [
                    'tanggal' => date("Y-m-d"),
                    'user_id' => Auth::user()->id,
                    'waktu_masuk' => date("Y-m-d H:i:s"),
                    'status'=> 'hadir',
                ];
            } else {
                $data = [
                    'waktu_pulang' => date("Y-m-d H:i:s"),
                    'status'=> 'hadir',
                ];
            }
            
            $cekdata->update($data);
            $message = 'Anda berhasil melakukan absensi pulang, pada pukul ' . date("H:i") . ' WIB.';
        } else {
            // Absensi datang - insert data baru
            if($mode === "datang") {
                $data = [
                    'tanggal' => date("Y-m-d"),
                    'user_id' => Auth::user()->id,
                    'waktu_masuk' => date("Y-m-d H:i:s"),
                    'status'=> 'hadir',
                ];
            } else {
                $data = [
                    'tanggal' => date("Y-m-d"),
                    'user_id' => Auth::user()->id,
                    'waktu_pulang' => date("Y-m-d H:i:s"),
                    'status'=> 'hadir',
                ];
            }

            Kehadiran::create($data);
            $message = 'Anda berhasil melakukan absensi masuk, pada pukul ' . date("H:i") . ' WIB.';
        }

        return redirect()->back()->with('success', $message);
    }

    public function addizin(){
        $status_kehadiran=array('izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan', 'libur nasional');
        $data = [
            'status_kehadiran'=>$status_kehadiran
        ];
        return view('kehadiran.tambahizin', $data);  
    }

    public function storeizin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status_kehadiran' => 'required|in:izin,sakit,cuti,tugas luar,tugas kedinasan,libur nasional',
            'keterangan' => 'required|string'
        ], [
            'status_kehadiran.required' => 'Status kehadiran harus dipilih.',
            'keterangan.required' => 'Keterangan harus diisi.'
        ]);

        $validator->after(function($validator) use ($request) {
            $cekdata = Kehadiran::where("user_id", Auth::user()->id)
                        ->where("tanggal",date("Y-m-d"))
                        ->exists();
            if ($cekdata) {
                $validator->errors()->add('tanggal', 'Data pada hari ini sudah terisi!');
            }
        });
        
        if ($validator->fails()) {
            $errors = $validator->errors();
            
            // Buat message yang spesifik
            if ($errors->has('tanggal')) {
                $message = $errors->first('tanggal');
            } elseif ($errors->has('status_kehadiran')) {
                $message = $errors->first('status_kehadiran');
            } elseif ($errors->has('keterangan')) {
                $message = $errors->first('keterangan');
            } else {
                $message = 'Data gagal disimpan!';
            }
            
            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => $errors->toArray()
            ], 200);
        }
        
        $data = [
            'tanggal' => date("Y-m-d"),
            'user_id' => Auth::user()->id,
            'status' => $request->status_kehadiran,
            'keterangan' => $request->keterangan,
        ];
        Kehadiran::create($data);
        return response()->json(['success'=>true,'message' => 'Laporan izin berhasil disimpan'], 200);
    }
    
    public function export(){
        $role = Auth::user()->role;
        
        if ($role === 'pegawai') {
            // Pegawai: export data sendiri dengan user_id
            return Excel::download(new LogKehadiranExport(Auth::user()->id), 'log_kehadiran_'. strtolower(str_replace(' ', '-', Auth::user()->name)) .'.xlsx');
        }
        
        // Admin dan Supervisor: export semua data sesuai role (dihandle di export class)
        return Excel::download(new LogKehadiranExport(), 'log_kehadiran.xlsx');
    }

    /**
     * Koordinat kantor (dapat ditambahkan lebih banyak lokasi)
     * Format: ['latitude' => lat, 'longitude' => lng, 'nama' => 'Nama Kantor']
     */
    private function getOfficeLocations()
    {
        $offices = [
            [
                'name' => 'LLDIKTI Wilayah IV',
                'latitude' => -6.899229922496319,
                'longitude' => 107.63771966096516,
            ],
            [
                'name' => 'Gedung Diklat LLDIKTI Wilayah IV',
                'latitude' => -6.933264174923097,
                'longitude' => 107.7706340116194,
            ],
            // [
            //     'name' => 'Kantor Lainnya (Testing)',
            //     'latitude' => -6.764732851485779,
            //     'longitude' => 108.27309700304878,
            // ],
        ];

        return $offices;
    }

    /**
     * Cek apakah koordinat user berada dalam radius kantor (100 meter)
     */
    private function isWithinOfficeRadius($userLat, $userLng, $radiusInMeters = 100)
    {
        $offices = $this->getOfficeLocations();
        
        foreach ($offices as $office) {
            $distance = $this->calculateDistance(
                $userLat, 
                $userLng, 
                $office['latitude'], 
                $office['longitude']
            );
            
            // Jika dalam radius salah satu kantor, return true
            if ($distance <= $radiusInMeters) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Hitung jarak antara dua koordinat menggunakan formula Haversine
     * Return dalam meter
     */
    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371000; // Radius bumi dalam meter
        
        $latFrom = deg2rad($lat1);
        $lngFrom = deg2rad($lng1);
        $latTo = deg2rad($lat2);
        $lngTo = deg2rad($lng2);
        
        $latDelta = $latTo - $latFrom;
        $lngDelta = $lngTo - $lngFrom;
        
        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lngDelta / 2) * sin($lngDelta / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        $distance = $earthRadius * $c;
        
        return $distance; // Return dalam meter
    }
}
