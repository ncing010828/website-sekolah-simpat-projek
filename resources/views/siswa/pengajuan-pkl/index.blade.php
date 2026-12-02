
@extends('siswa.layouts.app')

@section('title', 'Pengajuan PKL')
@section('page-heading', 'Pengajuan PKL')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #172b4d;">
                Riwayat Pengajuan PKL
            </h4>
            <p class="text-secondary mb-0">
                Pantau perkembangan pengajuan Praktik Kerja Lapangan kamu.
            </p>
        </div>

        <a href="{{ route('siswa.perusahaan.index') }}"
           class="btn px-4 py-2 fw-semibold"
           style="background: #ffc928; color: #172b4d; border-radius: 9px;">
            <i class="fa-solid fa-plus me-2"></i>
            Cari Perusahaan
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="bg-white rounded-3 p-3 shadow-sm h-100"
                 style="border-left: 4px solid #172b4d;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 46px; height: 46px; background: #eaf0f8; color: #172b4d;">
                        <i class="fa-solid fa-file-lines fs-5"></i>
                    </div>
                    <div>
                        <small class="text-secondary">Total Pengajuan</small>
                        <h4 class="fw-bold mb-0" style="color: #172b4d;">
                            {{ $pengajuans->total() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="bg-white rounded-3 p-3 shadow-sm h-100"
                 style="border-left: 4px solid #ffc928;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 46px; height: 46px; background: #fff6d8; color: #9b7400;">
                        <i class="fa-solid fa-clock fs-5"></i>
                    </div>
                    <div>
                        <small class="text-secondary">Informasi Pengajuan</small>
                        <p class="fw-semibold mb-0" style="color: #172b4d;">
                            Periksa status secara berkala
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR PENGAJUAN --}}
    <div class="bg-white rounded-3 shadow-sm p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1" style="color: #172b4d;">
                    Daftar Pengajuan Saya
                </h5>
                <small class="text-secondary">
                    Daftar perusahaan yang sudah kamu ajukan.
                </small>
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background: #eaf0f8; color: #172b4d;">
                {{ $pengajuans->total() }} Pengajuan
            </span>
        </div>

        @forelse($pengajuans as $pengajuan)

            @php
                $status = [
                    'pending' => [
                        'label' => 'Menunggu Pemeriksaan',
                        'warna' => '#fff3cd',
                        'teks' => '#856404',
                        'ikon' => 'fa-clock'
                    ],
                    'approved' => [
                        'label' => 'Disetujui',
                        'warna' => '#d1e7dd',
                        'teks' => '#0f5132',
                        'ikon' => 'fa-circle-check'
                    ],
                    'rejected' => [
                        'label' => 'Ditolak',
                        'warna' => '#f8d7da',
                        'teks' => '#842029',
                        'ikon' => 'fa-circle-xmark'
                    ],
                    'revisi' => [
                        'label' => 'Perlu Revisi',
                        'warna' => '#cff4fc',
                        'teks' => '#055160',
                        'ikon' => 'fa-pen-to-square'
                    ],
                ];

                $infoStatus = $status[$pengajuan->status] ?? [
                    'label' => ucfirst($pengajuan->status),
                    'warna' => '#e2e3e5',
                    'teks' => '#41464b',
                    'ikon' => 'fa-circle-info'
                ];
            @endphp

            <div class="border rounded-3 p-3 p-md-4 mb-3"
                 style="border-color: #e8edf3 !important;">

                {{-- IDENTITAS PERUSAHAAN DAN STATUS --}}
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                    <div class="d-flex align-items-start gap-3">

                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 48px; height: 48px; background: #eaf0f8; color: #172b4d;">
                            <i class="fa-solid fa-building fs-5"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1" style="color: #172b4d;">
                                {{ $pengajuan->perusahaan->nama_perusahaan ?? 'Perusahaan tidak ditemukan' }}
                            </h6>

                            <p class="text-secondary small mb-0">
                                <i class="fa-solid fa-briefcase me-1"></i>
                                {{ $pengajuan->posisi_pkl ?: 'Posisi belum ditentukan' }}
                            </p>
                        </div>

                    </div>

                    <span class="badge rounded-pill px-3 py-2"
                          style="background: {{ $infoStatus['warna'] }};
                                 color: {{ $infoStatus['teks'] }};">
                        <i class="fa-solid {{ $infoStatus['ikon'] }} me-1"></i>
                        {{ $infoStatus['label'] }}
                    </span>

                </div>

                <hr style="border-color: #edf0f4;">

                {{-- INFORMASI TANGGAL --}}
                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100"
                             style="background: #f8f9fb;">
                            <small class="text-secondary d-block mb-2">
                                <i class="fa-regular fa-calendar me-1"></i>
                                Tanggal Mulai
                            </small>
                            <span class="fw-semibold" style="color: #172b4d;">
                                {{ $pengajuan->tanggal_mulai?->format('d M Y') ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100"
                             style="background: #f8f9fb;">
                            <small class="text-secondary d-block mb-2">
                                <i class="fa-regular fa-calendar-check me-1"></i>
                                Tanggal Selesai
                            </small>
                            <span class="fw-semibold" style="color: #172b4d;">
                                {{ $pengajuan->tanggal_selesai?->format('d M Y') ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100"
                             style="background: #f8f9fb;">
                            <small class="text-secondary d-block mb-2">
                                <i class="fa-regular fa-paper-plane me-1"></i>
                                Tanggal Pengajuan
                            </small>
                            <span class="fw-semibold" style="color: #172b4d;">
                                {{ $pengajuan->tanggal_pengajuan?->format('d M Y') ?? '-' }}
                            </span>
                        </div>
                    </div>

                </div>

                {{-- CATATAN ADMIN --}}
                @if($pengajuan->catatan_admin)
                    <div class="mt-3 p-3 rounded-3"
                         style="background: #fff9e8; border: 1px solid #f5e5ae;">

                        <div class="fw-bold mb-2" style="color: #806000;">
                            <i class="fa-solid fa-comment-dots me-2"></i>
                            Catatan Admin
                        </div>

                        <p class="mb-0 small" style="color: #66552a;">
                            {{ $pengajuan->catatan_admin }}
                        </p>

                    </div>
                @endif

                {{-- TOMBOL LIHAT DETAIL --}}
                <div class="d-flex justify-content-end mt-3">
                    <a href="{{ route('siswa.pengajuan-pkl.show', $pengajuan->id) }}"
                       class="btn btn-sm px-4 py-2 fw-semibold"
                       style="background: #172b4d; color: white; border-radius: 8px;">
                        <i class="fa-solid fa-eye me-2"></i>
                        Lihat Detail
                    </a>
                </div>

            </div>

        @empty

            {{-- BELUM ADA PENGAJUAN --}}
            <div class="text-center py-5">

                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width: 85px; height: 85px; background: #eaf0f8; color: #8294ad;">
                    <i class="fa-solid fa-folder-open" style="font-size: 35px;"></i>
                </div>

                <h5 class="fw-bold mb-2" style="color: #172b4d;">
                    Belum Ada Pengajuan PKL
                </h5>

                <p class="text-secondary mx-auto mb-3"
                   style="max-width: 420px;">
                    Kamu belum mengirimkan pengajuan PKL.
                    Yuk, cari perusahaan yang sesuai dengan jurusanmu.
                </p>

                <a href="{{ route('siswa.perusahaan.index') }}"
                   class="btn px-4 py-2 fw-semibold"
                   style="background: #ffc928; color: #172b4d; border-radius: 9px;">
                    <i class="fa-solid fa-building me-2"></i>
                    Lihat Perusahaan Mitra
                </a>

            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if($pengajuans->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $pengajuans->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
