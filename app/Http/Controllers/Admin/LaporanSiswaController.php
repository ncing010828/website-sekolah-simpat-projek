<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenempatanPkl;
use Illuminate\Http\Request;

class LaporanSiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = PenempatanPkl::with([
            'pengajuan.siswa',
            'pengajuan.perusahaan',
        ])->whereHas('pengajuan', function ($q) {
            $q->where('status', 'approved');
        });

        // Pencarian nama atau NISN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('pengajuan.siswa', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan perusahaan
        if ($request->filled('perusahaan')) {
            $query->whereHas('pengajuan', function ($q) use ($request) {
                $q->where('perusahaan_id', $request->perusahaan);
            });
        }

        // Filter berdasarkan status penempatan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalSiswa = PenempatanPkl::whereHas('pengajuan', function ($q) {
            $q->where('status', 'approved');
        })->count();

        $totalAktif = PenempatanPkl::where('status', 'aktif')->count();

        $totalSelesai = PenempatanPkl::where('status', 'selesai')->count();

        return view('admin.laporan-siswa.index', compact(
            'laporans',
            'totalSiswa',
            'totalAktif',
            'totalSelesai'
        ));
    }

    public function show($id)
    {
        $penempatan = PenempatanPkl::with([
            'pengajuan.siswa',
            'pengajuan.perusahaan',
            'jurnalHarians.berkas',
        ])->findOrFail($id);

        $jurnals = $penempatan->jurnalHarians()
            ->with('berkas')
            ->orderByDesc('tanggal')
            ->get();

        $totalJurnal = $jurnals->count();

        $totalKomentar = $jurnals->filter(function ($jurnal) {
            return !empty($jurnal->catatan_guru);
        })->count();

        return view('admin.laporan-siswa.show', compact(
            'penempatan',
            'jurnals',
            'totalJurnal',
            'totalKomentar'
        ));
    }
}
