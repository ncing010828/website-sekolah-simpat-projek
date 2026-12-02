
@extends('siswa.layouts.app')

@section('title', 'Ajukan Perusahaan')
@section('page-heading', 'Ajukan Perusahaan')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h5 class="fw-bold">Pengajuan Perusahaan Baru</h5>
        <p class="text-secondary small">
            Lengkapi informasi perusahaan yang belum tersedia di daftar mitra SIMPATI.
        </p>
    </div>

    <div class="alert border-0 mb-4"
         style="background:#eaf2ff; color:#24436b; border-radius:12px;">
        <i class="fa-solid fa-circle-info me-2"></i>
        Pengajuan akan diperiksa oleh Admin. Perusahaan baru masuk ke daftar mitra setelah disetujui.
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

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="content-card p-4">

        <form action="{{ route('siswa.pengajuan-perusahaan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <h6 class="fw-bold mb-3">Informasi Perusahaan</h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Nama Perusahaan <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nama_perusahaan"
                           class="form-control"
                           value="{{ old('nama_perusahaan') }}"
                           placeholder="Masukkan nama perusahaan" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Bidang Usaha <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="bidang_usaha"
                           class="form-control"
                           value="{{ old('bidang_usaha') }}"
                           placeholder="Contoh: Teknologi Informasi" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Logo Perusahaan <span class="text-danger">*</span>
                    </label>
                    <input type="file" name="logo"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp"
                           required>
                    <small class="text-secondary">
                        Format JPG, PNG, WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Jurusan yang Tersedia
                        <span class="text-danger">*</span>
                    </label>

                    <p class="text-secondary small">
                        Pilih jurusan yang dapat menerima siswa PKL di perusahaan tersebut.
                        Kamu bisa memilih lebih dari satu.
                    </p>

                    <div class="row g-3">

                        @foreach ($daftarJurusan as $jurusan)
                            <div class="col-md-6">
                                <div class="form-check border rounded-3 p-3 ps-5">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="jurusan_tersedia[]"
                                        value="{{ $jurusan }}"
                                        id="jurusan{{ $loop->index }}"
                                        {{ in_array($jurusan, old('jurusan_tersedia', [])) ? 'checked' : '' }}>

                                    <label class="form-check-label"
                                           for="jurusan{{ $loop->index }}">
                                        {{ $jurusan }}
                                    </label>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Alamat Lengkap <span class="text-danger">*</span>
                    </label>
                    <textarea name="alamat" class="form-control" rows="3"
                              placeholder="Masukkan alamat perusahaan"
                              required>{{ old('alamat') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Kota <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="kota" class="form-control"
                           value="{{ old('kota') }}"
                           placeholder="Masukkan kota" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Nomor Telepon <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="no_telepon" class="form-control"
                           value="{{ old('no_telepon') }}"
                           placeholder="Masukkan nomor telepon" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Email perusahaan (opsional)">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Website</label>
                    <input type="text" name="website" class="form-control"
                           value="{{ old('website') }}"
                           placeholder="Contoh: https://perusahaan.com">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Deskripsi Perusahaan
                    </label>
                    <textarea name="deskripsi" class="form-control" rows="4"
                              placeholder="Ceritakan secara singkat tentang perusahaan">{{ old('deskripsi') }}</textarea>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('siswa.perusahaan.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit" class="btn"
                        style="background:#172b4d; color:white;">
                    <i class="fa-solid fa-paper-plane me-2"></i>
                    Kirim Pengajuan
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
