
@extends('siswa.layouts.app')

@section('title', 'Dashboard Siswa')
@section('page-heading', 'Dashboard Siswa')

@section('content')

@php
    $statusPengajuan = [
        'pending' => [
            'label' => 'Menunggu Verifikasi',
            'class' => 'warning',
            'icon' => 'fa-clock'
        ],
        'approved' => [
            'label' => 'Disetujui',
            'class' => 'success',
            'icon' => 'fa-circle-check'
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'class' => 'danger',
            'icon' => 'fa-circle-xmark'
        ],
        'revisi' => [
            'label' => 'Perlu Perbaikan',
            'class' => 'info',
            'icon' => 'fa-rotate'
        ],
    ];

    $status = $pengajuanTerbaru
        ? ($statusPengajuan[$pengajuanTerbaru->status] ?? [
            'label' => ucfirst($pengajuanTerbaru->status),
            'class' => 'secondary',
            'icon' => 'fa-circle-info'
        ])
        : null;
@endphp

<div class="container-fluid px-0">

    {{-- IDENTITAS SISWA --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-1">
                {{ $siswa->nama ?? auth()->user()->name }}
            </h5>

            <small class="text-secondary">
                {{ $siswa->kelas }} - {{ $siswa->jurusan }}
            </small>
        </div>

        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
            <i class="fa-solid fa-circle-check me-1"></i>
            Siswa Aktif
        </span>
    </div>

    {{-- SAPAAN --}}
    <div class="p-4 mb-4"
         style="background:#172b4d; border-radius:14px; color:white;">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="badge mb-2"
                      style="background:#ffc928; color:#172b4d;">
                    SIMPATI
                </span>

                <h4 class="fw-bold mb-2">
                    Halo, {{ $siswa->nama ?? auth()->user()->name }}! 👋
                </h4>

                <p class="mb-0 small" style="color:#dce4f0;">
                    Pantau perkembangan dan aktivitas PKL-mu melalui Dashboard SIMPATI.
                </p>
            </div>

            <i class="fa-solid fa-graduation-cap"
               style="font-size:55px; color:#ffc928;"></i>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="content-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="fa-solid fa-file-circle-check fs-4"></i>
                    </div>

                    <div>
                        <small class="text-secondary">Status Pengajuan PKL</small>

                        <h6 class="fw-bold mb-0">
                            {{ $status['label'] ?? 'Belum Mengajukan' }}
                        </h6>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="content-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-success-subtle text-success">
                        <i class="fa-solid fa-book-open fs-4"></i>
                    </div>

                    <div>
                        <small class="text-secondary">Total Jurnal Tercatat</small>

                        <h4 class="fw-bold mb-0">
                            {{ $totalJurnal }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI PENGAJUAN PKL --}}
    <div class="content-card mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h6 class="fw-bold mb-0">
                <i class="fa-solid fa-file-signature me-2 text-primary"></i>
                Informasi Pengajuan PKL
            </h6>

            @if($status)
                <span class="badge bg-{{ $status['class'] }}-subtle text-{{ $status['class'] }} px-3 py-2">
                    <i class="fa-solid {{ $status['icon'] }} me-1"></i>
                    {{ $status['label'] }}
                </span>
            @endif
        </div>

        @if($pengajuanTerbaru)

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-secondary">Posisi PKL</small>
                    <div class="fw-semibold">
                        {{ $pengajuanTerbaru->posisi_pkl }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Tanggal Pengajuan</small>
                    <div class="fw-semibold">
                        {{ $pengajuanTerbaru->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Tanggal Mulai</small>
                    <div class="fw-semibold">
                        {{ $pengajuanTerbaru->tanggal_mulai?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Tanggal Selesai</small>
                    <div class="fw-semibold">
                        {{ $pengajuanTerbaru->tanggal_selesai?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>

                @if($pengajuanTerbaru->catatan_admin)
                    <div class="col-12">
                        <div class="alert alert-info mb-0">
                            <strong>Catatan Admin:</strong>
                            <p class="mb-0 mt-1">
                                {{ $pengajuanTerbaru->catatan_admin }}
                            </p>
                        </div>
                    </div>
                @endif

            </div>

        @else

            <div class="text-center py-4">
                <i class="fa-solid fa-folder-open text-secondary"
                   style="font-size:40px;"></i>

                <h6 class="fw-bold mt-3">
                    Belum Ada Pengajuan PKL
                </h6>

                <p class="text-secondary small mb-0">
                    Kamu belum mengajukan PKL melalui sistem SIMPATI.
                </p>
            </div>

        @endif

    </div>

    {{-- INFORMASI PERUSAHAAN --}}
    <div class="content-card mb-4">

        <h6 class="fw-bold mb-3">
            <i class="fa-solid fa-building me-2 text-primary"></i>
            Informasi Perusahaan PKL
        </h6>

        @if($pengajuanTerbaru?->perusahaan)

            <h5 class="fw-bold">
                {{ $pengajuanTerbaru->perusahaan->nama_perusahaan }}
            </h5>

            <div class="row g-3 mt-1">

                <div class="col-md-6">
                    <small class="text-secondary">Bidang Usaha</small>
                    <div>
                        {{ $pengajuanTerbaru->perusahaan->bidang_usaha ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Kota</small>
                    <div>
                        {{ $pengajuanTerbaru->perusahaan->kota ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Alamat</small>
                    <div>
                        {{ $pengajuanTerbaru->perusahaan->alamat ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Telepon Perusahaan</small>
                    <div>
                        {{ $pengajuanTerbaru->perusahaan->no_telepon ?? '-' }}
                    </div>
                </div>

            </div>

        @else

            <p class="text-secondary small mb-0">
                Informasi perusahaan akan muncul setelah kamu mengajukan PKL.
            </p>

        @endif

    </div>

    {{-- GURU PEMBIMBING --}}
    <div class="content-card mb-4">

        <h6 class="fw-bold mb-3">
            <i class="fa-solid fa-chalkboard-user me-2 text-primary"></i>
            Guru Pembimbing
        </h6>

        @if($guruPembimbing?->guru)

            <div class="d-flex align-items-center gap-3">

                <div class="rounded-circle bg-primary-subtle text-primary p-3">
                    <i class="fa-solid fa-user-tie fs-4"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-1">
                        {{ $guruPembimbing->guru->name }}
                    </h6>

                    <small class="text-secondary">
                        Guru Pembimbing PKL
                    </small>

                    <div class="small mt-1">
                        {{ $guruPembimbing->guru->email }}
                    </div>
                </div>

            </div>

        @else

            <p class="text-secondary small mb-0">
                Guru pembimbing belum ditetapkan oleh Admin.
            </p>

        @endif

        @if($pengajuanTerbaru?->nama_pembimbing_industri)
            <hr>

            <small class="text-secondary">Pembimbing dari Industri</small>

            <div class="fw-semibold">
                {{ $pengajuanTerbaru->nama_pembimbing_industri }}
            </div>

            <small class="text-secondary">
                {{ $pengajuanTerbaru->no_hp_pembimbing ?? '-' }}
            </small>
        @endif

    </div>

    {{-- JURNAL TERBARU --}}
    <div class="content-card mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <h6 class="fw-bold mb-0">
                <i class="fa-solid fa-book me-2 text-primary"></i>
                Jurnal Harian Terbaru
            </h6>

            <a href="{{ route('siswa.jurnal.index') }}"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua
                <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>

        </div>

        @if($jurnalTerbaru->isNotEmpty())

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kegiatan</th>
                            <th>Jenis</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($jurnalTerbaru as $jurnal)

                            <tr>
                                <td>
                                    {{ $jurnal->tanggal->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $jurnal->judul_kegiatan ?? ucfirst($jurnal->jenis_kegiatan) }}
                                </td>

                                <td>
                                    {{ ucfirst($jurnal->jenis_kegiatan) }}
                                </td>

                                <td>
                                    @if($jurnal->catatan_guru)
                                        <span class="badge bg-warning-subtle text-warning">
                                            Ada Komentar
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success">
                                            Tercatat
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="text-center py-4">
                <i class="fa-solid fa-book-open text-secondary"
                   style="font-size:35px;"></i>

                <p class="text-secondary small mt-3 mb-0">
                    Belum ada jurnal harian yang tercatat.
                </p>
            </div>

        @endif

    </div>

    {{-- PANDUAN --}}
    <div class="content-card mb-4" id="panduan-simpati">

        <h6 class="fw-bold mb-3">
            <i class="fa-solid fa-circle-info me-2 text-primary"></i>
            Panduan Penggunaan SIMPATI
        </h6>

        <p class="text-secondary small mb-0">
            Gunakan menu di sebelah kiri untuk mengakses daftar perusahaan,
            pengajuan PKL, jurnal harian, kunjungan industri, dan penilaian.
            Pastikan seluruh kegiatan PKL tercatat dengan baik.
        </p>

    </div>

</div>

@endsection
