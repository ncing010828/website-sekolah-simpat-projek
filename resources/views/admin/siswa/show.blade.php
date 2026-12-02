
@extends('admin.layouts.app')

@section('title', 'Detail Siswa')
@section('page-heading', 'Detail Siswa')

@section('content')

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Siswa</h4>
        <p class="text-secondary small mb-0">
            Informasi lengkap data siswa SIMPATI.
        </p>
    </div>

    <a href="{{ route('admin.siswa.index') }}"
       class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-2"></i>
        Kembali
    </a>
</div>

<!-- IDENTITAS SISWA -->
<div class="content-card mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary
                    d-flex align-items-center justify-content-center"
             style="width:65px; height:65px;">
            <i class="fa-solid fa-user fs-3"></i>
        </div>

        <div>
            <h5 class="fw-bold mb-1">{{ $siswa->nama }}</h5>
            <small class="text-secondary">
                NISN: {{ $siswa->nisn }}
            </small>
        </div>
    </div>
</div>

<div class="row g-3">

    <!-- DATA PRIBADI -->
    <div class="col-lg-7">
        <div class="content-card h-100">
            <h6 class="fw-bold mb-4">
                <i class="fa-solid fa-id-card me-2 text-primary"></i>
                Informasi Siswa
            </h6>

            <div class="mb-3">
                <small class="text-secondary">Nama Lengkap</small>
                <div class="fw-semibold">{{ $siswa->nama }}</div>
            </div>

            <div class="mb-3">
                <small class="text-secondary">NISN</small>
                <div class="fw-semibold">{{ $siswa->nisn }}</div>
            </div>

            <div class="mb-3">
                <small class="text-secondary">Kelas</small>
                <div class="fw-semibold">{{ $siswa->kelas }}</div>
            </div>

            <div class="mb-3">
                <small class="text-secondary">Jurusan</small>
                <div class="fw-semibold">{{ $siswa->jurusan ?? '-' }}</div>
            </div>

            <div class="mb-3">
                <small class="text-secondary">Nomor HP</small>
                <div class="fw-semibold">{{ $siswa->no_hp ?? '-' }}</div>
            </div>

            <div>
                <small class="text-secondary">Alamat</small>
                <div class="fw-semibold">{{ $siswa->alamat ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- INFORMASI AKUN -->
    <div class="col-lg-5">
        <div class="content-card h-100">
            <h6 class="fw-bold mb-4">
                <i class="fa-solid fa-user-lock me-2 text-primary"></i>
                Informasi Akun
            </h6>

            <div class="mb-3">
                <small class="text-secondary">Status Registrasi</small>
                <div class="mt-1">
                    @if($siswa->user_id)
                        <span class="badge bg-success">
                            Sudah Registrasi
                        </span>
                    @else
                        <span class="badge bg-warning text-dark">
                            Belum Registrasi
                        </span>
                    @endif
                </div>
            </div>

            <div class="mb-3">
                <small class="text-secondary">Email Akun</small>
                <div class="fw-semibold">
                    {{ $siswa->user->email ?? '-' }}
                </div>
            </div>

            <div class="mb-3">
                <small class="text-secondary">Role Akun</small>
                <div class="fw-semibold">
                    {{ $siswa->user->role ?? '-' }}
                </div>
            </div>

            <div>
                <small class="text-secondary">Status Akun</small>
                <div class="fw-semibold">
                    {{ $siswa->user->status ?? '-' }}
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
