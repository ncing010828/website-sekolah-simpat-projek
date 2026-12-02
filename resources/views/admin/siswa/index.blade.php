
@extends('admin.layouts.app')

@section('title', 'Data Siswa')
@section('page-heading', 'Data Siswa')

@section('content')

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Siswa</h4>
        <p class="text-secondary small mb-0">
            Kelola seluruh data siswa SIMPATI.
        </p>
    </div>
</div>

<!-- RINGKASAN -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-secondary">Total Data Siswa</small>
            <h3 class="fw-bold mb-0">{{ $siswas->total() }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-secondary">Sudah Registrasi</small>
            <h3 class="fw-bold text-success mb-0">
                {{ \App\Models\Siswa::whereNotNull('user_id')->count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-secondary">Belum Registrasi</small>
            <h3 class="fw-bold text-warning mb-0">
                {{ \App\Models\Siswa::whereNull('user_id')->count() }}
            </h3>
        </div>
    </div>

</div>

<!-- TABEL DATA SISWA -->
<div class="content-card">

    <div class="mb-4">
        <h6 class="fw-bold mb-1">Daftar Seluruh Siswa</h6>
        <small class="text-secondary">
            Informasi siswa yang terdaftar dalam database SIMPATI.
        </small>
    </div>

    <!-- PENCARIAN DAN FILTER -->
    <form action="{{ route('admin.siswa.index') }}" method="GET"
          class="row g-2 mb-4">

        <div class="col-lg-4">
            <input type="text"
                   name="cari"
                   class="form-control"
                   placeholder="Cari nama atau NISN..."
                   value="{{ request('cari') }}">
        </div>

        <div class="col-lg-3">
            <select name="kelas" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $kelas)
                    <option value="{{ $kelas }}"
                        {{ request('kelas') == $kelas ? 'selected' : '' }}>
                        {{ $kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-3">
            <select name="jurusan" class="form-select">
                <option value="">Semua Jurusan</option>
                @foreach($daftarJurusan as $jurusan)
                    <option value="{{ $jurusan }}"
                        {{ request('jurusan') == $jurusan ? 'selected' : '' }}>
                        {{ $jurusan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fa-solid fa-search"></i>
            </button>

            <a href="{{ route('admin.siswa.index') }}"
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
                    <th>Nama Siswa</th>
                    <th>NISN</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Status Registrasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($siswas as $index => $siswa)
                    <tr>
                        <td>
                            {{ $siswas->firstItem() + $index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $siswa->nama }}
                        </td>

                        <td>{{ $siswa->nisn }}</td>

                        <td>{{ $siswa->kelas }}</td>

                        <td>{{ $siswa->jurusan ?? '-' }}</td>

                        <td>
                            @if($siswa->user_id)
                                <span class="badge bg-success">
                                    Sudah Registrasi
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Belum Registrasi
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.siswa.show', $siswa->id) }}"
                            class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-eye me-1"></i>
                                Detail
                            </a>
                        </td>


                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">
                            Data siswa tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-3">
        {{ $siswas->links() }}
    </div>

</div>

@endsection
