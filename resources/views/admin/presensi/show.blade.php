
@extends('admin.layouts.app')

@section('content')

<style>
    .detail-page {
        font-family: 'Poppins', sans-serif;
        color: #24344d;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .detail-header h4 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .detail-header p {
        color: #8993a4;
        font-size: 13px;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        padding: 23px;
        margin-bottom: 20px;
    }

    .detail-card h6 {
        font-weight: 700;
        margin-bottom: 20px;
    }

    .detail-label {
        color: #929baa;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 13px;
        font-weight: 600;
        color: #24344d;
        margin-bottom: 20px;
        overflow-wrap: anywhere;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-hadir {
        background: #e5f7ed;
        color: #16834b;
    }

    .status-izin {
        background: #fff4d9;
        color: #a36b00;
    }

    .status-sakit {
        background: #ffebeb;
        color: #c43c3c;
    }

    .status-libur {
        background: #eaf0fa;
        color: #49658d;
    }

    .photo-preview {
        width: 100%;
        max-width: 450px;
        border-radius: 12px;
        border: 1px solid #edf0f5;
        object-fit: cover;
    }

    .btn-back {
        background: #172b4d;
        color: white;
        border-radius: 9px;
        padding: 9px 16px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #263e66;
        color: white;
    }

    .btn-map {
        background: #fff4d9;
        color: #926900;
        border-radius: 8px;
        padding: 8px 13px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .btn-map:hover {
        background: #ffebbb;
        color: #755700;
    }
</style>

<div class="detail-page">

    {{-- HEADER --}}
    <div class="detail-header">

        <div>
            <h4>Detail Presensi PKL</h4>
            <p>Informasi lengkap kehadiran siswa.</p>
        </div>

        <a href="{{ route('admin.presensi.index') }}" class="btn-back">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Kembali
        </a>

    </div>


    {{-- INFORMASI SISWA --}}
    <div class="detail-card">

        <h6>
            <i class="fa-solid fa-user-graduate me-2"></i>
            Informasi Siswa
        </h6>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-label">Nama Siswa</div>
                <div class="detail-value">
                    {{ $presensi->penempatan?->pengajuan?->siswa?->nama ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">NISN</div>
                <div class="detail-value">
                    {{ $presensi->penempatan?->pengajuan?->siswa?->nisn ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Kelas</div>
                <div class="detail-value">
                    {{ $presensi->penempatan?->pengajuan?->siswa?->kelas ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Jurusan</div>
                <div class="detail-value">
                    {{ $presensi->penempatan?->pengajuan?->siswa?->jurusan ?? '-' }}
                </div>
            </div>

        </div>

    </div>


    {{-- INFORMASI PRESENSI --}}
    <div class="detail-card">

        <h6>
            <i class="fa-solid fa-clipboard-check me-2"></i>
            Informasi Kehadiran
        </h6>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-label">Tanggal Presensi</div>
                <div class="detail-value">
                    {{ $presensi->tanggal?->format('d F Y') ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Status Kehadiran</div>
                <div class="detail-value">
                    <span class="status-badge status-{{ $presensi->status }}">
                        {{ ucfirst($presensi->status) }}
                    </span>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Jam Masuk</div>
                <div class="detail-value">
                    {{ $presensi->jam_masuk ? substr($presensi->jam_masuk, 0, 5) : '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Jam Pulang</div>
                <div class="detail-value">
                    {{ $presensi->jam_pulang ? substr($presensi->jam_pulang, 0, 5) : '-' }}
                </div>
            </div>

            <div class="col-12">
                <div class="detail-label">Keterangan</div>
                <div class="detail-value">
                    {{ $presensi->keterangan ?: 'Tidak ada keterangan.' }}
                </div>
            </div>

        </div>

    </div>


    {{-- FOTO BUKTI --}}
    <div class="detail-card">

        <h6>
            <i class="fa-solid fa-camera me-2"></i>
            Foto Bukti Presensi
        </h6>

        @if($presensi->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($presensi->foto))

            <a href="{{ asset('storage/' . $presensi->foto) }}" target="_blank">
                <img
                    src="{{ asset('storage/' . $presensi->foto) }}"
                    alt="Foto bukti presensi"
                    class="photo-preview"
                >
            </a>

            <p class="text-muted small mt-2">
                Klik foto untuk melihat ukuran penuh.
            </p>

        @else

            <div class="text-muted small">
                <i class="fa-solid fa-image me-2"></i>
                Tidak ada foto bukti presensi.
            </div>

        @endif

    </div>


    {{-- LOKASI GPS --}}
    <div class="detail-card">

        <h6>
            <i class="fa-solid fa-location-dot me-2"></i>
            Lokasi Presensi
        </h6>

        @if($presensi->latitude && $presensi->longitude)

            <div class="row">

                <div class="col-md-6">
                    <div class="detail-label">Latitude</div>
                    <div class="detail-value">
                        {{ $presensi->latitude }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Longitude</div>
                    <div class="detail-value">
                        {{ $presensi->longitude }}
                    </div>
                </div>

            </div>

            <a
                href="https://www.google.com/maps?q={{ $presensi->latitude }},{{ $presensi->longitude }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-map"
            >
                <i class="fa-solid fa-map-location-dot me-1"></i>
                Lihat Lokasi di Google Maps
            </a>

        @else

            <div class="text-muted small">
                <i class="fa-solid fa-location-crosshairs me-2"></i>
                Lokasi GPS tidak tersedia untuk presensi ini.
            </div>

        @endif

    </div>

</div>

@endsection
