
@extends('admin.layouts.app')

@section('content')
@php
    $pengajuan = $jurnal->penempatan?->pengajuan;
    $siswa = $pengajuan?->siswa;
    $perusahaan = $pengajuan?->perusahaan;
@endphp

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="{{ route('admin.rekap-jurnal.index') }}"
               class="text-decoration-none small fw-semibold"
               style="color:#b58a12;">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Rekap Jurnal
            </a>

            <h4 class="fw-bold mt-3 mb-1" style="color:#172b4d;">
                Detail Jurnal Harian
            </h4>
            <p class="text-muted mb-0">
                Informasi lengkap aktivitas harian siswa selama PKL.
            </p>
        </div>

        <span class="badge rounded-pill px-3 py-2"
              style="background:#fff4d6;color:#8a6810;">
            <i class="fas fa-book-open me-1"></i>
            Detail Jurnal
        </span>
    </div>

    <div class="row g-4">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-8">

            {{-- INFORMASI KEGIATAN --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
                        <div>
                            <h5 class="fw-bold mb-1" style="color:#172b4d;">
                                {{ $jurnal->judul_kegiatan ?? 'Jurnal Harian' }}
                            </h5>
                            <small class="text-muted">
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ $jurnal->tanggal?->translatedFormat('l, d F Y') ?? '-' }}
                            </small>
                        </div>

                        <span class="badge rounded-pill px-3 py-2"
                              style="background:{{ $jurnal->jenis_kegiatan === 'libur' ? '#f1f2f4' : '#e8f4ff' }};color:{{ $jurnal->jenis_kegiatan === 'libur' ? '#606770' : '#1765a5' }};">
                            {{ ucfirst($jurnal->jenis_kegiatan ?? '-') }}
                        </span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="rounded-3 p-3" style="background:#f7f9fc;">
                                <small class="text-muted d-block mb-1">Jam Mulai</small>
                                <div class="fw-bold" style="color:#172b4d;">
                                    <i class="far fa-clock me-2" style="color:#d6a500;"></i>
                                    {{ $jurnal->jam_mulai ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="rounded-3 p-3" style="background:#f7f9fc;">
                                <small class="text-muted d-block mb-1">Jam Selesai</small>
                                <div class="fw-bold" style="color:#172b4d;">
                                    <i class="far fa-clock me-2" style="color:#d6a500;"></i>
                                    {{ $jurnal->jam_selesai ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3" style="color:#172b4d;">
                        Deskripsi Kegiatan
                    </h6>

                    <div class="rounded-3 p-3"
                         style="background:#fafbfd;border:1px solid #edf0f4;line-height:1.8;">
                        {{ $jurnal->deskripsi ?: 'Tidak ada deskripsi kegiatan.' }}
                    </div>

                </div>
            </div>

            {{-- LAMPIRAN --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3"
                             style="width:42px;height:42px;background:#fff4d6;color:#a77c00;">
                            <i class="fas fa-paperclip"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="color:#172b4d;">
                                Lampiran Jurnal
                            </h6>
                            <small class="text-muted">
                                {{ $jurnal->berkas->count() }} file dilampirkan
                            </small>
                        </div>
                    </div>

                    @forelse($jurnal->berkas as $berkas)
                        @php
                            $path = $berkas->getAttribute('file_path')
                                ?? $berkas->getAttribute('path')
                                ?? $berkas->getAttribute('foto');
                        @endphp

                        <div class="rounded-3 p-3 mb-2"
                             style="background:#f7f9fc;border:1px solid #edf0f4;">

                            @if($path)
                                <a href="{{ asset('storage/' . $path) }}"
                                   target="_blank"
                                   class="text-decoration-none">
                                    <i class="fas fa-image me-2" style="color:#b58a12;"></i>
                                    Lihat lampiran
                                    <i class="fas fa-external-link-alt ms-1 small"></i>
                                </a>
                            @else
                                <span class="text-muted small">
                                    <i class="fas fa-file me-2"></i>
                                    Lampiran tersedia, tetapi lokasi file belum dapat ditampilkan.
                                </span>
                            @endif

                        </div>
                    @empty
                        <div class="text-center py-4 rounded-3"
                             style="background:#f7f9fc;">
                            <i class="far fa-image fa-2x mb-2"
                               style="color:#cbd3df;"></i>
                            <p class="text-muted small mb-0">
                                Belum ada lampiran pada jurnal ini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- KOMENTAR GURU --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3"
                             style="width:42px;height:42px;background:#eaf0fb;color:#244675;">
                            <i class="fas fa-comment-dots"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="color:#172b4d;">
                                Catatan Guru Pembimbing
                            </h6>
                            <small class="text-muted">
                                Komentar pada jurnal harian siswa
                            </small>
                        </div>
                    </div>

                    @if($jurnal->catatan_guru)
                        <div class="rounded-3 p-3"
                             style="background:#f0f5ff;border-left:4px solid #315b91;line-height:1.8;">
                            {{ $jurnal->catatan_guru }}
                        </div>
                    @else
                        <div class="rounded-3 p-3 text-center"
                             style="background:#f7f9fc;">
                            <i class="far fa-comment fa-2x mb-2"
                               style="color:#cbd3df;"></i>
                            <p class="text-muted small mb-0">
                                Belum ada komentar dari Guru Pembimbing.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-4">

            {{-- IDENTITAS SISWA --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4" style="color:#172b4d;">
                        <i class="fas fa-user-graduate me-2" style="color:#d6a500;"></i>
                        Identitas Siswa
                    </h6>

                    <div class="text-center mb-4">
                        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3"
                             style="width:65px;height:65px;background:#eaf0fb;color:#244675;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>

                        <h6 class="fw-bold mb-1" style="color:#172b4d;">
                            {{ $siswa?->nama ?? '-' }}
                        </h6>
                        <small class="text-muted">
                            NISN: {{ $siswa?->nisn ?? '-' }}
                        </small>
                    </div>

                    <hr style="border-color:#edf0f4;">

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Kelas</small>
                        <span class="fw-semibold">
                            {{ $siswa?->kelas ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <small class="text-muted d-block mb-1">Jurusan</small>
                        <span class="fw-semibold">
                            {{ $siswa?->jurusan ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- INFORMASI PKL --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4" style="color:#172b4d;">
                        <i class="fas fa-building me-2" style="color:#d6a500;"></i>
                        Informasi PKL
                    </h6>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Perusahaan</small>
                        <span class="fw-semibold">
                            {{ $perusahaan?->nama_perusahaan ?? $perusahaan?->nama ?? '-' }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Tanggal Mulai</small>
                        <span class="fw-semibold">
                            {{ $pengajuan?->tanggal_mulai?->format('d M Y') ?? '-' }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Tanggal Selesai</small>
                        <span class="fw-semibold">
                            {{ $pengajuan?->tanggal_selesai?->format('d M Y') ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <small class="text-muted d-block mb-1">Status Penempatan</small>
                        <span class="badge rounded-pill px-3 py-2"
                              style="background:#e8f5ed;color:#237344;">
                            {{ ucfirst($jurnal->penempatan?->status ?? '-') }}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .card {
        transition: box-shadow .2s ease;
    }

    .card:hover {
        box-shadow: 0 6px 20px rgba(23,43,77,.07) !important;
    }
</style>
@endsection