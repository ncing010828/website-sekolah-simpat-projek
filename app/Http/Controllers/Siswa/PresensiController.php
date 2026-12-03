<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\PresensiPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PresensiController extends Controller
{
    private function getPenempatan()
    {
        $siswa = Siswa::where('user_id', auth()->id())->first();

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $pengajuan = $siswa->pengajuanPkls()
            ->where('status', 'approved')
            ->with('penempatan')
            ->latest()
            ->first();

        if (!$pengajuan || !$pengajuan->penempatan) {
            abort(403, 'Kamu belum memiliki penempatan PKL aktif.');
        }

        return $pengajuan->penempatan;
    }

    public function index()
    {
        $penempatan = $this->getPenempatan();

        $presensis = $penempatan->presensiPkls()
            ->latest('tanggal')
            ->paginate(10);

        $presensiHariIni = $penempatan->presensiPkls()
            ->whereDate('tanggal', Carbon::today())
            ->first();

        return view('siswa.presensi.index', compact(
            'penempatan',
            'presensis',
            'presensiHariIni'
        ));
    }

    public function store(Request $request)
    {
        $penempatan = $this->getPenempatan();

$request->validate([
    'status' => 'required|in:hadir,izin,sakit,libur',

    'keterangan' => [
        'required_if:status,izin,sakit',
        'nullable',
        'string',
        'max:1000',
    ],

    'latitude' => 'nullable|numeric|between:-90,90',
    'longitude' => 'nullable|numeric|between:-180,180',
    'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);

        $tanggal = Carbon::today()->toDateString();

        $presensi = $penempatan->presensiPkls()
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($presensi) {
            return back()->with('error', 'Presensi hari ini sudah tercatat.');
        }

        if ($request->status === 'hadir') {
            $request->validate([
                'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
            ]);
        }

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store(
                'presensi',
                'public'
            );
        }

        $penempatan->presensiPkls()->create([
            'tanggal' => $tanggal,
            'status' => $request->status,
            'jam_masuk' => $request->status === 'hadir'
                ? now()->format('H:i:s')
                : null,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'foto' => $foto,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('siswa.presensi.index')
            ->with('success', 'Presensi berhasil disimpan.');
    }

    public function pulang(Request $request)
    {
        $penempatan = $this->getPenempatan();

        $presensi = $penempatan->presensiPkls()
            ->whereDate('tanggal', Carbon::today())
            ->first();

        if (!$presensi || $presensi->status !== 'hadir') {
            return back()->with('error', 'Data presensi masuk tidak ditemukan.');
        }

        if ($presensi->jam_pulang) {
            return back()->with('error', 'Presensi pulang sudah tercatat.');
        }

        $presensi->update([
            'jam_pulang' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Presensi pulang berhasil dicatat.');
    }
}
