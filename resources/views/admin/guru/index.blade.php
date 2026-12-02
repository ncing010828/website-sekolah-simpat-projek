
@extends('admin.layouts.app')

@section('title', 'Data Guru')
@section('page-heading', 'Data Guru')

@section('content')

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Guru</h4>
        <p class="text-secondary small mb-0">
            Kelola seluruh data guru SIMPATI.
        </p>
    </div>

    <a href="{{ route('admin.guru.create') }}" class="btn btn-warning">
        <i class="fa-solid fa-plus me-1"></i>
        Tambah Guru
    </a>
</div>

<!-- PESAN SUKSES -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- RINGKASAN -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-secondary">Total Guru</small>
            <h3 class="fw-bold mb-0">
                {{ \App\Models\User::where('role', 'guru')->count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-secondary">Guru Aktif</small>
            <h3 class="fw-bold text-success mb-0">
                {{ \App\Models\User::where('role', 'guru')->where('status', 'approved')->count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-secondary">Guru Belum Aktif</small>
            <h3 class="fw-bold text-warning mb-0">
                {{ \App\Models\User::where('role', 'guru')->whereIn('status', ['pending', 'rejected'])->count() }}
            </h3>
        </div>
    </div>

</div>

<!-- TABEL DATA GURU -->
<div class="content-card">

    <div class="mb-4">
        <h6 class="fw-bold mb-1">Daftar Seluruh Guru</h6>
        <small class="text-secondary">
            Informasi akun guru yang terdaftar dalam database SIMPATI.
        </small>
    </div>

    <!-- PENCARIAN -->
    <form action="{{ route('admin.guru.index') }}" method="GET"
          class="row g-2 mb-4">

        <div class="col-lg-10">
            <input type="text"
                   name="cari"
                   class="form-control"
                   placeholder="Cari nama atau email guru..."
                   value="{{ request('cari') }}">
        </div>

        <div class="col-lg-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fa-solid fa-search"></i>
            </button>

            <a href="{{ route('admin.guru.index') }}"
               class="btn btn-light border">
                <i class="fa-solid fa-rotate"></i>
            </a>
        </div>

    </form>

    <!-- TABEL -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Nama Guru</th>
                    <th>Email</th>
                    <th>Status Akun</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($gurus as $index => $guru)
                    <tr>
                        <td>
                            {{ $gurus->firstItem() + $index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $guru->name }}
                        </td>

                        <td>{{ $guru->email }}</td>

                        <td>
                            @if($guru->status === 'approved')
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                            @elseif($guru->status === 'pending')
                                <span class="badge bg-warning text-dark">
                                    Menunggu
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Ditolak
                                </span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('admin.guru.show', $guru->id) }}"
                               class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-eye me-1"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-secondary">
                            Data guru belum tersedia.
                            Silakan tambahkan akun guru terlebih dahulu.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-3">
        {{ $gurus->links() }}
    </div>

</div>

@endsection
