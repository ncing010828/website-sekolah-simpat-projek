<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    // Menampilkan daftar guru
    public function index(Request $request)
    {
        $query = User::where('role', 'guru');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                  ->orWhere('email', 'like', "%{$cari}%");
            });
        }

        $gurus = $query->orderBy('name', 'asc')
                       ->paginate(10)
                       ->withQueryString();

        return view('admin.guru.index', compact('gurus'));
    }

    // Menampilkan halaman tambah guru
    public function create()
    {
        return view('admin.guru.create');
    }

    // Menyimpan akun guru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama guru wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guru',
            'status' => 'approved',
        ]);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Akun guru berhasil ditambahkan.');
    }

    // Menampilkan detail guru
    public function show($id)
    {
        $guru = User::where('role', 'guru')
                    ->findOrFail($id);

        return view('admin.guru.show', compact('guru'));
    }
}