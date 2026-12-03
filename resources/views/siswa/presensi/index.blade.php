
@extends('siswa.layouts.app')

@section('title', 'Presensi PKL')

@section('content')

<style>
    .presensi-page {
        color: #24324b;
        padding-bottom: 30px;
    }

    .presensi-page .page-heading {
        margin-bottom: 26px;
    }

    .presensi-page .page-heading h3 {
        font-weight: 800;
        letter-spacing: -.6px;
        color: #172b4d;
    }

    .presensi-page .page-heading p {
        color: #8490a3;
        font-size: 14px;
    }

    .btn-kembali {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: #fff;
        color: #172b4d;
        border: 1px solid #e5eaf1;
        border-radius: 10px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
        margin-bottom: 20px;
    }

    .btn-kembali:hover {
        background: #172b4d;
        color: #fff;
        border-color: #172b4d;
        transform: translateX(-2px);
    }

    .presensi-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 18px;
        box-shadow: 0 5px 22px rgba(23, 43, 77, .045);
    }

    .presensi-card .card-body {
        padding: 26px;
    }

    .section-title {
        color: #172b4d;
        font-weight: 750;
        font-size: 17px;
    }

    .section-subtitle {
        color: #8994a6;
        font-size: 13px;
    }

    .today-date {
        color: #718096;
        font-size: 13px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 30px;
        background: #fff8df;
        color: #9b7100;
        font-size: 12px;
        font-weight: 700;
    }

    .status-options {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-top: 14px;
    }

    .status-option {
        position: relative;
        cursor: pointer;
        margin: 0;
    }

    .status-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .status-option .option-content {
        min-height: 116px;
        border: 1.5px solid #e9edf3;
        border-radius: 15px;
        padding: 17px 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        transition: .2s ease;
        background: #fff;
    }

    .status-option .option-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 17px;
    }

    .status-option .option-name {
        font-size: 13px;
        font-weight: 700;
        color: #526078;
    }

    .status-option:hover .option-content {
        border-color: #ffc928;
        transform: translateY(-2px);
    }

    .status-option input:checked + .option-content {
        border: 2px solid #ffc928;
        background: #fffaf0;
        box-shadow: 0 4px 13px rgba(255, 201, 40, .13);
    }

    .status-option input:checked + .option-content .option-name {
        color: #172b4d;
    }

    .icon-hadir { background: #e6f7ed; color: #23965b; }
    .icon-izin { background: #fff3d9; color: #c38a16; }
    .icon-sakit { background: #ffebeb; color: #dc5555; }
    .icon-libur { background: #edf1f7; color: #64748b; }

    .form-label {
        color: #34425b;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #e4e9f0;
        border-radius: 11px;
        padding: 11px 13px;
        font-size: 13px;
        color: #34425b;
        box-shadow: none !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #e8b51c;
    }

    .form-control::placeholder {
        color: #aab2bf;
    }

    .form-section {
        background: #f8fafc;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        padding: 19px;
        margin-top: 20px;
    }

    .section-divider {
        border: 0;
        border-top: 1px solid #edf0f5;
        margin: 23px 0;
    }

    .photo-upload {
        border: 1.5px dashed #cbd4e1;
        background: #fff;
        border-radius: 13px;
        padding: 20px;
        text-align: center;
        transition: .2s;
    }

    .photo-upload:hover {
        border-color: #e8b51c;
        background: #fffdf7;
    }

    .photo-upload i {
        font-size: 25px;
        color: #d6a817;
        margin-bottom: 9px;
    }

    .photo-upload p {
        font-size: 12px;
        color: #8994a6;
        margin-bottom: 0;
    }

    #previewFoto {
        display: none;
        max-width: 100%;
        max-height: 220px;
        border-radius: 12px;
        margin: 14px auto 0;
        object-fit: contain;
    }

    .location-status {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 15px;
        border-radius: 11px;
        background: #edf4ff;
        color: #3867a8;
        font-size: 12px;
        margin: 14px 0;
    }

    .location-status.success {
        background: #e9f8ef;
        color: #21834c;
    }

    .location-status.error {
        background: #fff0f0;
        color: #c64c4c;
    }

    .btn-gps {
        border: 1px solid #dbe4f0;
        background: #fff;
        color: #29476f;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-gps:hover {
        background: #f1f5fb;
    }

    .btn-submit {
        background: #172b4d;
        color: #fff;
        border: 0;
        border-radius: 11px;
        padding: 12px 23px;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-submit:hover {
        background: #243f6b;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-pulang {
        background: #ffc928;
        color: #172b4d;
        border: 0;
        border-radius: 11px;
        padding: 12px 20px;
        font-size: 13px;
        font-weight: 800;
    }

    .btn-pulang:hover {
        background: #f1bb17;
        color: #172b4d;
    }

    .attendance-result {
        border-radius: 14px;
        padding: 18px;
        background: #f0faf4;
        border: 1px solid #d9f0e2;
    }

    .attendance-result h6 {
        color: #21834c;
        font-weight: 800;
    }

    .time-box {
        background: #fff;
        border: 1px solid #e5eee8;
        border-radius: 11px;
        padding: 13px;
        flex: 1;
    }

    .time-box small {
        color: #8994a6;
        font-size: 11px;
    }

    .time-box strong {
        display: block;
        color: #172b4d;
        font-size: 17px;
        margin-top: 4px;
    }

    .history-table {
        margin-bottom: 0;
    }

    .history-table thead th {
        background: #f8fafc;
        color: #7c8799;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 13px;
        border-bottom: 1px solid #edf0f5;
        white-space: nowrap;
    }

    .history-table tbody td {
        color: #526078;
        font-size: 12px;
        padding: 15px 13px;
        border-color: #f0f2f6;
        vertical-align: middle;
    }

    .history-table tbody tr:hover {
        background: #fcfdff;
    }

    .history-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 30px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 750;
    }

    .badge-hadir { background: #e7f7ed; color: #25834e; }
    .badge-izin { background: #fff4dc; color: #a77915; }
    .badge-sakit { background: #ffeded; color: #c84c4c; }
    .badge-libur { background: #edf1f6; color: #64748b; }

    .alert {
        border-radius: 12px;
        font-size: 13px;
    }

    @media(max-width: 768px) {
        .presensi-card .card-body {
            padding: 19px;
        }

        .status-options {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .status-option .option-content {
            min-height: 100px;
        }

        .page-heading h3 {
            font-size: 22px;
        }
    }

    @media(max-width: 380px) {
        .status-options {
            gap: 8px;
        }

        .status-option .option-content {
            padding: 13px 7px;
        }
    }
</style>

<div class="container-fluid py-4 presensi-page">

    {{-- TOMBOL KEMBALI --}}
    <a href="{{ route('siswa.dashboard') }}" class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Dashboard
    </a>

    {{-- HEADER --}}
    <div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="mb-1">Presensi PKL</h3>
            <p class="mb-0">
                Yuk, catat kehadiranmu hari ini dan pantau aktivitas PKL-mu.
            </p>
        </div>

        <div class="today-date">
            <i class="fa-regular fa-calendar me-1"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <strong><i class="fa-solid fa-circle-exclamation me-1"></i> Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PRESENSI HARI INI --}}
    <div class="presensi-card mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <div class="section-title">
                        <i class="fa-solid fa-clipboard-check me-2" style="color:#d9ad20;"></i>
                        Presensi Hari Ini
                    </div>
                    <div class="section-subtitle mt-1">
                        Isi presensimu sesuai kondisi hari ini.
                    </div>
                </div>

                <span class="status-pill">
                    <i class="fa-solid fa-circle" style="font-size:7px;"></i>
                    {{ $presensiHariIni ? ucfirst($presensiHariIni->status) : 'Belum Presensi' }}
                </span>
            </div>

            @if(!$presensiHariIni)

                <form action="{{ route('siswa.presensi.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      id="formPresensi">
                    @csrf

                    <label class="form-label">
                        Bagaimana kehadiranmu hari ini?
                        <span class="text-danger">*</span>
                    </label>

                    <div class="status-options">

                        <label class="status-option">
                            <input type="radio" name="status" value="hadir"
                                {{ old('status') === 'hadir' ? 'checked' : '' }} required>
                            <span class="option-content">
                                <span class="option-icon icon-hadir">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <span class="option-name">Hadir</span>
                            </span>
                        </label>

                        <label class="status-option">
                            <input type="radio" name="status" value="izin"
                                {{ old('status') === 'izin' ? 'checked' : '' }}>
                            <span class="option-content">
                                <span class="option-icon icon-izin">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <span class="option-name">Izin</span>
                            </span>
                        </label>

                        <label class="status-option">
                            <input type="radio" name="status" value="sakit"
                                {{ old('status') === 'sakit' ? 'checked' : '' }}>
                            <span class="option-content">
                                <span class="option-icon icon-sakit">
                                    <i class="fa-solid fa-heart-pulse"></i>
                                </span>
                                <span class="option-name">Sakit</span>
                            </span>
                        </label>

                        <label class="status-option">
                            <input type="radio" name="status" value="libur"
                                {{ old('status') === 'libur' ? 'checked' : '' }}>
                            <span class="option-content">
                                <span class="option-icon icon-libur">
                                    <i class="fa-solid fa-mug-hot"></i>
                                </span>
                                <span class="option-name">Libur</span>
                            </span>
                        </label>

                    </div>

                    {{-- FORM KHUSUS HADIR --}}
                    <div id="formHadir" class="form-section" style="display:none;">
                        <div class="section-title mb-1">
                            <i class="fa-solid fa-camera me-2" style="color:#d9ad20;"></i>
                            Bukti Kehadiran
                        </div>
                        <div class="section-subtitle mb-3">
                            Lengkapi foto dan lokasi sebagai bukti kehadiranmu.
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Foto Bukti Kehadiran <span class="text-danger">*</span>
                            </label>

                            <div class="photo-upload">
                                <i class="fa-solid fa-cloud-arrow-up d-block"></i>
                                <p class="fw-semibold text-dark mb-1">Pilih foto kehadiran</p>
                                <p>Format JPG atau PNG, maksimal 2 MB</p>

                                <input type="file"
                                       name="foto"
                                       id="foto"
                                       class="form-control mt-3"
                                       accept="image/jpeg,image/png">

                                <img id="previewFoto" alt="Preview foto presensi">
                            </div>
                        </div>

                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">

                        <label class="form-label">
                            Lokasi Kehadiran <span class="text-danger">*</span>
                        </label>

                        <div class="location-status" id="statusLokasi">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>Lokasi GPS belum diambil.</span>
                        </div>

                        <button type="button" class="btn-gps" id="ambilLokasi">
                            <i class="fa-solid fa-crosshairs me-1"></i>
                            Ambil Lokasi GPS
                        </button>
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="mt-4">
                        <label class="form-label" for="keterangan">
                            Keterangan
                            <span id="wajibKeterangan" class="text-danger" style="display:none;">*</span>
                        </label>

                        <textarea name="keterangan"
                                  id="keterangan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Tuliskan alasan izin atau sakit jika memilih status tersebut...">{{ old('keterangan') }}</textarea>

                        <small class="text-muted mt-2 d-block" id="infoKeterangan">
                            Keterangan bersifat opsional untuk status Libur.
                        </small>
                    </div>

                    <hr class="section-divider">

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-submit" id="btnSimpan">
                            Simpan Presensi
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </form>

            @elseif($presensiHariIni->status === 'hadir' && !$presensiHariIni->jam_pulang)

                <div class="attendance-result mb-3">
                    <h6>
                        <i class="fa-solid fa-circle-check me-2"></i>
                        Presensi masuk berhasil dicatat!
                    </h6>
                    <p class="text-muted small mb-3">
                        Kamu sudah mencatat waktu masuk. Jangan lupa catat presensi pulang setelah kegiatan PKL selesai.
                    </p>

                    <div class="time-box mb-3">
                        <small><i class="fa-solid fa-right-to-bracket me-1"></i> Jam Masuk</small>
                        <strong>{{ $presensiHariIni->jam_masuk }}</strong>
                    </div>
                </div>

                <form action="{{ route('siswa.presensi.pulang') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-pulang">
                        <i class="fa-solid fa-right-from-bracket me-2"></i>
                        Catat Presensi Pulang
                    </button>
                </form>

            @elseif($presensiHariIni->status === 'hadir')

                <div class="attendance-result">
                    <h6>
                        <i class="fa-solid fa-circle-check me-2"></i>
                        Presensi hari ini sudah lengkap!
                    </h6>
                    <p class="text-muted small mb-3">
                        Terima kasih sudah mengisi presensi hari ini.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <div class="time-box">
                            <small>Jam Masuk</small>
                            <strong>{{ $presensiHariIni->jam_masuk }}</strong>
                        </div>
                        <div class="time-box">
                            <small>Jam Pulang</small>
                            <strong>{{ $presensiHariIni->jam_pulang }}</strong>
                        </div>
                    </div>
                </div>

            @else

                <div class="p-4 rounded-3" style="background:#f8fafc;">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="option-icon icon-libur">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">
                                Presensi {{ ucfirst($presensiHariIni->status) }} sudah tercatat
                            </div>
                            <small class="text-muted">Data presensi hari ini berhasil disimpan.</small>
                        </div>
                    </div>

                    @if($presensiHariIni->keterangan)
                        <div class="mt-3 small text-muted">
                            <strong>Keterangan:</strong>
                            {{ $presensiHariIni->keterangan }}
                        </div>
                    @endif
                </div>

            @endif

        </div>
    </div>

    {{-- RIWAYAT PRESENSI --}}
    <div class="presensi-card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <div class="section-title">
                        <i class="fa-solid fa-clock-rotate-left me-2" style="color:#d9ad20;"></i>
                        Riwayat Presensi
                    </div>
                    <div class="section-subtitle mt-1">
                        Catatan kehadiranmu selama menjalani PKL.
                    </div>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#fff8df;color:#98700b;">
                    {{ $presensis->total() }} Data
                </span>
            </div>

            <div class="table-responsive">
                <table class="table history-table align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($presensis as $presensi)
                            @php
                                $badgeClass = [
                                    'hadir' => 'badge-hadir',
                                    'izin' => 'badge-izin',
                                    'sakit' => 'badge-sakit',
                                    'libur' => 'badge-libur',
                                ];
                            @endphp

                            <tr>
                                <td class="fw-semibold text-dark">
                                    {{ $presensi->tanggal->translatedFormat('d M Y') }}
                                </td>

                                <td>
                                    <span class="history-badge {{ $badgeClass[$presensi->status] ?? 'badge-libur' }}">
                                        {{ ucfirst($presensi->status) }}
                                    </span>
                                </td>

                                <td>{{ $presensi->jam_masuk ?? '-' }}</td>
                                <td>{{ $presensi->jam_pulang ?? '-' }}</td>
                                <td style="min-width:180px;">
                                    {{ $presensi->keterangan ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fa-regular fa-calendar-xmark d-block mb-3"
                                       style="font-size:30px;color:#c5ceda;"></i>
                                    <div class="fw-semibold text-secondary">
                                        Belum ada riwayat presensi
                                    </div>
                                    <small class="text-muted">
                                        Data presensimu akan muncul di sini setelah disimpan.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $presensis->links() }}
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const formPresensi = document.getElementById('formPresensi');

    if (!formPresensi) {
        return;
    }

    const statusInputs = document.querySelectorAll('input[name="status"]');
    const formHadir = document.getElementById('formHadir');
    const foto = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');
    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const statusLokasi = document.getElementById('statusLokasi');
    const ambilLokasi = document.getElementById('ambilLokasi');

    const keterangan = document.getElementById('keterangan');
    const wajibKeterangan = document.getElementById('wajibKeterangan');
    const infoKeterangan = document.getElementById('infoKeterangan');

    function statusTerpilih() {
        const selected = document.querySelector('input[name="status"]:checked');
        return selected ? selected.value : '';
    }

    function aturForm() {
        const status = statusTerpilih();
        const hadir = status === 'hadir';

        formHadir.style.display = hadir ? 'block' : 'none';

        if (foto) {
            foto.required = hadir;
        }

        if (!hadir) {
            if (latitude) latitude.value = '';
            if (longitude) longitude.value = '';

            if (statusLokasi) {
                statusLokasi.className = 'location-status';
                statusLokasi.innerHTML =
                    '<i class="fa-solid fa-location-dot"></i><span>Lokasi GPS belum diambil.</span>';
            }
        }
    }

    function aturKeterangan() {
        const status = statusTerpilih();
        const wajib = status === 'izin' || status === 'sakit';

        keterangan.required = wajib;
        wajibKeterangan.style.display = wajib ? 'inline' : 'none';

        if (wajib) {
            infoKeterangan.textContent =
                'Keterangan wajib diisi untuk status ' +
                status.charAt(0).toUpperCase() + status.slice(1) + '.';
        } else if (status === 'hadir') {
            infoKeterangan.textContent =
                'Keterangan tambahan boleh dikosongkan.';
        } else {
            infoKeterangan.textContent =
                'Keterangan bersifat opsional untuk status Libur.';
        }
    }

    statusInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            aturForm();
            aturKeterangan();
        });
    });

    aturForm();
    aturKeterangan();

    if (foto) {
        foto.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                previewFoto.style.display = 'none';
                previewFoto.src = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                previewFoto.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewFoto.src = event.target.result;
                previewFoto.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });
    }

    if (ambilLokasi) {
        ambilLokasi.addEventListener('click', function () {

            if (!navigator.geolocation) {
                statusLokasi.className = 'location-status error';
                statusLokasi.innerHTML =
                    '<i class="fa-solid fa-circle-exclamation"></i><span>Browser tidak mendukung GPS.</span>';
                return;
            }

            ambilLokasi.disabled = true;
            ambilLokasi.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin me-1"></i> Mengambil lokasi...';

            statusLokasi.className = 'location-status';
            statusLokasi.innerHTML =
                '<i class="fa-solid fa-location-dot"></i><span>Sedang mengambil lokasi GPS...</span>';

            navigator.geolocation.getCurrentPosition(

                function (position) {
                    latitude.value = position.coords.latitude;
                    longitude.value = position.coords.longitude;

                    statusLokasi.className = 'location-status success';
                    statusLokasi.innerHTML =
                        '<i class="fa-solid fa-circle-check"></i><span>Lokasi berhasil diambil.</span>';

                    ambilLokasi.disabled = false;
                    ambilLokasi.innerHTML =
                        '<i class="fa-solid fa-check me-1"></i> Lokasi Berhasil Diambil';
                },

                function () {
                    latitude.value = '';
                    longitude.value = '';

                    statusLokasi.className = 'location-status error';
                    statusLokasi.innerHTML =
                        '<i class="fa-solid fa-circle-exclamation"></i><span>Gagal mengambil lokasi. Izinkan akses lokasi pada browser.</span>';

                    ambilLokasi.disabled = false;
                    ambilLokasi.innerHTML =
                        '<i class="fa-solid fa-rotate me-1"></i> Coba Ambil Lokasi Lagi';
                },

                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        });
    }

    formPresensi.addEventListener('submit', function (event) {

        const status = statusTerpilih();

        if (!status) {
            event.preventDefault();
            alert('Silakan pilih status kehadiran terlebih dahulu.');
            return;
        }

        if ((status === 'izin' || status === 'sakit') && !keterangan.value.trim()) {
            event.preventDefault();
            alert('Keterangan wajib diisi untuk status Izin atau Sakit.');
            keterangan.focus();
            return;
        }

        if (status === 'hadir') {
            if (!foto.files.length) {
                event.preventDefault();
                alert('Silakan unggah foto bukti kehadiran.');
                foto.focus();
                return;
            }

            if (!latitude.value || !longitude.value) {
                event.preventDefault();
                alert('Silakan ambil lokasi GPS terlebih dahulu.');
                ambilLokasi.focus();
                return;
            }
        }
    });

});
</script>

@endsection