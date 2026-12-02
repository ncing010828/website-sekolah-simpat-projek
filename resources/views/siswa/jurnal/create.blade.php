
@extends('siswa.layouts.app')

@section('content')
<style>
    .journal-page {
        max-width: 1050px;
        margin: 0 auto;
        padding: 24px 12px 40px;
        color: #26364d;
    }

    .journal-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .heading-icon {
        width: 54px;
        height: 54px;
        border-radius: 15px;
        background: #fff4c9;
        color: #172b4d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .journal-heading h4 {
        color: #172b4d;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .journal-heading p {
        color: #8290a3;
        font-size: 13px;
        margin: 0;
    }

    .journal-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 17px;
        padding: 27px;
        box-shadow: 0 5px 20px rgba(23, 43, 77, .035);
        margin-bottom: 20px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 19px;
        margin-bottom: 23px;
        border-bottom: 1px solid #edf0f4;
    }

    .section-number {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #172b4d;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
    }

    .section-heading h5 {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .section-heading small {
        display: block;
        color: #8995a6;
        font-size: 12px;
        margin-top: 3px;
    }

    .form-label {
        color: #34445c;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .required-mark {
        color: #e05252;
    }

    .form-control,
    .form-select {
        min-height: 46px;
        padding: 11px 13px;
        border: 1px solid #dfe5ed;
        border-radius: 10px;
        color: #34445c;
        font-size: 13px;
        background-color: #fff;
    }

    textarea.form-control {
        min-height: 130px;
        resize: vertical;
    }

    .form-control::placeholder {
        color: #aab3c0;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #e7b91e;
        box-shadow: 0 0 0 3px rgba(255, 201, 40, .14);
    }

    .form-hint {
        display: block;
        color: #8a96a6;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .upload-area {
        border: 1.5px dashed #d5deea;
        border-radius: 13px;
        padding: 22px;
        background: #fafbfd;
        transition: .2s;
    }

    .upload-area:hover {
        border-color: #e7b91e;
        background: #fffdf6;
    }

    .upload-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff3c4;
        color: #172b4d;
        border-radius: 12px;
        font-size: 18px;
        margin-bottom: 12px;
    }

    .upload-area .form-control {
        background: #fff;
    }

    .holiday-box {
        display: none;
        padding: 17px;
        border-radius: 12px;
        border: 1px solid #f0dfa2;
        background: #fffaf0;
        color: #6d5920;
        font-size: 13px;
        line-height: 1.6;
    }

    .holiday-box i {
        color: #d3a51b;
        font-size: 19px;
        margin-right: 8px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-top: 22px;
    }

    .btn-cancel,
    .btn-submit {
        min-height: 44px;
        padding: 11px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s;
    }

    .btn-cancel {
        background: #f0f3f7;
        color: #526176;
    }

    .btn-cancel:hover {
        background: #e5eaf0;
        color: #172b4d;
    }

    .btn-submit {
        border: none;
        background: #ffc928;
        color: #172b4d;
    }

    .btn-submit:hover {
        background: #f0ba13;
        color: #172b4d;
        transform: translateY(-1px);
    }

    @media (max-width: 576px) {
        .journal-page {
            padding: 18px 5px 30px;
        }

        .journal-card {
            padding: 19px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
        }
    }
</style>

<div class="journal-page">

    <div class="journal-heading">
        <div class="heading-icon">
            <i class="fas fa-book-open"></i>
        </div>
        <div>
            <h4>Tambah Jurnal Harian</h4>
            <p>Dokumentasikan kegiatan dan pengalaman PKL kamu.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 small">
            <i class="fas fa-exclamation-circle me-2"></i>
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <form action="{{ route('siswa.jurnal.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="journal-card">

            <div class="section-heading">
                <div class="section-number">01</div>
                <div>
                    <h5>Informasi Kegiatan</h5>
                    <small>Isi informasi kegiatan PKL yang kamu lakukan.</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">
                        Tanggal Kegiatan <span class="required-mark">*</span>
                    </label>

                    <input type="date"
                           name="tanggal"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', $tanggalTerpilih) }}"
                           required>

                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="form-hint">
                        Pilih tanggal sesuai periode PKL kamu.
                    </small>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">
                        Jenis Kegiatan <span class="required-mark">*</span>
                    </label>

                    <select name="jenis_kegiatan"
                            id="jenis_kegiatan"
                            class="form-select @error('jenis_kegiatan') is-invalid @enderror"
                            required>
                        <option value="">Pilih jenis kegiatan</option>
                        <option value="kegiatan" {{ old('jenis_kegiatan') == 'kegiatan' ? 'selected' : '' }}>
                            Kegiatan PKL
                        </option>
                        <option value="libur" {{ old('jenis_kegiatan') == 'libur' ? 'selected' : '' }}>
                            Hari Libur
                        </option>
                    </select>

                    @error('jenis_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div id="formKegiatan">

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            Jam Mulai <span class="required-mark">*</span>
                        </label>

                        <input type="time"
                               name="jam_mulai"
                               class="form-control @error('jam_mulai') is-invalid @enderror"
                               value="{{ old('jam_mulai') }}">

                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            Jam Selesai <span class="required-mark">*</span>
                        </label>

                        <input type="time"
                               name="jam_selesai"
                               class="form-control @error('jam_selesai') is-invalid @enderror"
                               value="{{ old('jam_selesai') }}">

                        @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Judul Kegiatan <span class="required-mark">*</span>
                    </label>

                    <input type="text"
                           name="judul_kegiatan"
                           class="form-control @error('judul_kegiatan') is-invalid @enderror"
                           placeholder="Contoh: Membuat desain halaman login"
                           value="{{ old('judul_kegiatan') }}">

                    @error('judul_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Deskripsi Kegiatan <span class="required-mark">*</span>
                    </label>

                    <textarea name="deskripsi"
                              rows="5"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Jelaskan kegiatan yang kamu lakukan, proses pengerjaan, dan hasilnya...">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-2">
                    <label class="form-label">
                        Foto Dokumentasi <span class="required-mark">*</span>
                    </label>

                    <div class="upload-area">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>

                        <div class="fw-bold mb-1" style="color:#172b4d; font-size:14px;">
                            Unggah Foto Kegiatan
                        </div>

                        <small class="form-hint mb-3">
                            Sertakan foto sebagai bukti dokumentasi kegiatan PKL kamu.
                        </small>

                        <input type="file"
                               name="foto[]"
                               class="form-control @error('foto') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png"
                               multiple>

                        @error('foto')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        @error('foto.*')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        <small class="form-hint">
                            Minimal 1 foto dan maksimal 5 foto. Format JPG, JPEG, PNG dengan ukuran maksimal 2 MB per foto.
                        </small>
                    </div>
                </div>

            </div>

            <div id="formLibur" class="holiday-box">
                <i class="fas fa-calendar-check"></i>
                <strong>Hari Libur</strong>
                <div class="mt-1">
                    Kamu memilih hari libur. Jam, judul, deskripsi, dan foto tidak perlu diisi.
                </div>
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('siswa.jurnal.index') }}" class="btn-cancel">
                <i class="fas fa-arrow-left"></i>
                Batal
            </a>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                Simpan Jurnal
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisKegiatan = document.getElementById('jenis_kegiatan');
    const formKegiatan = document.getElementById('formKegiatan');
    const formLibur = document.getElementById('formLibur');

    function aturForm() {
        const isKegiatan = jenisKegiatan.value === 'kegiatan';
        const isLibur = jenisKegiatan.value === 'libur';

        formKegiatan.style.display = isKegiatan ? 'block' : 'none';
        formLibur.style.display = isLibur ? 'block' : 'none';

        formKegiatan.querySelectorAll('input, textarea').forEach(function (input) {
            input.required = isKegiatan &&
                ['jam_mulai', 'jam_selesai', 'judul_kegiatan', 'deskripsi'].includes(input.name);
        });
    }

    jenisKegiatan.addEventListener('change', aturForm);
    aturForm();
});
</script>
@endsection
