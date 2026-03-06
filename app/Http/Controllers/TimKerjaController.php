<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimKerja;
use App\Models\Jabatan;

use DataTables;
use Illuminate\Support\Facades\Validator;

class TimKerjaController extends Controller
{
    public function index()
    {
        return view('tim-kerja.index');
    }

    public function listdata()
    {
        return view('tim-kerja.listdata');
    }

    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            $data = TimKerja::orderBy('timkerja')->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('tim_kerja', function ($row) {
                    return $row->timkerja;
                })
                ->addColumn('action', function ($row) {
                    $actionBtn = actionButtons(
                        editButton(route('tim-kerja.edit', $row->id), 'Edit Tim Kerja'),
                        deleteButton($row->id, route('tim-kerja.destroy', $row->id), 'dataTable')
                    );

                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function add()
    {
        return view('tim-kerja.tambah');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tim_kerja' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (! isset($value) || $value === '' || $value === null) {
                        $fail('Nama Tim Kerja harus diisi.');
                    }
                },
            ],
        ], [
            'tim_kerja.required' => 'Nama Tim Kerja harus diisi.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = TimKerja::where('timkerja', $request->tim_kerja)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('tim_kerja', 'Data sudah ada!');
            }
        });

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }
        $data = [
            'timkerja' => $request->tim_kerja,
        ];
        TimKerja::create($data);

        // insert data dan tampilkan pesan
        return response()->json(['success' => true, 'message' => 'Data berhasil disimpan'], 200);
    }

    public function edit(String $id)
    {
        $tim_kerja = TimKerja::where('id', $id)->first();
        $data = [
            'data' => $tim_kerja,
        ];

        return view('tim-kerja.edit', $data);
    }

    public function update(Request $request, String $id)
    {
        $validator = Validator::make($request->all(), [
            'tim_kerja' => 'required',
        ], [
            'tim_kerja.required' => 'Nama Tim Kerja harus di isi.',
        ]);

        $validator->after(function ($validator) use ($request, $id) {
            $cekdata = TimKerja::where('timkerja', $request->tim_kerja)
                ->where('id', '!=', $id)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('tim_kerja', 'Data sudah ada!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }

        // Jika validasi berhasil, lanjutkan dengan menyimpan data ke dalam database
        $tim_kerja = TimKerja::find($id); // Temukan data berdasarkan id
        if (! $tim_kerja) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan!',
            ], 404); // Menggunakan status kode 404 untuk menunjukkan bahwa data tidak ditemukan
        }

        $data = [
            'timkerja' => $request->tim_kerja,
        ];
        $tim_kerja->update($data);

        // insert data dan tampilkan pesan
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
        ], 200);
    }

    public function destroy(String $id)
    {
        // cek apakah sudah di gunakan di relasi lain
        $cekdata = Jabatan::where('tim_kerja_id', $id)->exists();
        if ($cekdata) {
            return responseWarning('Data gagal dihapus karena masih digunakan oleh Jabatan Pegawai.');
        } else {
            TimKerja::find($id)->delete();
            // Beri respons berhasil
            return responseSuccess('Data berhasil dihapus');
        }
    }
}
