<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerusahaanController extends Controller
{
    // DAFTAR PERUSAHAAN
    public function index(Request $request)
    {
        $query = Perusahaan::query();

        // Pencarian nama perusahaan
        if ($request->filled('search')) {
            $query->where(
                'nama_perusahaan',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter berdasarkan jurusan
        if ($request->filled('jurusan')) {
            $query->whereJsonContains(
                'jurusan_tersedia',
                $request->jurusan
            );
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $perusahaans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.perusahaan.index', compact('perusahaans'));
    }

    // FORM TAMBAH PERUSAHAAN
    public function create()
    {
        return view('admin.perusahaan.create');
    }

    // SIMPAN PERUSAHAAN
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bidang_usaha' => 'required|string|max:100',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
            'jurusan_tersedia' => 'required|array|min:1',
            'jurusan_tersedia.*' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Upload logo
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('perusahaan', 'public');
        }

        Perusahaan::create($validated);

        return redirect()
            ->route('admin.perusahaan.index')
            ->with('success', 'Data perusahaan berhasil ditambahkan.');
    }

    // DETAIL PERUSAHAAN
    public function show(Perusahaan $perusahaan)
    {
        return view('admin.perusahaan.show', compact('perusahaan'));
    }

    // FORM EDIT PERUSAHAAN
    public function edit(Perusahaan $perusahaan)
    {
        return view('admin.perusahaan.edit', compact('perusahaan'));
    }

    // UPDATE PERUSAHAAN
    public function update(Request $request, Perusahaan $perusahaan)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bidang_usaha' => 'required|string|max:100',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
            'jurusan_tersedia' => 'required|array|min:1',
            'jurusan_tersedia.*' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Ganti logo jika ada logo baru
        if ($request->hasFile('logo')) {

            if ($perusahaan->logo) {
                Storage::disk('public')->delete($perusahaan->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('perusahaan', 'public');
        } else {
            unset($validated['logo']);
        }

        $perusahaan->update($validated);

        return redirect()
            ->route('admin.perusahaan.index')
            ->with('success', 'Data perusahaan berhasil diperbarui.');
    }

    // HAPUS PERUSAHAAN
    public function destroy(Perusahaan $perusahaan)
    {
        try {
            // Hapus data perusahaan terlebih dahulu
            $perusahaan->delete();

            // Hapus logo setelah data berhasil dihapus
            if ($perusahaan->logo) {
                Storage::disk('public')->delete($perusahaan->logo);
            }

            return redirect()
                ->route('admin.perusahaan.index')
                ->with('success', 'Data perusahaan berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {

            return redirect()
                ->route('admin.perusahaan.index')
                ->with('error', 'Perusahaan tidak dapat dihapus karena masih digunakan dalam data PKL.');
        }
    }
}
