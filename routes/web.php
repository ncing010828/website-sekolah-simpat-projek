<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\DashboardGuruController;
use App\Http\Controllers\Auth\RegistrasiSiswaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SiswaBimbinganController;
use App\Http\Controllers\DetailSiswaController;
use App\Http\Controllers\KunjunganIndustriController;

// LANDING PAGE
Route::get('/', [LandingController::class, 'index']);

// TESTIMONIAL
Route::post('/testimonials', [TestimonialController::class, 'store'])
    ->name('testimonials.store');

// LOGIN
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.proses');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// REGISTRASI SISWA
Route::get('/registrasi-siswa', function () {
    return view('auth.registrasi-siswa');
})->name('registrasi.siswa');

Route::post('/cek-nisn', [RegistrasiSiswaController::class, 'cekNisn'])
    ->name('registrasi.siswa.cek');

Route::post('/registrasi-siswa', [RegistrasiSiswaController::class, 'store'])
    ->name('registrasi.siswa.store');

// DASHBOARD ADMIN
Route::get('/admin/dashboard', function () {
    return 'Dashboard Admin SIMPATI';
})->name('admin.dashboard');

// DASHBOARD GURU
Route::get('/guru/dashboard', [DashboardGuruController::class, 'index'])
    ->name('guru.dashboard');

// DASHBOARD SISWA
Route::get('/siswa/dashboard', function () {
    return 'Dashboard Siswa SIMPATI';
})->name('siswa.dashboard');

// SISWA BIMBINGAN
Route::get('/guru/siswa-bimbingan', [SiswaBimbinganController::class, 'index'])
    ->name('guru.siswa-bimbingan');

// DETAIL SISWA
Route::get('/guru/detail-siswa/{id}', [DetailSiswaController::class, 'index'])
    ->name('guru.detail-siswa');

// JURNAL HARIAN
Route::view('/guru/jurnal-harian', 'guru.jurnal-harian')
    ->name('guru.jurnal-harian');

// KUNJUNGAN INDUSTRI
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

Route::get('/guru/penilaian', function () {
    return view('guru.penilaian');
})->name('guru.penilaian');

Route::get('/guru/notifikasi', function () {
    return view('guru.notifikasi');
})->name('guru.notifikasi');

Route::get('/guru/profil', function () {
    return view('guru.profil');
})->name('guru.profil');