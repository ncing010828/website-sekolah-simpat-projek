<?php

use Illuminate\Support\Facades\Route;

// Controller umum
use App\Http\Controllers\LandingController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\DashboardGuruController;
use App\Http\Controllers\SiswaBimbinganController;
use App\Http\Controllers\DetailSiswaController;
use App\Http\Controllers\KunjunganIndustriController;

// Controller Auth
use App\Http\Controllers\Auth\RegistrasiSiswaController;
use App\Http\Controllers\Auth\LoginController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\PerusahaanController;
use App\Http\Controllers\Admin\PengajuanPerusahaanController;
use App\Http\Controllers\Admin\PengajuanPklController as AdminPengajuanPklController;

// Controller Siswa
use App\Http\Controllers\Siswa\PerusahaanController as SiswaPerusahaanController;
use App\Http\Controllers\Siswa\PengajuanPerusahaanController as SiswaPengajuanPerusahaanController;
use App\Http\Controllers\Siswa\PengajuanPklController;


// ==============================
// LANDING PAGE
// ==============================

Route::get('/', [LandingController::class, 'index']);

Route::post('/testimonials', [TestimonialController::class, 'store'])
    ->name('testimonials.store');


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
// PERUSAHAAN MITRA ADMIN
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
// DASHBOARD GURU
// ==============================

Route::get('/guru/dashboard', [DashboardGuruController::class, 'index'])
    ->name('guru.dashboard');


// ==============================
// SISWA BIMBINGAN
// ==============================

Route::get('/guru/siswa-bimbingan', [SiswaBimbinganController::class, 'index'])
    ->name('guru.siswa-bimbingan');

Route::get('/guru/detail-siswa/{id}', [DetailSiswaController::class, 'index'])
    ->name('guru.detail-siswa');


// ==============================
// JURNAL HARIAN GURU
// ==============================

Route::view('/guru/jurnal-harian', 'guru.jurnal-harian')
    ->name('guru.jurnal-harian');


// ==============================
// KUNJUNGAN INDUSTRI
// ==============================

Route::get('/guru/kunjungan-industri', [KunjunganIndustriController::class, 'index'])
    ->name('guru.kunjungan-industri');

Route::post('/guru/kunjungan-industri', [KunjunganIndustriController::class, 'store'])
    ->name('guru.kunjungan-industri.store');

Route::get('/guru/kunjungan-industri/{kunjunganIndustri}', [KunjunganIndustriController::class, 'show'])
    ->name('guru.kunjungan-industri.detail');

Route::get('/guru/kunjungan-industri/{kunjunganIndustri}/edit', [KunjunganIndustriController::class, 'edit'])
    ->name('guru.kunjungan-industri.edit');

Route::put('/guru/kunjungan-industri/{kunjunganIndustri}', [KunjunganIndustriController::class, 'update'])
    ->name('guru.kunjungan-industri.update');


// ==============================
// HALAMAN GURU LAINNYA
// ==============================

Route::get('/guru/penilaian', function () {
    return view('guru.penilaian');
})->name('guru.penilaian');

Route::get('/guru/notifikasi', function () {
    return view('guru.notifikasi');
})->name('guru.notifikasi');

Route::get('/guru/profil', function () {
    return view('guru.profil');
})->name('guru.profil');


// ==============================
// DASHBOARD DAN FITUR SISWA
// ==============================

Route::middleware('auth')->group(function () {

    Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboard');
    })->name('siswa.dashboard');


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


    // RIWAYAT PENGAJUAN PKL

    Route::get('/siswa/pengajuan-pkl', [PengajuanPklController::class, 'index'])
        ->name('siswa.pengajuan-pkl.index');

    // EDIT PENGAJUAN PKL

    Route::get('/siswa/pengajuan-pkl/{pengajuanPkl}/edit', [PengajuanPklController::class, 'edit'])
        ->name('siswa.pengajuan-pkl.edit');

    Route::put('/siswa/pengajuan-pkl/{pengajuanPkl}', [PengajuanPklController::class, 'update'])
        ->name('siswa.pengajuan-pkl.update');

    // DETAIL PENGAJUAN PKL

    Route::get('/siswa/pengajuan-pkl/{pengajuanPkl}', [PengajuanPklController::class, 'show'])
        ->name('siswa.pengajuan-pkl.show');

    // FORMULIR PENGAJUAN PKL

    Route::get('/siswa/perusahaan/{perusahaan}/pengajuan-pkl', [PengajuanPklController::class, 'create'])
        ->name('siswa.pengajuan-pkl.create');

    Route::post('/siswa/perusahaan/{perusahaan}/pengajuan-pkl', [PengajuanPklController::class, 'store'])
        ->name('siswa.pengajuan-pkl.store');

});
