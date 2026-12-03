
@extends('admin.layouts.app')

@section('title', 'Laporan Siswa')
@section('page-heading', 'Laporan Siswa')

@section('content')

<style>
    .report-header {
        margin-bottom: 24px;
    }

    .report-header h4 {
        font-size: 21px;
        font-weight: 700;
        color: #172b4d;
        margin-bottom: 6px;
    }

    .report-header p {
        font-size: 13px;
        color: #8490a5;
        margin: 0;
    }

    .stat-card {
        background: #fff;
        padding: 21px;
        border-radius: 13px;
        box-shadow: 0 2px 12px rgba(0,0,0,.04);
        height: 100%;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 18px;
        margin-bottom: 15px;
    }

    .stat-card h3 {
        font-size: 25px;
        font-weight: 700;
        color: #172b4d;
        margin-bottom: 4px;
    }

    .stat-card p {
        font-size: 12px;
        color: #8994a8;
        margin: 0;
    }

    .report-card {
        background: #fff;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,.04);
    }

    .report-card h5 {
        font-size: 15px;
        font-weight: 700;
        color: #172b4d;
    }

    .form-control,
    .form-select {
        font-size: 12px;
        padding: 10px 12px;
        border-radius: 9px;
        border-color: #e5eaf1;
    }

    .btn-filter {
        background: #172b4d;
        color: white;
        border-radius: 9px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 600;
        border: none;
    }

    .btn-filter:hover {
        background: #243e68;
        color: white;
    }

    .table thead th {
        background: #f7f8fb;
        color: #758198;
        font-size: 11px;
        font-weight: 600;
        padding: 14px 12px;
        border-bottom: none;
        white-space: nowrap;
    }

    .table tbody td {
        font-size: 12px;
        padding: 15px 12px;
        color: #4c5870;
        vertical-align: middle;
    }

    .student-name {
        font-weight: 600;
        color: #172b4d;
    }

    .student-nisn {
        font-size: 10px;
        color: #929caf;
        margin-top: 3px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        background: #e8f7ef;
        color: #219653;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        background: #fff8df;
        color: #9a7300;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-detail:hover {
        background: #ffc928;
        color: #172b4d;
    }

    .empty-state {
        padding: 45px 15px;
        text-align: center;
        color: #929caf;
        font-size: 13px;
    }

    .empty-state i {
        font-size: 35px;
        margin-bottom: 12px;
        color: #c5ccda;
    }
</style>

<div class="report-header">
    <h4>Laporan Perkembangan Siswa</h4>
    <p>Pantau aktivitas dan perkembangan siswa selama melaksanakan PKL.</p>
</div>

<!-- RINGKASAN -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eaf0ff;color:#4169a8;">
                <i class="fa-solid fa-users"></i>
            </div>
            <h3>{{ $totalSiswa }}</h3>
            <p>Total Siswa Terdaftar PKL</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8f7ef;color:#219653;">
                <i class="fa-solid fa-person-walking-arrow-right"></i>
            </div>
            <h3>{{ $totalAktif }}</h3>
            <p>Siswa Sedang PKL</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff4df;color:#c58b20;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h3>{{ $totalSelesai }}</h3>
            <p>Siswa Selesai PKL</p>
        </div>
    </div>

</div>

<!-- DAFTAR LAPORAN -->
<div class="report-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h5 class="mb-1">Daftar Laporan Siswa</h5>
            <small class="text-secondary" style="font-size:11px;">
                Data siswa yang memiliki penempatan PKL
            </small>
        </div>
    </div>

    <!-- FILTER -->
    <form action="{{ route('admin.laporan-siswa.index') }}" method="GET" class="mb-4">
        <div class="row g-2">

            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama siswa atau NISN..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn-filter w-100">
                    <i class="fa-solid fa-filter me-1"></i>
                    Filter
                </button>
            </div>

            <div class="col-md-2">
                <a href="{{ route('admin.laporan-siswa.index') }}"
                   class="btn btn-light w-100"
                   style="font-size:12px;padding:10px;border-radius:9px;">
                    Reset
                </a>
            </div>

        </div>
    </form>

    <!-- TABEL -->
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>IDENTITAS SISWA</th>
                    <th>PERUSAHAAN</th>
                    <th>TANGGAL PKL</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporans as $index => $laporan)

                    @php
                        $pengajuan = $laporan->pengajuan;
                        $siswa = $pengajuan?->siswa;
                        $perusahaan = $pengajuan?->perusahaan;
                    @endphp

                    <tr>
                        <td>{{ $laporans->firstItem() + $index }}</td>

                        <td>
                            <div class="student-name">
                                {{ $siswa?->nama ?? '-' }}
                            </div>
                            <div class="student-nisn">
                                NISN: {{ $siswa?->nisn ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $perusahaan?->nama_perusahaan ?? $perusahaan?->nama ?? '-' }}
                        </td>

                        <td>
                            <div>
                                {{ $pengajuan?->tanggal_mulai?->format('d/m/Y') ?? '-' }}
                            </div>
                            <small class="text-secondary">
                                s/d {{ $pengajuan?->tanggal_selesai?->format('d/m/Y') ?? '-' }}
                            </small>
                        </td>

                        <td>
                            <span class="status-badge">
                                {{ ucfirst($laporan->status ?? '-') }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.laporan-siswa.show', $laporan->id) }}"
                               class="btn-detail">
                                <i class="fa-solid fa-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-folder-open d-block"></i>
                                Belum ada data laporan siswa.
                            </div>
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
        <small class="text-secondary" style="font-size:11px;">
            Menampilkan {{ $laporans->firstItem() ?? 0 }}
            - {{ $laporans->lastItem() ?? 0 }}
            dari {{ $laporans->total() }} data
        </small>

        {{ $laporans->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
