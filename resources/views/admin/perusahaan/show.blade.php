
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Perusahaan</h4>
            <p class="text-muted mb-0">Informasi lengkap perusahaan mitra PKL.</p>
        </div>

        <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Informasi Utama --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">

                <div class="text-center">
                    @if ($perusahaan->logo)
                        <img src="{{ asset('storage/' . $perusahaan->logo) }}"
                             alt="Logo {{ $perusahaan->nama_perusahaan }}"
                             style="width:120px;height:120px;object-fit:contain;border:1px solid #eee;border-radius:12px;padding:8px;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light rounded-3"
                             style="width:120px;height:120px;">
                            <i class="fa-solid fa-building fa-3x text-secondary"></i>
                        </div>
                    @endif
                </div>

                <div class="flex-grow-1">
                    <h4 class="fw-bold mb-2">{{ $perusahaan->nama_perusahaan }}</h4>

                    <p class="text-muted mb-2">
                        <i class="fa-solid fa-briefcase me-2"></i>
                        {{ $perusahaan->bidang_usaha }}
                    </p>

                    <p class="text-muted mb-2">
                        <i class="fa-solid fa-location-dot me-2"></i>
                        {{ $perusahaan->kota }}
                    </p>

                    @if ($perusahaan->status === 'aktif')
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </div>

                <div>
                    <a href="{{ route('admin.perusahaan.edit', $perusahaan->id) }}"
                       class="btn btn-warning fw-semibold">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit Perusahaan
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- Informasi Perusahaan --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Informasi Perusahaan</h6>
            <hr>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nama Perusahaan</small>
                    <p class="fw-semibold mb-0">{{ $perusahaan->nama_perusahaan }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Bidang Usaha</small>
                    <p class="fw-semibold mb-0">{{ $perusahaan->bidang_usaha }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nomor Telepon</small>
                    <p class="fw-semibold mb-0">{{ $perusahaan->no_telepon }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Email</small>
                    <p class="fw-semibold mb-0">{{ $perusahaan->email ?: '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Website</small>
                    <p class="fw-semibold mb-0">
                        @if ($perusahaan->website)
                            <a href="{{ str_starts_with($perusahaan->website, 'http') ? $perusahaan->website : 'https://' . $perusahaan->website }}"
                               target="_blank" rel="noopener noreferrer">
                                {{ $perusahaan->website }}
                            </a>
                        @else
                            -
                        @endif
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Kota</small>
                    <p class="fw-semibold mb-0">{{ $perusahaan->kota }}</p>
                </div>

                <div class="col-12 mb-3">
                    <small class="text-muted">Alamat Lengkap</small>
                    <p class="fw-semibold mb-0">{{ $perusahaan->alamat }}</p>
                </div>

                <div class="col-12">
                    <small class="text-muted">Deskripsi Perusahaan</small>
                    <p class="mb-0">
                        {{ $perusahaan->deskripsi ?: 'Belum ada deskripsi perusahaan.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Jurusan --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Jurusan yang Tersedia untuk PKL</h6>
            <hr>

            @forelse ($perusahaan->jurusan_tersedia ?? [] as $jurusan)
                <span class="badge rounded-pill bg-light text-dark border me-2 mb-2 p-2">
                    <i class="fa-solid fa-graduation-cap me-1"></i>
                    {{ $jurusan }}
                </span>
            @empty
                <p class="text-muted mb-0">Belum ada jurusan yang ditambahkan.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
