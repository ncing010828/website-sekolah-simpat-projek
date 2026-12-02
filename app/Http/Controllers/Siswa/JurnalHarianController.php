<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JurnalHarian;
use App\Models\PenempatanPkl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JurnalHarianController extends Controller
{
    /**
     * Mengambil data siswa yang sedang login.
     */
    private function getSiswa()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        return $siswa;
    }

    /**
     * Mengambil penempatan PKL aktif milik siswa.
     */
    private function getPenempatan()
    {
        $siswa = $this->getSiswa();

        $penempatan = PenempatanPkl::with([
            'pengajuan.perusahaan',
            'jurnalHarians.berkas',
        ])
            ->where('status', 'aktif')
            ->whereHas('pengajuan', function ($query) use ($siswa) {
                $query->where('siswa_id', $siswa->id)
                    ->where('status', 'approved');
            })
            ->first();

        if (!$penempatan) {
            abort(403, 'Kamu belum memiliki penempatan PKL aktif.');
        }

        return $penempatan;
    }

    /**
     * Memastikan jurnal milik penempatan siswa yang login.
     */
    private function getJurnal(JurnalHarian $jurnal)
    {
        $penempatan = $this->getPenempatan();

        return JurnalHarian::with('berkas')
            ->where('penempatan_id', $penempatan->id)
            ->findOrFail($jurnal->id);
    }

    /**
     * Menampilkan daftar jurnal dan kalender.
     */
    public function index(Request $request)
    {
        $penempatan = $this->getPenempatan();

        $tanggalMulai = $penempatan->pengajuan->tanggal_mulai;
        $tanggalSelesai = $penempatan->pengajuan->tanggal_selesai;

        $semuaJurnals = JurnalHarian::with('berkas')
            ->where('penempatan_id', $penempatan->id)
            ->orderByDesc('tanggal')
            ->get();

        $jurnals = JurnalHarian::with('berkas')
            ->where('penempatan_id', $penempatan->id)
            ->orderByDesc('tanggal')
            ->paginate(10);

        // Batas bulan berdasarkan masa PKL.
        $bulanAwalPKL = Carbon::parse($tanggalMulai)->startOfMonth();
        $bulanAkhirPKL = Carbon::parse($tanggalSelesai)->startOfMonth();

        // Menentukan bulan kalender yang ditampilkan.
        $bulanDiminta = $request->query('bulan');

        if (
            is_string($bulanDiminta) &&
            preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulanDiminta)
        ) {
            $bulanTampil = Carbon::createFromFormat('!Y-m', $bulanDiminta);
        } else {
            $bulanTampil = Carbon::today()->startOfMonth();
        }

        // Kalender tidak boleh keluar dari masa PKL.
        if ($bulanTampil->lt($bulanAwalPKL)) {
            $bulanTampil = $bulanAwalPKL->copy();
        }

        if ($bulanTampil->gt($bulanAkhirPKL)) {
            $bulanTampil = $bulanAkhirPKL->copy();
        }

        $awalBulan = $bulanTampil->copy()->startOfMonth();
        $akhirBulan = $bulanTampil->copy()->endOfMonth();

        return view('siswa.jurnal.index', compact(
            'penempatan',
            'jurnals',
            'semuaJurnals',
            'tanggalMulai',
            'tanggalSelesai',
            'bulanTampil',
            'awalBulan',
            'akhirBulan',
            'bulanAwalPKL',
            'bulanAkhirPKL'
        ));
    }

    /**
     * Menampilkan formulir tambah jurnal.
     */
   public function create(Request $request)
{
    $penempatan = $this->getPenempatan();

    $tanggalMulai = Carbon::parse(
        $penempatan->pengajuan->tanggal_mulai
    );

    $tanggalSelesai = Carbon::parse(
        $penempatan->pengajuan->tanggal_selesai
    );

    // Default tanggal hari ini.
    $tanggalTerpilih = Carbon::today();

    // Jika kalender mengirim tanggal tertentu, gunakan tanggal tersebut.
    $tanggalQuery = $request->query('tanggal');

    if (
        is_string($tanggalQuery) &&
        preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalQuery)
    ) {
        try {
            $tanggalQuery = Carbon::createFromFormat('!Y-m-d', $tanggalQuery);

            if (
                $tanggalQuery->format('Y-m-d') === $request->query('tanggal') &&
                $tanggalQuery->betweenIncluded($tanggalMulai, $tanggalSelesai)
            ) {
                $tanggalTerpilih = $tanggalQuery;
            }
        } catch (\Throwable $e) {
            // Gunakan tanggal default jika format tanggal tidak valid.
        }
    }

    // Jika hari ini di luar masa PKL, gunakan tanggal mulai PKL.
    if (!$tanggalTerpilih->betweenIncluded($tanggalMulai, $tanggalSelesai)) {
        $tanggalTerpilih = $tanggalMulai;
    }

    $tanggalTerpilih = $tanggalTerpilih->format('Y-m-d');

    return view('siswa.jurnal.create', compact(
        'penempatan',
        'tanggalTerpilih'
    ));
}
    /**
     * Menyimpan jurnal harian.
     */
    public function store(Request $request)
    {
        $penempatan = $this->getPenempatan();

        $validated = $this->validasiJurnal(
            $request,
            $penempatan,
            true
        );

        $sudahAda = JurnalHarian::where('penempatan_id', $penempatan->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'tanggal' => 'Jurnal untuk tanggal tersebut sudah pernah dibuat.',
            ]);
        }

        DB::transaction(function () use ($request, $validated, $penempatan) {
            $jurnal = JurnalHarian::create([
                'penempatan_id' => $penempatan->id,
                'tanggal' => $validated['tanggal'],
                'jenis_kegiatan' => $validated['jenis_kegiatan'],
                'jam_mulai' => $validated['jam_mulai'] ?? null,
                'jam_selesai' => $validated['jam_selesai'] ?? null,
                'judul_kegiatan' => $validated['judul_kegiatan'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'status' => 'tercatat',
            ]);

            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $foto) {
                    $path = $foto->store('jurnal-harian', 'public');

                    $jurnal->berkas()->create([
                        'nama_file' => $path,
                    ]);
                }
            }
        });

        return redirect()
            ->route('siswa.jurnal.index')
            ->with('success', 'Jurnal harian berhasil disimpan.');
    }

    /**
     * Menampilkan detail jurnal.
     */
    public function show(JurnalHarian $jurnal)
    {
        $jurnal = $this->getJurnal($jurnal);

        return view('siswa.jurnal.show', compact('jurnal'));
    }

    /**
     * Menampilkan formulir edit jurnal.
     */
    public function edit(JurnalHarian $jurnal)
    {
        // Siswa boleh mengedit jurnal kapan saja selama masa PKL aktif.
        $jurnal = $this->getJurnal($jurnal);

        $penempatan = $this->getPenempatan();

        return view('siswa.jurnal.edit', compact(
            'jurnal',
            'penempatan'
        ));
    }

    /**
     * Memperbarui jurnal.
     */
    public function update(Request $request, JurnalHarian $jurnal)
    {
        // Memastikan jurnal benar-benar milik siswa yang login.
        $jurnal = $this->getJurnal($jurnal);

        $penempatan = $this->getPenempatan();

        $validated = $this->validasiJurnal(
            $request,
            $penempatan,
            false,
            $jurnal
        );

        $tanggalDipakai = JurnalHarian::where('penempatan_id', $penempatan->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id', '!=', $jurnal->id)
            ->exists();

        if ($tanggalDipakai) {
            throw ValidationException::withMessages([
                'tanggal' => 'Jurnal untuk tanggal tersebut sudah pernah dibuat.',
            ]);
        }

        DB::transaction(function () use ($request, $validated, $jurnal) {
            $jurnal->update([
                'tanggal' => $validated['tanggal'],
                'jenis_kegiatan' => $validated['jenis_kegiatan'],
                'jam_mulai' => $validated['jam_mulai'] ?? null,
                'jam_selesai' => $validated['jam_selesai'] ?? null,
                'judul_kegiatan' => $validated['judul_kegiatan'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,

                // Status tetap tercatat.
                // Komentar Guru tidak dihapus ketika siswa mengedit.
            ]);

            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $foto) {
                    $path = $foto->store('jurnal-harian', 'public');

                    $jurnal->berkas()->create([
                        'nama_file' => $path,
                    ]);
                }
            }
        });

        return redirect()
            ->route('siswa.jurnal.show', $jurnal->id)
            ->with('success', 'Jurnal harian berhasil diperbarui.');
    }

    /**
     * Validasi data jurnal.
     */
    private function validasiJurnal(
        Request $request,
        PenempatanPkl $penempatan,
        bool $fotoWajib,
        ?JurnalHarian $jurnal = null
    ) {
        $pengajuan = $penempatan->pengajuan;

        $validated = $request->validate([
            'tanggal' => [
                'required',
                'date',
                'after_or_equal:' . $pengajuan->tanggal_mulai->format('Y-m-d'),
                'before_or_equal:' . $pengajuan->tanggal_selesai->format('Y-m-d'),
            ],
            'jenis_kegiatan' => 'required|in:kegiatan,libur',
            'jam_mulai' => 'nullable|required_if:jenis_kegiatan,kegiatan|date_format:H:i',
            'jam_selesai' => 'nullable|required_if:jenis_kegiatan,kegiatan|date_format:H:i|after:jam_mulai',
            'judul_kegiatan' => 'nullable|required_if:jenis_kegiatan,kegiatan|string|max:150',
            'deskripsi' => 'nullable|required_if:jenis_kegiatan,kegiatan|string',
            'foto' => 'nullable|array|max:5',
            'foto.*' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'tanggal.required' => 'Tanggal jurnal wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum masa PKL.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melewati masa PKL.',
            'jenis_kegiatan.required' => 'Jenis kegiatan wajib dipilih.',
            'jam_mulai.required_if' => 'Jam mulai wajib diisi untuk kegiatan.',
            'jam_selesai.required_if' => 'Jam selesai wajib diisi untuk kegiatan.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'judul_kegiatan.required_if' => 'Judul kegiatan wajib diisi.',
            'deskripsi.required_if' => 'Deskripsi kegiatan wajib diisi.',
            'foto.max' => 'Maksimal 5 foto.',
            'foto.*.image' => 'File harus berupa gambar.',
            'foto.*.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
        ]);

        $jumlahFotoLama = $jurnal
            ? $jurnal->berkas()->count()
            : 0;

        $jumlahFotoBaru = count($request->file('foto', []) ?? []);

        // Foto wajib untuk kegiatan, tetapi tidak wajib untuk libur.
        if (
            $validated['jenis_kegiatan'] === 'kegiatan' &&
            $fotoWajib &&
            $jumlahFotoBaru === 0
        ) {
            throw ValidationException::withMessages([
                'foto' => 'Foto dokumentasi wajib diunggah untuk kegiatan.',
            ]);
        }

        if (
            $validated['jenis_kegiatan'] === 'kegiatan' &&
            !$fotoWajib &&
            ($jumlahFotoLama + $jumlahFotoBaru) === 0
        ) {
            throw ValidationException::withMessages([
                'foto' => 'Minimal satu foto dokumentasi harus tersedia.',
            ]);
        }

        if (($jumlahFotoLama + $jumlahFotoBaru) > 5) {
            throw ValidationException::withMessages([
                'foto' => 'Jumlah foto maksimal 5.',
            ]);
        }

        return $validated;
    }
}
