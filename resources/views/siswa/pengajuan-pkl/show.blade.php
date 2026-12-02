
@extends('siswa.layouts.app')

@section('title', 'Detail Pengajuan PKL')
@section('page-heading', 'Detail Pengajuan PKL')

@section('content')

@php
    $status = [
        'pending' => [
            'label' => 'Menunggu Pemeriksaan',
            'warna' => '#fff3cd',
            'teks' => '#856404',
            'ikon' => 'fa-clock',
            'keterangan' => 'Pengajuan kamu sudah dikirim dan sedang menunggu pemeriksaan Admin. Silakan menunggu informasi selanjutnya.'
        ],
        'approved' => [
            'label' => 'Disetujui',
            'warna' => '#d1e7dd',
            'teks' => '#0f5132',
            'ikon' => 'fa-circle-check',
            'keterangan' => 'Selamat! Pengajuan PKL kamu sudah disetujui Admin. Silakan perhatikan informasi penempatan PKL selanjutnya.'
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'warna' => '#f8d7da',
            'teks' => '#842029',
            'ikon' => 'fa-circle-xmark',
            'keterangan' => 'Pengajuan PKL kamu belum dapat disetujui. Periksa catatan Admin untuk mengetahui alasannya.'
        ],
        'revisi' => [
            'label' => 'Perlu Revisi',
            'warna' => '#cff4fc',
            'teks' => '#055160',
            'ikon' => 'fa-pen-to-square',
            'keterangan' => 'Pengajuan PKL kamu memerlukan perbaikan. Silakan periksa catatan Admin sebelum melakukan revisi.'
        ],
    ];

    $infoStatus = $status[$pengajuan->status] ?? [
        'label' => ucfirst($pengajuan->status),
        'warna' => '#e2e3e5',
        'teks' => '#41464b',
        'ikon' => 'fa-circle-info',
        'keterangan' => 'Silakan periksa perkembangan pengajuan PKL kamu.'
    ];

    $ekstensi = strtolower(pathinfo($pengajuan->surat_penerimaan ?? '', PATHINFO_EXTENSION));

    $urlSurat = $pengajuan->surat_penerimaan
        ? asset('storage/' . $pengajuan->surat_penerimaan)
        : null;

    $perusahaan = $pengajuan->perusahaan;
@endphp

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #172b4d;">
                Detail Pengajuan PKL
            </h4>
            <p class="text-secondary mb-0">
                Informasi lengkap pengajuan Praktik Kerja Lapangan kamu.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            @if(in_array($pengajuan->status, ['pending', 'revisi']))
                <a href="{{ route('siswa.pengajuan-pkl.edit', $pengajuan->id) }}"
                   class="btn px-3 py-2 fw-semibold"
                   style="background: #ffc928; color: #172b4d;">
                    <i class="fa-solid fa-pen-to-square me-2"></i>
                    Edit Pengajuan
                </a>
            @endif

            <a href="{{ route('siswa.pengajuan-pkl.index') }}"
               class="btn btn-light border px-3 py-2">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Kembali
            </a>

        </div>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATUS PENGAJUAN --}}
    <div class="bg-white rounded-3 shadow-sm p-4 mb-4"
         style="border-left: 5px solid #ffc928;">

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <small class="text-secondary d-block mb-2">
                    STATUS PENGAJUAN
                </small>

                <h5 class="fw-bold mb-1" style="color: #172b4d;">
                    {{ $infoStatus['label'] }}
                </h5>

                <small class="text-secondary">
                    Diajukan pada
                    {{ $pengajuan->tanggal_pengajuan?->format('d F Y') ?? '-' }}
                </small>
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background: {{ $infoStatus['warna'] }};
                         color: {{ $infoStatus['teks'] }};
                         font-size: 13px;">
                <i class="fa-solid {{ $infoStatus['ikon'] }} me-1"></i>
                {{ $infoStatus['label'] }}
            </span>
        </div>

        <hr>

        <div class="d-flex gap-2 align-items-start">
            <i class="fa-solid fa-circle-info mt-1"
               style="color: #d6a600;"></i>
            <p class="small text-secondary mb-0">
                {{ $infoStatus['keterangan'] }}
            </p>
        </div>

    </div>

    <div class="row g-4">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-8">

            {{-- INFORMASI PERUSAHAAN --}}
            <div class="bg-white rounded-3 shadow-sm p-4 mb-4">

                <h5 class="fw-bold mb-4" style="color: #172b4d;">
                    <i class="fa-solid fa-building me-2"
                       style="color: #d6a600;"></i>
                    Informasi Perusahaan
                </h5>

                <div class="d-flex align-items-center gap-3 mb-4">

                    @if($perusahaan && $perusahaan->logo)
                        <img src="{{ asset('storage/' . $perusahaan->logo) }}"
                             alt="Logo Perusahaan"
                             style="width: 65px; height: 65px; object-fit: contain;"
                             class="rounded-3 border p-1">
                    @else
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                             style="width: 65px; height: 65px; background: #eaf0f8; color: #172b4d;">
                            <i class="fa-solid fa-building fs-3"></i>
                        </div>
                    @endif

                    <div>
                        <h6 class="fw-bold mb-1" style="color: #172b4d;">
                            {{ $perusahaan->nama_perusahaan ?? 'Perusahaan tidak ditemukan' }}
                        </h6>
                        <small class="text-secondary">
                            {{ $perusahaan->bidang_usaha ?? 'Bidang usaha belum tersedia' }}
                        </small>
                    </div>

                </div>

                <hr>

                <div class="row g-3">

                    <div class="col-md-6">
                        <small class="text-secondary d-block mb-1">Posisi PKL</small>
                        <div class="fw-semibold">
                            {{ $pengajuan->posisi_pkl ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary d-block mb-1">Divisi</small>
                        <div class="fw-semibold">
                            {{ $pengajuan->divisi ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary d-block mb-1">Kota / Kabupaten</small>
                        <div class="fw-semibold">
                            {{ $pengajuan->kota_penempatan ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary d-block mb-1">Alamat Penempatan</small>
                        <div class="fw-semibold">
                            {{ $pengajuan->alamat_penempatan ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary d-block mb-1">Nomor Telepon Perusahaan</small>
                        <div class="fw-semibold">
                            {{ $perusahaan->no_telepon ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary d-block mb-1">Email Perusahaan</small>
                        <div class="fw-semibold">
                            {{ $perusahaan->email ?? '-' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <small class="text-secondary d-block mb-1">Website Perusahaan</small>
                        @if($perusahaan && $perusahaan->website)
                            <a href="{{ $perusahaan->website }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                {{ $perusahaan->website }}
                            </a>
                        @else
                            <span class="fw-semibold">-</span>
                        @endif
                    </div>

                </div>

            </div>

            {{-- PEMBIMBING INDUSTRI --}}
            <div class="bg-white rounded-3 shadow-sm p-4 mb-4">

                <h5 class="fw-bold mb-4" style="color: #172b4d;">
                    <i class="fa-solid fa-user-tie me-2"
                       style="color: #d6a600;"></i>
                    Pembimbing Industri
                </h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <small class="text-secondary d-block mb-1">
                            Nama Pembimbing
                        </small>
                        <div class="fw-semibold">
                            {{ $pengajuan->nama_pembimbing_industri ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary d-block mb-1">
                            Nomor HP Pembimbing
                        </small>
                        <div class="fw-semibold">
                            {{ $pengajuan->no_hp_pembimbing ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>

            {{-- PERIODE PKL --}}
            <div class="bg-white rounded-3 shadow-sm p-4 mb-4">

                <h5 class="fw-bold mb-4" style="color: #172b4d;">
                    <i class="fa-solid fa-calendar-days me-2"
                       style="color: #d6a600;"></i>
                    Periode Pelaksanaan PKL
                </h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="p-3 rounded-3"
                             style="background: #f8f9fb;">
                            <small class="text-secondary d-block mb-2">
                                Tanggal Mulai
                            </small>
                            <h6 class="fw-bold mb-0" style="color: #172b4d;">
                                {{ $pengajuan->tanggal_mulai?->format('d F Y') ?? '-' }}
                            </h6>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3"
                             style="background: #f8f9fb;">
                            <small class="text-secondary d-block mb-2">
                                Tanggal Selesai
                            </small>
                            <h6 class="fw-bold mb-0" style="color: #172b4d;">
                                {{ $pengajuan->tanggal_selesai?->format('d F Y') ?? '-' }}
                            </h6>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-4">

            {{-- SURAT PENERIMAAN --}}
            <div class="bg-white rounded-3 shadow-sm p-4 mb-4">

                <h5 class="fw-bold mb-3" style="color: #172b4d;">
                    <i class="fa-solid fa-file-lines me-2"
                       style="color: #d6a600;"></i>
                    Surat Penerimaan
                </h5>

                @if($urlSurat)

                    <div class="rounded-3 p-3 text-center mb-3"
                         style="background: #f8f9fb;">

                        @if(in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp']))

                            <img src="{{ $urlSurat }}"
                                 alt="Surat Penerimaan PKL"
                                 class="img-fluid rounded-2"
                                 style="max-height: 300px; object-fit: contain;">

                        @elseif($ekstensi === 'pdf')

                            <iframe src="{{ $urlSurat }}"
                                    title="Preview Surat Penerimaan"
                                    style="width: 100%; height: 400px; border: none; border-radius: 8px;">
                            </iframe>

                        @else

                            <i class="fa-solid fa-file-lines"
                               style="font-size: 65px; color: #8294ad;"></i>

                            <p class="fw-semibold mt-3 mb-0">
                                Dokumen Lampiran
                            </p>

                        @endif

                    </div>

                    <a href="{{ $urlSurat }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn w-100 mb-2 fw-semibold"
                       style="background: #172b4d; color: white;">
                        <i class="fa-solid fa-eye me-2"></i>
                        Buka Dokumen
                    </a>

                    <a href="{{ $urlSurat }}"
                       download
                       class="btn btn-outline-secondary w-100">
                        <i class="fa-solid fa-download me-2"></i>
                        Unduh Dokumen
                    </a>

                @else

                    <p class="text-secondary mb-0">
                        Dokumen belum tersedia.
                    </p>

                @endif

            </div>

            {{-- CATATAN ADMIN --}}
            <div class="bg-white rounded-3 shadow-sm p-4">

                <h5 class="fw-bold mb-3" style="color: #172b4d;">
                    <i class="fa-solid fa-comment-dots me-2"
                       style="color: #d6a600;"></i>
                    Catatan Admin
                </h5>

                @if($pengajuan->catatan_admin)

                    <div class="rounded-3 p-3"
                         style="background: #fff9e8; border: 1px solid #f5e5ae;">

                        <p class="mb-0" style="color: #66552a;">
                            {{ $pengajuan->catatan_admin }}
                        </p>

                    </div>

                @else

                    <div class="text-center py-3">
                        <i class="fa-regular fa-comment-dots mb-2"
                           style="font-size: 30px; color: #b8c3d1;"></i>

                        <p class="text-secondary small mb-0">
                            Belum ada catatan dari Admin.
                        </p>
                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
