
@extends('siswa.layouts.app')

@section('title', 'Jurnal Harian')
@section('page-heading', 'Jurnal Harian')

@section('content')

@php
    use Carbon\Carbon;
    use Carbon\CarbonPeriod;

    $hariIni = today();

    $jurnalByTanggal = $semuaJurnals->keyBy(function ($item) {
        return $item->tanggal->format('Y-m-d');
    });

    $totalJurnal = $semuaJurnals->count();

    $totalKomentar = $semuaJurnals->filter(function ($jurnal) {
        return !empty($jurnal->catatan_guru);
    })->count();

    $hariBerjalan = 0;
    $hariTerisi = 0;

    foreach (CarbonPeriod::create($tanggalMulai, $tanggalSelesai) as $tanggal) {
        if ($tanggal->lte($hariIni)) {
            $hariBerjalan++;

            if ($jurnalByTanggal->has($tanggal->format('Y-m-d'))) {
                $hariTerisi++;
            }
        }
    }

    $hariBelumDiisi = max(0, $hariBerjalan - $hariTerisi);

    $persentase = $hariBerjalan > 0
        ? round(($hariTerisi / $hariBerjalan) * 100)
        : 0;

    $namaPerusahaan = $penempatan->pengajuan->perusahaan->nama_perusahaan
        ?? $penempatan->pengajuan->perusahaan->nama
        ?? 'Perusahaan PKL';

    // Bulan kalender yang sedang ditampilkan.
    $bulanSekarang = $bulanTampil->copy()->startOfMonth();

    // Membatasi tanggal kalender sesuai masa PKL.
    $tanggalAwalKalender = $bulanSekarang->copy()->startOfMonth();
    $tanggalAkhirKalender = $bulanSekarang->copy()->endOfMonth();

    if ($tanggalAwalKalender->lt($tanggalMulai->copy()->startOfDay())) {
        $tanggalAwalKalender = $tanggalMulai->copy()->startOfDay();
    }

    if ($tanggalAkhirKalender->gt($tanggalSelesai->copy()->startOfDay())) {
        $tanggalAkhirKalender = $tanggalSelesai->copy()->startOfDay();
    }

    // Menghitung posisi awal kalender berdasarkan hari dalam minggu.
    $offsetHari = $tanggalAwalKalender->dayOfWeek;

    $bulanSebelumnya = $bulanSekarang->copy()->subMonth();
    $bulanBerikutnya = $bulanSekarang->copy()->addMonth();

    $bolehBulanSebelumnya = $bulanSebelumnya->gte($bulanAwalPKL);
    $bolehBulanBerikutnya = $bulanBerikutnya->lte($bulanAkhirPKL);
@endphp

<style>
    .journal-page {
        color: #263650;
    }

    .journal-heading {
        font-size: 23px;
        font-weight: 700;
        color: #172b4d;
    }

    .journal-subtitle {
        color: #8290a5;
        font-size: 12px;
    }

    .journal-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 5px 20px rgba(23,43,77,.035);
    }

    .company-card {
        background: linear-gradient(115deg, #172b4d, #263f68);
        border-radius: 17px;
        color: white;
        padding: 23px;
        position: relative;
        overflow: hidden;
    }

    .company-card::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border: 30px solid rgba(255,255,255,.05);
        border-radius: 50%;
        right: -40px;
        top: -80px;
    }

    .company-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: rgba(255,201,40,.16);
        color: #ffc928;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
    }

    .stat-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        padding: 19px;
        height: 100%;
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(23,43,77,.07);
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 17px;
    }

    .stat-number {
        font-size: 26px;
        font-weight: 700;
        color: #172b4d;
    }

    .stat-label {
        color: #8792a4;
        font-size: 12px;
    }

    .progress {
        height: 9px;
        background: #edf0f5;
        border-radius: 20px;
    }

    .progress-bar {
        background: #ffc928;
        border-radius: 20px;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 10px;
    }

    .calendar-weekday {
        text-align: center;
        font-size: 11px;
        font-weight: 700;
        color: #8792a4;
        padding: 8px 2px;
    }

    .calendar-day {
        border: 1px solid #edf0f5;
        background: #fff;
        border-radius: 12px;
        padding: 12px 9px;
        min-height: 112px;
        transition: .2s;
    }

    .calendar-day:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(23,43,77,.06);
    }

    .calendar-day.today {
        border: 2px solid #ffc928;
        background: #fffdf5;
    }

    .calendar-day.empty {
        background: #fafbfc;
        border: 1px dashed #edf0f5;
    }

    .calendar-date {
        font-size: 19px;
        font-weight: 700;
        color: #172b4d;
    }

    .calendar-month {
        font-size: 10px;
        color: #98a2b3;
    }

    .calendar-status {
        font-size: 10px;
        font-weight: 600;
        margin-top: 12px;
        display: inline-block;
        line-height: 1.5;
    }

    .dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        margin-right: 4px;
    }

    .dot-missing { background: #e7a008; }
    .dot-recorded { background: #20a36b; }
    .dot-comment { background: #4385d6; }
    .dot-future { background: #aab3c0; }

    .text-missing { color: #b77b00; }
    .text-recorded { color: #16865a; }
    .text-comment { color: #3476c5; }
    .text-future { color: #929dad; }

    .btn-journal {
        background: #ffc928;
        color: #172b4d;
        border: none;
        padding: 11px 18px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-journal:hover {
        background: #f0b900;
        color: #172b4d;
        transform: translateY(-2px);
    }

    .btn-month {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e8ecf2;
        border-radius: 9px;
        background: white;
        color: #172b4d;
        text-decoration: none;
        transition: .2s;
    }

    .btn-month:hover {
        background: #fff4d3;
        border-color: #ffc928;
        color: #172b4d;
    }

    .btn-month.disabled {
        opacity: .35;
        pointer-events: none;
    }

    .table-journal th {
        background: #f7f8fb;
        color: #8994a5;
        font-size: 11px;
        font-weight: 600;
        padding: 14px;
        white-space: nowrap;
        border-bottom: 0;
    }

    .table-journal td {
        font-size: 12px;
        padding: 15px 14px;
        vertical-align: middle;
    }

    .status-pill {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .pill-recorded {
        color: #16865a;
        background: #e5f6ed;
    }

    .pill-comment {
        color: #3476c5;
        background: #eaf2ff;
    }

    .legend-item {
        font-size: 10px;
        color: #7d899b;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .section-title {
        color: #172b4d;
        font-size: 15px;
        font-weight: 700;
    }

    @media(max-width: 768px) {
        .calendar-grid {
            gap: 6px;
        }

        .calendar-day {
            min-height: 95px;
            padding: 8px 5px;
        }

        .calendar-date {
            font-size: 16px;
        }

        .calendar-status {
            font-size: 9px;
        }

        .journal-heading {
            font-size: 19px;
        }
    }

    @media(max-width: 480px) {
        .calendar-grid {
            gap: 4px;
        }

        .calendar-day {
            min-height: 85px;
            padding: 6px 4px;
        }

        .calendar-month {
            font-size: 8px;
        }

        .calendar-status {
            font-size: 8px;
        }
    }
</style>

<div class="journal-page">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="journal-heading mb-1">Jurnal Harian PKL</h4>
            <p class="journal-subtitle mb-0">
                Pantau progres dan dokumentasikan perjalanan PKL kamu.
            </p>
        </div>

        <a href="{{ route('siswa.jurnal.create') }}" class="btn-journal">
            <i class="fa-solid fa-plus me-2"></i>
            Tambah Jurnal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI PERUSAHAAN --}}
    <div class="company-card mb-4">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1">
            <div class="company-icon">
                <i class="fa-solid fa-building"></i>
            </div>

            <div>
                <div class="small opacity-75 mb-1">PERUSAHAAN TEMPAT PKL</div>
                <h5 class="fw-bold mb-1">{{ $namaPerusahaan }}</h5>

                <div class="small opacity-75">
                    <i class="fa-regular fa-calendar me-1"></i>
                    {{ $tanggalMulai->format('d M Y') }}
                    -
                    {{ $tanggalSelesai->format('d M Y') }}
                </div>
            </div>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff4d3;color:#d49b00">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="stat-number">{{ $totalJurnal }}</div>
                <div class="stat-label">Total Jurnal Tercatat</div>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff5df;color:#d49b00">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </div>
                <div class="stat-number">{{ $hariBelumDiisi }}</div>
                <div class="stat-label">Hari Belum Diisi</div>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-icon" style="background:#eaf2ff;color:#4385d6">
                    <i class="fa-solid fa-comment-dots"></i>
                </div>
                <div class="stat-number">{{ $totalKomentar }}</div>
                <div class="stat-label">Jurnal Ada Komentar Guru</div>
            </div>
        </div>

    </div>

    {{-- PROGRES PKL --}}
    <div class="journal-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="section-title mb-1">Progres Pengisian Jurnal</h6>
                <div class="journal-subtitle">
                    {{ $hariTerisi }} dari {{ $hariBerjalan }} hari berjalan sudah memiliki jurnal.
                </div>
            </div>

            <div class="text-end">
                <div class="fw-bold fs-4" style="color:#172b4d">
                    {{ $persentase }}%
                </div>
                <small class="journal-subtitle">Progres</small>
            </div>
        </div>

        <div class="progress mb-3">
            <div class="progress-bar"
                 role="progressbar"
                 style="width: {{ $persentase }}%">
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2">
            <small class="text-secondary">
                <i class="fa-solid fa-circle text-success me-1"></i>
                {{ $hariTerisi }} hari terisi
            </small>

            <small class="text-secondary">
                <i class="fa-solid fa-circle text-warning me-1"></i>
                {{ $hariBelumDiisi }} hari belum diisi
            </small>
        </div>
    </div>

    {{-- KALENDER --}}
    <div class="journal-card mb-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h6 class="section-title mb-1">Kalender Jurnal PKL</h6>
                <p class="journal-subtitle mb-0">
                    Pantau pengisian jurnal setiap tanggal selama masa PKL.
                </p>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('siswa.jurnal.index', ['bulan' => $bulanSebelumnya->format('Y-m')]) }}"
                   class="btn-month {{ !$bolehBulanSebelumnya ? 'disabled' : '' }}">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>

                <div class="text-center" style="min-width:130px">
                    <div class="fw-bold" style="color:#172b4d">
                        {{ $bulanTampil->translatedFormat('F Y') }}
                    </div>
                </div>

                <a href="{{ route('siswa.jurnal.index', ['bulan' => $bulanBerikutnya->format('Y-m')]) }}"
                   class="btn-month {{ !$bolehBulanBerikutnya ? 'disabled' : '' }}">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
        </div>

        {{-- LEGENDA --}}
        <div class="d-flex flex-wrap gap-3 mb-3">
            <div class="legend-item">
                <span class="dot dot-missing"></span> Belum Diisi
            </div>

            <div class="legend-item">
                <span class="dot dot-recorded"></span> Tercatat
            </div>

            <div class="legend-item">
                <span class="dot dot-comment"></span> Ada Komentar
            </div>

            <div class="legend-item">
                <span class="dot dot-future"></span> Belum Dimulai
            </div>
        </div>

        {{-- NAMA HARI --}}
        <div class="calendar-grid mb-2">
            @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $namaHari)
                <div class="calendar-weekday">
                    {{ $namaHari }}
                </div>
            @endforeach
        </div>

        {{-- TANGGAL KALENDER --}}
        <div class="calendar-grid">

            {{-- Ruang kosong sebelum tanggal pertama --}}
            @for($i = 0; $i < $offsetHari; $i++)
                <div class="calendar-day empty"></div>
            @endfor

            @foreach(CarbonPeriod::create($tanggalAwalKalender, $tanggalAkhirKalender) as $tanggal)

                @php
                    $tanggalKey = $tanggal->format('Y-m-d');
                    $jurnalTanggal = $jurnalByTanggal->get($tanggalKey);

                    $isToday = $tanggal->isSameDay($hariIni);
                    $isFuture = $tanggal->gt($hariIni);

                    if ($jurnalTanggal && !empty($jurnalTanggal->catatan_guru)) {
                        $statusLabel = 'Ada Komentar';
                        $statusClass = 'text-comment';
                        $dotClass = 'dot-comment';
                    } elseif ($jurnalTanggal) {
                        $statusLabel = 'Tercatat';
                        $statusClass = 'text-recorded';
                        $dotClass = 'dot-recorded';
                    } elseif ($isFuture) {
                        $statusLabel = 'Belum Dimulai';
                        $statusClass = 'text-future';
                        $dotClass = 'dot-future';
                    } else {
                        $statusLabel = 'Belum Diisi';
                        $statusClass = 'text-missing';
                        $dotClass = 'dot-missing';
                    }
                @endphp

                <div class="calendar-day {{ $isToday ? 'today' : '' }}">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="calendar-date">
                            {{ $tanggal->format('d') }}
                        </span>

                        @if($isToday)
                            <span class="badge rounded-pill"
                                  style="background:#ffc928;color:#172b4d;font-size:8px">
                                Hari ini
                            </span>
                        @endif
                    </div>

                    <div class="calendar-month">
                        {{ $tanggal->translatedFormat('D, M Y') }}
                    </div>

                    <div class="calendar-status {{ $statusClass }}">
                        <span class="dot {{ $dotClass }}"></span>
                        {{ $statusLabel }}
                    </div>

                    @if($jurnalTanggal)
                        <div class="mt-2">
                            <a href="{{ route('siswa.jurnal.show', $jurnalTanggal->id) }}"
                               class="small text-decoration-none fw-semibold">
                                Lihat jurnal
                                <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    @elseif(!$isFuture)
                        <div class="mt-2">
                            <a href="{{ route('siswa.jurnal.create', ['tanggal' => $tanggalKey]) }}"
                               class="small text-decoration-none fw-semibold"
                               style="color:#b77b00">
                                Isi jurnal
                                <i class="fa-solid fa-plus ms-1"></i>
                            </a>
                        </div>
                    @endif

                </div>

            @endforeach

        </div>
    </div>

    {{-- RIWAYAT JURNAL --}}
    <div class="journal-card">

        <div class="mb-3">
            <h6 class="section-title mb-1">Riwayat Jurnal</h6>
            <p class="journal-subtitle mb-0">
                Semua kegiatan PKL yang sudah kamu dokumentasikan.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-journal align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Dokumentasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jurnals as $index => $jurnal)

                        @php
                            $adaKomentar = !empty($jurnal->catatan_guru);
                        @endphp

                        <tr>
                            <td>{{ $jurnals->firstItem() + $index }}</td>

                            <td class="fw-semibold">
                                {{ $jurnal->tanggal->format('d M Y') }}
                            </td>

                            <td>
                                @if($jurnal->jenis_kegiatan === 'libur')
                                    <span class="text-secondary">Libur</span>
                                @else
                                    {{ $jurnal->judul_kegiatan }}
                                @endif
                            </td>

                            <td>
                                <i class="fa-regular fa-image me-1"></i>
                                {{ $jurnal->berkas->count() }} foto
                            </td>

                            <td>
                                @if($adaKomentar)
                                    <span class="status-pill pill-comment">
                                        <i class="fa-solid fa-comment-dots me-1"></i>
                                        Ada Komentar
                                    </span>
                                @else
                                    <span class="status-pill pill-recorded">
                                        <i class="fa-solid fa-circle-check me-1"></i>
                                        Tercatat
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('siswa.jurnal.show', $jurnal->id) }}"
                                   class="btn btn-sm btn-light border"
                                   title="Lihat detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a href="{{ route('siswa.jurnal.edit', $jurnal->id) }}"
                                   class="btn btn-sm btn-light border"
                                   title="Edit jurnal">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fa-solid fa-book-open fa-2x text-secondary mb-3"></i>
                                <div class="fw-semibold">Belum ada riwayat jurnal</div>
                                <small class="text-secondary">
                                    Jurnal yang kamu buat akan muncul di sini.
                                </small>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $jurnals->links() }}
        </div>

    </div>

</div>

@endsection
