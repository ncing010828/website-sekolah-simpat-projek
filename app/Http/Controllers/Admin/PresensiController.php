<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PresensiPkl;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $query = PresensiPkl::with([
            'penempatan.pengajuan.siswa',
            'penempatan.pengajuan.perusahaan',
        ]);

        // Pencarian nama siswa atau NISN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas(
                'penempatan.pengajuan.siswa',
                function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('nisn', 'like', "%{$search}%");
                }
            );
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Ringkasan jumlah presensi
        $ringkasan = [
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'izin' => (clone $query)->where('status', 'izin')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'libur' => (clone $query)->where('status', 'libur')->count(),
        ];

        // Data presensi dengan pagination
        $presensis = $query
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_masuk')
            ->paginate(10)
            ->withQueryString();

        return view('admin.presensi.index', compact(
            'presensis',
            'ringkasan'
        ));
    }

    // Menampilkan detail presensi
    public function show($id)
    {
        $presensi = PresensiPkl::with([
            'penempatan.pengajuan.siswa',
            'penempatan.pengajuan.perusahaan',
        ])->findOrFail($id);

        return view('admin.presensi.show', compact('presensi'));
    }
}
