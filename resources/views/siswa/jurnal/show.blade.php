
@extends('siswa.layouts.app')

@section('content')
@php
    $punyaKomentar = !empty($jurnal->catatan_guru);

    $waktuDibuat = $jurnal->created_at
        ? $jurnal->created_at->timezone('Asia/Jakarta')
        : null;

    $waktuDiperbarui = $jurnal->updated_at
        ? $jurnal->updated_at->timezone('Asia/Jakarta')
        : null;

    $jumlahFoto = $jurnal->berkas->count();
@endphp

<style>
    .report-page {
        color: #26364d;
    }

    .report-header {
        background: linear-gradient(125deg, #172b4d, #29466f);
        color: white;
        padding: 28px;
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .report-header::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border: 35px solid rgba(255,255,255,.06);
        border-radius: 50%;
        right: -45px;
        top: -65px;
    }

    .report-header h3 {
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .report-header p,
    .report-header .header-meta {
        position: relative;
        z-index: 1;
    }

    .report-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(23,43,77,.035);
    }

    .section-heading {
        color: #172b4d;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .info-box {
        background: #f8fafc;
        border: 1px solid #edf1f5;
        padding: 15px;
        border-radius: 12px;
        height: 100%;
    }

    .info-label {
        color: #8492a6;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .info-value {
        color: #26364d;
        font-weight: 600;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-recorded {
        background: #e7f6ed;
        color: #218653;
    }

    .status-comment {
        background: #fff3d6;
        color: #9b6b00;
    }

    .activity-description {
        background: #f8fafc;
        padding: 18px;
        border-radius: 12px;
        line-height: 1.8;
        white-space: pre-line;
        color: #52627a;
    }

    .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 14px;
    }

    .photo-item {
        display: block;
        overflow: hidden;
        border-radius: 12px;
        background: #f1f5f9;
    }

    .photo-item img {
        width: 100%;
        height: 170px;
        object-fit: cover;
        transition: transform .25s ease;
    }

    .photo-item:hover img {
        transform: scale(1.04);
    }

    .comment-box {
        background: #fff9e9;
        border: 1px solid #f8e8b8;
        border-left: 4px solid #ffc928;
        border-radius: 12px;
        padding: 20px;
        color: #604b19;
        line-height: 1.8;
        white-space: pre-line;
    }

    .time-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 13px 0;
    }

    .time-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .time-created {
        background: #e9f2ff;
        color: #3274c5;
    }

    .time-updated {
        background: #fff3d6;
        color: #a8790c;
    }

    .time-label {
        color: #8492a6;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .time-value {
        color: #26364d;
        font-weight: 700;
        font-size: 14px;
    }

    .time-zone {
        color: #8492a6;
        font-size: 11px;
    }

    .btn-back {
        background: #eef2f7;
        color: #34445c;
        border: none;
        border-radius: 9px;
        padding: 10px 16px;
    }

    .btn-edit {
        background: #ffc928;
        color: #172b4d;
        font-weight: 700;
        border: none;
        border-radius: 9px;
        padding: 10px 17px;
    }

    .btn-back:hover {
        background: #e1e7ef;
        color: #172b4d;
    }

    .btn-edit:hover {
        background: #f2bb15;
        color: #172b4d;
    }

    @media (max-width: 576px) {
        .report-header {
            padding: 21px;
        }

        .report-card {
            padding: 18px;
        }

        .photo-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="container-fluid py-3 report-page">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color:#172b4d;">
                Detail Jurnal Harian
            </h4>
            <p class="text-muted mb-0">
                Informasi dan riwayat laporan kegiatan PKL.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('siswa.jurnal.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>

            <a href="{{ route('siswa.jurnal.edit', $jurnal->id) }}" class="btn btn-edit">
                <i class="fas fa-edit me-1"></i> Edit Laporan
            </a>
        </div>
    </div>

    {{-- REPORT BANNER --}}
    <div class="report-header">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="text-uppercase mb-2"
                     style="font-size:11px;letter-spacing:2px;color:#ffc928;">
                    SIMPATI • Daily Activity Report
                </div>

                <h3 class="mb-2">Laporan Kegiatan PKL</h3>

                <p class="mb-3" style="color:#d5deeb;">
                    {{ $jurnal->tanggal->translatedFormat('l, d F Y') }}
                </p>

                <div class="header-meta d-flex flex-wrap gap-3"
                     style="font-size:12px;color:#d5deeb;">
                    <span>
                        <i class="fas fa-calendar-check me-1"></i>
                        {{ $jurnal->jenis_kegiatan === 'kegiatan' ? 'Hari Kegiatan' : 'Hari Libur' }}
                    </span>

                    <span>
                        <i class="fas fa-images me-1"></i>
                        {{ $jumlahFoto }} Dokumentasi
                    </span>
                </div>
            </div>

            <div>
                @if($punyaKomentar)
                    <span class="status-pill status-comment">
                        <i class="fas fa-comment-dots"></i> Ada Komentar
                    </span>
                @else
                    <span class="status-pill status-recorded">
                        <i class="fas fa-check-circle"></i> Tercatat
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- INFORMASI KEGIATAN --}}
    <div class="report-card">
        <h5 class="section-heading">
            <i class="fas fa-clipboard-list me-2"></i>
            Informasi Kegiatan
        </h5>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="info-box">
                    <div class="info-label">Tanggal Kegiatan</div>
                    <div class="info-value">
                        {{ $jurnal->tanggal->translatedFormat('d F Y') }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-box">
                    <div class="info-label">Jenis Laporan</div>
                    <div class="info-value">
                        {{ $jurnal->jenis_kegiatan === 'kegiatan' ? 'Kegiatan PKL' : 'Libur' }}
                    </div>
                </div>
            </div>

            @if($jurnal->jenis_kegiatan === 'kegiatan')
                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Jam Mulai</div>
                        <div class="info-value">
                            <i class="far fa-clock me-1"></i>
                            {{ $jurnal->jam_mulai ? \Carbon\Carbon::parse($jurnal->jam_mulai)->format('H:i') . ' WIB' : '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Jam Selesai</div>
                        <div class="info-value">
                            <i class="far fa-clock me-1"></i>
                            {{ $jurnal->jam_selesai ? \Carbon\Carbon::parse($jurnal->jam_selesai)->format('H:i') . ' WIB' : '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-box">
                        <div class="info-label">Judul Kegiatan</div>
                        <div class="info-value">
                            {{ $jurnal->judul_kegiatan }}
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-label mb-2">Deskripsi Kegiatan</div>
                    <div class="activity-description">{{ $jurnal->deskripsi }}</div>
                </div>
            @else
                <div class="col-12">
                    <div class="info-box text-muted">
                        <i class="fas fa-calendar-check me-2"></i>
                        Tidak ada kegiatan PKL karena hari libur.
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- DOKUMENTASI --}}
    <div class="report-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="section-heading mb-0">
                <i class="fas fa-images me-2"></i>
                Dokumentasi Kegiatan
            </h5>

            <span class="text-muted small">{{ $jumlahFoto }} Foto</span>
        </div>

        @if($jumlahFoto > 0)
            <div class="photo-grid">
                @foreach($jurnal->berkas as $berkas)
                    <a href="{{ asset('storage/' . $berkas->nama_file) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="photo-item">
                        <img
                            src="{{ asset('storage/' . $berkas->nama_file) }}"
                            alt="Dokumentasi jurnal"
                            loading="lazy"
                        >
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-4 text-muted">
                <i class="fas fa-image fa-2x mb-2"></i>
                <p class="mb-0">Belum ada dokumentasi yang diunggah.</p>
            </div>
        @endif
    </div>

    {{-- RIWAYAT WAKTU --}}
    <div class="report-card">
        <h5 class="section-heading">
            <i class="fas fa-history me-2"></i>
            Riwayat Laporan
        </h5>

        <div class="time-item">
            <div class="time-icon time-created">
                <i class="fas fa-paper-plane"></i>
            </div>

            <div>
                <div class="time-label">Pertama Kali Dikirim</div>

                <div class="time-value">
                    {{ $waktuDibuat ? $waktuDibuat->translatedFormat('d F Y') : '-' }}
                </div>

                <div class="time-zone">
                    {{ $waktuDibuat ? $waktuDibuat->format('H:i:s') . ' WIB' : '-' }}
                </div>
            </div>
        </div>

        <hr class="my-1">

        <div class="time-item">
            <div class="time-icon time-updated">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <div class="time-label">Terakhir Diperbarui</div>

                <div class="time-value">
                    {{ $waktuDiperbarui ? $waktuDiperbarui->translatedFormat('d F Y') : '-' }}
                </div>

                <div class="time-zone">
                    {{ $waktuDiperbarui ? $waktuDiperbarui->format('H:i:s') . ' WIB' : '-' }}
                </div>
            </div>
        </div>

        <div class="mt-3 p-3 rounded-3"
             style="background:#f8fafc;color:#8492a6;font-size:12px;">
            <i class="fas fa-info-circle me-1"></i>
            Waktu dicatat otomatis oleh sistem menggunakan zona waktu WIB (Asia/Jakarta).
        </div>
    </div>

    {{-- KOMENTAR GURU --}}
    <div class="report-card">
        <h5 class="section-heading">
            <i class="fas fa-comment-dots me-2"></i>
            Catatan Guru Pembimbing
        </h5>

        @if($punyaKomentar)
            <div class="comment-box">
                <div class="fw-bold mb-2">
                    <i class="fas fa-user-tie me-2"></i>
                    Guru Pembimbing
                </div>

                {{ $jurnal->catatan_guru }}
            </div>
        @else
            <div class="text-center py-4 text-muted">
                <i class="far fa-comment-dots fa-2x mb-2"></i>
                <p class="mb-0">
                    Belum ada komentar dari Guru Pembimbing.
                </p>
            </div>
        @endif
    </div>

    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('siswa.jurnal.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Jurnal
        </a>
    </div>

</div>
@endsection
