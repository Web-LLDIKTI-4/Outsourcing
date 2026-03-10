<?php
use Illuminate\Support\Facades\Route;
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
use App\Http\Controllers\LoginController;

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

    // Kehadiran
    Route::get('kehadiran', [LogKehadiranController::class, 'index'])->name('kehadiran.index');
    Route::get('kehadiran/listdata', [LogKehadiranController::class, 'listdata'])->name('kehadiran.listdata');
    Route::get('kehadiran/listdataserver', [LogKehadiranController::class, 'listdataserver'])->name('kehadiran.listdataserver');
    Route::get('kehadiran/indexspv', [LogKehadiranController::class, 'indexspv'])->name('kehadiran.indexspv');
    Route::get('kehadiran/listdataspv', [LogKehadiranController::class, 'listdataspv'])->name('kehadiran.listdataspv');
    Route::get('kehadiran/listdataserverspv', [LogKehadiranController::class, 'listdataserverspv'])->name('kehadiran.listdataserverspv');
    Route::get('kehadiran/export', [LogKehadiranController::class, 'export'])->name('kehadiran.export');

    // Log Harian
    Route::get('log-harian', [LogHarianController::class, 'index'])->name('log-harian.index');
    Route::get('log-harian/listdata', [LogHarianController::class, 'listdata'])->name('log-harian.listdata');
    Route::get('log-harian/listdataserver', [LogHarianController::class, 'listdataserver'])->name('log-harian.listdataserver');
    Route::get('log-harian/show/{id}', [LogHarianController::class, 'show'])->name('log-harian.show');
    Route::get('log-harian/showserver/{id}', [LogHarianController::class, 'showserver'])->name('log-harian.showserver');
    Route::get('log-harian/export/{id?}', [LogHarianController::class, 'export'])->name('log-harian.export');

    // Log Bulanan
    Route::get('laporan-bulanan', [LaporanBulananController::class, 'index'])->name('laporan-bulanan.index');
    Route::get('laporan-bulanan/listdata', [LaporanBulananController::class, 'listdata'])->name('laporan-bulanan.listdata');
    Route::get('laporan-bulanan/listdataserver', [LaporanBulananController::class, 'listdataserver'])->name('laporan-bulanan.listdataserver');

    // Setting
    Route::get('setting', [SettingController::class, 'index'])->name('setting.index');
    Route::put('setting/update', [SettingController::class, 'update'])->name('setting.update');

    // Logout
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
    Route::delete('laporan-bulanan/destroy/{id}', [LaporanBulananController::class, 'destroy'])->name('laporan-bulanan.destroy');
});

Route::middleware(['auth', 'role:pegawai,supervisor'])->group(function () {
    Route::get('kehadiran/add', [LogKehadiranController::class, 'add'])->name('kehadiran.add');
    Route::post('kehadiran/store', [LogKehadiranController::class, 'store'])->name('kehadiran.store');
    Route::get('kehadiran/addizin', [LogKehadiranController::class, 'addizin'])->name('kehadiran.addizin');
    Route::post('kehadiran/storeizin', [LogKehadiranController::class, 'storeizin'])->name('kehadiran.storeizin');
});

Route::middleware(['auth', 'role:pegawai'])->group(function () {
    Route::get('log-harian/add', [LogHarianController::class, 'add'])->name('log-harian.add');
    Route::post('log-harian/store', [LogHarianController::class, 'store'])->name('log-harian.store');
    Route::get('log-harian/edit/{id}', [LogHarianController::class, 'edit'])->name('log-harian.edit');
    Route::put('log-harian/update/{id}', [LogHarianController::class, 'update'])->name('log-harian.update');
    Route::delete('log-harian/destroy/{id}', [LogHarianController::class, 'destroy'])->name('log-harian.destroy');
});
