
@extends('siswa.layouts.app')

@section('title', 'Dashboard Siswa')
@section('page-heading', 'Dashboard Siswa')

@section('content')

<div class="container-fluid px-0">

    {{-- IDENTITAS SISWA --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">
                {{ auth()->user()->name }}
            </h5>
            <small class="text-secondary">
                {{ auth()->user()->siswa->kelas ?? 'Siswa SIMPATI' }}
            </small>
        </div>

        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
            <i class="fa-solid fa-circle-check me-1"></i>
            Siswa Aktif
        </span>
    </div>

    {{-- INFORMASI PENTING --}}
    <div class="alert border-0 mb-4"
         style="background: #fff0f0; border-radius: 12px;">

        <div class="d-flex gap-3">
            <div class="text-danger fs-4">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>

            <div>
                <h6 class="fw-bold text-danger mb-2">
                    Informasi Penting
                </h6>

                <p class="small mb-2 text-secondary">
                    Selamat datang di Sistem Informasi Manajemen PKL
                    dan Kunjungan Industri (SIMPATI).
                    Pastikan kamu melengkapi data diri dan mengikuti
                    informasi serta ketentuan pelaksanaan PKL
                    yang diberikan oleh sekolah.
                </p>

                <a href="#panduan-simpati"
                   class="btn btn-danger btn-sm">
                    Lihat Informasi
                    <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- SAPAAN SISWA --}}
    <div class="p-4 mb-4"
         style="background: #172b4d; border-radius: 14px; color: white;">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <span class="badge mb-2"
                      style="background: #ffc928; color: #172b4d;">
                    SIMPATI
                </span>

                <h4 class="fw-bold mb-2">
                    Halo, {{ auth()->user()->name }}! 👋
                </h4>

                <p class="mb-0 small" style="color: #dce4f0;">
                    Selamat datang di Dashboard Siswa.
                    Pantau seluruh aktivitas PKL-mu melalui sistem ini.
                </p>
            </div>

            <div>
                <i class="fa-solid fa-graduation-cap"
                   style="font-size: 55px; color: #ffc928;"></i>
            </div>

        </div>
    </div>

    {{-- INFORMASI PANDUAN --}}
    <div class="content-card" id="panduan-simpati">

        <h6 class="fw-bold mb-3">
            <i class="fa-solid fa-circle-info me-2 text-primary"></i>
            Panduan Penggunaan SIMPATI
        </h6>

        <p class="text-secondary small mb-0">
            Gunakan menu di sebelah kiri untuk mengakses daftar
            perusahaan, pengajuan PKL, jurnal harian, kunjungan
            industri, dan informasi penilaian.
        </p>

    </div>

</div>

@endsection
