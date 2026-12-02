<?php

namespace App\Http\Controllers;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect('/login');
        }

        $guru = $user->guru;

        $stats = [
            'jumlah_siswa' => $guru ? $guru->siswas()->count() : 0,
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

        $students = $guru
            ? $guru->siswas()->get()->map(function ($siswa) {
                return [
                    'name' => $siswa->nama,
                    'class' => $siswa->kelas,
                    'nisn' => $siswa->nisn,
                    'company' => '-',
                ];
            })->toArray()
            : [];

        return view('guru.dashboard', compact(
            'stats',
            'notifications',
            'students'
        ));
    }
}