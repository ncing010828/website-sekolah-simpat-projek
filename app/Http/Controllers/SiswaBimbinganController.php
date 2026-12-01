<?php

namespace App\Http\Controllers;

class SiswaBimbinganController extends Controller
{
    public function index()
    {
        $guru = auth()->user()->guru;

        $students = $guru
            ? $guru->siswas()->get()
            : collect();

        return view('guru.siswa-bimbingan', compact('students'));
    }
}