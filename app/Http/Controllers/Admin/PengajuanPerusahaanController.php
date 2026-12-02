<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPerusahaan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengajuanPerusahaanController extends Controller
{
    // Menampilkan daftar pengajuan perusahaan
    public function index(Request $request)
    {
        $query = PengajuanPerusahaan::with('siswa');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_perusahaan', 'like', '%' . $request->search . '%')
                    ->orWhere('bidang_usaha', 'like', '%' . $request->search . '%')
                    ->orWhereHas('siswa', function ($siswa) use ($request) {
                        $siswa->where('nama', 'like', '%' . $request->search . '%');
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengajuan-perusahaan.index', compact('pengajuans'));
    }

    // Menampilkan detail pengajuan
    public function show(PengajuanPerusahaan $pengajuanPerusahaan)
    {
        $pengajuanPerusahaan->load('siswa');

        return view('admin.pengajuan-perusahaan.show', [
            'pengajuan' => $pengajuanPerusahaan,
        ]);
    }

    // Menyetujui pengajuan perusahaan
    public function approve(PengajuanPerusahaan $pengajuanPerusahaan)
    {
        if ($pengajuanPerusahaan->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        DB::transaction(function () use ($pengajuanPerusahaan) {

            // Menyalin logo ke folder perusahaan mitra
            $logoPath = null;

            if (
                $pengajuanPerusahaan->logo &&
                Storage::disk('public')->exists($pengajuanPerusahaan->logo)
            ) {
                $namaFile = basename($pengajuanPerusahaan->logo);

                $logoPath = 'logo-perusahaan/mitra/' . $namaFile;

                Storage::disk('public')->copy(
                    $pengajuanPerusahaan->logo,
                    $logoPath
                );
            }

            // Memindahkan informasi pengajuan ke data perusahaan resmi
            $perusahaan = Perusahaan::create([
                'nama_perusahaan' => $pengajuanPerusahaan->nama_perusahaan,
                'logo' => $logoPath,
                'bidang_usaha' => $pengajuanPerusahaan->bidang_usaha,
                'alamat' => $pengajuanPerusahaan->alamat,
                'kota' => $pengajuanPerusahaan->kota,
                'no_telepon' => $pengajuanPerusahaan->no_telepon,
                'email' => $pengajuanPerusahaan->email,
                'website' => $pengajuanPerusahaan->website,
                'deskripsi' => $pengajuanPerusahaan->deskripsi,
                'jurusan_tersedia' => $pengajuanPerusahaan->jurusan_tersedia ?? [],
                'status' => 'aktif',
            ]);

            // Mengubah status pengajuan
            $pengajuanPerusahaan->update([
                'status' => 'approved',
                'perusahaan_id' => $perusahaan->id,
            ]);
        });

        return redirect()
            ->route('admin.pengajuan-perusahaan.index')
            ->with('success', 'Pengajuan disetujui dan perusahaan berhasil ditambahkan.');
    }

    // Menolak pengajuan perusahaan
    public function reject(Request $request, PengajuanPerusahaan $pengajuanPerusahaan)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ]);

        if ($pengajuanPerusahaan->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $pengajuanPerusahaan->update([
            'status' => 'rejected',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('admin.pengajuan-perusahaan.index')
            ->with('success', 'Pengajuan perusahaan berhasil ditolak.');
    }
}
