
@extends('admin.layouts.app')

@section('title', 'Tambah Guru')
@section('page-heading', 'Tambah Guru')

@section('content')
<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Guru</h4>
            <p class="text-secondary small mb-0">
                Tambahkan akun guru baru ke sistem SIMPATI.
            </p>
        </div>

        <a href="{{ route('admin.guru.index') }}"
           class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <!-- FORM TAMBAH GURU -->
    <div class="content-card">
        <div class="mb-4">
            <h6 class="fw-bold mb-1">Formulir Tambah Guru</h6>
            <small class="text-secondary">
                Lengkapi informasi akun guru berikut.
            </small>
        </div>

        <form action="{{ route('admin.guru.store') }}" method="POST">
            @csrf

            <!-- NAMA -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nama Lengkap Guru
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap guru"
                    required
                >

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email guru"
                    required
                >

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>

                <div class="input-group">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Minimal 8 karakter"
                        required
                    >

                    <button
                        class="btn btn-outline-secondary"
                        type="button"
                        onclick="togglePassword('password', 'eyePassword')"
                    >
                        <i class="fa-solid fa-eye" id="eyePassword"></i>
                    </button>
                </div>

                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Konfirmasi Password
                </label>

                <div class="input-group">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >

                    <button
                        class="btn btn-outline-secondary"
                        type="button"
                        onclick="togglePassword('password_confirmation', 'eyeKonfirmasi')"
                    >
                        <i class="fa-solid fa-eye" id="eyeKonfirmasi"></i>
                    </button>
                </div>
            </div>

            <!-- TOMBOL -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-semibold">
                    <i class="fa-solid fa-floppy-disk me-1"></i>
                    Simpan Guru
                </button>

                <a href="{{ route('admin.guru.index') }}"
                   class="btn btn-light border">
                    Batal
                </a>
            </div>

        </form>
    </div>

</div>

<!-- JAVASCRIPT IKON MATA -->
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

@endsection
