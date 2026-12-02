
@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan PKL')
@section('page-heading', 'Detail Pengajuan PKL')

@push('styles')
<style>
    .detail-header {
        background: linear-gradient(120deg, #172b4d, #294773);
        border-radius: 15px;
        padding: 25px;
        color: white;
        margin-bottom: 24px;
    }

    .detail-header h4 {
        font-weight: 700;
    }

    .detail-header p {
        color: #d5deec;
        font-size: 12px;
    }

    .btn-back {
        color: white;
        border: 1px solid rgba(255,255,255,.4);
        border-radius: 8px;
        padding: 8px 13px;
        font-size: 12px;
        text-decoration: none;
    }

    .btn-back:hover {
        background: white;
        color: #172b4d;
    }

    .detail-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(23,43,77,.04);
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #edf0f5;
    }

    .heading-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #fff4cf;
        color: #9a7200;
        font-size: 16px;
    }

    .card-heading h6 {
        color: #172b4d;
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .card-heading small {
        color: #98a2b3;
        font-size: 10px;
    }

    .info-item {
        margin-bottom: 18px;
    }

    .info-label {
        display: block;
        color: #98a2b3;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .info-value {
        color: #344054;
        font-size: 12px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .company-logo {
        width: 58px;
        height: 58px;
        border-radius: 12px;
        object-fit: cover;
        border: 1px solid #edf0f5;
    }

    .company-placeholder {
        width: 58px;
        height: 58px;
        border-radius: 12px;
        background: #edf2fa;
        color: #172b4d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-pending {
        background: #fff4cf;
        color: #946200;
    }

    .status-approved {
        background: #dcf7e9;
        color: #16764b;
    }

    .status-revisi {
        background: #dff4fc;
        color: #176c91;
    }

    .status-rejected {
        background: #fee4e2;
        color: #b42318;
    }

    .document-box {
        background: #f8f9fc;
        border: 1px dashed #d5dce8;
        border-radius: 11px;
        padding: 18px;
    }

    .document-icon {
        width: 43px;
        height: 43px;
        border-radius: 10px;
        background: #fee4e2;
        color: #c0392b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .btn-document {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 9px 13px;
        font-size: 11px;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
    }

    .btn-document:hover {
        background: #ffc928;
        color: #172b4d;
    }

    .preview-area {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #e3e8ef;
    }

    .preview-frame {
        width: 100%;
        height: 650px;
        border: 1px solid #e3e8ef;
        border-radius: 10px;
        background: #f1f3f7;
    }

    .preview-image {
        display: block;
        max-width: 100%;
        max-height: 650px;
        margin: auto;
        object-fit: contain;
        border-radius: 9px;
    }

    .decision-card {
        position: sticky;
        top: 20px;
    }

    .decision-card textarea {
        font-size: 12px;
        border-radius: 8px;
        border-color: #e3e8ef;
    }

    .decision-card textarea:focus {
        border-color: #ffc928;
        box-shadow: 0 0 0 3px rgba(255,201,40,.15);
    }

    .btn-approve,
    .btn-revision,
    .btn-reject {
        width: 100%;
        border: none;
        border-radius: 8px;
        padding: 11px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-approve {
        background: #198754;
        color: white;
    }

    .btn-approve:hover {
        background: #146c43;
    }

    .btn-revision {
        background: #ffc928;
        color: #172b4d;
    }

    .btn-reject {
        background: #dc3545;
        color: white;
    }

    .btn-reject:hover {
        background: #bb2d3b;
    }

    .note-box {
        background: #fff9e8;
        border: 1px solid #f5e4ae;
        border-radius: 9px;
        padding: 13px;
        color: #795b12;
        font-size: 11px;
    }

    @media(max-width: 768px) {
        .detail-header {
            padding: 20px;
        }

        .decision-card {
            position: static;
        }

        .preview-frame {
            height: 450px;
        }
    }
</style>
@endpush

@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Pemeriksaan',
        'approved' => 'Disetujui',
        'revisi' => 'Perlu Revisi',
        'rejected' => 'Ditolak',
    ];

    $statusClass = [
        'pending' => 'status-pending',
        'approved' => 'status-approved',
        'revisi' => 'status-revisi',
        'rejected' => 'status-rejected',
    ];

    $suratUrl = $pengajuan->surat_penerimaan
        ? asset('storage/' . $pengajuan->surat_penerimaan)
        : null;

    $extension = $pengajuan->surat_penerimaan
        ? strtolower(pathinfo($pengajuan->surat_penerimaan, PATHINFO_EXTENSION))
        : '';

    $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);
    $isPdf = $extension === 'pdf';
@endphp

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="detail-header">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="mb-3">
                    <a href="{{ route('admin.pengajuan-pkl.index') }}" class="btn-back">
                        <i class="fa-solid fa-arrow-left me-2"></i>
                        Kembali
                    </a>
                </div>

                <h4 class="mb-2">Detail Pengajuan PKL</h4>
                <p class="mb-3">
                    Periksa informasi dan dokumen pengajuan PKL siswa.
                </p>

                <span class="status-badge {{ $statusClass[$pengajuan->status] ?? '' }}">
                    {{ $statusLabels[$pengajuan->status] ?? $pengajuan->status }}
                </span>
            </div>

            <div class="text-end">
                <small style="color:#d5deec;font-size:11px;">
                    Nomor Pengajuan
                </small>
                <div class="fw-bold fs-5">
                    #{{ str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="row">

        {{-- KOLOM INFORMASI --}}
        <div class="col-lg-8">

            {{-- DATA SISWA --}}
            <div class="detail-card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <h6>Informasi Siswa</h6>
                        <small>Identitas siswa yang mengajukan PKL</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Nama Lengkap</span>
                            <div class="info-value">{{ $pengajuan->siswa->nama ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">NISN</span>
                            <div class="info-value">{{ $pengajuan->siswa->nisn ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Kelas</span>
                            <div class="info-value">{{ $pengajuan->siswa->kelas ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Jurusan</span>
                            <div class="info-value">{{ $pengajuan->siswa->jurusan ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Nomor HP</span>
                            <div class="info-value">{{ $pengajuan->siswa->no_hp ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Email Akun</span>
                            <div class="info-value">{{ $pengajuan->siswa->user->email ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="info-item">
                            <span class="info-label">Alamat Siswa</span>
                            <div class="info-value">{{ $pengajuan->siswa->alamat ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DATA PERUSAHAAN --}}
            <div class="detail-card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <div>
                        <h6>Informasi Perusahaan</h6>
                        <small>Tempat pelaksanaan PKL</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 mb-4">
                    @if ($pengajuan->perusahaan && $pengajuan->perusahaan->logo)
                        <img
                            src="{{ asset('storage/' . $pengajuan->perusahaan->logo) }}"
                            class="company-logo"
                            alt="Logo Perusahaan"
                        >
                    @else
                        <div class="company-placeholder">
                            <i class="fa-solid fa-building"></i>
                        </div>
                    @endif

                    <div>
                        <h6 class="fw-bold mb-1" style="color:#172b4d;">
                            {{ $pengajuan->perusahaan->nama_perusahaan ?? '-' }}
                        </h6>
                        <small class="text-secondary">
                            {{ $pengajuan->perusahaan->bidang_usaha ?? '-' }}
                        </small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Posisi PKL</span>
                            <div class="info-value">{{ $pengajuan->posisi_pkl ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Divisi / Bagian</span>
                            <div class="info-value">{{ $pengajuan->divisi ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Kota Penempatan</span>
                            <div class="info-value">
                                {{ $pengajuan->kota_penempatan ?? $pengajuan->perusahaan->kota ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="info-item">
                            <span class="info-label">Alamat Penempatan</span>
                            <div class="info-value">
                                {{ $pengajuan->alamat_penempatan ?? $pengajuan->perusahaan->alamat ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PERIODE PKL --}}
            <div class="detail-card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <h6>Periode Pelaksanaan PKL</h6>
                        <small>Jadwal rencana pelaksanaan PKL</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Tanggal Mulai</span>
                            <div class="info-value">
                                {{ $pengajuan->tanggal_mulai?->format('d/m/Y') ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Tanggal Selesai</span>
                            <div class="info-value">
                                {{ $pengajuan->tanggal_selesai?->format('d/m/Y') ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Tanggal Pengajuan</span>
                            <div class="info-value">
                                {{ $pengajuan->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PEMBIMBING INDUSTRI --}}
            <div class="detail-card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                        <h6>Pembimbing Industri</h6>
                        <small>Kontak pembimbing dari perusahaan</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Nama Pembimbing</span>
                            <div class="info-value">
                                {{ $pengajuan->nama_pembimbing_industri ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Nomor HP Pembimbing</span>
                            <div class="info-value">
                                {{ $pengajuan->no_hp_pembimbing ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DOKUMEN SURAT PENERIMAAN --}}
            <div class="detail-card" id="dokumen-penerimaan">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <h6>Surat Penerimaan PKL</h6>
                        <small>Dokumen bukti penerimaan dari perusahaan</small>
                    </div>
                </div>

                @if ($suratUrl)

                    <div class="document-box">
                        <div class="d-flex align-items-center gap-3 flex-wrap">

                            <div class="document-icon">
                                <i class="fa-solid {{ $isImage ? 'fa-file-image' : 'fa-file-pdf' }}"></i>
                            </div>

                            <div class="flex-grow-1">
                                <div class="fw-semibold" style="font-size:12px;color:#344054;">
                                    Surat Penerimaan PKL
                                </div>
                                <small class="text-secondary" style="font-size:10px;">
                                    Format {{ strtoupper($extension) }}
                                </small>
                            </div>

                            <a href="{{ $suratUrl }}"
                               download
                               class="btn-document">
                                <i class="fa-solid fa-download me-1"></i>
                                Download
                            </a>

                        </div>

                        {{-- TOMBOL LIHAT DOKUMEN --}}
                        <div class="mt-3">
                            <button
                                type="button"
                                class="btn-document"
                                id="btnLihatDokumen"
                                onclick="bukaPratinjau()">
                                <i class="fa-solid fa-eye me-1"></i>
                                Lihat Dokumen
                            </button>
                        </div>

                        {{-- AREA PRATINJAU --}}
                        <div id="areaPratinjau" class="preview-area" hidden>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                                <div>
                                    <h6 class="fw-bold mb-1" style="color:#172b4d;">
                                        Pratinjau Dokumen
                                    </h6>
                                    <small class="text-secondary">
                                        Surat penerimaan PKL siswa
                                    </small>
                                </div>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary btn-sm"
                                    onclick="tutupPratinjau()">
                                    <i class="fa-solid fa-arrow-left me-1"></i>
                                    Kembali
                                </button>

                            </div>

                            @if ($isImage)

                                <img
                                    src="{{ $suratUrl }}"
                                    alt="Surat Penerimaan PKL"
                                    class="preview-image"
                                >

                            @elseif ($isPdf)

                                <iframe
                                    src="{{ $suratUrl }}#toolbar=1"
                                    class="preview-frame"
                                    title="Pratinjau Surat Penerimaan PKL">
                                </iframe>

                            @else

                                <div class="alert alert-warning">
                                    Format dokumen ini belum mendukung pratinjau.
                                    Silakan download dokumen untuk membukanya.
                                </div>

                            @endif

                        </div>
                    </div>

                @else

                    <div class="alert alert-warning mb-0" style="font-size:12px;">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        Dokumen surat penerimaan belum tersedia.
                    </div>

                @endif
            </div>

            {{-- CATATAN ADMIN --}}
            @if ($pengajuan->catatan_admin)
                <div class="detail-card">
                    <div class="card-heading">
                        <div class="heading-icon">
                            <i class="fa-solid fa-comment-dots"></i>
                        </div>
                        <div>
                            <h6>Catatan Admin</h6>
                            <small>Catatan pemeriksaan pengajuan</small>
                        </div>
                    </div>

                    <div class="note-box">
                        {{ $pengajuan->catatan_admin }}
                    </div>
                </div>
            @endif

        </div>

        {{-- KOLOM KEPUTUSAN --}}
        <div class="col-lg-4">

            <div class="detail-card decision-card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div>
                        <h6>Keputusan Admin</h6>
                        <small>Tindakan pemeriksaan pengajuan</small>
                    </div>
                </div>

                @if ($pengajuan->status == 'pending')

                    <div class="note-box mb-3">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Pastikan seluruh informasi dan dokumen sudah diperiksa sebelum mengambil keputusan.
                    </div>

                    <form
                        action="{{ route('admin.pengajuan-pkl.approve', $pengajuan->id) }}"
                        method="POST"
                        class="mb-3"
                        onsubmit="return confirm('Yakin ingin menyetujui pengajuan PKL ini?')">
                        @csrf

                        <button type="submit" class="btn-approve">
                            <i class="fa-solid fa-check-circle me-2"></i>
                            Setujui Pengajuan
                        </button>
                    </form>

                    <hr>

                    <form
                        action="{{ route('admin.pengajuan-pkl.revisi', $pengajuan->id) }}"
                        method="POST"
                        class="mb-4"
                        onsubmit="return confirm('Yakin ingin meminta revisi?')">
                        @csrf

                        <label class="form-label fw-semibold">
                            Catatan Revisi
                        </label>

                        <textarea
                            name="catatan_admin"
                            class="form-control mb-2"
                            rows="3"
                            placeholder="Jelaskan bagian yang harus diperbaiki..."
                            required
                            maxlength="1000"></textarea>

                        <button type="submit" class="btn-revision">
                            <i class="fa-solid fa-rotate me-2"></i>
                            Minta Revisi
                        </button>
                    </form>

                    <hr>

                    <form
                        action="{{ route('admin.pengajuan-pkl.reject', $pengajuan->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menolak pengajuan PKL ini?')">
                        @csrf

                        <label class="form-label fw-semibold">
                            Alasan Penolakan
                        </label>

                        <textarea
                            name="catatan_admin"
                            class="form-control mb-2"
                            rows="3"
                            placeholder="Tuliskan alasan penolakan..."
                            required
                            maxlength="1000"></textarea>

                        <button type="submit" class="btn-reject">
                            <i class="fa-solid fa-xmark me-2"></i>
                            Tolak Pengajuan
                        </button>
                    </form>

                @elseif ($pengajuan->status == 'revisi')

                    <div class="note-box mb-3">
                        Pengajuan ini berstatus perlu revisi. Periksa kembali informasi yang telah diperbarui siswa.
                    </div>

                    <form
                        action="{{ route('admin.pengajuan-pkl.approve', $pengajuan->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menyetujui pengajuan ini?')">
                        @csrf

                        <button type="submit" class="btn-approve">
                            <i class="fa-solid fa-check-circle me-2"></i>
                            Setujui Pengajuan
                        </button>
                    </form>

                @elseif ($pengajuan->status == 'approved')

                    <div class="text-center py-3">
                        <i class="fa-solid fa-circle-check text-success fa-3x mb-3"></i>
                        <h6 class="fw-bold text-success">Pengajuan Disetujui</h6>
                        <p class="text-secondary" style="font-size:11px;">
                            Penempatan PKL telah dibuat.
                        </p>
                    </div>

                @elseif ($pengajuan->status == 'rejected')

                    <div class="text-center py-3">
                        <i class="fa-solid fa-circle-xmark text-danger fa-3x mb-3"></i>
                        <h6 class="fw-bold text-danger">Pengajuan Ditolak</h6>
                        <p class="text-secondary" style="font-size:11px;">
                            Pengajuan ini sudah ditolak oleh Admin.
                        </p>
                    </div>

                @endif
            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    function bukaPratinjau() {
        const area = document.getElementById('areaPratinjau');
        const tombol = document.getElementById('btnLihatDokumen');

        if (!area || !tombol) return;

        area.hidden = false;
        tombol.hidden = true;

        area.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function tutupPratinjau() {
        const area = document.getElementById('areaPratinjau');
        const tombol = document.getElementById('btnLihatDokumen');

        if (!area || !tombol) return;

        area.hidden = true;
        tombol.hidden = false;

        document.getElementById('dokumen-penerimaan').scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
</script>
@endpush
