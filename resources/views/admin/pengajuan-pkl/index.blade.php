
@extends('admin.layouts.app')

@section('title', 'Pengajuan PKL')
@section('page-heading', 'Pengajuan PKL')

@push('styles')
<style>
    .page-header {
        margin-bottom: 25px;
    }

    .page-header h4 {
        color: #172b4d;
        font-weight: 700;
    }

    .page-header p {
        color: #8490a3;
        font-size: 13px;
    }

    .summary-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(23, 43, 77, .04);
    }

    .summary-card .summary-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 14px;
    }

    .summary-card .summary-label {
        color: #8490a3;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .summary-card .summary-number {
        color: #172b4d;
        font-size: 25px;
        font-weight: 700;
    }

    .filter-card,
    .table-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(23, 43, 77, .04);
    }

    .section-title {
        color: #172b4d;
        font-size: 15px;
        font-weight: 700;
    }

    .form-control,
    .form-select {
        border: 1px solid #e3e8ef;
        border-radius: 8px;
        padding: 10px 13px;
        font-size: 12px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #ffc928;
        box-shadow: 0 0 0 3px rgba(255, 201, 40, .15);
    }

    .form-label {
        color: #46536a;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-search {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-search:hover {
        background: #243e68;
        color: white;
    }

    .btn-reset {
        border: 1px solid #e3e8ef;
        color: #647187;
        background: white;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 12px;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #f5f7fb;
        color: #647187;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 15px 13px;
        border-bottom: 1px solid #e9edf3;
        white-space: nowrap;
    }

    .table tbody td {
        color: #46536a;
        font-size: 12px;
        padding: 15px 13px;
        border-bottom: 1px solid #f0f2f6;
        vertical-align: middle;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background: #fafbfd;
    }

    .student-name {
        color: #172b4d;
        font-weight: 600;
    }

    .student-sub {
        color: #98a2b3;
        font-size: 10px;
        margin-top: 3px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pending {
        color: #946200;
        background: #fff4cf;
    }

    .status-approved {
        color: #16764b;
        background: #dcf7e9;
    }

    .status-revisi {
        color: #176c91;
        background: #dff4fc;
    }

    .status-rejected {
        color: #b42318;
        background: #fee4e2;
    }

    .btn-detail {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 11px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-detail:hover {
        background: #ffc928;
        color: #172b4d;
    }

    .empty-state {
        padding: 45px 15px !important;
        color: #98a2b3 !important;
    }

    .empty-state i {
        font-size: 35px;
        color: #cbd3df;
        margin-bottom: 12px;
    }

    .pagination {
        margin-bottom: 0;
    }

    .pagination .page-link {
        color: #172b4d;
        border-radius: 6px;
        margin: 0 2px;
        font-size: 12px;
    }

    .pagination .active .page-link {
        background: #172b4d;
        border-color: #172b4d;
        color: white;
    }
</style>
@endpush

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="page-header">
        <h4>Pengajuan PKL</h4>
        <p class="mb-0">
            Kelola dan periksa pengajuan Praktik Kerja Lapangan siswa.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FILTER --}}
    <div class="filter-card p-4 mb-4">

        <div class="d-flex align-items-center mb-3">
            <i class="fa-solid fa-filter me-2" style="color:#d6a600;"></i>
            <span class="section-title">Filter Pengajuan</span>
        </div>

        <form action="{{ route('admin.pengajuan-pkl.index') }}"
              method="GET"
              class="row g-3 align-items-end">

            <div class="col-lg-6 col-md-6">
                <label class="form-label">Cari Pengajuan</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"
                          style="border-color:#e3e8ef;">
                        <i class="fa-solid fa-magnifying-glass text-secondary"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Nama siswa, NISN, atau perusahaan..."
                        value="{{ request('search') }}"
                    >
                </div>
            </div>

            <div class="col-lg-3 col-md-3">
                <label class="form-label">Status Pengajuan</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                        Menunggu
                    </option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                        Disetujui
                    </option>
                    <option value="revisi" {{ request('status') == 'revisi' ? 'selected' : '' }}>
                        Perlu Revisi
                    </option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>
            </div>

            <div class="col-lg-3 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-search flex-grow-1">
                    <i class="fa-solid fa-magnifying-glass me-1"></i>
                    Cari
                </button>

                <a href="{{ route('admin.pengajuan-pkl.index') }}"
                   class="btn btn-reset">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- DAFTAR PENGAJUAN --}}
    <div class="table-card">

        <div class="p-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h6 class="section-title mb-1">Daftar Pengajuan PKL</h6>
                <small class="text-secondary" style="font-size:11px;">
                    Data pengajuan Praktik Kerja Lapangan siswa
                </small>
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background:#fff4cf;color:#946200;font-size:11px;">
                {{ $pengajuans->total() }} Pengajuan
            </span>
        </div>

        <div class="table-responsive">
            <table class="table">

                <thead>
                    <tr>
                        <th class="ps-4">No.</th>
                        <th>Nama Siswa</th>
                        <th>NISN</th>
                        <th>Perusahaan</th>
                        <th>Posisi PKL</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengajuans as $index => $pengajuan)

                        <tr>
                            <td class="ps-4">
                                {{ $pengajuans->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="student-name">
                                    {{ $pengajuan->siswa->nama ?? '-' }}
                                </div>
                                <div class="student-sub">
                                    {{ $pengajuan->siswa->kelas ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $pengajuan->siswa->nisn ?? '-' }}
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $pengajuan->perusahaan->nama_perusahaan ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $pengajuan->posisi_pkl ?? '-' }}
                            </td>

                            <td>
                                {{ $pengajuan->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if ($pengajuan->status == 'pending')
                                    <span class="status-badge status-pending">
                                        <i class="fa-regular fa-clock me-1"></i>
                                        Menunggu
                                    </span>
                                @elseif ($pengajuan->status == 'approved')
                                    <span class="status-badge status-approved">
                                        <i class="fa-solid fa-check me-1"></i>
                                        Disetujui
                                    </span>
                                @elseif ($pengajuan->status == 'revisi')
                                    <span class="status-badge status-revisi">
                                        <i class="fa-solid fa-rotate me-1"></i>
                                        Perlu Revisi
                                    </span>
                                @elseif ($pengajuan->status == 'rejected')
                                    <span class="status-badge status-rejected">
                                        <i class="fa-solid fa-xmark me-1"></i>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="status-badge">
                                        {{ $pengajuan->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center pe-4">
                                <a href="{{ route('admin.pengajuan-pkl.show', $pengajuan->id) }}"
                                   class="btn-detail">
                                    <i class="fa-solid fa-eye me-1"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center empty-state">
                                <i class="fa-solid fa-folder-open d-block"></i>
                                <div class="fw-semibold mb-1">
                                    Belum Ada Pengajuan PKL
                                </div>
                                <small>
                                    Data pengajuan siswa akan muncul di halaman ini.
                                </small>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($pengajuans->hasPages())
            <div class="p-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-secondary" style="font-size:11px;">
                    Menampilkan {{ $pengajuans->firstItem() }}
                    sampai {{ $pengajuans->lastItem() }}
                    dari {{ $pengajuans->total() }} data
                </small>

                {{ $pengajuans->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</div>

@endsection
