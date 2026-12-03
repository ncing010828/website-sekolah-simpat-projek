<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PenempatanPkl;
use App\Models\PenilaianPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenilaianPklController extends Controller
{
    private function kodeEvaluasi(): array
    {
        return [
            'A1', 'A2', 'A3', 'A4', 'A5', 'A6',
            'B1', 'B2', 'B3', 'B4',
            'C1', 'C2', 'C3', 'C4',
            'D1', 'D2', 'D3', 'D4',
            'E1', 'E2', 'E3',
        ];
    }

    /**
     * Kode menggunakan underscore untuk kebutuhan
     * validasi Laravel. Contoh: 1_1, 1_2.
     */
    private function kodeNilai(): array
    {
        return [
            '1_1', '1_2', '1_3', '1_4', '1_5', '1_6',
            '2_1', '2_2', '2_3', '2_4', '2_5',
            '2_6', '2_7', '2_8', '2_9',
            '3_1', '3_2', '3_3',
        ];
    }

    /**
     * Mengambil penempatan PKL milik siswa yang sedang login.
     */
    private function penempatanSiswa()
    {
        return PenempatanPkl::with([
            'pengajuan.siswa',
            'pengajuan.perusahaan',
            'penilaian.detailEvaluasi',
            'penilaian.detailNilai',
        ])
        ->whereHas('pengajuan.siswa', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->where('status', 'aktif')
        ->latest()
        ->firstOrFail();
    }

    /**
     * Menampilkan halaman penilaian.
     */
    public function index()
    {
        $penempatan = $this->penempatanSiswa();

        $penilaian = $penempatan->penilaian;

        // Kode evaluasi tetap menggunakan A1, A2, dan seterusnya.
        $evaluasi = $penilaian
            ? $penilaian->detailEvaluasi
                ->pluck('nilai', 'kode_indikator')
                ->toArray()
            : [];

        // Kode database tetap 1.1, 1.2, dan seterusnya.
        $nilai = $penilaian
            ? $penilaian->detailNilai
                ->pluck('nilai', 'kode_indikator')
                ->toArray()
            : [];

        return view('siswa.penilaian.index', compact(
            'penempatan',
            'penilaian',
            'evaluasi',
            'nilai'
        ));
    }

    /**
     * Menyimpan atau memperbarui penilaian PKL.
     */
    public function store(Request $request)
    {
        $penempatan = $this->penempatanSiswa();

        // Validasi 21 indikator evaluasi.
        $evaluasiRules = [];

        foreach ($this->kodeEvaluasi() as $kode) {
            $evaluasiRules["evaluasi.$kode"] =
                'required|integer|min:1|max:5';
        }

        // Validasi 18 indikator nilai.
        // Menggunakan underscore agar tidak bentrok
        // dengan format validasi Laravel.
        $nilaiRules = [];

        foreach ($this->kodeNilai() as $kode) {
            $nilaiRules["nilai.$kode"] =
                'required|integer|min:0|max:100';
        }

        $validated = $request->validate(array_merge(
            $evaluasiRules,
            $nilaiRules,
            [
                'sakit' => 'required|integer|min:0',
                'izin' => 'required|integer|min:0',
                'tanpa_keterangan' => 'required|integer|min:0',
            ]
        ));

        $evaluasiInput = $request->input('evaluasi', []);
        $nilaiInput = $request->input('nilai', []);

        // Pastikan kode indikator yang dikirim sesuai daftar.
        if (
            array_diff(array_keys($evaluasiInput), $this->kodeEvaluasi()) ||
            array_diff(array_keys($nilaiInput), $this->kodeNilai())
        ) {
            throw ValidationException::withMessages([
                'evaluasi' => 'Terdapat indikator penilaian yang tidak valid.',
            ]);
        }

        DB::transaction(function () use (
            $penempatan,
            $evaluasiInput,
            $nilaiInput,
            $validated
        ) {
            // Menghitung jumlah dan rata-rata nilai.
            $jumlahNilai = array_sum($nilaiInput);

            $rataRata = count($nilaiInput) > 0
                ? $jumlahNilai / count($nilaiInput)
                : 0;

            // Simpan data utama penilaian.
            $penilaian = PenilaianPkl::updateOrCreate(
                [
                    'penempatan_id' => $penempatan->id,
                ],
                [
                    'jumlah_nilai' => $jumlahNilai,
                    'rata_rata' => round($rataRata, 2),
                    'sakit' => $validated['sakit'],
                    'izin' => $validated['izin'],
                    'tanpa_keterangan' => $validated['tanpa_keterangan'],
                ]
            );

            // Simpan 21 indikator evaluasi.
            foreach ($evaluasiInput as $kode => $nilaiEvaluasi) {
                $penilaian->detailEvaluasi()->updateOrCreate(
                    [
                        'kode_indikator' => $kode,
                    ],
                    [
                        'nilai' => $nilaiEvaluasi,
                    ]
                );
            }

            // Simpan 18 indikator nilai.
            // Ubah underscore kembali menjadi titik
            // sebelum disimpan ke database.
            foreach ($nilaiInput as $kode => $nilaiAngka) {
                $kodeDatabase = str_replace('_', '.', $kode);

                $penilaian->detailNilai()->updateOrCreate(
                    [
                        'kode_indikator' => $kodeDatabase,
                    ],
                    [
                        'nilai' => $nilaiAngka,
                    ]
                );
            }
        });

        return redirect()
            ->route('siswa.penilaian.index')
            ->with('success', 'Penilaian PKL berhasil disimpan.');
    }
}
