<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    // Menampilkan daftar perusahaan mitra
    public function index(Request $request)
    {
        $query = Perusahaan::where('status', 'aktif');

        // Pencarian nama perusahaan atau bidang usaha
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_perusahaan', 'like', '%' . $request->search . '%')
                    ->orWhere('bidang_usaha', 'like', '%' . $request->search . '%')
                    ->orWhere('kota', 'like', '%' . $request->search . '%');
            });
        }

        $perusahaans = $query->latest()
            ->paginate(9)
            ->withQueryString();

        return view('siswa.perusahaan.index', compact('perusahaans'));
    }

    // Menampilkan detail perusahaan
    public function show(Perusahaan $perusahaan)
    {
        abort_unless($perusahaan->status === 'aktif', 404);

        return view('siswa.perusahaan.show', compact('perusahaan'));
    }
}
