<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LogHarian;
use App\Models\User;
use App\Models\Logkegiatan;
use App\Models\Mentoring;
use App\Exports\LogHarianExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Session;
use DataTables;

class LogHarianController extends Controller
{
    public function index()
    {
        return view('log-harian.index');
    }

    public function listdata()
    {
        return view('log-harian.listdata');
    }

    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            $role = auth()->user()->role;
            $userId = auth()->user()->id;
            $query = User::with('jabatan')->where('role', 'pegawai');

            if ($role === 'admin') {
                // Admin: tampilkan semua pegawai
                $users = $query->get();
            } else if ($role === 'supervisor') {
                // Supervisor: tampilkan hanya pegawai yang di-mentoring
                $pegawaiIds = Mentoring::where('supervisor_id', $userId)
                    ->pluck('pegawai_id')
                    ->toArray();
                $users = $query->whereIn('id', $pegawaiIds)->get();
            } else if ($role === 'pegawai') {
                // Pegawai: tampilkan hanya data milik sendiri
                $users = $query->where('id', $userId)->get();
            } else {
                // Role lain: kosongkan data
                $users = collect([]);
            }

            // Sort by user name ASC, then by jabatan name ASC
            $users = $users->sortBy([
                ['name', 'asc'],
                ['jabatan.jabatan', 'asc']
            ])->values();
            
            // Sort collection by jabatan name
            $users = $users->sortBy(function ($user) {
                return strtolower($user->jabatan->jabatan ?? '');
            })->values();

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('nama', function ($row) {
                    return $row->name;
                })
                ->addColumn('email', function ($row) {
                    return $row->email;
                })
                ->addColumn('jabatan', function ($row) {
                    return $row->jabatan->jabatan ?? '-';
                })
                ->addColumn('jumlah_log', function ($row) {
                    $log_count = LogHarian::where('user_id', $row->id)
                        ->select(DB::raw('count(distinct tanggal) as count'))
                        ->value('count');
                    return $log_count ?? 0;
                })
                ->addColumn('action', function ($row) {
                    $actionBtn = actionButtons(
                        viewButton(route('log-harian.show', $row->id))
                    );

                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function show(String $id)
    {
        $user = User::find($id);
        
        if (!$user) {
            abort(404, 'User tidak ditemukan');
        }
        
        // Validasi akses
        $currentRole = auth()->user()->role;
        $currentUserId = auth()->user()->id;
        
        if ($currentRole === 'pegawai' && $currentUserId != $id) {
            abort(403, 'Anda tidak memiliki akses');
        }
        
        if ($currentRole === 'supervisor') {
            $isMentored = Mentoring::where('supervisor_id', $currentUserId)
                ->where('pegawai_id', $id)
                ->exists();
            if (!$isMentored) {
                abort(403, 'Anda tidak memiliki akses ke data pegawai ini');
            }
        }
        
        $email = $user->email;

        return view('log-harian.show', compact('email', 'user'));
    }

    public function showserver(Request $request, String $id)
    {
        if ($request->ajax()) {
            $user = User::find($id);
            
            if (!$user) {
                return DataTables::of(collect([]))->make(true);
            }
            
            $data = LogHarian::where('user_id', $user->id)->get();
            $isPegawai = Auth::user()->role === 'pegawai';

            $datatable = DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('tanggal', function ($row) {
                    return \Carbon\Carbon::parse($row->tanggal)->format('Y-m-d');
                })
                ->addColumn('volume', function ($row) {
                    return formatText($row->volume);
                })
                ->addColumn('satuan', function ($row) {
                    return formatText($row->satuan);
                })
                ->addColumn('deskripsi', function ($row) {
                    return formatText($row->deskripsi);
                });
            
            if ($isPegawai) {
                $datatable->addColumn('action', function ($row) {
                    return actionButtons(
                        editButton(url('log-harian/edit/' . $row->id), 'Edit Log'),
                        deleteButton($row->id, 'log-harian/destroy/'.$row->id, 'dataTable', 'id')
                    );
                });
                $datatable->rawColumns(['deskripsi', 'action']);
            } else {
                $datatable->rawColumns(['deskripsi']);
            }
            
            return $datatable->make(true);
        }
    }

    public function add(){
        return view('log-harian.tambah');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'deskripsi' => 'required',
            'tanggal' => 'required',
            'volume' => 'required|numeric', // Validasi numerik
            'satuan' => 'required',
        ], [
            'deskripsi.required' => 'Deskripsi harus di isi.',
            'tanggal.required' => 'Tanggal harus di isi.',
            'volume.required' => 'Volume harus di isi.',
            'volume.numeric' => 'Volume harus berupa angka.',
            'satuan.required' => 'Satuan harus di isi.',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success'=>false,'message'=>'Data gagal disimpan!','errors' => $validator->errors()], 200);
        }

        // Jika validasi berhasil, lanjutkan dengan menyimpan data ke dalam database
        $data =[
            'user_id' => Auth::user()->id,
            'tanggal'=>$request->tanggal,
            'deskripsi'=>$request->deskripsi,
            'volume'=>$request->volume,
            'satuan'=>$request->satuan,
            'tautan'=>$request->tautan,
        ];
        LogHarian::insert($data);
        
        //insert data dan tampilkan pesan
        return responseSuccess('Log kegiatan berhasil disimpan');
    }

    public function edit(String $id){
        $data = LogHarian::where("id", $id)->first();
        
        if (!$data) {
            return redirect()->route('log-harian.listdata')->with('error', 'Data tidak ditemukan');
        }
        
        return view('log-harian.edit', compact('data'));
    }

    public function update(Request $request, String $id)
    {
        $validator = Validator::make($request->all(), [
            'deskripsi' => 'required',
            'tanggal' => 'required',
            'volume' => 'required|numeric', // Validasi numerik
            'satuan' => 'required',
        ], [
            'deskripsi.required' => 'Deskripsi harus di isi.',
            'tanggal.required' => 'Tanggal harus di isi.',
            'volume.required' => 'Volume harus di isi.',
            'volume.numeric' => 'Volume harus berupa angka.',
            'satuan.required' => 'Satuan harus di isi.',
        ]);
        
        $validator->after(function($validator) use ($request, $id) {
            $cekdata = LogHarian::where("deskripsi",$request->deskripsi)
                        ->where("tanggal",$request->tanggal)
                        ->where("user_id",Auth::user()->id)
                        ->where("id", "!=", $id)
                        ->exists(); // Menggunakan exists() untuk mengecek keberadaan data
            
            if ($cekdata) {
                $validator->errors()->add('deskripsi', 'Deskripsi sudah digunakan!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors()
            ], 200); 
        }

        // Jika validasi berhasil, lanjutkan dengan menyimpan data ke dalam database
        $dataup = LogHarian::find($id); // Temukan data berdasarkan id
        if (!$dataup) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan!'
            ], 404); // Menggunakan status kode 404 untuk menunjukkan bahwa data tidak ditemukan
        }

        $dataup->tanggal = $request->tanggal; // Update data
        $dataup->deskripsi = $request->deskripsi; // Update data
        $dataup->volume = $request->volume; // Update data
        $dataup->satuan = $request->satuan; // Update data
        $dataup->tautan = $request->tautan; // Update data
        $dataup->save();

        //insert data dan tampilkan pesan
        return response()->json([
            'success' => true,
            'message' => 'Log Kegiatan berhasil disimpan'
        ], 200);
    }

    public function destroy(String $id){
        LogHarian::find($id)->delete();
        // Beri respons berhasil
        return responseSuccess('Data berhasil dihapus');
    }

    /**
     * Export log harian ke Excel
     * 
     * @param Request $request
     * @param String|null $id User ID (opsional)
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export(Request $request, String $id = null)
    {
        // Ambil user_id dari parameter route atau dari query string
        $userId = $id ?? $request->query('user_id');
        
        if ($userId) {
            // Validasi user exists
            $user = User::find($userId);
            
            if (!$user) {
                abort(404, 'User tidak ditemukan');
            }
            
            // Validasi akses
            $currentRole = auth()->user()->role;
            $currentUserId = auth()->user()->id;
            
            if ($currentRole === 'pegawai' && $currentUserId != $userId) {
                abort(403, 'Anda tidak memiliki akses untuk export data pegawai lain');
            }
            
            if ($currentRole === 'supervisor') {
                $isMentored = Mentoring::where('supervisor_id', $currentUserId)
                    ->where('pegawai_id', $userId)
                    ->exists();
                
                if (!$isMentored) {
                    abort(403, 'Anda tidak memiliki akses untuk export data pegawai ini');
                }
            }
            
            // Generate filename dengan nama user
            $filename = 'logharian_' . str_replace(' ', '_', strtolower($user->name)) . '_' . date('YmdHis') . '.xlsx';
            
            return Excel::download(new LogHarianExport($userId), $filename);
        }
        
        // Export semua data sesuai role
        $filename = 'logharian_' . date('YmdHis') . '.xlsx';
        return Excel::download(new LogHarianExport(), $filename);
    }
}
