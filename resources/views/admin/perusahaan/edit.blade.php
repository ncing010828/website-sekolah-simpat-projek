
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Perusahaan Mitra</h4>
            <p class="text-muted mb-0">Perbarui informasi perusahaan mitra PKL.</p>
        </div>

        <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.perusahaan.update', $perusahaan->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">

                <h6 class="fw-bold mb-3">Informasi Perusahaan</h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Logo Perusahaan</label>

                    @if ($perusahaan->logo)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $perusahaan->logo) }}"
                                 alt="Logo perusahaan"
                                 style="width:110px;height:110px;object-fit:contain;border:1px solid #eee;border-radius:10px;padding:8px;">
                        </div>
                    @endif

                    <input type="file" name="logo"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti logo. Maksimal 2 MB.
                    </small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Perusahaan *</label>
                        <input type="text" name="nama_perusahaan"
                               class="form-control"
                               value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Bidang Usaha *</label>
                        <input type="text" name="bidang_usaha"
                               class="form-control"
                               value="{{ old('bidang_usaha', $perusahaan->bidang_usaha) }}"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat *</label>
                    <textarea name="alamat" class="form-control"
                              rows="3" required>{{ old('alamat', $perusahaan->alamat) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kota *</label>
                        <input type="text" name="kota"
                               class="form-control"
                               value="{{ old('kota', $perusahaan->kota) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon *</label>
                        <input type="text" name="no_telepon"
                               class="form-control"
                               value="{{ old('no_telepon', $perusahaan->no_telepon) }}"
                               required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email', $perusahaan->email) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Website</label>
                        <input type="text" name="website"
                               class="form-control"
                               value="{{ old('website', $perusahaan->website) }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Perusahaan</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="4">{{ old('deskripsi', $perusahaan->deskripsi) }}</textarea>
                </div>

                <hr class="my-4">

                <h6 class="fw-bold mb-3">Jurusan yang Tersedia</h6>
                <p class="text-muted small">
                    Pilih jurusan yang dapat melaksanakan PKL di perusahaan ini.
                </p>



@php
    $daftarJurusan = [
        'Teknik Pemesinan (TPM)' => 'Teknik Pemesinan (TPM)',
        'Teknik Pengelasan (TL)' => 'Teknik Pengelasan (TL)',
        'Teknik Kendaraan Ringan Otomotif (TKRO)' => 'Teknik Kendaraan Ringan Otomotif (TKRO)',
        'Teknik Bodi Otomotif (TPBO)' => 'Teknik Bodi Otomotif (TPBO)',
        'Rekayasa Perangkat Lunak (RPL)' => 'Rekayasa Perangkat Lunak',
        'Teknik Komputer dan Jaringan (TKJ)' => 'Teknik Komputer dan Jaringan (TKJ)',
        'Desain Komunikasi Visual (DKV)' => 'Desain Komunikasi Visual (DKV)',
        'Teknik Mekatronika (MKT)' => 'Teknik Mekatronika (MKT)',
        'Agribisnis Tanaman Pangan dan Hortikultura (ATPH)' => 'Agribisnis Tanaman Pangan dan Hortikultura (ATPH)',
        'Agribisnis Pengolahan Hasil Pertanian (APHP)' => 'Agribisnis Pengolahan Hasil Pertanian (APHP)',
    ];

    $jurusanTerpilih = old(
        'jurusan_tersedia',
        $perusahaan->jurusan_tersedia ?? []
    );
@endphp



<div class="row">
    @foreach ($daftarJurusan as $label => $nilai)
        <div class="col-md-6 mb-2">
            <div class="form-check">
                <input class="form-check-input"
                       type="checkbox"
                       name="jurusan_tersedia[]"
                       value="{{ $nilai }}"
                       id="jurusan{{ $loop->index }}"
                       {{ in_array($nilai, $jurusanTerpilih) ? 'checked' : '' }}>

                <label class="form-check-label"
                       for="jurusan{{ $loop->index }}">
                    {{ $label }}
                </label>
            </div>
        </div>
    @endforeach
</div>



                <hr class="my-4">

                <h6 class="fw-bold mb-3">Status Perusahaan</h6>

                <select name="status" class="form-select" required>
                    <option value="aktif"
                        {{ old('status', $perusahaan->status) == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        {{ old('status', $perusahaan->status) == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('admin.perusahaan.index') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-warning fw-semibold">
                <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection
