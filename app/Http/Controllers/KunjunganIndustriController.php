<?php

namespace App\Http\Controllers;

use App\Models\KunjunganIndustri;
use App\Models\Siswa;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class KunjunganIndustriController extends Controller
{
    /**
     * Mengambil siswa yang dibimbing oleh guru yang sedang login.
     */
    private function siswaBimbingan()
    {
        return Siswa::whereHas('gurus', function ($query) {
            $query->where('gurus.user_id', auth()->id());
        })->with('pengajuanPkls.perusahaan');
    }

    /**
     * Mengambil perusahaan dari pengajuan PKL siswa bimbingan.
     */
    private function perusahaanBimbingan()
    {
        return $this->siswaBimbingan()
            ->get()
            ->flatMap(function ($siswa) {
                return $siswa->pengajuanPkls
                    ->pluck('perusahaan');
            })
            ->filter()
            ->unique('id')
            ->values();
    }

    public function index()
    {
        $dataKunjungan = KunjunganIndustri::latest()->paginate(10);

        $perusahaanBimbingan = $this->perusahaanBimbingan();

        return view('guru.kunjungan-industri', compact(
            'dataKunjungan',
            'perusahaanBimbingan'
        ));
    }

    public function store(Request $request)
    {
        $perusahaanBimbingan = $this->perusahaanBimbingan();

        $request->validate([
            'perusahaan' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($perusahaanBimbingan) {
                    if (!$perusahaanBimbingan->contains('nama_perusahaan', $value)) {
                        $fail('Perusahaan tidak termasuk perusahaan siswa bimbingan Anda.');
                    }
                },
            ],
            'tanggal_kunjungan' => 'required|date',
            'waktu_kunjungan' => 'required',
            'status' => 'required|in:Belum Dilaksanakan,Selesai',
            'catatan' => 'nullable|string',
            'dokumentasi' => 'nullable|array|max:3',
            'dokumentasi.*' => 'nullable|image|max:2048',
        ]);

        // Cari perusahaan yang dipilih.
        $perusahaan = $perusahaanBimbingan
            ->firstWhere('nama_perusahaan', $request->perusahaan);

        if (!$perusahaan) {
            return back()->withInput()->withErrors([
                'perusahaan' => 'Perusahaan tidak ditemukan.'
            ]);
        }

        // Ambil siswa bimbingan yang PKL di perusahaan tersebut.
        $siswaPerusahaan = $this->siswaBimbingan()
            ->whereHas('pengajuanPkls', function ($query) use ($perusahaan) {
                $query->where('perusahaan_id', $perusahaan->id);
            })
            ->get();

        // Ambil kelas siswa secara otomatis.
        $kelas = $siswaPerusahaan
            ->pluck('kelas')
            ->filter()
            ->unique()
            ->implode(', ');

        // Upload dokumentasi jika ada.
        $files = [];

        if ($request->hasFile('dokumentasi')) {
            foreach ($request->file('dokumentasi') as $file) {
                $files[] = $file->store('kunjungan-industri', 'public');
            }
        }

        KunjunganIndustri::create([
            'guru_pembimbing' => auth()->user()->name,
            'perusahaan' => $perusahaan->nama_perusahaan,
            'kelas' => $kelas,
            'peserta' => $siswaPerusahaan->count(),
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'waktu_kunjungan' => $request->waktu_kunjungan,
            'status' => $request->status,
            'catatan' => $request->catatan,
            'dokumentasi' => $files,
        ]);

        return redirect()
            ->route('guru.kunjungan-industri')
            ->with('success', 'Jadwal kunjungan berhasil disimpan.');
    }

    public function show(KunjunganIndustri $kunjunganIndustri)
    {
        return view(
            'guru.kunjungan-industri-detail',
            compact('kunjunganIndustri')
        );
    }

    public function edit(KunjunganIndustri $kunjunganIndustri)
    {
        return view(
            'guru.kunjungan-industri-edit',
            compact('kunjunganIndustri')
        );
    }

    public function update(Request $request, KunjunganIndustri $kunjunganIndustri)
    {
        $request->validate([
            'tanggal_kunjungan' => 'required|date',
            'waktu_kunjungan' => 'required',
            'status' => 'required|in:Belum Dilaksanakan,Selesai',
            'catatan' => 'nullable|string',
            'dokumentasi' => 'nullable|array',
            'dokumentasi.*' => 'nullable|image|max:2048',
        ]);

        $files = $kunjunganIndustri->dokumentasi ?? [];

        if ($request->hasFile('dokumentasi')) {
            foreach ($request->file('dokumentasi') as $file) {
                $files[] = $file->store('kunjungan-industri', 'public');
            }
        }

        if (count($files) > 3) {
            return back()
                ->withInput()
                ->withErrors([
                    'dokumentasi' => 'Dokumentasi maksimal 3 foto.'
                ]);
        }

        $kunjunganIndustri->update([
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'waktu_kunjungan' => $request->waktu_kunjungan,
            'status' => $request->status,
            'catatan' => $request->catatan,
            'dokumentasi' => $files,
        ]);

        return redirect()
            ->route('guru.kunjungan-industri.detail', $kunjunganIndustri->id)
            ->with('success', 'Jadwal kunjungan berhasil diperbarui.');
    }
}
