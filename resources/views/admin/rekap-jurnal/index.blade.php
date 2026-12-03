
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1" style="color:#172b4d;">
                Rekap Jurnal Harian
            </h4>
            <p class="text-muted mb-0">
                Pantau aktivitas dan jurnal harian seluruh siswa PKL.
            </p>
        </div>

        <div class="rounded-3 px-3 py-2"
             style="background:#fff8dc; color:#8a6810;">
            <i class="fas fa-book-open me-2"></i>
            Monitoring Jurnal Siswa
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2">Total Jurnal</p>
                        <h3 class="fw-bold mb-0" style="color:#172b4d;">
                            {{ number_format($totalJurnal) }}
                        </h3>
                        <small class="text-muted">Seluruh jurnal siswa</small>
                    </div>
                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="width:55px;height:55px;background:#eaf0fb;color:#244675;">
                        <i class="fas fa-book fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2">Jurnal Berkomentar</p>
                        <h3 class="fw-bold mb-0" style="color:#172b4d;">
                            {{ number_format($totalKomentar) }}
                        </h3>
                        <small class="text-muted">Memiliki catatan Guru</small>
                    </div>
                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="width:55px;height:55px;background:#fff4d6;color:#b88700;">
                        <i class="fas fa-comment-dots fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-filter me-2" style="color:#d6a500;"></i>
                <h6 class="fw-bold mb-0" style="color:#172b4d;">Filter Jurnal</h6>
            </div>

            <form action="{{ route('admin.rekap-jurnal.index') }}"
                  method="GET">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Cari Siswa</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Nama siswa atau NISN..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Jurnal</label>
                        <input type="date"
                               name="tanggal"
                               class="form-control"
                               value="{{ request('tanggal') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit"
                                class="btn w-100 text-white fw-semibold"
                                style="background:#172b4d;">
                            <i class="fas fa-search me-1"></i> Cari
                        </button>
                    </div>

                </div>

                @if(request()->hasAny(['search', 'tanggal']))
                    <div class="mt-3">
                        <a href="{{ route('admin.rekap-jurnal.index') }}"
                           class="text-decoration-none small text-danger">
                            <i class="fas fa-times-circle me-1"></i>
                            Reset filter
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">

            <div class="p-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-1" style="color:#172b4d;">
                        Data Jurnal Siswa
                    </h6>
                    <small class="text-muted">
                        Daftar aktivitas harian siswa selama PKL
                    </small>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#fff4d6;color:#8a6810;">
                    {{ $jurnals->total() }} Data
                </span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead style="background:#f7f9fc;">
                        <tr>
                            <th class="px-4 py-3 text-muted small">NO</th>
                            <th class="py-3 text-muted small">SISWA</th>
                            <th class="py-3 text-muted small">PERUSAHAAN</th>
                            <th class="py-3 text-muted small">TANGGAL</th>
                            <th class="py-3 text-muted small">KEGIATAN</th>
                            <th class="py-3 text-muted small">LAMPIRAN</th>
                            <th class="py-3 text-muted small text-center">AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($jurnals as $index => $jurnal)
                            @php
                                $pengajuan = $jurnal->penempatan?->pengajuan;
                                $siswa = $pengajuan?->siswa;
                                $perusahaan = $pengajuan?->perusahaan;
                            @endphp

                            <tr>
                                <td class="px-4 text-muted">
                                    {{ $jurnals->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="fw-semibold" style="color:#172b4d;">
                                        {{ $siswa?->nama ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        NISN: {{ $siswa?->nisn ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    <span class="fw-medium">
                                        {{ $perusahaan?->nama_perusahaan ?? $perusahaan?->nama ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $jurnal->tanggal?->format('d M Y') ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background:{{ $jurnal->jenis_kegiatan === 'libur' ? '#f1f2f4' : '#e8f4ff' }};color:{{ $jurnal->jenis_kegiatan === 'libur' ? '#606770' : '#1765a5' }};">
                                        {{ ucfirst($jurnal->jenis_kegiatan ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="text-muted small">
                                        <i class="fas fa-paperclip me-1"></i>
                                        {{ $jurnal->berkas->count() }} file
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.rekap-jurnal.show', $jurnal->id) }}"
                                       class="btn btn-sm rounded-3 px-3 fw-semibold"
                                       style="background:#fff4d6;color:#8a6810;">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="fas fa-folder-open fa-3x"
                                           style="color:#cbd3df;"></i>
                                    </div>
                                    <h6 class="fw-bold" style="color:#172b4d;">
                                        Belum Ada Data Jurnal
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        Data jurnal siswa akan muncul setelah siswa mengisi jurnal harian.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($jurnals->hasPages())
                <div class="p-4 border-top">
                    {{ $jurnals->links() }}
                </div>
            @endif

        </div>
    </div>

</div>

<style>
    .table thead th {
        white-space: nowrap;
        border-bottom: 0;
    }

    .table tbody td {
        padding-top: 17px;
        padding-bottom: 17px;
        border-color: #f0f2f5;
    }

    .table tbody tr:hover {
        background: #fafbfd;
    }

    .form-control,
    .input-group-text {
        border-color: #e3e8ef;
        padding: 10px 12px;
    }

    .form-control:focus {
        border-color: #d6b13c;
        box-shadow: 0 0 0 0.15rem rgba(214,177,60,.12);
    }
</style>
@endsection
