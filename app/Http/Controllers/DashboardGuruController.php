<?php

namespace App\Http\Controllers;

use App\Models\JurnalHarian;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect('/login');
        }

        $guru = $user->guru;

        // Ambil ID siswa yang dibimbing guru
        $studentIds = $guru
            ? $guru->siswas()->pluck('siswas.id')
            : collect();

        // Hitung jurnal dengan status menunggu
        $jurnalPerluDitinjau = $studentIds->isNotEmpty()
            ? JurnalHarian::where('status', 'menunggu')
                ->whereHas('penempatan.pengajuan', function ($query) use ($studentIds) {
                    $query->whereIn('siswa_id', $studentIds);
                })
                ->count()
            : 0;

        // Statistik dashboard
        $stats = [
            'jumlah_siswa' => $studentIds->count(),
            'jurnal_perlu_ditinjau' => $jurnalPerluDitinjau,
        ];

        // Ambil notifikasi dari database
        $notifications = $user->notifikasis()
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($notification) {
                return [
                    'title' => $notification->judul,
                    'desc' => $notification->pesan,
                    'time' => $notification->created_at
                        ? $notification->created_at->diffForHumans()
                        : '-',
                    'url' => $notification->link ?: '#',
                ];
            })
            ->toArray();

        // Ambil daftar siswa beserta data pengajuan dan perusahaan
        $students = $guru
            ? $guru->siswas()
                ->with([
                    'pengajuanPkls.perusahaan',
                ])
                ->get()
                ->map(function ($siswa) {
                    $pengajuan = $siswa->pengajuanPkls
                        ->sortByDesc('created_at')
                        ->first();

                    return [
                        'name' => $siswa->nama,
                        'class' => $siswa->kelas,
                        'nisn' => $siswa->nisn,
                        'company' => $pengajuan?->perusahaan?->nama_perusahaan ?? '-',
                    ];
                })
                ->toArray()
            : [];

        return view('guru.dashboard', compact(
            'stats',
            'notifications',
            'students'
        ));
    }
}
