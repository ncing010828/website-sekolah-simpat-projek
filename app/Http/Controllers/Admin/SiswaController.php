<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // MENAMPILKAN DAFTAR SISWA
    public function index(Request $request)
    {
        $query = Siswa::query();

        // Pencarian nama atau NISN
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('nisn', 'like', "%{$cari}%");
            });
        }

        // Filter kelas
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // Filter jurusan
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        $siswas = $query->orderBy('nama', 'asc')
                        ->paginate(10)
                        ->withQueryString();

        $daftarKelas = Siswa::select('kelas')
                            ->distinct()
                            ->orderBy('kelas')
                            ->pluck('kelas');

        $daftarJurusan = Siswa::whereNotNull('jurusan')
                            ->select('jurusan')
                            ->distinct()
                            ->orderBy('jurusan')
                            ->pluck('jurusan');

        return view('admin.siswa.index', compact(
            'siswas',
            'daftarKelas',
            'daftarJurusan'
        ));
    }

    // MENAMPILKAN DETAIL SISWA
    public function show($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);

        return view('admin.siswa.show', compact('siswa'));
    }
}
