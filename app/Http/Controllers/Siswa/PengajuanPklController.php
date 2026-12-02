<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengajuanPklController extends Controller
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
     * Memastikan pengajuan milik siswa yang sedang login.
     */
    private function getPengajuan(PengajuanPkl $pengajuanPkl)
    {
        return PengajuanPkl::with('perusahaan')
            ->where('siswa_id', $this->getSiswa()->id)
            ->findOrFail($pengajuanPkl->id);
    }

    /**
     * Memastikan pengajuan masih bisa diedit.
     */
    private function pastikanBisaDiedit(PengajuanPkl $pengajuan)
    {
        if (!in_array($pengajuan->status, ['pending', 'revisi'])) {
            abort(403, 'Pengajuan ini sudah tidak bisa diedit.');
        }
    }

    /**
     * Menampilkan riwayat pengajuan PKL siswa.
     */
    public function index()
    {
        $siswa = $this->getSiswa();

        $pengajuans = PengajuanPkl::with('perusahaan')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->paginate(10);

        return view('siswa.pengajuan-pkl.index', compact('pengajuans'));
    }

    /**
     * Menampilkan detail pengajuan PKL.
     */
    public function show(PengajuanPkl $pengajuanPkl)
    {
        $pengajuan = $this->getPengajuan($pengajuanPkl);

        return view('siswa.pengajuan-pkl.show', compact('pengajuan'));
    }

    /**
     * Menampilkan formulir pengajuan PKL.
     */
    public function create(Perusahaan $perusahaan)
    {
        $siswa = $this->getSiswa();

        if ($perusahaan->status !== 'aktif') {
            abort(404);
        }

        $jurusanTersedia = $perusahaan->jurusan_tersedia ?? [];

        if (!in_array($siswa->jurusan, $jurusanTersedia)) {
            return back()->with(
                'error',
                'Perusahaan ini belum menerima jurusan kamu.'
            );
        }

        $pengajuanAktif = PengajuanPkl::where('siswa_id', $siswa->id)
            ->whereIn('status', ['pending', 'approved', 'revisi'])
            ->exists();

        if ($pengajuanAktif) {
            return back()->with(
                'error',
                'Kamu masih memiliki pengajuan PKL yang sedang diproses atau sudah disetujui.'
            );
        }

        return view('siswa.pengajuan-pkl.create', compact('perusahaan'));
    }

    /**
     * Menyimpan pengajuan PKL siswa.
     */
    public function store(Request $request, Perusahaan $perusahaan)
    {
        $siswa = $this->getSiswa();

        if ($perusahaan->status !== 'aktif') {
            abort(404);
        }

        $jurusanTersedia = $perusahaan->jurusan_tersedia ?? [];

        if (!in_array($siswa->jurusan, $jurusanTersedia)) {
            return back()->with(
                'error',
                'Perusahaan ini belum menerima jurusan kamu.'
            );
        }

        $pengajuanAktif = PengajuanPkl::where('siswa_id', $siswa->id)
            ->whereIn('status', ['pending', 'approved', 'revisi'])
            ->exists();

        if ($pengajuanAktif) {
            return back()->with(
                'error',
                'Kamu masih memiliki pengajuan PKL yang sedang diproses atau sudah disetujui.'
            );
        }

        $validated = $this->validasiPengajuan($request, true);

        $path = $request->file('surat_penerimaan')
            ->store('surat-penerimaan-pkl', 'public');

        PengajuanPkl::create([
            'siswa_id' => $siswa->id,
            'perusahaan_id' => $perusahaan->id,
            'posisi_pkl' => $validated['posisi_pkl'],
            'divisi' => $validated['divisi'],
            'alamat_penempatan' => $validated['alamat_penempatan'],
            'kota_penempatan' => $validated['kota_penempatan'],
            'nama_pembimbing_industri' => $validated['nama_pembimbing_industri'],
            'no_hp_pembimbing' => $validated['no_hp_pembimbing'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'surat_penerimaan' => $path,
            'status' => 'pending',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        return redirect()
            ->route('siswa.pengajuan-pkl.index')
            ->with('success', 'Pengajuan PKL berhasil dikirim dan menunggu pemeriksaan Admin.');
    }

    /**
     * Menampilkan formulir edit pengajuan PKL.
     */
    public function edit(PengajuanPkl $pengajuanPkl)
    {
        $pengajuan = $this->getPengajuan($pengajuanPkl);

        $this->pastikanBisaDiedit($pengajuan);

        return view('siswa.pengajuan-pkl.edit', compact('pengajuan'));
    }

    /**
     * Memperbarui pengajuan PKL siswa.
     */
    public function update(Request $request, PengajuanPkl $pengajuanPkl)
    {
        $pengajuan = $this->getPengajuan($pengajuanPkl);

        $this->pastikanBisaDiedit($pengajuan);

        $validated = $this->validasiPengajuan($request, false);

        $data = [
            'posisi_pkl' => $validated['posisi_pkl'],
            'divisi' => $validated['divisi'],
            'alamat_penempatan' => $validated['alamat_penempatan'],
            'kota_penempatan' => $validated['kota_penempatan'],
            'nama_pembimbing_industri' => $validated['nama_pembimbing_industri'],
            'no_hp_pembimbing' => $validated['no_hp_pembimbing'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
        ];

        // Jika siswa mengunggah surat baru.
        if ($request->hasFile('surat_penerimaan')) {
            $pathBaru = $request->file('surat_penerimaan')
                ->store('surat-penerimaan-pkl', 'public');

            if ($pengajuan->surat_penerimaan) {
                Storage::disk('public')->delete($pengajuan->surat_penerimaan);
            }

            $data['surat_penerimaan'] = $pathBaru;
        }

        // Pengajuan revisi dikirim kembali ke Admin.
        if ($pengajuan->status === 'revisi') {
            $data['status'] = 'pending';
            $data['catatan_admin'] = null;
            $data['tanggal_pengajuan'] = now()->toDateString();
        }

        $pengajuan->update($data);

        return redirect()
            ->route('siswa.pengajuan-pkl.show', $pengajuan->id)
            ->with('success', 'Pengajuan PKL berhasil diperbarui.');
    }

    /**
     * Validasi data pengajuan PKL.
     */
    private function validasiPengajuan(Request $request, bool $suratWajib)
    {
        return $request->validate([
            'posisi_pkl' => 'required|string|max:100',
            'divisi' => 'required|string|max:100',
            'alamat_penempatan' => 'required|string',
            'kota_penempatan' => 'required|string|max:100',
            'nama_pembimbing_industri' => 'required|string|max:100',
            'no_hp_pembimbing' => 'required|string|max:20',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'surat_penerimaan' => ($suratWajib ? 'required' : 'nullable')
                . '|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'posisi_pkl.required' => 'Posisi PKL wajib diisi.',
            'divisi.required' => 'Divisi PKL wajib diisi.',
            'alamat_penempatan.required' => 'Alamat penempatan wajib diisi.',
            'kota_penempatan.required' => 'Kota atau kabupaten wajib diisi.',
            'nama_pembimbing_industri.required' => 'Nama pembimbing industri wajib diisi.',
            'no_hp_pembimbing.required' => 'Nomor HP pembimbing industri wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai PKL wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai PKL wajib diisi.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
            'surat_penerimaan.required' => 'Surat penerimaan wajib diunggah.',
            'surat_penerimaan.mimes' => 'Surat harus berformat PDF, JPG, JPEG, atau PNG.',
            'surat_penerimaan.max' => 'Ukuran surat maksimal 5 MB.',
        ]);
    }
}
