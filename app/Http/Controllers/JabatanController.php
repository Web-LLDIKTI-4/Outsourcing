<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Jabatan;
use App\Models\TimKerja;
use DataTables;

class JabatanController extends Controller
{
    public function index()
    {
        return view('jabatan.index');
    }

    public function listdata()
    {
        return view('jabatan.listdata');
    }

    public function listdataserver(Request $request)
    {
        $query = Jabatan::with('timKerja')->orderBy('jabatan')->get();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('tim_kerja', function ($row) {
                return $row->timKerja ? $row->timKerja->timkerja : '-';
            })
            ->addColumn('jabatan', function ($row) {
                return $row->jabatan;
            })
            ->addColumn('action', function ($row) {
                $actionBtn = actionButtons(
                    editButton(route('jabatan.edit', $row->id), 'Edit Jabatan'),
                    deleteButton($row->id, route('jabatan.destroy', $row->id), 'dataTable')
                );
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function add()
    {
        $timkerja = TimKerja::orderBy('timkerja')->get();
        return view('jabatan.tambah', compact('timkerja'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tim_kerja' => 'required',
            'jabatan' => 'required|string|max:255',
        ], [
            'tim_kerja.required' => 'Tim Kerja harus dipilih.',
            'jabatan.required' => 'Jabatan harus diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }

        Jabatan::create([
            'tim_kerja_id' => $request->tim_kerja,
            'jabatan' => $request->jabatan,
        ]);

        return response()->json(['success' => true, 'message' => 'Data berhasil disimpan'], 200);
    }

    public function edit($id)
    {
        $data = Jabatan::findOrFail($id);
        $timkerja = TimKerja::orderBy('timkerja')->get();
        return view('jabatan.edit', compact('data', 'timkerja'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'tim_kerja' => 'required',
            'jabatan' => 'required|string|max:255',
        ], [
            'tim_kerja.required' => 'Tim Kerja harus dipilih.',
            'jabatan.required' => 'Jabatan harus diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }

        $jabatan = Jabatan::findOrFail($id);
        $jabatan->update([
            'tim_kerja_id' => $request->tim_kerja,
            'jabatan' => $request->jabatan,
        ]);

        return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();

        return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
    }
}
