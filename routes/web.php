
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegistrasiSiswaController;
use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\PerusahaanController;
use App\Http\Controllers\Admin\PengajuanPerusahaanController;
use App\Http\Controllers\Admin\PengajuanPklController as AdminPengajuanPklController;
use App\Http\Controllers\Admin\PresensiController as AdminPresensiController;
use App\Http\Controllers\Admin\LaporanSiswaController;
use App\Http\Controllers\Admin\RekapJurnalController;
use App\Http\Controllers\Admin\PenilaianPklController as AdminPenilaianPklController;

use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\PerusahaanController as SiswaPerusahaanController;
use App\Http\Controllers\Siswa\PengajuanPerusahaanController as SiswaPengajuanPerusahaanController;
use App\Http\Controllers\Siswa\PengajuanPklController;
use App\Http\Controllers\Siswa\JurnalHarianController;
use App\Http\Controllers\Siswa\PresensiController;
use App\Http\Controllers\Siswa\PenilaianPklController;


// ==============================
// HALAMAN UTAMA
// ==============================

Route::get('/', function () {
    return view('welcome');
});


// ==============================
// LOGIN
// ==============================

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.proses');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


// ==============================
// REGISTRASI SISWA
// ==============================

Route::get('/registrasi-siswa', function () {
    return view('auth.registrasi-siswa');
})->name('registrasi.siswa');

Route::post('/cek-nisn', [RegistrasiSiswaController::class, 'cekNisn'])
    ->name('registrasi.siswa.cek');

Route::post('/registrasi-siswa', [RegistrasiSiswaController::class, 'store'])
    ->name('registrasi.siswa.store');


// ==============================
// DASHBOARD ADMIN
// ==============================

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');


// ==============================
// DATA SISWA ADMIN
// ==============================

Route::get('/admin/siswa', [SiswaController::class, 'index'])
    ->name('admin.siswa.index');

Route::get('/admin/siswa/{id}', [SiswaController::class, 'show'])
    ->name('admin.siswa.show');


// ==============================
// DATA GURU ADMIN
// ==============================

Route::get('/admin/guru', [GuruController::class, 'index'])
    ->name('admin.guru.index');

Route::get('/admin/guru/tambah', [GuruController::class, 'create'])
    ->name('admin.guru.create');

Route::post('/admin/guru', [GuruController::class, 'store'])
    ->name('admin.guru.store');

Route::get('/admin/guru/{id}', [GuruController::class, 'show'])
    ->name('admin.guru.show');


// ==============================
// DATA PERUSAHAAN MITRA ADMIN
// ==============================

Route::resource(
    'admin/perusahaan',
    PerusahaanController::class
)->names('admin.perusahaan');


// ==============================
// PENGAJUAN PERUSAHAAN ADMIN
// ==============================

Route::get('/admin/pengajuan-perusahaan', [PengajuanPerusahaanController::class, 'index'])
    ->name('admin.pengajuan-perusahaan.index');

Route::get('/admin/pengajuan-perusahaan/{pengajuanPerusahaan}', [PengajuanPerusahaanController::class, 'show'])
    ->name('admin.pengajuan-perusahaan.show');

Route::post('/admin/pengajuan-perusahaan/{pengajuanPerusahaan}/approve', [PengajuanPerusahaanController::class, 'approve'])
    ->name('admin.pengajuan-perusahaan.approve');

Route::post('/admin/pengajuan-perusahaan/{pengajuanPerusahaan}/reject', [PengajuanPerusahaanController::class, 'reject'])
    ->name('admin.pengajuan-perusahaan.reject');


// ==============================
// PENGAJUAN PKL ADMIN
// ==============================

Route::get('/admin/pengajuan-pkl', [AdminPengajuanPklController::class, 'index'])
    ->name('admin.pengajuan-pkl.index');

Route::get('/admin/pengajuan-pkl/{pengajuanPkl}', [AdminPengajuanPklController::class, 'show'])
    ->name('admin.pengajuan-pkl.show');

Route::post('/admin/pengajuan-pkl/{pengajuanPkl}/approve', [AdminPengajuanPklController::class, 'approve'])
    ->name('admin.pengajuan-pkl.approve');

Route::post('/admin/pengajuan-pkl/{pengajuanPkl}/reject', [AdminPengajuanPklController::class, 'reject'])
    ->name('admin.pengajuan-pkl.reject');

Route::post('/admin/pengajuan-pkl/{pengajuanPkl}/revisi', [AdminPengajuanPklController::class, 'requestRevision'])
    ->name('admin.pengajuan-pkl.revisi');


// ==============================
// REKAP PRESENSI PKL ADMIN
// ==============================

Route::get('/admin/presensi', [AdminPresensiController::class, 'index'])
    ->name('admin.presensi.index');

Route::get('/admin/presensi/{id}', [AdminPresensiController::class, 'show'])
    ->name('admin.presensi.show');


// ==============================
// LAPORAN SISWA ADMIN
// ==============================

Route::get('/admin/laporan-siswa', [LaporanSiswaController::class, 'index'])
    ->name('admin.laporan-siswa.index');

Route::get('/admin/laporan-siswa/{id}', [LaporanSiswaController::class, 'show'])
    ->name('admin.laporan-siswa.show');


// ==============================
// REKAP JURNAL ADMIN
// ==============================

Route::get('/admin/rekap-jurnal', [RekapJurnalController::class, 'index'])
    ->name('admin.rekap-jurnal.index');

Route::get('/admin/rekap-jurnal/{id}', [RekapJurnalController::class, 'show'])
    ->name('admin.rekap-jurnal.show');


// ==============================
// REKAP PENILAIAN PKL ADMIN
// ==============================

Route::get('/admin/penilaian-pkl', [AdminPenilaianPklController::class, 'index'])
    ->name('admin.penilaian-pkl.index');

Route::get('/admin/penilaian-pkl/{id}', [AdminPenilaianPklController::class, 'show'])
    ->name('admin.penilaian-pkl.show');


// ==============================
// DASHBOARD GURU
// ==============================

Route::get('/guru/dashboard', function () {
    return 'Dashboard Guru SIMPATI';
})->name('guru.dashboard');


// ==============================
// ROUTE SISWA
// ==============================

Route::middleware('auth')->group(function () {

    // DASHBOARD SISWA

    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'index'])
        ->name('siswa.dashboard');


    // DAFTAR PERUSAHAAN MITRA

    Route::get('/siswa/perusahaan', [SiswaPerusahaanController::class, 'index'])
        ->name('siswa.perusahaan.index');

    Route::get('/siswa/perusahaan/{perusahaan}', [SiswaPerusahaanController::class, 'show'])
        ->name('siswa.perusahaan.show');


    // PENGAJUAN PERUSAHAAN SISWA

    Route::get('/siswa/pengajuan-perusahaan', [SiswaPengajuanPerusahaanController::class, 'create'])
        ->name('siswa.pengajuan-perusahaan.create');

    Route::post('/siswa/pengajuan-perusahaan', [SiswaPengajuanPerusahaanController::class, 'store'])
        ->name('siswa.pengajuan-perusahaan.store');


    // PENGAJUAN PKL SISWA

    Route::get('/siswa/pengajuan-pkl', [PengajuanPklController::class, 'index'])
        ->name('siswa.pengajuan-pkl.index');

    Route::get('/siswa/pengajuan-pkl/{pengajuanPkl}/edit', [PengajuanPklController::class, 'edit'])
        ->name('siswa.pengajuan-pkl.edit');

    Route::put('/siswa/pengajuan-pkl/{pengajuanPkl}', [PengajuanPklController::class, 'update'])
        ->name('siswa.pengajuan-pkl.update');

    Route::get('/siswa/pengajuan-pkl/{pengajuanPkl}', [PengajuanPklController::class, 'show'])
        ->name('siswa.pengajuan-pkl.show');

    Route::get('/siswa/perusahaan/{perusahaan}/pengajuan-pkl', [PengajuanPklController::class, 'create'])
        ->name('siswa.pengajuan-pkl.create');

    Route::post('/siswa/perusahaan/{perusahaan}/pengajuan-pkl', [PengajuanPklController::class, 'store'])
        ->name('siswa.pengajuan-pkl.store');


    // JURNAL HARIAN SISWA

    Route::get('/siswa/jurnal-harian', [JurnalHarianController::class, 'index'])
        ->name('siswa.jurnal.index');

    Route::get('/siswa/jurnal-harian/tambah', [JurnalHarianController::class, 'create'])
        ->name('siswa.jurnal.create');

    Route::post('/siswa/jurnal-harian', [JurnalHarianController::class, 'store'])
        ->name('siswa.jurnal.store');

    Route::get('/siswa/jurnal-harian/{jurnal}', [JurnalHarianController::class, 'show'])
        ->name('siswa.jurnal.show');

    Route::get('/siswa/jurnal-harian/{jurnal}/edit', [JurnalHarianController::class, 'edit'])
        ->name('siswa.jurnal.edit');

    Route::put('/siswa/jurnal-harian/{jurnal}', [JurnalHarianController::class, 'update'])
        ->name('siswa.jurnal.update');


    // PRESENSI PKL SISWA

    Route::get('/siswa/presensi', [PresensiController::class, 'index'])
        ->name('siswa.presensi.index');

    Route::post('/siswa/presensi', [PresensiController::class, 'store'])
        ->name('siswa.presensi.store');

    Route::post('/siswa/presensi/pulang', [PresensiController::class, 'pulang'])
        ->name('siswa.presensi.pulang');


    // PENILAIAN PKL SISWA

    Route::get('/siswa/penilaian-pkl', [PenilaianPklController::class, 'index'])
        ->name('siswa.penilaian.index');

    Route::post('/siswa/penilaian-pkl', [PenilaianPklController::class, 'store'])
        ->name('siswa.penilaian.store');

});
