<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung seluruh siswa
        $totalSiswa = Siswa::count();

        // Menghitung siswa yang sudah registrasi
        $totalSiswaRegistrasi = Siswa::whereNotNull('user_id')->count();

        // Menghitung jumlah akun guru
        $totalGuru = User::where('role', 'guru')->count();

        // Menghitung jumlah akun admin
        $totalAdmin = User::where('role', 'admin')->count();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalSiswaRegistrasi',
            'totalGuru',
            'totalAdmin'
        ));
    }
}
