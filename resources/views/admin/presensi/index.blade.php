
@extends('admin.layouts.app')

@section('content')

<style>
    .presensi-page {
        font-family: 'Poppins', sans-serif;
        color: #24344d;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 25px;
    }

    .page-heading h4 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #8993a4;
        font-size: 13px;
        margin: 0;
    }

    .summary-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px;
        border: 1px solid #edf0f5;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .summary-card h3 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    .summary-card p {
        color: #8993a4;
        font-size: 12px;
        margin: 3px 0 0;
    }

    .filter-card,
    .table-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        padding: 22px;
        margin-top: 22px;
    }

    .filter-card label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        border-radius: 9px;
        font-size: 13px;
        min-height: 42px;
        border-color: #e5e9f0;
    }

    .btn-filter {
        background: #172b4d;
        color: white;
        border-radius: 9px;
        min-height: 42px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-filter:hover {
        background: #263e66;
        color: white;
    }

    .btn-reset {
        border: 1px solid #e1e5ec;
        color: #64748b;
        border-radius: 9px;
        min-height: 42px;
        font-size: 13px;
    }

    .table-card {
        padding: 0;
        overflow: hidden;
    }

    .table-header {
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .table-header h6 {
        font-weight: 700;
        margin: 0;
    }

    .table {
        margin: 0;
        white-space: nowrap;
    }

    .table thead th {
        background: #f8f9fc;
        color: #7c8798;
        font-size: 11px;
        font-weight: 600;
        padding: 15px 18px;
        border: none;
    }

    .table tbody td {
        padding: 15px 18px;
        font-size: 12px;
        vertical-align: middle;
        border-color: #f0f2f6;
    }

    .student-name {
        font-weight: 600;
        color: #24344d;
    }

    .student-nisn {
        color: #98a1af;
        font-size: 11px;
        margin-top: 3px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .status-hadir {
        background: #e5f7ed;
        color: #16834b;
    }

    .status-izin {
        background: #fff4d9;
        color: #a36b00;
    }

    .status-sakit {
        background: #ffebeb;
        color: #c43c3c;
    }

    .status-libur {
        background: #eaf0fa;
        color: #49658d;
    }

    .btn-detail {
        background: #fff8df;
        color: #9a7300;
        border: none;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-detail:hover {
        background: #ffedb0;
        color: #755700;
    }

    .empty-state {
        padding: 45px 15px !important;
        text-align: center;
        color: #98a1af;
    }

    .pagination {
        margin: 0;
    }

    .pagination .page-link {
        font-size: 12px;
    }

    @media(max-width: 768px) {
        .filter-card,
        .table-header {
            padding: 16px;
        }

        .summary-card {
            padding: 15px;
        }
    }
</style>

<div class="presensi-page">

    {{-- HEADER --}}
    <div class="page-heading">
        <div>
            <h4>Rekap Presensi PKL</h4>
            <p>Kelola dan pantau seluruh kehadiran siswa selama PKL.</p>
        </div>

        <div>
            <span class="badge bg-light text-dark p-2">
                <i class="fa-solid fa-clipboard-check me-1"></i>
                Data Presensi
            </span>
        </div>
    </div>


    {{-- RINGKASAN --}}
    <div class="row g-3">

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="summary-icon"
                     style="background:#e5f7ed;color:#16834b;">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div>
                    <h3>{{ $ringkasan['hadir'] }}</h3>
                    <p>Hadir</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="summary-icon"
                     style="background:#fff4d9;color:#a36b00;">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div>
                    <h3>{{ $ringkasan['izin'] }}</h3>
                    <p>Izin</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="summary-icon"
                     style="background:#ffebeb;color:#c43c3c;">
                    <i class="fa-solid fa-kit-medical"></i>
                </div>
                <div>
                    <h3>{{ $ringkasan['sakit'] }}</h3>
                    <p>Sakit</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="summary-icon"
                     style="background:#eaf0fa;color:#49658d;">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </div>
                <div>
                    <h3>{{ $ringkasan['libur'] }}</h3>
                    <p>Libur</p>
                </div>
            </div>
        </div>

    </div>


    {{-- FILTER --}}
    <div class="filter-card">

        <h6 class="fw-bold mb-3">
            <i class="fa-solid fa-filter me-2"></i>
            Filter Presensi
        </h6>

        <form action="{{ route('admin.presensi.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-5">
                    <label for="search">Cari Siswa</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        placeholder="Masukkan nama atau NISN..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label for="tanggal">Tanggal</label>
                    <input
                        type="date"
                        name="tanggal"
                        id="tanggal"
                        class="form-control"
                        value="{{ request('tanggal') }}"
                    >
                </div>

                <div class="col-md-2">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="libur" {{ request('status') == 'libur' ? 'selected' : '' }}>Libur</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-filter w-100">
                        <i class="fa-solid fa-search me-1"></i>
                        Cari
                    </button>
                </div>

                <div class="col-12">
                    <a href="{{ route('admin.presensi.index') }}"
                       class="btn btn-reset btn-sm px-3">
                        <i class="fa-solid fa-rotate-left me-1"></i>
                        Reset Filter
                    </a>
                </div>

            </div>

        </form>

    </div>


    {{-- TABEL PRESENSI --}}
    <div class="table-card">

        <div class="table-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h6>Data Kehadiran Siswa</h6>
                <small class="text-muted">
                    Total {{ $presensis->total() }} data presensi
                </small>
            </div>
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($presensis as $index => $presensi)

                        @php
                            $siswa = $presensi->penempatan?->pengajuan?->siswa;
                        @endphp

                        <tr>

                            <td>
                                {{ $presensis->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="student-name">
                                    {{ $siswa?->nama ?? 'Data siswa tidak ditemukan' }}
                                </div>
                                <div class="student-nisn">
                                    NISN: {{ $siswa?->nisn ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $presensi->tanggal?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $presensi->status }}">
                                    {{ ucfirst($presensi->status) }}
                                </span>
                            </td>

                            <td>
                                {{ $presensi->jam_masuk ? substr($presensi->jam_masuk, 0, 5) : '-' }}
                            </td>

                            <td>
                                {{ $presensi->jam_pulang ? substr($presensi->jam_pulang, 0, 5) : '-' }}
                            </td>

                            <td>
                                {{ $presensi->keterangan ?: '-' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.presensi.show', $presensi->id) }}"
                                   class="btn-detail">
                                    <i class="fa-solid fa-eye me-1"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="fa-solid fa-folder-open fa-2x mb-3 d-block"></i>
                                Belum ada data presensi yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-3">
            {{ $presensis->links() }}
        </div>

    </div>

</div>

@endsection
