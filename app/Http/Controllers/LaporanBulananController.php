<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\LogHarian;
use App\Models\Logbulanan;
use Session;
use DataTables;

class LaporanBulananController extends Controller
{
    public function index()
    {  
        $namaBulan = [];
        for ($i = 1; $i <= 12; $i++) {
            $namaBulan[$i] = Carbon::create()->month($i)->format('F');
        }
        return view('laporan-bulanan.index',compact('namaBulan'));
    }

    public function add(Request $request)
    {
        $isi = Logbulanan::where('user_id', Auth::user()->id)->where('tahun', $request->tahun)->where('bulan', $request->bulan)->first();
        $logharian = LogHarian::where('user_id', Auth::user()->id)
        ->whereYear('tanggal', $request->tahun)
        ->whereMonth('tanggal', $request->bulan)
        ->get();
        $data = [
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'isi' => $isi,
            'logharian' => $logharian
        ];

        return view('laporan-bulanan.tambah',$data);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'deskripsi' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
        ], [
            'deskripsi.required' => 'Deskripsi harus di isi.',
            'bulan.required' => 'Bulan harus di isi.',
            'tahun.required' => 'Tahun harus di isi.',
        ]);
        
        // $validator->after(function($validator) use ($request) {
        //     $plainText = strip_tags($request->deskripsi);
        //     $wordCount = str_word_count($plainText);

        //     if ($wordCount < 200) {
        //         $validator->errors()->add('deskripsi', 'Deskripsi minimal 200 kata!');
        //     }
        // });
        
        if ($validator->fails()) {
            return response()->json(['success'=>false,'message'=>'Data gagal disimpan!','errors' => $validator->errors()], 200);
        }
        $cekdata = Logbulanan::where("bulan", $request->bulan)
        ->where("tahun", $request->tahun)
        ->where("user_id", Auth::user()->id)
        ->count(); // Menghitung jumlah baris yang ditemukan
    
        $data = [
            'user_id' => Auth::user()->id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'tautan' => $request->tautan,
            'deskripsi' => $request->deskripsi
        ];
        
        if ($cekdata > 0) {
            // Lakukan update
            Logbulanan::where("bulan", $request->bulan)
                ->where("tahun", $request->tahun)
                ->where("user_id", Auth::user()->id)
                ->update($data);
        } else {
            // Lakukan insert
            Logbulanan::create($data);
        }
    
        //insert data dan tampilkan pesan
        return response()->json(['success'=>true,'message' => 'Log kegiatan bulanan berhasil disimpan'], 200);
    }
    public function destroy(String $id){
        if (Logbulanan::where("id", $id)->where("user_id", Auth::user()->id)->delete()) {
            return responseSuccess('Log kegiatan bulanan berhasil dihapus');
        } else {
            return responseError('Log kegiatan bulanan gagal dihapus');
        }
        
    }

    public function listdata(){
        return view('laporan-bulanan.listdata');
    }

    public function listdataserver(Request $request){
        if (Auth::user()->role == 'supervisor') {
            $data = Logbulanan::where('user_id', Auth::user()->id)->orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        } else {
            $data = Logbulanan::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        }
        
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('tahun', function($row){
                return $row->tahun ? $row->tahun : '-';
            })
            ->addColumn('bulan', function($row){
                return $row->bulan ? Carbon::create()->month($row->bulan)->format('F') : '-';
            })
            ->addColumn('action', function($row){
                $actionBtn = actionButtons(
                    editButton(
                        url('laporan-bulanan/add?bulan='.$row->bulan.'&tahun='.$row->tahun),
                        'Edit Log Bulanan'
                    ),
                    deleteButton($row->id, 'laporan-bulanan/destroy/'.$row->id, 'laporan-bulanan-dataTable', 'id')
                );
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
