
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Rekap Penilaian PKL</h4>
            <p class="text-muted mb-0">
                Daftar hasil penilaian Praktik Kerja Lapangan siswa
            </p>
        </div>
    </div>

    {{-- PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.penilaian-pkl.index') }}"
                  method="GET"
                  class="row g-2">

                <div class="col-md-9">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama siswa, NISN, atau perusahaan..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fa-solid fa-magnifying-glass me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.penilaian-pkl.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- TABEL PENILAIAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fa-solid fa-star text-warning me-2"></i>
                Data Penilaian Siswa
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="55">No</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Perusahaan</th>
                            <th>Jumlah Nilai</th>
                            <th>Rata-rata</th>
                            <th width="110">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($penilaians as $index => $penilaian)
                            @php
                                $pengajuan = $penilaian->penempatan?->pengajuan;
                                $siswa = $pengajuan?->siswa;
                                $perusahaan = $pengajuan?->perusahaan;
                            @endphp

                            <tr>
                                <td>
                                    {{ $penilaians->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $siswa?->nama ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $siswa?->nisn ?? '-' }}
                                </td>

                                <td>
                                    {{ $perusahaan?->nama_perusahaan ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format($penilaian->jumlah_nilai, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        {{ number_format($penilaian->rata_rata, 2, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('admin.penilaian-pkl.show', $penilaian->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fa-solid fa-clipboard-list fa-2x text-muted mb-3"></i>
                                    <p class="fw-semibold mb-1">
                                        Belum ada data penilaian
                                    </p>
                                    <small class="text-muted">
                                        Data penilaian siswa akan muncul setelah siswa menyimpan formulir penilaian PKL.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($penilaians->hasPages())
                <div class="d-flex justify-content-end mt-3">
                    {{ $penilaians->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
@endsection