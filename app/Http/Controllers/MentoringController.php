<?php

namespace App\Http\Controllers;

use App\Models\Mentoring;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DataTables;

class MentoringController extends Controller
{
    public function index()
    {
        return view('mentoring.index');
    }

    public function listdata()
    {
        return view('mentoring.listdata');
    }

    public function listdataserver(Request $request)
    {
        if ($request->ajax()) {
            // Tampilkan data mentoring yang di-mentoring oleh user yang sedang login
            $data = Mentoring::with(['pegawai'])
                ->join('users', 'mentoring.pegawai_id', '=', 'users.id')
                ->where('mentoring.supervisor_id', Auth::user()->id)
                ->orderBy('users.name')
                ->select('mentoring.*')
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('nama', function ($row) {
                    return $row->pegawai->name ?? '-';
                })
                ->addColumn('email', function ($row) {
                    return $row->pegawai->email ?? '-';
                })
                ->addColumn('phone', function ($row) {
                    return $row->pegawai->phone ?? '-';
                })
                ->addColumn('action', function ($row) {
                    return deleteButton($row->pegawai_id, route('mentoring.destroy', $row->pegawai_id), 'dataTable', 'pegawai_id');
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function add()
    {
        return view('mentoring.tambah');
    }

    public function addserver(Request $request)
    {
        if ($request->ajax()) {
            // Tampilkan user pegawai yang belum ada di mentoring (belum di-mentoring oleh siapapun)
            $data = User::where('role', 'pegawai')
                ->whereDoesntHave('mentoring')
                ->orderBy('name')
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('nama', function ($row) {
                    return $row->name ?? '-';
                })
                ->addColumn('email', function ($row) {
                    return $row->email ?? '-';
                })
                ->addColumn('phone', function ($row) {
                    return $row->phone ?? '-';
                })
                ->addColumn('action', function ($row) {
                    return '<input type="checkbox" name="createuser[]" value="' . $row->id . '">';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        if ($request->createuser) {
            $data = [];

            foreach ($request->createuser as $userId) {
                // Cek apakah sudah ada di tabel mentoring
                $exists = Mentoring::where('pegawai_id', $userId)->exists();
                
                if (!$exists) {
                    $data[] = [
                        'pegawai_id' => $userId,
                        'supervisor_id' => Auth::user()->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (count($data) > 0) {
                Mentoring::insert($data);
                return response()->json(['success' => true, 'message' => 'Data mentoring berhasil disimpan']);
            } else {
                return response()->json(['success' => false, 'message' => 'Tidak ada data baru untuk disimpan']);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Pegawai harus dipilih']);
        }
    }

    public function destroy(String $id)
    {
        $data = Mentoring::where('pegawai_id', $id)
            ->where('supervisor_id', Auth::user()->id)
            ->first();
            
        if ($data) {
            $data->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan atau Anda tidak memiliki akses'], 404);
        }
    }
}
