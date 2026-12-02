<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPkl;
use App\Models\PenempatanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanPklController extends Controller
{
    // Menampilkan daftar pengajuan PKL
    public function index(Request $request)
    {
        $query = PengajuanPkl::with([
            'siswa',
            'perusahaan',
            'penempatan'
        ]);

        // Pencarian nama siswa, NISN, atau perusahaan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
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

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.pengajuan-pkl.index',
            compact('pengajuans')
        );
    }

    // Menampilkan detail pengajuan PKL
    public function show(PengajuanPkl $pengajuanPkl)
    {
        $pengajuanPkl->load([
            'siswa.user',
            'perusahaan',
            'penempatan'
        ]);

        return view('admin.pengajuan-pkl.show', [
            'pengajuan' => $pengajuanPkl
        ]);
    }

    // Menyetujui pengajuan PKL
    public function approve(PengajuanPkl $pengajuanPkl)
    {
        try {
            DB::transaction(function () use ($pengajuanPkl) {

                $pengajuan = PengajuanPkl::whereKey($pengajuanPkl->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!in_array($pengajuan->status, ['pending', 'revisi'])) {
                    throw new \Exception(
                        'Pengajuan ini sudah diproses.'
                    );
                }

                // Memastikan siswa tidak memiliki pengajuan aktif lainnya
                $pengajuanLain = PengajuanPkl::where(
                    'siswa_id',
                    $pengajuan->siswa_id
                )
                    ->where('id', '!=', $pengajuan->id)
                    ->whereIn('status', [
                        'pending',
                        'approved',
                        'revisi'
                    ])
                    ->exists();

                if ($pengajuanLain) {
                    throw new \Exception(
                        'Siswa masih memiliki pengajuan PKL lain yang aktif.'
                    );
                }

                // Membuat penempatan PKL jika belum tersedia
                if (!$pengajuan->penempatan()->exists()) {
                    PenempatanPkl::create([
                        'pengajuan_id' => $pengajuan->id,
                        'nama_pembimbing_industri' =>
                            $pengajuan->nama_pembimbing_industri,
                        'no_hp_pembimbing' =>
                            $pengajuan->no_hp_pembimbing,
                        'status' => 'aktif',
                    ]);
                }

                $pengajuan->update([
                    'status' => 'approved',
                    'catatan_admin' => null,
                ]);
            });

            return redirect()
                ->route('admin.pengajuan-pkl.index')
                ->with(
                    'success',
                    'Pengajuan PKL berhasil disetujui dan penempatan berhasil dibuat.'
                );

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Menolak pengajuan PKL
    public function reject(
        Request $request,
        PengajuanPkl $pengajuanPkl
    ) {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ]);

        if ($pengajuanPkl->status !== 'pending') {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses.'
            );
        }

        $pengajuanPkl->update([
            'status' => 'rejected',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('admin.pengajuan-pkl.index')
            ->with(
                'success',
                'Pengajuan PKL berhasil ditolak.'
            );
    }

    // Meminta siswa memperbaiki pengajuan
    public function requestRevision(
        Request $request,
        PengajuanPkl $pengajuanPkl
    ) {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ]);

        if ($pengajuanPkl->status !== 'pending') {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses.'
            );
        }

        $pengajuanPkl->update([
            'status' => 'revisi',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('admin.pengajuan-pkl.index')
            ->with(
                'success',
                'Pengajuan PKL berhasil dikembalikan untuk revisi.'
            );
    }
}
