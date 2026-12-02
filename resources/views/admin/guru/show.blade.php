@extends('admin.layouts.app')

@section('title', 'Detail Guru')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Guru</h3>
            <p class="text-muted mb-0">
                Informasi lengkap akun guru SIMPATI
            </p>
        </div>

        <a href="{{ route('admin.guru.index') }}"
           class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Informasi Guru --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="fa-solid fa-user-tie me-2 text-warning"></i>
                Informasi Guru
            </h5>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">ID Guru</div>
                <div class="col-md-9 fw-semibold">
                    {{ $guru->id }}
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Nama Guru</div>
                <div class="col-md-9 fw-semibold">
                    {{ $guru->name }}
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Email</div>
                <div class="col-md-9">
                    {{ $guru->email }}
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Role</div>
                <div class="col-md-9">
                    <span class="badge bg-primary">
                        {{ ucfirst($guru->role) }}
                    </span>
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Status Akun</div>
                <div class="col-md-9">
                    @if($guru->status === 'approved')
                        <span class="badge bg-success">Aktif</span>
                    @elseif($guru->status === 'pending')
                        <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                    @else
                        <span class="badge bg-danger">Ditolak</span>
                    @endif
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-3 text-muted">Tanggal Dibuat</div>
                <div class="col-md-9">
                    {{ $guru->created_at
                        ? $guru->created_at->format('d-m-Y H:i')
                        : '-' }}
                </div>
            </div>

        </div>
    </div>

</div>
@endsection