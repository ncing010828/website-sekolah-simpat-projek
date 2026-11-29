<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $stats = [
            'jumlah_siswa' => 32,
            'jurnal_perlu_ditinjau' => 6,
        ];

        $notifications = [
            [
                'title' => 'Jurnal Harian Terbaru',
                'desc' => 'Siswa Nurul Aminah telah mengunggah jurnal harian terbaru. Silakan periksa aktivitas PKL siswa.',
                'time' => '25 Menit yang lalu',
                'url' => '/guru/jurnal-harian',
            ],
            [
                'title' => 'Data PKL Siswa Dilengkapi',
                'desc' => 'Siswa Nurul Aminah telah melengkapi data PKL dan informasi DUDI. Silakan periksa data PKL siswa.',
                'time' => '25 Menit yang lalu',
                'url' => '/guru/siswa-bimbingan',
            ],
            [
                'title' => 'Penilaian PKL Menunggu Verifikasi',
                'desc' => 'Siswa Ahmad Fauzi telah mengunggah nilai dari DUDI beserta bukti penilaian. Silakan lakukan verifikasi.',
                'time' => '25 Menit yang lalu',
                'url' => '/guru/penilaian',
            ],
        ];

        $students = [
            [
                'name' => 'Nurul Aminah',
                'class' => 'XII RPL',
                'nisn' => '0058291042',
                'company' => 'PT Aman Makmur',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'class' => 'XII RPL',
                'nisn' => '0081234567',
                'company' => 'CV. Digital Solusi',
            ],
            [
                'name' => 'Muhammad Rizky',
                'class' => 'XII TKJ',
                'nisn' => '0087654321',
                'company' => 'CV. Digital Solusi',
            ],
            [
                'name' => 'Muhammad Rizky',
                'class' => 'XII TKJ',
                'nisn' => '0087654321',
                'company' => 'CV. Digital Solusi',
            ],
            [
                'name' => 'Muhammad Rizky',
                'class' => 'XII TKJ',
                'nisn' => '0087654321',
                'company' => 'CV. Digital Solusi',
            ],
        ];

        return view('guru.dashboard', compact(
            'stats',
            'notifications',
            'students'
        ));
    }
}