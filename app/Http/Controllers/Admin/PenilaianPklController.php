<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenilaianPkl;
use Illuminate\Http\Request;

class PenilaianPklController extends Controller
{
    public function index(Request $request)
    {
        $query = PenilaianPkl::with([
            'penempatan.pengajuan.siswa',
            'penempatan.pengajuan.perusahaan',
        ]);

        // Pencarian nama siswa, NISN, atau perusahaan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('penempatan.pengajuan', function ($q) use ($search) {
                $q->whereHas('siswa', function ($siswa) use ($search) {
                    $siswa->where('nama', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%");
                })->orWhereHas('perusahaan', function ($perusahaan) use ($search) {
                    $perusahaan->where(
                        'nama_perusahaan',
                        'like',
                        "%{$search}%"
                    );
                });
            });
        }

        $penilaians = $query->latest()->paginate(10)->withQueryString();

        return view('admin.penilaian-pkl.index', compact('penilaians'));
    }

    public function show($id)
    {
        $penilaian = PenilaianPkl::with([
            'penempatan.pengajuan.siswa',
            'penempatan.pengajuan.perusahaan',
            'detailEvaluasi',
            'detailNilai',
        ])->findOrFail($id);

        return view('admin.penilaian-pkl.show', compact('penilaian'));
    }
}
