@extends('siswa.layouts.app')

@section('title', 'Detail Perusahaan')
@section('page-heading', 'Detail Perusahaan')

@section('content')

<div class="container-fluid px-0">

    <a href="{{ route('siswa.perusahaan.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        <i class="fa-solid fa-arrow-left me-2"></i>
        Kembali ke Daftar Perusahaan
    </a>

    <div class="content-card p-4">

        {{-- IDENTITAS PERUSAHAAN --}}
        <div class="d-flex align-items-center gap-3 mb-4">

            @if($perusahaan->logo)
                <img src="{{ asset('storage/' . $perusahaan->logo) }}"
                     alt="Logo {{ $perusahaan->nama_perusahaan }}"
                     style="width: 90px; height: 90px; object-fit: contain; border: 1px solid #eee; border-radius: 12px; padding: 5px;">
            @else
                <div class="d-flex align-items-center justify-content-center"
                     style="width: 90px; height: 90px; background: #edf1f7; border-radius: 12px;">
                    <i class="fa-solid fa-building fs-1"
                       style="color: #172b4d;"></i>
                </div>
            @endif

            <div>
                <h4 class="fw-bold mb-2">
                    {{ $perusahaan->nama_perusahaan }}
                </h4>

                <p class="text-secondary mb-2">
                    {{ $perusahaan->bidang_usaha }}
                </p>

                <span class="badge rounded-pill"
                      style="background: #e5f5eb; color: #23834b;">
                    Aktif
                </span>
            </div>
        </div>

        <hr>

        {{-- INFORMASI PERUSAHAAN --}}
        <h6 class="fw-bold mb-3">Informasi Perusahaan</h6>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <small class="text-secondary">Kota</small>
                <p class="fw-semibold mb-0">
                    {{ $perusahaan->kota }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Nomor Telepon</small>
                <p class="fw-semibold mb-0">
                    {{ $perusahaan->no_telepon }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Email</small>
                <p class="fw-semibold mb-0">
                    {{ $perusahaan->email ?: '-' }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Website</small>
                <p class="fw-semibold mb-0">
                    @if($perusahaan->website)
                        <a href="{{ $perusahaan->website }}" target="_blank">
                            {{ $perusahaan->website }}
                        </a>
                    @else
                        -
                    @endif
                </p>
            </div>

            <div class="col-12">
                <small class="text-secondary">Alamat Lengkap</small>
                <p class="fw-semibold mb-0">
                    {{ $perusahaan->alamat }}
                </p>
            </div>

        </div>

        <hr>

        {{-- JURUSAN --}}
        <h6 class="fw-bold mb-3">Jurusan yang Tersedia</h6>

        @forelse($perusahaan->jurusan_tersedia ?? [] as $jurusan)
            <span class="badge rounded-pill me-1 mb-2 p-2"
                  style="background: #eaf2ff; color: #24436b;">
                {{ $jurusan }}
            </span>
        @empty
            <p class="text-secondary small">
                Informasi jurusan belum tersedia.
            </p>
        @endforelse

        <hr>

        {{-- DESKRIPSI --}}
        <h6 class="fw-bold mb-3">Deskripsi Perusahaan</h6>

<p class="text-secondary mb-0" style="line-height: 1.8;">
    {{ $perusahaan->deskripsi ?: 'Belum ada deskripsi perusahaan.' }}
</p>

<hr class="my-4">

{{-- TOMBOL PENDAFTARAN PKL --}}
<div class="d-flex justify-content-end align-items-center flex-wrap gap-3">

    @php
        $siswa = auth()->user()->siswa;
        $jurusanTersedia = $perusahaan->jurusan_tersedia ?? [];
    @endphp

    @if($siswa && in_array($siswa->jurusan, $jurusanTersedia))
        <a href="{{ route('siswa.pengajuan-pkl.create', $perusahaan->id) }}"
           class="btn btn-primary px-4 py-2">
            <i class="fa-solid fa-file-circle-plus me-2"></i>
            Daftarkan PKL
        </a>
    @else
        <button type="button" class="btn btn-secondary px-4 py-2" disabled>
            Jurusan Belum Tersedia
        </button>
    @endif

</div>

</div>

    </div>
</div>

@endsection