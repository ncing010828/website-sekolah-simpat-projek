<?php

namespace App\Http\Controllers;

class DetailSiswaController extends Controller
{
    public function index($id)
    {
        $guru = auth()->user()->guru;

        if (!$guru) {
            abort(404);
        }

        $siswa = $guru->siswas()
            ->where('siswas.id', $id)
            ->firstOrFail();

        return view('guru.detail-siswa', compact('siswa'));
    }
}