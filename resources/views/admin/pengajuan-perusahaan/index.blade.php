
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pengajuan Perusahaan</h4>
            <p class="text-muted mb-0">
                Kelola pengajuan perusahaan baru dari siswa.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- FILTER PENGAJUAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('admin.pengajuan-perusahaan.index') }}"
                  method="GET"
                  class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cari Pengajuan</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Nama perusahaan atau nama siswa..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                            Menunggu
                        </option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                            Disetujui
                        </option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>

                    <a href="{{ route('admin.pengajuan-perusahaan.index') }}"
                       class="btn btn-light border">
                        Reset
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- TABEL PENGAJUAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama Perusahaan</th>
                            <th>Bidang Usaha</th>
                            <th>Pengaju</th>
                            <th>Lokasi</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pengajuans as $index => $pengajuan)

                            <tr>
                                <td>
                                    {{ $pengajuans->firstItem() + $index }}
                                </td>

                                {{-- LOGO PERUSAHAAN --}}
                                <td>
                                    @if ($pengajuan->logo)
                                        <img
                                            src="{{ asset('storage/' . $pengajuan->logo) }}"
                                            alt="Logo {{ $pengajuan->nama_perusahaan }}"
                                            style="width: 55px; height: 55px; object-fit: contain; border-radius: 8px; border: 1px solid #eee; padding: 4px;"
                                        >
                                    @else
                                        <div class="d-flex align-items-center justify-content-center"
                                             style="width: 55px; height: 55px; background: #f1f3f5; border-radius: 8px;">
                                            <i class="fa-solid fa-building text-secondary"></i>
                                        </div>
                                    @endif
                                </td>

                                {{-- NAMA PERUSAHAAN --}}
                                <td>
                                    <span class="fw-semibold">
                                        {{ $pengajuan->nama_perusahaan }}
                                    </span>
                                </td>

                                {{-- BIDANG USAHA --}}
                                <td>
                                    {{ $pengajuan->bidang_usaha ?: '-' }}
                                </td>

                                {{-- NAMA SISWA --}}
                                <td>
                                    {{ $pengajuan->siswa->nama ?? '-' }}
                                </td>

                                {{-- LOKASI --}}
                                <td>
                                    {{ $pengajuan->kota ?: '-' }}
                                </td>

                                {{-- TANGGAL --}}
                                <td>
                                    {{ $pengajuan->created_at->format('d/m/Y') }}
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if ($pengajuan->status == 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif ($pengajuan->status == 'approved')
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <a href="{{ route('admin.pengajuan-perusahaan.show', $pengajuan->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="fa-solid fa-inbox fa-2x mb-2"></i>
                                    <p class="mb-0">
                                        Belum ada pengajuan perusahaan.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $pengajuans->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
