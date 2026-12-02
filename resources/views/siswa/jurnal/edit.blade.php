
@extends('siswa.layouts.app')

@section('content')
<style>
    .form-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .page-title {
        color: #172b4d;
        font-weight: 700;
    }

    .form-label {
        color: #34445c;
        font-weight: 600;
        font-size: 14px;
    }

    .form-control, .form-select {
        border-radius: 9px;
        padding: 11px 13px;
        border-color: #dce3ec;
    }

    .form-control:focus, .form-select:focus {
        border-color: #ffc928;
        box-shadow: 0 0 0 3px rgba(255, 201, 40, .15);
    }

    .btn-submit {
        background: #ffc928;
        color: #172b4d;
        font-weight: 700;
        border: none;
        padding: 11px 22px;
        border-radius: 9px;
    }

    .btn-back {
        background: #eef2f7;
        color: #34445c;
        border: none;
        padding: 11px 18px;
        border-radius: 9px;
    }

    .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 14px;
    }

    .photo-grid img {
        width: 100%;
        height: 130px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e8edf3;
    }

    .required-mark {
        color: #dc3545;
    }
</style>

<div class="container-fluid py-3">

    <div class="mb-4">
        <h4 class="page-title mb-1">Edit Jurnal Harian</h4>
        <p class="text-muted mb-0">
            Perbarui catatan kegiatan PKL kamu.
        </p>
    </div>

    <form action="{{ route('siswa.jurnal.update', $jurnal->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-card">
            <h5 class="page-title mb-4">Informasi Kegiatan</h5>

            <div class="mb-3">
                <label class="form-label">
                    Tanggal <span class="required-mark">*</span>
                </label>

                <input
                    type="date"
                    name="tanggal"
                    class="form-control @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', $jurnal->tanggal->format('Y-m-d')) }}"
                    required
                >

                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Jenis Kegiatan <span class="required-mark">*</span>
                </label>

                <select
                    name="jenis_kegiatan"
                    id="jenis_kegiatan"
                    class="form-select @error('jenis_kegiatan') is-invalid @enderror"
                    required
                >
                    <option value="kegiatan" {{ old('jenis_kegiatan', $jurnal->jenis_kegiatan) == 'kegiatan' ? 'selected' : '' }}>
                        Kegiatan PKL
                    </option>

                    <option value="libur" {{ old('jenis_kegiatan', $jurnal->jenis_kegiatan) == 'libur' ? 'selected' : '' }}>
                        Libur
                    </option>
                </select>

                @error('jenis_kegiatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div id="formKegiatan">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Jam Mulai <span class="required-mark">*</span>
                        </label>

                        <input
                            type="time"
                            name="jam_mulai"
                            class="form-control @error('jam_mulai') is-invalid @enderror"
                            value="{{ old('jam_mulai', $jurnal->jam_mulai ? \Carbon\Carbon::parse($jurnal->jam_mulai)->format('H:i') : '') }}"
                        >

                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Jam Selesai <span class="required-mark">*</span>
                        </label>

                        <input
                            type="time"
                            name="jam_selesai"
                            class="form-control @error('jam_selesai') is-invalid @enderror"
                            value="{{ old('jam_selesai', $jurnal->jam_selesai ? \Carbon\Carbon::parse($jurnal->jam_selesai)->format('H:i') : '') }}"
                        >

                        @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Judul Kegiatan <span class="required-mark">*</span>
                    </label>

                    <input
                        type="text"
                        name="judul_kegiatan"
                        class="form-control @error('judul_kegiatan') is-invalid @enderror"
                        value="{{ old('judul_kegiatan', $jurnal->judul_kegiatan) }}"
                        placeholder="Masukkan judul kegiatan"
                    >

                    @error('judul_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Deskripsi Kegiatan <span class="required-mark">*</span>
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="5"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Ceritakan kegiatan yang kamu lakukan..."
                    >{{ old('deskripsi', $jurnal->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div id="formLibur" class="alert alert-light border" style="display:none;">
                <i class="fas fa-calendar-check me-2"></i>
                Kamu memilih hari libur.
            </div>
        </div>

        <div class="form-card">
            <h5 class="page-title mb-3">
                <i class="fas fa-images me-2"></i>Dokumentasi Saat Ini
            </h5>

            @if($jurnal->berkas->count() > 0)
                <div class="photo-grid mb-3">
                    @foreach($jurnal->berkas as $berkas)
                        <a href="{{ asset('storage/' . $berkas->nama_file) }}" target="_blank">
                            <img
                                src="{{ asset('storage/' . $berkas->nama_file) }}"
                                alt="Foto dokumentasi jurnal"
                            >
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-muted">Belum ada foto dokumentasi.</p>
            @endif

            <div class="mb-2">
                <label class="form-label">Tambah Foto Dokumentasi</label>

                <input
                    type="file"
                    name="foto[]"
                    class="form-control @error('foto') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png"
                    multiple
                >

                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @error('foto.*')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Foto lama tetap tersimpan. Maksimal 5 foto gabungan,
                    format JPG, JPEG, atau PNG, maksimal 2 MB per foto.
                </small>
            </div>
        </div>

        @if($jurnal->catatan_guru)
            <div class="form-card">
                <h5 class="page-title mb-3">
                    <i class="fas fa-comment-dots me-2"></i>Catatan Guru Pembimbing
                </h5>

                <div class="alert alert-warning mb-0">
                    {{ $jurnal->catatan_guru }}
                </div>

                <small class="text-muted d-block mt-2">
                    Catatan Guru tetap tersimpan meskipun kamu mengedit jurnal.
                </small>
            </div>
        @endif

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('siswa.jurnal.show', $jurnal->id) }}" class="btn btn-back">
                Batal
            </a>

            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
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

            formKegiatan.style.display = isKegiatan ? 'block' : 'none';
            formLibur.style.display = jenisKegiatan.value === 'libur' ? 'block' : 'none';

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
