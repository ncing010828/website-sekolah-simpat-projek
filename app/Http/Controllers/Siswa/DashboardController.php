<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data siswa yang sedang login
        $siswa = Siswa::where('user_id', auth()->id())->first();

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        // Mengambil pengajuan PKL terbaru
        $pengajuanTerbaru = $siswa->pengajuanPkls()
            ->with([
                'perusahaan',
                'penempatan',
            ])
            ->latest()
            ->first();

        // Mengambil penempatan PKL
        $penempatan = $pengajuanTerbaru?->penempatan;

        // Mengambil informasi Guru pembimbing aktif
        $guruPembimbing = null;

        if ($pengajuanTerbaru?->perusahaan) {
            $guruPembimbing = $pengajuanTerbaru->perusahaan
                ->pembimbingPerusahaans()
                ->where('status', 'aktif')
                ->with('guru')
                ->latest('tanggal_mulai')
                ->first();
        }

        // Ringkasan jurnal
        $totalJurnal = 0;
        $jurnalTerbaru = collect();

        if ($penempatan) {
            $totalJurnal = $penempatan->jurnalHarians()->count();

            $jurnalTerbaru = $penempatan->jurnalHarians()
                ->with('berkas')
                ->latest('tanggal')
                ->take(5)
                ->get();
        }

        return view('siswa.dashboard', compact(
            'siswa',
            'pengajuanTerbaru',
            'penempatan',
            'guruPembimbing',
            'totalJurnal',
            'jurnalTerbaru'
        ));
    }
}
