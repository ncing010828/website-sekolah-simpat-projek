
@extends('siswa.layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('siswa.pengajuan-pkl.show', $pengajuan->id) }}"
           class="text-decoration-none text-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Detail Pengajuan
        </a>

        <h3 class="fw-bold mt-3 mb-1">Edit Pengajuan PKL</h3>
        <p class="text-muted mb-0">
            Perbarui informasi pengajuan PKL kamu sesuai kondisi terbaru.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('error'))
        <div class="alert alert-danger rounded-3">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Periksa kembali data yang kamu isi.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($pengajuan->status === 'revisi')
        <div class="alert alert-warning rounded-3">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Pengajuan perlu diperbaiki.</strong>
            <p class="mb-1 mt-2">Catatan dari Admin:</p>
            {{ $pengajuan->catatan_admin ?? 'Silakan periksa dan perbaiki data pengajuan.' }}
        </div>
    @endif

    <form action="{{ route('siswa.pengajuan-pkl.update', $pengajuan->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- BAGIAN 1: DATA DIRI SISWA --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-1">
                    <i class="fas fa-user-graduate me-2 text-primary"></i>
                    Data Diri Siswa
                </h5>

                <p class="text-muted small mb-4">
                    Data diri diambil otomatis dari akun siswa.
                </p>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control"
                               value="{{ auth()->user()->siswa->nama }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">NISN</label>
                        <input type="text" class="form-control"
                               value="{{ auth()->user()->siswa->nisn }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kelas</label>
                        <input type="text" class="form-control"
                               value="{{ auth()->user()->siswa->kelas }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Program Keahlian</label>
                        <input type="text" class="form-control"
                               value="{{ auth()->user()->siswa->jurusan }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor WhatsApp</label>
                        <input type="text" class="form-control"
                               value="{{ auth()->user()->siswa->no_hp ?? '-' }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control"
                               value="{{ auth()->user()->email }}" readonly>
                    </div>
                </div>

            </div>
        </div>

        {{-- BAGIAN 2: TEMPAT PKL --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-1">
                    <i class="fas fa-building me-2 text-primary"></i>
                    Tempat PKL
                </h5>

                <p class="text-muted small mb-4">
                    Informasi perusahaan dan lokasi penempatan PKL.
                </p>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Perusahaan</label>
                    <input type="text" class="form-control"
                           value="{{ $pengajuan->perusahaan->nama_perusahaan }}"
                           readonly>
                </div>

                {{-- ALAMAT --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Alamat Lengkap Penempatan
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="alamat_penempatan"
                              rows="3"
                              class="form-control @error('alamat_penempatan') is-invalid @enderror"
                              required>{{ old('alamat_penempatan', $pengajuan->alamat_penempatan) }}</textarea>

                    @error('alamat_penempatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KOTA DAN DIVISI --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Kota / Kabupaten <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="kota_penempatan"
                               class="form-control @error('kota_penempatan') is-invalid @enderror"
                               value="{{ old('kota_penempatan', $pengajuan->kota_penempatan) }}"
                               required>

                        @error('kota_penempatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Divisi Penempatan <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="divisi"
                               class="form-control @error('divisi') is-invalid @enderror"
                               value="{{ old('divisi', $pengajuan->divisi) }}"
                               required>

                        @error('divisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- POSISI PKL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Posisi PKL <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="posisi_pkl"
                           class="form-control @error('posisi_pkl') is-invalid @enderror"
                           value="{{ old('posisi_pkl', $pengajuan->posisi_pkl) }}"
                           required>

                    @error('posisi_pkl')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">

                {{-- PEMBIMBING INDUSTRI --}}
                <h6 class="fw-bold mb-3">Informasi Pembimbing Industri</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Pembimbing Industri <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama_pembimbing_industri"
                               class="form-control @error('nama_pembimbing_industri') is-invalid @enderror"
                               value="{{ old('nama_pembimbing_industri', $pengajuan->nama_pembimbing_industri) }}"
                               required>

                        @error('nama_pembimbing_industri')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor HP Pembimbing Industri <span class="text-danger">*</span>
                        </label>

                        <input type="tel"
                               name="no_hp_pembimbing"
                               class="form-control @error('no_hp_pembimbing') is-invalid @enderror"
                               value="{{ old('no_hp_pembimbing', $pengajuan->no_hp_pembimbing) }}"
                               required>

                        @error('no_hp_pembimbing')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- BAGIAN 3: GURU PEMBIMBING --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-1">
                    <i class="fas fa-chalkboard-teacher me-2 text-primary"></i>
                    Guru Pembimbing
                </h5>

                <p class="text-muted small mb-4">
                    Guru pembimbing ditentukan oleh Admin berdasarkan perusahaan tempat PKL.
                </p>

                <div class="bg-light rounded-3 p-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle text-primary me-3 fs-4"></i>
                        <div>
                            <div class="fw-semibold">Belum Ditentukan</div>
                            <small class="text-muted">
                                Informasi guru pembimbing akan muncul setelah Admin melakukan penugasan.
                            </small>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- BAGIAN 4: PERIODE DAN SURAT --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-1">
                    <i class="fas fa-calendar-alt me-2 text-primary"></i>
                    Periode dan Dokumen PKL
                </h5>

                <p class="text-muted small mb-4">
                    Perbarui periode pelaksanaan dan surat penerimaan jika diperlukan.
                </p>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Mulai PKL <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control @error('tanggal_mulai') is-invalid @enderror"
                               value="{{ old('tanggal_mulai', $pengajuan->tanggal_mulai?->format('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}"
                               required>

                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Selesai PKL <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal_selesai"
                               class="form-control @error('tanggal_selesai') is-invalid @enderror"
                               value="{{ old('tanggal_selesai', $pengajuan->tanggal_selesai?->format('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}"
                               required>

                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- SURAT PENERIMAAN --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Surat Penerimaan dari Perusahaan
                    </label>

                    <div class="alert alert-light border rounded-3">
                        <i class="fas fa-file-alt text-primary me-2"></i>
                        Surat saat ini:
                        <a href="{{ asset('storage/' . $pengajuan->surat_penerimaan) }}"
                           target="_blank"
                           class="fw-semibold text-decoration-none">
                            Lihat Surat Penerimaan
                        </a>
                    </div>

                    <input type="file"
                           name="surat_penerimaan"
                           class="form-control @error('surat_penerimaan') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti surat. Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                    </small>

                    @error('surat_penerimaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="alert alert-warning rounded-3">
            <i class="fas fa-info-circle me-2"></i>
            Pastikan seluruh perubahan sudah benar sebelum disimpan.
        </div>

        {{-- TOMBOL --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('siswa.pengajuan-pkl.show', $pengajuan->id) }}"
               class="btn btn-light border px-4">
                Batal
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-2"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>
</div>
@endsection
