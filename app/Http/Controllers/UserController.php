<?php

namespace App\Http\Controllers;

use App\Models\Dpllaporan;
use App\Models\Dplmentoring;
use App\Models\Kehadiran;
use App\Models\Kpicapaian;
use App\Models\Logbulanan;
use App\Models\Logkegiatan;
use App\Models\Mahasiswa;
use App\Models\Nilaikonversi;
use App\Models\Pjdesa;
use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function listdata()
    {
        return view('user.list');
    }

    public function listdataserver(Request $request)
    {
        try {
            $data = User::orderBy('name')->whereIn('role', ['supervisor', 'pegawai']);

            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('nidn', function ($row) {
                    if ($row->role === 'pegawai' && $row->pegawai) {
                        return $row->pegawai->nidn ?? '-';
                    }

                    return '-';
                })
                ->addColumn('tim_kerja', function ($row) {
                    if ($row->role === 'pegawai' && $row->pegawai) {
                        return ($row->pegawai->kecamatan && $row->pegawai->kecamatan->kecamatan)
                            ? $row->pegawai->kecamatan->kecamatan
                            : ($row->pegawai->kodept ?? '-');
                    }

                    return '-';
                })
                ->addColumn('role', function ($row) {
                    return ucfirst($row->role);
                })
                ->addColumn('action', function ($row) {
                    if (in_array($row->role, ['supervisor'])) {
                        return editButton(route('user.edit', $row->id), 'Edit Non Pegawai');
                    } 
                    return editButton(route('pegawai.edit', $row->id), 'Edit Pegawai');
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function adduser()
    {
        $role = ['admin', 'supervisor'];
        return view('user.tambah', compact('role'));
    }

    public function storeuser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required', // Validasi numerik
            'role' => 'required|in:admin,supervisor'
        ], [
            'name.required' => 'Nama harus di isi.',
            'email.required' => 'Email harus di isi.',
            'email.email' => 'Email harus tidak valid.',
            'email.unique' => 'Email sudah digunakan!',
            'password.required' => 'Password harus di isi.',
            'role.required' => 'Role harus di isi.',
            'role.in' => 'Role harus admin atau supervisor.'
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = User::where('email', $request->email)
                ->exists(); // Menggunakan exists() untuk mengecek keberadaan data

            if ($cekdata) {
                $validator->errors()->add('email', 'Email sudah digunakan!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ];
        User::insert($data);

        return response()->json(['success' => true, 'message' => 'Non pegawai berhasil dibuat']);
    }

    public function edituser(Request $request, String $id)
    {
        $data = User::find($id);
        $role = ['admin', 'supervisor'];

        return view('user.edit', compact('data', 'role'));
    }

    public function updateuser(Request $request, String $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
        ], [
            'name.required' => 'Nama harus di isi.',
            'email.required' => 'Email harus di isi.',
            'email.unique' => 'Email sudah digunakan!',
            'email.email' => 'Email harus tidak valid.',
        ]);

        $validator->after(function ($validator) use ($request, $id) {
            $cekdata = User::where('id', '!=', $id)->where('email', $request->email)->exists(); // Menggunakan exists() untuk mengecek keberadaan data
            if ($cekdata) {
                $validator->errors()->add('email', 'Email sudah digunakan!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        User::where('id', $id)->update($data);

        return response()->json(['success' => true, 'message' => 'Non pegawai berhasil diubah']);
    }

    public function addpegawai()
    {
        $role = ['pegawai'];
        $jabatan = Jabatan::orderBy('jabatan')->get();
        return view('user.tambah-pegawai', compact('role', 'jabatan'));
    }

    public function storepegawai(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required', // Validasi numerik
            'role' => 'required'
        ], [
            'name.required' => 'Nama harus di isi.',
            'email.required' => 'Email harus di isi.',
            'email.email' => 'Email harus tidak valid.',
            'email.unique' => 'Email sudah digunakan!',
            'password.required' => 'Password harus di isi.',
            'role.required' => 'Role harus di isi.'
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = User::where('email', $request->email)
                ->exists(); // Menggunakan exists() untuk mengecek keberadaan data

            if ($cekdata) {
                $validator->errors()->add('email', 'Email sudah digunakan!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }
        $data = [
            'jabatan_id' => $request->jabatan ?? null,
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ];

        User::create($data);

        return response()->json(['success' => true, 'message' => 'Pegawai berhasil dibuat']);
    }

    public function editpegawai(String $id)
    {
        $role = ['pegawai'];
        $user = User::find($id);
        $jabatan = Jabatan::orderBy('jabatan')->get();

        return view('user.edit-pegawai', compact('role', 'user', 'jabatan'));
    }

    public function updatepegawai(Request $request, String $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
        ], [
            'name.required' => 'Nama harus di isi.',
            'email.required' => 'Email harus di isi.',
            'email.email' => 'Email harus tidak valid.',
            'email.unique' => 'Email sudah digunakan!'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }
        $data = [
            'jabatan_id' => $request->jabatan ?? null,
            'name' => $request->name,
            'email' => $request->email,
        ];
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        User::where('id', $id)->update($data);

        return response()->json(['success' => true, 'message' => 'Pegawai berhasil diubah']);
    }
}
