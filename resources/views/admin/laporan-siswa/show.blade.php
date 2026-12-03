
@extends('admin.layouts.app')

@section('title', 'Detail Laporan Siswa')
@section('page-heading', 'Detail Laporan Siswa')

@section('content')

<style>
    .page-header {
        margin-bottom: 24px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #172b4d;
        background: white;
        border: 1px solid #e5eaf1;
        padding: 9px 15px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 18px;
        transition: .2s;
    }

    .btn-back:hover {
        background: #172b4d;
        color: white;
    }

    .page-header h4 {
        color: #172b4d;
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-header p {
        font-size: 12px;
        color: #8994a8;
        margin: 0;
    }

    .info-card {
        background: white;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,.04);
        height: 100%;
    }

    .card-heading {
        font-size: 14px;
        font-weight: 700;
        color: #172b4d;
        margin-bottom: 20px;
    }

    .info-item {
        margin-bottom: 17px;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        display: block;
        font-size: 10px;
        color: #929caf;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 12px;
        color: #34415a;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 12px rgba(0,0,0,.04);
        height: 100%;
    }

    .stat-card h3 {
        font-size: 23px;
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .stat-card p {
        font-size: 11px;
        color: #8994a8;
        margin: 0;
    }

    .journal-card {
        background: white;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,.04);
    }

    .journal-item {
        position: relative;
        padding: 0 0 25px 25px;
        border-left: 2px solid #e9edf4;
        margin-left: 7px;
    }

    .journal-item:last-child {
        border-left-color: transparent;
        padding-bottom: 0;
    }

    .journal-dot {
        position: absolute;
        left: -7px;
        top: 2px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #ffc928;
        border: 2px solid white;
        box-shadow: 0 0 0 2px #ffc928;
    }

    .journal-date {
        font-size: 11px;
        color: #929caf;
        margin-bottom: 6px;
    }

    .journal-title {
        font-size: 13px;
        font-weight: 700;
        color: #172b4d;
        margin-bottom: 8px;
    }

    .journal-description {
        font-size: 12px;
        color: #657188;
        line-height: 1.7;
        white-space: pre-line;
    }

    .journal-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 12px;
        font-size: 10px;
        color: #8994a8;
    }

    .journal-meta i {
        margin-right: 4px;
    }

    .journal-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        background: #e8f7ef;
        color: #219653;
    }

    .comment-box {
        margin-top: 14px;
        padding: 13px 15px;
        background: #fff8e5;
        border-left: 3px solid #ffc928;
        border-radius: 8px;
    }

    .comment-box strong {
        font-size: 11px;
        color: #8a6800;
    }

    .comment-box p {
        font-size: 11px;
        color: #6c5b2c;
        margin: 6px 0 0;
        line-height: 1.6;
        white-space: pre-line;
    }

    .journal-photo {
        width: 125px;
        height: 100px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #e5eaf1;
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px;
        color: #929caf;
        font-size: 12px;
    }

    .empty-state i {
        font-size: 32px;
        margin-bottom: 12px;
        color: #c5ccda;
    }
</style>

@php
    $pengajuan = $penempatan->pengajuan;
    $siswa = $pengajuan?->siswa;
    $perusahaan = $pengajuan?->perusahaan;

    $totalBerkas = $jurnals->sum(function ($jurnal) {
        return $jurnal->berkas->count();
    });
@endphp

<!-- HEADER -->
<div class="page-header">

    <a href="{{ route('admin.laporan-siswa.index') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Laporan Siswa
    </a>

    <h4>Detail Laporan PKL Siswa</h4>

    <p>
        Informasi penempatan dan riwayat kegiatan siswa selama PKL.
    </p>

</div>

<!-- IDENTITAS DAN INFORMASI PKL -->
<div class="row g-3 mb-4">

    <div class="col-lg-6">
        <div class="info-card">

            <h5 class="card-heading">
                <i class="fa-solid fa-user-graduate me-2"></i>
                Identitas Siswa
            </h5>

            <div class="info-item">
                <span class="info-label">Nama Lengkap</span>
                <div class="info-value">{{ $siswa?->nama ?? '-' }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">NISN</span>
                <div class="info-value">{{ $siswa?->nisn ?? '-' }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Kelas</span>
                <div class="info-value">{{ $siswa?->kelas ?? '-' }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Jurusan</span>
                <div class="info-value">{{ $siswa?->jurusan ?? '-' }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Nomor HP</span>
                <div class="info-value">{{ $siswa?->no_hp ?? '-' }}</div>
            </div>

        </div>
    </div>

    <div class="col-lg-6">
        <div class="info-card">

            <h5 class="card-heading">
                <i class="fa-solid fa-building me-2"></i>
                Informasi Penempatan PKL
            </h5>

            <div class="info-item">
                <span class="info-label">Nama Perusahaan</span>
                <div class="info-value">
                    {{ $perusahaan?->nama_perusahaan ?? $perusahaan?->nama ?? '-' }}
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Posisi PKL</span>
                <div class="info-value">{{ $pengajuan?->posisi_pkl ?? '-' }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Tanggal Mulai</span>
                <div class="info-value">
                    {{ $pengajuan?->tanggal_mulai?->format('d F Y') ?? '-' }}
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Tanggal Selesai</span>
                <div class="info-value">
                    {{ $pengajuan?->tanggal_selesai?->format('d F Y') ?? '-' }}
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Status Penempatan</span>
                <div class="info-value">
                    {{ ucfirst($penempatan->status ?? '-') }}
                </div>
            </div>

        </div>
    </div>

</div>

<!-- RINGKASAN JURNAL -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <h3>{{ $totalJurnal }}</h3>
            <p>Total Jurnal Tercatat</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <h3>{{ $totalKomentar }}</h3>
            <p>Jurnal dengan Komentar Guru</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <h3>{{ $totalBerkas }}</h3>
            <p>Total Foto/Berkas Kegiatan</p>
        </div>
    </div>

</div>

<!-- RIWAYAT JURNAL -->
<div class="journal-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h5 class="card-heading mb-1">
                <i class="fa-solid fa-book-open me-2"></i>
                Riwayat Jurnal Harian
            </h5>

            <small class="text-secondary" style="font-size:11px;">
                Daftar kegiatan siswa selama melaksanakan PKL.
            </small>
        </div>

        <span class="journal-status">
            {{ $totalJurnal }} Jurnal
        </span>

    </div>

    @forelse($jurnals as $jurnal)

        <div class="journal-item">

            <div class="journal-dot"></div>

            <div class="journal-date">
                <i class="fa-regular fa-calendar me-1"></i>
                {{ $jurnal->tanggal?->format('d F Y') ?? '-' }}
            </div>

            <div class="journal-title">
                {{ $jurnal->judul_kegiatan ?? 'Kegiatan PKL' }}
            </div>

            <div class="mb-2">
                <span class="journal-status">
                    {{ ucfirst(str_replace('_', ' ', $jurnal->jenis_kegiatan ?? 'Kegiatan')) }}
                </span>
            </div>

            <div class="journal-description">
                {{ $jurnal->deskripsi ?? '-' }}
            </div>

            <div class="journal-meta">

                <span>
                    <i class="fa-regular fa-clock"></i>
                    {{ $jurnal->jam_mulai ?? '-' }}
                    -
                    {{ $jurnal->jam_selesai ?? '-' }}
                </span>

                <span>
                    <i class="fa-solid fa-paperclip"></i>
                    {{ $jurnal->berkas->count() }} Berkas
                </span>

            </div>

            <!-- FOTO / BERKAS -->
            @if($jurnal->berkas->isNotEmpty())

                <div class="d-flex flex-wrap gap-2 mt-3">

                    @foreach($jurnal->berkas as $berkas)

                        @if($berkas->file_path)
                            <a href="{{ asset('storage/' . $berkas->file_path) }}"
                               target="_blank"
                               rel="noopener noreferrer">

                                <img
                                    src="{{ asset('storage/' . $berkas->file_path) }}"
                                    alt="Bukti kegiatan jurnal"
                                    class="journal-photo"
                                >

                            </a>
                        @endif

                    @endforeach

                </div>

            @endif

            <!-- KOMENTAR GURU -->
            @if($jurnal->catatan_guru)

                <div class="comment-box">

                    <strong>
                        <i class="fa-solid fa-comment-dots me-1"></i>
                        Catatan Guru Pembimbing
                    </strong>

                    <p>{{ $jurnal->catatan_guru }}</p>

                </div>

            @endif

        </div>

    @empty

        <div class="empty-state">
            <i class="fa-solid fa-book-open d-block"></i>
            Belum ada jurnal harian yang tercatat untuk siswa ini.
        </div>

    @endforelse

</div>

@endsection
