<?php

use App\Http\Controllers\AdmevaluasikegiatanController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TimKerjaController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\LogKehadiranController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\MentoringController;
use App\Http\Controllers\LogHarianController;
use App\Http\Controllers\LaporanBulananController;

use App\Http\Controllers\AdmfreeformController;
use App\Http\Controllers\AdmlaporandplController;
use App\Http\Controllers\AdmlogbulananController;
use App\Http\Controllers\AdmlogharianController;
use App\Http\Controllers\AdmlogkegiatanController;
use App\Http\Controllers\AdmstructureformController;
use App\Http\Controllers\DesaprofileController;
use App\Http\Controllers\DplfreeformController;
use App\Http\Controllers\DplkonversinilaiController;
use App\Http\Controllers\DpllaporanController;
use App\Http\Controllers\DpllaptugasakhirController;
use App\Http\Controllers\DplmentoringController;
use App\Http\Controllers\KpicapaianController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\KpitargetController;
use App\Http\Controllers\LapcapaiankpiController;
use App\Http\Controllers\LaptugasakhirController;
use App\Http\Controllers\LogbulananController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogkegiatanController;
// use App\Http\Controllers\LogkehadiranController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MhsprofileController;
use App\Http\Controllers\NilaifreeformController;
use App\Http\Controllers\PerguruantinggiController;
use App\Http\Controllers\PjdesaController;
use App\Http\Controllers\PtevaluasikegiatanController;
use App\Http\Controllers\PtmahasiswaController;
use App\Http\Controllers\PtpesertaController;
use App\Http\Controllers\PttugasakhirController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\TugasakhirController;
use Illuminate\Support\Facades\Route;

// Route::get('login/createuser', [LoginController::class, 'createuser']);
// Route::put('saran/insert', [SaranController::class, 'insert']);

// Route::get('ptpeserta', [PtpesertaController::class, 'index']);
// Route::get('ptpeserta/listdata', [PtpesertaController::class, 'listdata'])->name('ptpeserta.listdata');
// Route::get('ptpeserta/listdataserver', [PtpesertaController::class, 'listdataserver'])->name('ptpeserta.listdataserver');

Route::middleware(['guest'])->group(function () {
    Route::get('/', function () {
        return view('login');
    });
    Route::post('login', [LoginController::class, 'proseslogin']);
    Route::get('login', [LoginController::class, 'index'])->name('login');
});

Route::group(['middleware' => ['auth']], function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Untuk Profil
    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('profile/data', [ProfileController::class, 'data'])->name('profile.data');
    Route::get('profile/getPoto', [ProfileController::class, 'getPoto'])->name('profile.getPoto');
    Route::get('profile/uploadpoto', [ProfileController::class, 'uploadpoto'])->name('profile.uploadpoto');
    Route::put('profile/prosesuploadpoto/{id}', [ProfileController::class, 'prosesuploadpoto'])->name('profile.prosesUploadFoto');
    Route::put('profile/update/{id}', [ProfileController::class, 'update'])->name('update');

    // Untuk Ubah Kata Sandi
    // Route::get('setting', [SettingController::class, 'index'])->name('setting');
    // Route::put('setting/update', [SettingController::class, 'update'])->name('setting.update');

    // Kehadiran
    Route::get('kehadiran', [LogKehadiranController::class, 'index'])->name('kehadiran.index');
    Route::get('kehadiran/listdata', [LogKehadiranController::class, 'listdata'])->name('kehadiran.listdata');
    Route::get('kehadiran/listdataserver', [LogKehadiranController::class, 'listdataserver'])->name('kehadiran.listdataserver');
    Route::get('kehadiran/export', [LogKehadiranController::class, 'export'])->name('kehadiran.export');

    // Log Harian
    Route::get('log-harian', [LogHarianController::class, 'index'])->name('log-harian.index');
    Route::get('log-harian/listdata', [LogHarianController::class, 'listdata'])->name('log-harian.listdata');
    Route::get('log-harian/listdataserver', [LogHarianController::class, 'listdataserver'])->name('log-harian.listdataserver');
    Route::get('log-harian/show/{id}', [LogHarianController::class, 'show'])->name('log-harian.show');
    Route::get('log-harian/showserver/{id}', [LogHarianController::class, 'showserver'])->name('log-harian.showserver');
    Route::get('log-harian/export', [LogHarianController::class, 'export'])->name('log-harian.export');

    // Log Bulanan
    Route::get('laporan-bulanan', [LaporanBulananController::class, 'index'])->name('laporan-bulanan.index');
    Route::get('laporan-bulanan/listdata', [LaporanBulananController::class, 'listdata'])->name('laporan-bulanan.listdata');
    Route::get('laporan-bulanan/listdataserver', [LaporanBulananController::class, 'listdataserver'])->name('laporan-bulanan.listdataserver');

    Route::get('logout', [LoginController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('user', [UserController::class, 'index'])->name('user.index');
    Route::get('user/listdata', [UserController::class, 'listdata'])->name('user.listdata');
    Route::get('user/listdataserver', [UserController::class, 'listdataserver'])->name('user.listdataserver');
    Route::get('user/add-user', [UserController::class, 'adduser'])->name('user.add');
    Route::post('user/store-user', [UserController::class, 'storeuser'])->name('user.store');
    Route::get('user/edit-user/{id}', [UserController::class, 'edituser'])->name('user.edit');
    Route::put('user/update-user/{id}', [UserController::class, 'updateuser'])->name('user.update');

    Route::get('user/add-pegawai', [UserController::class, 'addpegawai'])->name('pegawai.add');
    Route::post('user/add-pegawai/store', [UserController::class, 'storepegawai'])->name('pegawai.store');
    Route::get('user/edit-pegawai/{id}', [UserController::class, 'editpegawai'])->name('pegawai.edit');
    Route::put('user/update-pegawai/{id}', [UserController::class, 'updatepegawai'])->name('pegawai.update');

    // Route::get('mahasiswa', [MahasiswaController::class, 'index']);
    // Route::get('mahasiswa/listdata', [MahasiswaController::class, 'listdata'])->name('mahasiswa.listdata');
    // Route::get('mahasiswa/listdataserver', [MahasiswaController::class, 'listdataserver'])->name('mahasiswa.listdataserver');
    // Route::get('mahasiswa/import', [MahasiswaController::class, 'import']);
    // Route::put('mahasiswa/prosesimport', [MahasiswaController::class, 'prosesimport']);
    // Route::get('mahasiswa/edit/{id_mahasiswa}', [MahasiswaController::class, 'edit']);
    // Route::put('mahasiswa/update', [MahasiswaController::class, 'update']);
    // Route::put('mahasiswa/destroy', [MahasiswaController::class, 'destroy']);

    // semua route dalam grup ini hanya bisa diakses oleh operator
    // Route::get('admlaporandpl', [AdmlaporandplController::class, 'index']);
    // Route::get('admlaporandpl/listdata', [AdmlaporandplController::class, 'listdata'])->name('admlaporandpl.listdata');
    // Route::get('admlaporandpl/listdataserver', [AdmlaporandplController::class, 'listdataserver'])->name('admlaporandpl.listdataserver');
    // Route::get('admlaporandpl/export', [AdmlaporandplController::class, 'export']);

    // Route::get('admlogharian', [AdmlogharianController::class, 'index']);
    // Route::get('admlogharian/listdata', [AdmlogharianController::class, 'listdata'])->name('admlogharian.listdata');
    // Route::get('admlogharian/listdataserver', [AdmlogharianController::class, 'listdataserver'])->name('admlogharian.listdataserver');
    // Route::get('admlogharian/permhs/{email}', [AdmlogharianController::class, 'permhs'])->name('admlogharian.permhs')->where('email', '.*');
    // Route::get('admlogharian/permhsserver/{email}', [AdmlogharianController::class, 'permhsserver'])->name('admlogharian.permhsserver')->where('email', '.*');
    // Route::get('admlogharian/export', [AdmlogharianController::class, 'export']);
    // Route::get('admlogharian/export/{email}', [AdmlogharianController::class, 'exportMhs'])->where('email', '.*');

    Route::get('tim-kerja', [TimKerjaController::class, 'index'])->name('tim-kerja.index');
    Route::get('tim-kerja/listdata', [TimKerjaController::class, 'listdata'])->name('tim-kerja.listdata');
    Route::get('tim-kerja/listdataserver', [TimKerjaController::class, 'listdataserver'])->name('tim-kerja.listdataserver');
    Route::get('tim-kerja/add', [TimKerjaController::class, 'add'])->name('tim-kerja.add');
    Route::post('tim-kerja/store', [TimKerjaController::class, 'store'])->name('tim-kerja.store');
    Route::get('tim-kerja/edit/{id}', [TimKerjaController::class, 'edit'])->name('tim-kerja.edit');
    Route::put('tim-kerja/update/{id}', [TimKerjaController::class, 'update'])->name('tim-kerja.update');
    Route::delete('tim-kerja/destroy/{id}', [TimKerjaController::class, 'destroy'])->name('tim-kerja.destroy');

    Route::get('jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
    Route::get('jabatan/listdata', [JabatanController::class, 'listdata'])->name('jabatan.listdata');
    Route::get('jabatan/listdataserver', [JabatanController::class, 'listdataserver'])->name('jabatan.listdataserver');
    Route::get('jabatan/add', [JabatanController::class, 'add'])->name('jabatan.add');
    Route::post('jabatan/store', [JabatanController::class, 'store'])->name('jabatan.store');
    Route::get('jabatan/edit/{id}', [JabatanController::class, 'edit'])->name('jabatan.edit');
    Route::put('jabatan/update/{id}', [JabatanController::class, 'update'])->name('jabatan.update');
    Route::delete('jabatan/destroy/{id}', [JabatanController::class, 'destroy'])->name('jabatan.destroy');

    // Route::get('pjdesa', [PjdesaController::class, 'index']);
    // Route::get('pjdesa/listdata', [PjdesaController::class, 'listdata'])->name('pjdesa.listdata');
    // Route::get('pjdesa/listdataserver', [PjdesaController::class, 'listdataserver'])->name('pjdesa.listdataserver');
    // Route::get('pjdesa/tambah', [PjdesaController::class, 'tambah']);
    // Route::put('pjdesa/insert', [PjdesaController::class, 'insert']);
    // Route::get('pjdesa/edit/{id_pjdesa}', [PjdesaController::class, 'edit']);
    // Route::put('pjdesa/update', [PjdesaController::class, 'update']);
    // Route::put('pjdesa/destroy', [PjdesaController::class, 'destroy']);

    // Route::get('desaprofile', [DesaprofileController::class, 'index']);
    // Route::get('desaprofile/listdata', [DesaprofileController::class, 'listdata'])->name('desaprofile.listdata');
    // Route::get('desaprofile/listdataserver', [DesaprofileController::class, 'listdataserver'])->name('desaprofile.listdataserver');
    // Route::get('desaprofile/tambah', [DesaprofileController::class, 'tambah']);
    // Route::put('desaprofile/insert', [DesaprofileController::class, 'insert']);
    // Route::get('desaprofile/edit/{id_profile}', [DesaprofileController::class, 'edit']);
    // Route::put('desaprofile/update', [DesaprofileController::class, 'update']);
    // Route::put('desaprofile/destroy', [DesaprofileController::class, 'destroy']);

    // Route::get('laptugasakhir', [LaptugasakhirController::class, 'index']);
    // Route::get('laptugasakhir/listdata', [LaptugasakhirController::class, 'listdata'])->name('laptugasakhir.listdata');
    // Route::get('laptugasakhir/listdataserver', [LaptugasakhirController::class, 'listdataserver'])->name('laptugasakhir.listdataserver');
    // Route::get('laptugasakhir/export', [LaptugasakhirController::class, 'export']);

    // Route::get('admstructureform', [AdmstructureformController::class, 'index']);
    // Route::get('admstructureform/listdata', [AdmstructureformController::class, 'listdata'])->name('admstructureform.listdata');
    // Route::get('admstructureform/listdataserver', [AdmstructureformController::class, 'listdataserver'])->name('admstructureform.listdataserver');
    // Route::get('admstructureform/export', [AdmstructureformController::class, 'export']);

    // Route::get('admfreeform', [AdmfreeformController::class, 'index']);
    // Route::get('admfreeform/listdata', [AdmfreeformController::class, 'listdata'])->name('admfreeform.listdata');
    // Route::get('admfreeform/listdataserver', [AdmfreeformController::class, 'listdataserver'])->name('admfreeform.listdataserver');
    // Route::get('admfreeform/export', [AdmfreeformController::class, 'export']);

    // Route::get('admevaluasikegiatan', [AdmevaluasikegiatanController::class, 'index']);
    // Route::get('admevaluasikegiatan/hasilevaluasi', [AdmevaluasikegiatanController::class, 'hasilevaluasi'])->name('admevaluasikegiatan.hasilevaluasi');
    // Route::get('admevaluasikegiatan/listdataserver', [AdmevaluasikegiatanController::class, 'listdataserver'])->name('admevaluasikegiatan.listdataserver');
    // Route::get('admevaluasikegiatan/tambah', [AdmevaluasikegiatanController::class, 'tambah'])->name('admevaluasikegiatan.tambah');
    // Route::put('admevaluasikegiatan/insert', [AdmevaluasikegiatanController::class, 'insert']);
    // Route::get('admevaluasikegiatan/pertanyaanevaluasi', [AdmevaluasikegiatanController::class, 'pertanyaanevaluasi'])->name('admevaluasikegiatan.pertanyaanevaluasi');
    // Route::get('admevaluasikegiatan/pertanyaanevaluasilistdata', [AdmevaluasikegiatanController::class, 'pertanyaanevaluasilistdata'])->name('admevaluasikegiatan.pertanyaanevaluasilistdata');
    // Route::get('admevaluasikegiatan/pertanyaanevaluasiserver', [AdmevaluasikegiatanController::class, 'pertanyaanevaluasiserver'])->name('admevaluasikegiatan.pertanyaanevaluasiserver');

});

Route::middleware(['auth', 'role:admin, supervisor'])->group(function () {
    // Route::get('perguruantinggi', [PerguruantinggiController::class, 'index']);
    // Route::get('perguruantinggi/listdata', [PerguruantinggiController::class, 'listdata'])->name('perguruantinggi.listdata');
    // Route::get('perguruantinggi/listdataserver', [PerguruantinggiController::class, 'listdataserver'])->name('perguruantinggi.listdataserver');
    // Route::put('perguruantinggi/getdata', [PerguruantinggiController::class, 'getdata']);
    // Route::get('perguruantinggi/tambah', [PerguruantinggiController::class, 'tambah']);
    // Route::put('perguruantinggi/insert', [PerguruantinggiController::class, 'insert']);

    // Route::get('admlogkegiatan', [AdmlogkegiatanController::class, 'index']);
    // Route::get('admlogkegiatan/listdata', [AdmlogkegiatanController::class, 'listdata'])->name('admlogkegiatan.listdata');
    // Route::get('admlogkegiatan/listdataserver', [AdmlogkegiatanController::class, 'listdataserver'])->name('admlogkegiatan.listdataserver');
    // Route::get('admlogkegiatan/export', [AdmlogkegiatanController::class, 'export'])->name('admlogkegiatan.export');

    // Route::get('admlogharian', [AdmlogharianController::class, 'index']);
    // Route::get('admlogharian/listdata', [AdmlogharianController::class, 'listdata'])->name('admlogharian.listdata');
    // Route::get('admlogharian/listdataserver', [AdmlogharianController::class, 'listdataserver'])->name('admlogharian.listdataserver');
    // Route::get('admlogharian/permhs/{email}', [AdmlogharianController::class, 'permhs'])->name('admlogharian.permhs');
    // Route::get('admlogharian/permhsserver/{email}', [AdmlogharianController::class, 'permhsserver'])->name('admlogharian.permhsserver');
    // Route::get('admlogharian/export', [AdmlogharianController::class, 'export']);

    // Route::get('admlogbulanan', [AdmlogbulananController::class, 'index']);
    // Route::get('admlogbulanan/listdata', [AdmlogbulananController::class, 'listdata'])->name('admlogbulanan.listdata');
    // Route::get('admlogbulanan/listdataserver', [AdmlogbulananController::class, 'listdataserver'])->name('admlogbulanan.listdataserver');
    // Route::get('admlogbulanan/export', [AdmlogbulananController::class, 'export'])->name('admlogbulanan.export');
    // Route::get('admlogbulanan/formpenilaian/{id}', [AdmlogbulananController::class, 'formpenilaian']);
    // Route::put('admlogbulanan/updatenilai', [AdmlogbulananController::class, 'updatenilai']);

    // Route::get('lapcapaiankpi', [LapcapaiankpiController::class, 'index']);
    // Route::get('lapcapaiankpi/listdata', [LapcapaiankpiController::class, 'listdata'])->name('lapcapaiankpi.listdata');
    // Route::get('lapcapaiankpi/listdataserver', [LapcapaiankpiController::class, 'listdataserver'])->name('lapcapaiankpi.listdataserver');
    // Route::get('lapcapaiankpi/export', [LapcapaiankpiController::class, 'export']);
});

Route::middleware(['auth', 'role:supervisor'])->group(function () {
    Route::get('mentoring', [MentoringController::class, 'index'])->name('mentoring.index');
    Route::get('mentoring/listdata', [MentoringController::class, 'listdata'])->name('mentoring.listdata');
    Route::get('mentoring/listdataserver', [MentoringController::class, 'listdataserver'])->name('mentoring.listdataserver');
    Route::get('mentoring/add', [MentoringController::class, 'add'])->name('mentoring.add');
    Route::get('mentoring/addserver', [MentoringController::class, 'addserver'])->name('mentoring.addserver');
    Route::put('mentoring/store', [MentoringController::class, 'store'])->name('mentoring.store');
    Route::delete('mentoring/destroy/{id}', [MentoringController::class, 'destroy'])->name('mentoring.destroy');

    Route::get('laporan-bulanan/add', [LaporanBulananController::class, 'add'])->name('laporan-bulanan.add');
    Route::put('laporan-bulanan/store', [LaporanBulananController::class, 'store'])->name('laporan-bulanan.store');
    Route::delete('laporan-bulanan/destroy/{id}', [LaporanBulananController::class, 'destroy'])->name('laporan.store');

    // Route::get('dplkonversinilai', [DplkonversinilaiController::class, 'index']);
    // Route::get('dplkonversinilai/listdata', [DplkonversinilaiController::class, 'listdata'])->name('dplkonversinilai.listdata');
    // Route::get('dplkonversinilai/listdataserver', [DplkonversinilaiController::class, 'listdataserver'])->name('dplkonversinilai.listdataserver');
    // Route::get('dplkonversinilai/tambah', [DplkonversinilaiController::class, 'tambah']);
    // Route::put('dplkonversinilai/insert', [DplkonversinilaiController::class, 'insert']);
    // Route::get('dplkonversinilai/edit/{id_konversi}', [DplkonversinilaiController::class, 'edit']);
    // Route::put('dplkonversinilai/update', [DplkonversinilaiController::class, 'update']);
    // Route::put('dplkonversinilai/destroy', [DplkonversinilaiController::class, 'destroy']);

    // Route::get('dplfreeform', [DplfreeformController::class, 'index']);
    // Route::get('dplfreeform/listdata', [DplfreeformController::class, 'listdata'])->name('dplfreeform.listdata');
    // Route::get('dplfreeform/listdataserver', [DplfreeformController::class, 'listdataserver'])->name('dplfreeform.listdataserver');
    // Route::get('dplfreeform/tambah', [DplfreeformController::class, 'tambah']);
    // Route::put('dplfreeform/insert', [DplfreeformController::class, 'insert']);
    // Route::get('dplfreeform/edit/{id_freeform}', [DplfreeformController::class, 'edit']);
    // Route::put('dplfreeform/update', [DplfreeformController::class, 'update']);
    // Route::put('dplfreeform/destroy', [DplfreeformController::class, 'destroy']);

    // Route::get('dpllaptugasakhir', [DpllaptugasakhirController::class, 'index']);
    // Route::get('dpllaptugasakhir/listdata', [DpllaptugasakhirController::class, 'listdata'])->name('dpllaptugasakhir.listdata');
    // Route::get('dpllaptugasakhir/listdataserver', [DpllaptugasakhirController::class, 'listdataserver'])->name('dpllaptugasakhir.listdataserver');
    // Route::get('dpllaptugasakhir/export', [DpllaptugasakhirController::class, 'export']);
    // Route::put('dpllaptugasakhir/nilai', [DpllaptugasakhirController::class, 'nilai']);
});

Route::middleware(['auth', 'role:pegawai'])->group(function () {
    Route::get('kehadiran/add', [LogKehadiranController::class, 'add'])->name('kehadiran.add');
    Route::post('kehadiran/store', [LogKehadiranController::class, 'store'])->name('kehadiran.store');
    Route::get('kehadiran/addizin', [LogKehadiranController::class, 'addizin'])->name('kehadiran.addizin');
    Route::post('kehadiran/storeizin', [LogKehadiranController::class, 'storeizin'])->name('kehadiran.storeizin');

    Route::get('log-harian/add', [LogHarianController::class, 'add'])->name('log-harian.add');
    Route::post('log-harian/store', [LogHarianController::class, 'store'])->name('log-harian.store');
    Route::get('log-harian/edit/{id}', [LogHarianController::class, 'edit'])->name('log-harian.edit');
    Route::put('log-harian/update/{id}', [LogHarianController::class, 'update'])->name('log-harian.update');
    Route::delete('log-harian/destroy', [LogHarianController::class, 'destroy'])->name('log-harian.destroy');

    // Route::get('kpicapaian', [KpicapaianController::class, 'index']);
    // Route::get('kpicapaian/listdata', [KpicapaianController::class, 'listdata'])->name('kpicapaian.listdata');
    // Route::get('kpicapaian/listdataserver', [KpicapaianController::class, 'listdataserver'])->name('kpicapaian.listdataserver');
    // Route::get('kpicapaian/tambah', [KpicapaianController::class, 'tambah']);
    // Route::put('kpicapaian/insert', [KpicapaianController::class, 'insert']);
    // Route::get('kpicapaian/edit/{id_capaian}', [KpicapaianController::class, 'edit']);
    // Route::put('kpicapaian/update', [KpicapaianController::class, 'update']);
    // Route::put('kpicapaian/destroy', [KpicapaianController::class, 'destroy']);
    // Route::post('kpicapaian/kpitarget', [KpicapaianController::class, 'kpitarget']);

    // Route::get('logbulanan', [LogbulananController::class, 'index']);
    // Route::match(['get', 'post'], 'logbulanan/tambah', [LogbulananController::class, 'tambah'])->name('logbulanan.tambah');
    // Route::put('logbulanan/insert', [LogbulananController::class, 'insert']);
    // Route::put('logbulanan/destroy', [LogbulananController::class, 'destroy']);
    // Route::get('logbulanan/listdata', [LogbulananController::class, 'listdata']);
    // Route::get('logbulanan/listdataserver', [LogbulananController::class, 'listdataserver'])->name('logbulanan.listdataserver');

    // Route::get('mhsprofile', [MhsprofileController::class, 'index'])->name('mhsprofile.index');
    // Route::get('mhsprofile/data', [MhsprofileController::class, 'data']);
    // Route::get('mhsprofile/getPoto', [MhsprofileController::class, 'getPoto'])->name('mhsprofile.getPoto');
    // Route::get('mhsprofile/uploadpoto', [MhsprofileController::class, 'uploadpoto'])->name('mhsprofile.uploadpoto');
    // Route::put('mhsprofile/prosesuploadpoto', [MhsprofileController::class, 'prosesuploadpoto']);
    // Route::put('mhsprofile/update', [MhsprofileController::class, 'update']);
    // Route::get('mhsprofile/formlokasi', [MhsprofileController::class, 'formlokasi']);
    // Route::put('mhsprofile/setlokasi', [MhsprofileController::class, 'setlokasi']);

    // Route::get('nilaifreeform', [NilaifreeformController::class, 'index']);
    // Route::get('nilaifreeform/nilaikonversi', [NilaifreeformController::class, 'nilaikonversi']);
    // Route::get('nilaifreeform/freeform', [NilaifreeformController::class, 'freeform']);
    // tugas akhir
    // Route::get('tugasakhir', [TugasakhirController::class, 'index']);
    // Route::get('tugasakhir/listdata', [TugasakhirController::class, 'listdata']);
    // Route::get('tugasakhir/listdataserver', [TugasakhirController::class, 'listdataserver'])->name('tugasakhir.listdataserver');
    // Route::get('tugasakhir/tambah', [TugasakhirController::class, 'tambah']);
    // Route::put('tugasakhir/insert', [TugasakhirController::class, 'insert']);
    // Route::get('tugasakhir/edit/{id_tugasakhir}', [TugasakhirController::class, 'edit']);
    // Route::put('tugasakhir/update', [TugasakhirController::class, 'update']);
    // Route::put('tugasakhir/destroy', [TugasakhirController::class, 'destroy']);
});
