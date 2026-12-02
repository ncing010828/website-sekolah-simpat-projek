
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Perusahaan Mitra</h4>
            <p class="text-muted mb-0">Tambahkan informasi perusahaan mitra PKL.</p>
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

    <form action="{{ route('admin.perusahaan.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">

                <h6 class="fw-bold mb-3">Informasi Perusahaan</h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Logo Perusahaan</label>
                    <input type="file" name="logo"
                           class="form-control"
                           accept="image/*">
                    <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Perusahaan *</label>
                        <input type="text" name="nama_perusahaan"
                               class="form-control"
                               value="{{ old('nama_perusahaan') }}"
                               placeholder="Masukkan nama perusahaan"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Bidang Usaha *</label>
                        <input type="text" name="bidang_usaha"
                               class="form-control"
                               value="{{ old('bidang_usaha') }}"
                               placeholder="Contoh: Teknologi Informasi"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat *</label>
                    <textarea name="alamat" class="form-control"
                              rows="3" required
                              placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kota *</label>
                        <input type="text" name="kota"
                               class="form-control"
                               value="{{ old('kota') }}"
                               placeholder="Masukkan kota"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon *</label>
                        <input type="text" name="no_telepon"
                               class="form-control"
                               value="{{ old('no_telepon') }}"
                               placeholder="Masukkan nomor telepon"
                               required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="email@perusahaan.com">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Website</label>
                        <input type="text" name="website"
                               class="form-control"
                               value="{{ old('website') }}"
                               placeholder="www.perusahaan.com">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Perusahaan</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="4"
                              placeholder="Ceritakan profil singkat perusahaan">{{ old('deskripsi') }}</textarea>
                </div>

                <hr class="my-4">

                <h6 class="fw-bold mb-3">Jurusan yang Tersedia</h6>
                <p class="text-muted small">Pilih jurusan yang dapat melaksanakan PKL di perusahaan ini.</p>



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
                       {{ in_array($nilai, old('jurusan_tersedia', [])) ? 'checked' : '' }}>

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

                <div class="mb-3">
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('admin.perusahaan.index') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-warning fw-semibold">
                <i class="fa-solid fa-save me-1"></i> Simpan Perusahaan
            </button>
        </div>

    </form>
</div>
@endsection
