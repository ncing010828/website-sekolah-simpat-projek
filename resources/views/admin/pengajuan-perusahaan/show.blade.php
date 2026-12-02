
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Pengajuan Perusahaan</h4>
            <p class="text-muted mb-0">
                Periksa informasi perusahaan yang diajukan siswa.
            </p>
        </div>

        <a href="{{ route('admin.pengajuan-perusahaan.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- INFORMASI PERUSAHAAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Informasi Perusahaan</h5>
        </div>

        <div class="card-body">

            {{-- LOGO --}}
            <div class="text-center mb-4">
                @if($pengajuan->logo)
                    <img
                        src="{{ asset('storage/' . $pengajuan->logo) }}"
                        alt="Logo Perusahaan"
                        style="width: 140px; height: 140px; object-fit: contain; border: 1px solid #eee; border-radius: 12px; padding: 10px;"
                    >
                @else
                    <div class="d-inline-flex align-items-center justify-content-center"
                         style="width: 140px; height: 140px; background: #f1f3f5; border-radius: 12px;">
                        <i class="fa-solid fa-building fa-3x text-secondary"></i>
                    </div>
                    <p class="text-muted small mt-2">Logo belum tersedia</p>
                @endif
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted">Nama Perusahaan</small>
                    <p class="fw-semibold">
                        {{ $pengajuan->nama_perusahaan }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Bidang Usaha</small>
                    <p class="fw-semibold">
                        {{ $pengajuan->bidang_usaha ?: '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Kota</small>
                    <p>{{ $pengajuan->kota ?: '-' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nomor Telepon</small>
                    <p>{{ $pengajuan->no_telepon ?: '-' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Email</small>
                    <p>{{ $pengajuan->email ?: '-' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Website</small>
                    <p>{{ $pengajuan->website ?: '-' }}</p>
                </div>

                <div class="col-12">
                    <small class="text-muted">Alamat Lengkap</small>
                    <p>{{ $pengajuan->alamat ?: '-' }}</p>
                </div>

                <div class="col-12">
                    <small class="text-muted">Deskripsi</small>
                    <p>{{ $pengajuan->deskripsi ?: '-' }}</p>
                </div>

            </div>
        </div>
    </div>

    {{-- JURUSAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Jurusan yang Tersedia</h5>
        </div>

        <div class="card-body">

            @php
                $jurusanTersedia = $pengajuan->jurusan_tersedia ?? [];
            @endphp

            @if(count($jurusanTersedia) > 0)
                <div class="d-flex flex-wrap gap-2">
                    @foreach($jurusanTersedia as $jurusan)
                        <span class="badge bg-primary px-3 py-2">
                            {{ $jurusan }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">
                    Informasi jurusan belum tersedia.
                </p>
            @endif

        </div>
    </div>

    {{-- INFORMASI SISWA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Informasi Siswa Pengaju</h5>
        </div>

        <div class="card-body">
            <p class="mb-2">
                <strong>Nama:</strong>
                {{ $pengajuan->siswa->nama ?? '-' }}
            </p>

            <p class="mb-2">
                <strong>NISN:</strong>
                {{ $pengajuan->siswa->nisn ?? '-' }}
            </p>

            <p class="mb-0">
                <strong>Jurusan Siswa:</strong>
                {{ $pengajuan->siswa->jurusan ?? '-' }}
            </p>
        </div>
    </div>

    {{-- STATUS DAN TINDAKAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Status Pengajuan</h5>
        </div>

        <div class="card-body">

            @if($pengajuan->status === 'pending')

                <span class="badge bg-warning text-dark mb-3">
                    Menunggu Persetujuan
                </span>

                <div class="d-flex flex-wrap gap-2">

                    <form action="{{ route('admin.pengajuan-perusahaan.approve', $pengajuan->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menyetujui pengajuan ini?')">
                        @csrf

                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-1"></i>
                            Setujui Pengajuan
                        </button>
                    </form>

                    <button type="button"
                            class="btn btn-danger"
                            data-bs-toggle="collapse"
                            data-bs-target="#formTolak">
                        <i class="fas fa-times me-1"></i>
                        Tolak Pengajuan
                    </button>

                </div>

                {{-- FORM PENOLAKAN --}}
                <div class="collapse mt-3" id="formTolak">
                    <form action="{{ route('admin.pengajuan-perusahaan.reject', $pengajuan->id) }}"
                          method="POST">
                        @csrf

                        <label class="form-label fw-semibold">
                            Alasan Penolakan
                        </label>

                        <textarea name="catatan_admin"
                                  class="form-control mb-3"
                                  rows="3"
                                  required
                                  maxlength="1000"
                                  placeholder="Tuliskan alasan pengajuan ditolak...">{{ old('catatan_admin') }}</textarea>

                        @error('catatan_admin')
                            <div class="text-danger small mb-2">
                                {{ $message }}
                            </div>
                        @enderror

                        <button type="submit" class="btn btn-danger">
                            Kirim Penolakan
                        </button>
                    </form>
                </div>

            @elseif($pengajuan->status === 'approved')

                <span class="badge bg-success mb-3">Disetujui</span>

                <p class="mb-0">
                    Perusahaan sudah ditambahkan ke data Perusahaan Mitra.
                </p>

            @else

                <span class="badge bg-danger mb-3">Ditolak</span>

                <p class="mb-1">
                    <strong>Alasan penolakan:</strong>
                </p>

                <p class="mb-0">
                    {{ $pengajuan->catatan_admin ?: '-' }}
                </p>

            @endif

        </div>
    </div>

</div>
@endsection
