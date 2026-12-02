<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanPerusahaanController extends Controller
{
    public function create()
    {
        $daftarJurusan = [
            'Teknik Pemesinan (TPM)',
            'Teknik Pengelasan (TL)',
            'Teknik Kendaraan Ringan Otomotif (TKRO)',
            'Teknik Bodi Otomotif (TPBO)',
            'Rekayasa Perangkat Lunak (RPL)',
            'Teknik Komputer dan Jaringan (TKJ)',
            'Desain Komunikasi Visual (DKV)',
            'Teknik Mekatronika (MKT)',
            'Agribisnis Tanaman Pangan dan Hortikultura (ATPH)',
            'Agribisnis Pengolahan Hasil Pertanian (APHP)',
        ];

        return view('siswa.pengajuan-perusahaan.create', compact('daftarJurusan'));
    }

    public function store(Request $request)
    {
        $daftarJurusan = [
            'Teknik Pemesinan (TPM)',
            'Teknik Pengelasan (TL)',
            'Teknik Kendaraan Ringan Otomotif (TKRO)',
            'Teknik Bodi Otomotif (TPBO)',
            'Rekayasa Perangkat Lunak (RPL)',
            'Teknik Komputer dan Jaringan (TKJ)',
            'Desain Komunikasi Visual (DKV)',
            'Teknik Mekatronika (MKT)',
            'Agribisnis Tanaman Pangan dan Hortikultura (ATPH)',
            'Agribisnis Pengolahan Hasil Pertanian (APHP)',
        ];

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bidang_usaha' => 'required|string|max:100',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
            'jurusan_tersedia' => 'required|array|min:1',
            'jurusan_tersedia.*' => 'required|string|in:' . implode(',', $daftarJurusan),
        ]);

        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return back()->withInput()
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        $logoPath = $request->file('logo')
            ->store('logo-perusahaan/pengajuan', 'public');

        PengajuanPerusahaan::create([
            'siswa_id' => $siswa->id,
            'nama_perusahaan' => $validated['nama_perusahaan'],
            'logo' => $logoPath,
            'bidang_usaha' => $validated['bidang_usaha'],
            'alamat' => $validated['alamat'],
            'kota' => $validated['kota'],
            'no_telepon' => $validated['no_telepon'],
            'email' => $validated['email'] ?? null,
            'website' => $validated['website'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'jurusan_tersedia' => $validated['jurusan_tersedia'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('siswa.perusahaan.index')
            ->with('success', 'Pengajuan perusahaan berhasil dikirim. Silakan tunggu pemeriksaan Admin.');
    }
}
