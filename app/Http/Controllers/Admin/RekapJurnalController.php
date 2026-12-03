<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JurnalHarian;
use Illuminate\Http\Request;

class RekapJurnalController extends Controller
{
    public function index(Request $request)
    {
        $query = JurnalHarian::with([
            'penempatan.pengajuan.siswa',
            'penempatan.pengajuan.perusahaan',
            'berkas',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('penempatan.pengajuan.siswa', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $jurnals = $query->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        $totalJurnal = JurnalHarian::count();

        $totalKomentar = JurnalHarian::whereNotNull('catatan_guru')
            ->where('catatan_guru', '!=', '')
            ->count();

        return view('admin.rekap-jurnal.index', compact(
            'jurnals',
            'totalJurnal',
            'totalKomentar'
        ));
    }

    public function show($id)
    {
        $jurnal = JurnalHarian::with([
            'penempatan.pengajuan.siswa',
            'penempatan.pengajuan.perusahaan',
            'berkas',
        ])->findOrFail($id);

        return view('admin.rekap-jurnal.show', compact('jurnal'));
    }
}
