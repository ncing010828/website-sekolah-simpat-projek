
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Selamat Datang, {{ auth()->user()->name }}!</h4>
    <p class="text-secondary small">
        Berikut ringkasan informasi sistem SIMPATI hari ini.
    </p>
</div>

<!-- STATISTIK -->
<div class="row g-3 mb-4">

    <!-- TOTAL SISWA -->
    <div class="col-md-6 col-xl-3">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary small mb-2">Total Siswa</p>
                    <h3 class="fw-bold mb-0">{{ $totalSiswa }}</h3>
                    <small class="text-secondary">Seluruh data siswa</small>
                </div>
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                    <i class="fa-solid fa-users fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- SISWA REGISTRASI -->
    <div class="col-md-6 col-xl-3">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary small mb-2">Siswa Registrasi</p>
                    <h3 class="fw-bold mb-0">{{ $totalSiswaRegistrasi }}</h3>
                    <small class="text-secondary">Sudah memiliki akun</small>
                </div>
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                    <i class="fa-solid fa-user-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TOTAL GURU -->
    <div class="col-md-6 col-xl-3">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary small mb-2">Total Guru</p>
                    <h3 class="fw-bold mb-0">{{ $totalGuru }}</h3>
                    <small class="text-secondary">Akun guru terdaftar</small>
                </div>
                <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info">
                    <i class="fa-solid fa-chalkboard-user fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TOTAL ADMIN -->
    <div class="col-md-6 col-xl-3">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary small mb-2">Total Admin</p>
                    <h3 class="fw-bold mb-0">{{ $totalAdmin }}</h3>
                    <small class="text-secondary">Administrator sistem</small>
                </div>
                <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                    <i class="fa-solid fa-user-shield fs-4"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- INFORMASI -->
<div class="row g-3">

    <div class="col-lg-8">
        <div class="content-card h-100">
            <h6 class="fw-bold mb-3">Informasi SIMPATI</h6>
            <p class="text-secondary small mb-3">
                Selamat datang di halaman Administrator SIMPATI.
                Melalui halaman ini, Admin dapat mengelola informasi
                siswa, guru, perusahaan mitra, dan kegiatan sekolah.
            </p>

            <div class="p-3 rounded-3" style="background: #fff8df;">
                <div class="d-flex gap-3 align-items-center">
                    <i class="fa-solid fa-circle-info fs-4" style="color:#d49b00;"></i>
                    <div>
                        <div class="fw-semibold small">Pusat Informasi</div>
                        <small class="text-secondary">
                            Pastikan data SIMPATI selalu diperbarui.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="content-card h-100">
            <h6 class="fw-bold mb-3">Informasi Akun</h6>

            <div class="mb-3">
                <small class="text-secondary">Nama Administrator</small>
                <div class="fw-semibold">{{ auth()->user()->name }}</div>
            </div>

            <div class="mb-3">
                <small class="text-secondary">Email</small>
                <div class="fw-semibold">{{ auth()->user()->email }}</div>
            </div>

            <div>
                <small class="text-secondary">Role</small>
                <div>
                    <span class="badge text-bg-warning">Administrator</span>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
