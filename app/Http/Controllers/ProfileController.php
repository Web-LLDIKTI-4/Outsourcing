<?php  
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TimKerja;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Session;
use DataTables;
use Validator;

class ProfileController extends Controller
{    
    public function index()
    {  
        return view('profile.index');
    }
    
    public function data()
    {
        $tim_kerja = TimKerja::orderBy('timkerja')->get();
        $user = User::where('id', Auth::user()->id)->first();
        
        $data = [
            'user' => $user,
            'tim_kerja' => $tim_kerja
        ];

        // Tambahkan data berdasarkan role
        if (Auth::user()->role == 'supervisor') {
            $tim_kerja = TimKerja::orderBy('timkerja')->get();
            $supervisor = User::where("email", Auth::user()->email)->first();
            $data['tim_kerja'] = $tim_kerja;
            $data['supervisor'] = $supervisor;
        } elseif (Auth::user()->role == 'pegawai') {
            $pegawai = User::where("email", Auth::user()->email)->first();
            $jabatan = Jabatan::orderBy('jabatan')->get();
            $data['pegawai'] = $pegawai;
            $data['jabatan'] = $jabatan;
        }

        return view('profile.data', $data);
    }
    
    public function uploadpoto(){
        return view('profile.uploadpoto');
    }

    public function prosesuploadpoto(Request $request, String $id){
        // Security check: user can only upload their own photo
        if (Auth::user()->id != $id) {
            return response()->json(['success'=>false,'message'=>'Unauthorized action'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'file_upload' => 'required|mimes:jpeg,png,jpg|max:2048',
        ], array(
            'file_upload.required' => 'File harus diunggah.',
            'file_upload.mimes' => 'Format file tidak valid. Hanya diperbolehkan: jpeg, png, jpg.',
            'file_upload.max' => 'Ukuran file tidak boleh lebih dari 2MB.',
        ));
        
        if (!$validator->fails()) {
            $data = [];

            // Check if a new file is uploaded
            if ($request->hasFile('file_upload')) {
                // Get the old file information
                $oldData = User::find($id);
                
                // Delete the old file if it exists
                if ($oldData && $oldData->image) {
                    $oldImagePath = storage_path('app/public/photo/'.$oldData->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
    
                // Store the new file
                $file = $request->file('file_upload');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/photo', $fileName);
                $data['image'] = $fileName;
            }
            
            // Update user image
            $eksekusi = User::where('id', $id)->update($data);
            
            if ($eksekusi) {
                return response()->json(['success'=>true,'message'=>'Foto profil berhasil diubah!'], 200);
            } else {
                return response()->json(['success'=>false,'message'=>'Gagal menyimpan foto'], 200);
            }

        } else {
            $errors = $validator->errors();
            $er = [];
            foreach($errors->all() as $error){
                $er[] = $error;
            }
            $messages = implode(", ", $er);
            return response()->json(['success'=>false,'error'=>$validator->errors(),'message'=>$messages], 200);
        }
    }
    
    public function getPoto()
    {
        $userId = Auth::id();
        $user = User::find($userId);
        
        if ($user && $user->image) {
            // Mendapatkan path file yang valid
            $filePath = storage_path('app/public/photo/' . $user->image);
            
            // Periksa apakah file ada
            if (file_exists($filePath)) {
                return response()->file($filePath);
            }
        }
        
        // Path gambar default jika file tidak ditemukan
        $defaultImage = public_path('assets/img/avatars/1.png');
        
        if (file_exists($defaultImage)) {
            return response()->file($defaultImage);
        }
        
        // Fallback: return 404 if even default image doesn't exist
        abort(404, 'Image not found');
    }

    public function update(Request $request, String $id){
        if (Auth::user()->role == "supervisor") {
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'email' => 'required|email|unique:users,email,' . $id,
                'phone' => 'required',
            ], [
                'nama.required' => 'Nama harus di isi.',
                'email.required' => 'Email harus di isi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
                'phone.required' => 'Nomor telepon harus di isi.',
            ]);
        } elseif (Auth::user()->role == "pegawai") {
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'email' => 'required|email|unique:users,email,' . $id,
                'jabatan' => 'required',
                'phone' => 'required',
            ], [
                'nama.required' => 'Nama harus di isi.',
                'email.required' => 'Email harus di isi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
                'jabatan.required' => 'Jabatan harus dipilih.',
                'phone.required' => 'Nomor telepon harus di isi.',
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
            ], [
                'nama.required' => 'Nama harus di isi.',
            ]);
        }
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors()
            ], 200); 
        }
        
        // Pastikan data ditemukan sebelum pembaruan
        $dataup = User::where("id", Auth::user()->id)->first(); 
        if (!$dataup) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan!'
            ], 404); 
        }
        
        // Lakukan pembaruan profil user
        $dataup->name = $request->nama;
        $dataup->save();
        
        // Lakukan pembaruan atau penyisipan data berdasarkan role
        if (Auth::user()->role == 'supervisor') {
            $supervisorData = [
                'tim_kerja_id' => $request->tim_kerja,
                'name' => $request->nama,
                'email' => $request->email,
                'phone' => $request->phone,
            ];
        
            User::where("id", Auth::user()->id)->update($supervisorData);
        } elseif (Auth::user()->role == 'pegawai') {
            $pegawaiData = [
                'jabatan_id' => $request->jabatan,
                'name' => $request->nama,
                'email' => $request->email,
                'phone' => $request->phone,
            ];
        
            User::where("id", Auth::user()->id)->update($pegawaiData);
        } else {
            $adminData = [
                'name' => $request->nama
            ];

            User::where("id", Auth::user()->id)->update($adminData);
        }
        
        // Tampilkan pesan sukses
        return response()->json([
            'success' => true,
            'message' => 'Profile berhasil disimpan'
        ], 200);
    }

    
}