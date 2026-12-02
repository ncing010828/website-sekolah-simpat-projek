
@extends('siswa.layouts.app')

@section('title', 'Daftar Perusahaan')
@section('page-heading', 'Daftar Perusahaan Mitra')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="mb-4">
        <h5 class="fw-bold mb-2">Daftar Perusahaan Mitra</h5>
        <p class="text-secondary small mb-0">
            Temukan perusahaan mitra yang tersedia untuk pelaksanaan PKL.
        </p>
    </div>

{{-- INFORMASI DAN TOMBOL PENGAJUAN --}}
<div class="alert border-0 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3"
     style="background: #eaf2ff; border-radius: 12px; color: #24436b;">

    <div>
        <i class="fa-solid fa-circle-info me-2"></i>
        Tidak menemukan perusahaan yang kamu cari?
        Kamu bisa mengajukan perusahaan baru kepada Admin.
    </div>

    <a href="{{ route('siswa.pengajuan-perusahaan.create') }}"
       class="btn btn-sm"
       style="background: #172b4d; color: white;">
        <i class="fa-solid fa-plus me-1"></i>
        Ajukan Perusahaan
    </a>

</div>

    {{-- PENCARIAN --}}
    <div class="content-card mb-4">

        <form action="{{ route('siswa.perusahaan.index') }}" method="GET">
            <div class="row g-2">

                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fa-solid fa-magnifying-glass text-secondary"></i>
                        </span>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama perusahaan, bidang usaha, atau kota..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn w-100"
                            style="background: #172b4d; color: white;">
                        Cari Perusahaan
                    </button>
                </div>

            </div>
        </form>

    </div>

    {{-- JUMLAH PERUSAHAAN --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Perusahaan Tersedia</h6>

        <span class="badge rounded-pill px-3 py-2"
              style="background: #fff3c4; color: #806000;">
            {{ $perusahaans->total() }} Perusahaan
        </span>
    </div>

    {{-- DAFTAR PERUSAHAAN --}}
    <div class="row g-3">

        @forelse($perusahaans as $perusahaan)

            <div class="col-md-6 col-xl-4">

                <div class="card h-100 border-0 shadow-sm"
                     style="border-radius: 13px; overflow: hidden;">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center gap-3 mb-3">

                            @if($perusahaan->logo)
                                <img src="{{ asset('storage/' . $perusahaan->logo) }}"
                                     alt="Logo {{ $perusahaan->nama_perusahaan }}"
                                     style="width: 65px; height: 65px; object-fit: contain; border-radius: 10px; border: 1px solid #eee; padding: 5px;">
                            @else
                                <div class="d-flex align-items-center justify-content-center"
                                     style="width: 65px; height: 65px; background: #edf1f7; border-radius: 10px;">
                                    <i class="fa-solid fa-building fs-3"
                                       style="color: #172b4d;"></i>
                                </div>
                            @endif

                            <div>
                                <h6 class="fw-bold mb-1">
                                    {{ $perusahaan->nama_perusahaan }}
                                </h6>

                                <small class="text-secondary">
                                    {{ $perusahaan->bidang_usaha }}
                                </small>
                            </div>

                        </div>

                        <p class="small text-secondary mb-2">
                            <i class="fa-solid fa-location-dot me-2"></i>
                            {{ $perusahaan->kota }}
                        </p>

                        <p class="small text-secondary mb-3">
                            {{ Str::limit($perusahaan->deskripsi ?? 'Belum ada deskripsi perusahaan.', 100) }}
                        </p>

                        <div class="mb-3">
                            <span class="badge rounded-pill"
                                  style="background: #e5f5eb; color: #23834b;">
                                <i class="fa-solid fa-circle-check me-1"></i>
                                Aktif
                            </span>
                        </div>

                        <a href="{{ route('siswa.perusahaan.show', $perusahaan->id) }}"
                           class="btn w-100"
                           style="background: #172b4d; color: white;">
                            Lihat Detail
                            <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="content-card text-center py-5">

                    <i class="fa-solid fa-building-circle-exclamation fs-1 text-secondary mb-3"></i>

                    <h6 class="fw-bold">Perusahaan Tidak Ditemukan</h6>

                    <p class="text-secondary small mb-0">
                        Belum ada perusahaan yang sesuai dengan pencarianmu.
                    </p>

                </div>
            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $perusahaans->links() }}
    </div>

</div>

@endsection
