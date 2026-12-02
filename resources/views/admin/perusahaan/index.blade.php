
@extends('admin.layouts.app')

@section('title', 'Perusahaan Mitra')
@section('page-heading', 'Admin')

@section('content')

<style>
    .company-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        gap: 15px;
    }

    .company-heading h5 {
        font-weight: 700;
        color: #172b4d;
        margin-bottom: 5px;
    }

    .company-heading p {
        color: #8792a5;
        font-size: 12px;
        margin: 0;
    }

    .btn-add-company {
        background: #ffc928;
        color: #172b4d;
        border: none;
        border-radius: 7px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-add-company:hover {
        background: #edb900;
        color: #172b4d;
    }

    .company-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,.04);
    }

    .company-search {
        background: #f7f8fc;
        border: 1px solid #e7eaf1;
        border-radius: 7px;
        font-size: 12px;
        padding: 10px 13px;
    }

    .company-table {
        font-size: 12px;
        margin-top: 18px;
    }

    .company-table thead th {
        background: #172b4d;
        color: white;
        font-weight: 500;
        padding: 12px;
        white-space: nowrap;
    }

    .company-table tbody td {
        padding: 11px 12px;
        border-color: #edf0f5;
        vertical-align: middle;
    }

    .btn-view {
        background: #ffc928;
        color: #172b4d;
        border: none;
        font-size: 11px;
        font-weight: 600;
        padding: 6px 12px;
    }

    .btn-delete {
        background: #e84b4b;
        color: white;
        border: none;
        font-size: 11px;
        font-weight: 600;
        padding: 6px 12px;
    }

    .company-table .btn:hover {
        opacity: .85;
    }

    .company-pagination nav {
        display: flex;
        justify-content: end;
    }

    @media(max-width: 768px) {
        .company-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="company-heading">
    <div>
        <h5>Perusahaan Mitra</h5>
        <p>Kelola data perusahaan yang menjadi tempat pelaksanaan PKL siswa.</p>
    </div>

    <a href="{{ route('admin.perusahaan.create') }}"
       class="btn-add-company">
        <i class="fa-solid fa-plus me-1"></i>
        Tambah Perusahaan
    </a>
</div>

<div class="company-card">

    @if(session('success'))
        <div class="alert alert-success small">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.perusahaan.index') }}"
          method="GET"
          class="row g-2 align-items-center">

        <div class="col-md-7">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="fa-solid fa-search text-secondary"></i>
                </span>

                <input type="text"
                       name="search"
                       class="form-control company-search"
                       placeholder="Cari nama perusahaan..."
                       value="{{ request('search') }}">
            </div>
        </div>

        <div class="col-md-3">

<select name="jurusan" class="form-select company-search">
    <option value="">Semua Jurusan</option>

    @php
        $daftarJurusan = [
            'Teknik Pemesinan (TPM)',
            'Teknik Pengelasan (TL)',
            'Teknik Kendaraan Ringan Otomotif (TKRO)',
            'Teknik Bodi Otomotif (TPBO)',
            'Rekayasa Perangkat Lunak (RPL)',
            'Teknik Komputer dan Jaringan (TKJ)',
            'Desain Komunikasi Visual (DKV)',
            'Teknik Mekatronika (MKT)',
            'Agribisnis Tanaman Pangan dan Hortikultura (ATPH)',
            'Agribisnis Pengolahan Hasil Pertanian (APHP)',
        ];
    @endphp

    @foreach ($daftarJurusan as $jurusan)
        <option value="{{ $jurusan }}"
            {{ request('jurusan') == $jurusan ? 'selected' : '' }}>
            {{ $jurusan }}
        </option>
    @endforeach
</select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary btn-sm">
                Filter
            </button>

            <a href="{{ route('admin.perusahaan.index') }}"
               class="btn btn-light border btn-sm">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table company-table align-middle">
            <thead>
                <tr>
                    <th>Nama Perusahaan</th>
                    <th>Jurusan Sesuai</th>
                    <th>Lokasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($perusahaans as $perusahaan)
                    <tr>
<td>
    <div class="d-flex align-items-center gap-2">

        @if ($perusahaan->logo)
            <img src="{{ asset('storage/' . $perusahaan->logo) }}"
                 alt="Logo {{ $perusahaan->nama_perusahaan }}"
                 style="width:45px; height:45px; object-fit:contain; border-radius:8px; border:1px solid #eee; padding:3px;">
        @else
            <div class="d-flex align-items-center justify-content-center bg-light"
                 style="width:45px; height:45px; border-radius:8px;">
                <i class="fa-solid fa-building text-secondary"></i>
            </div>
        @endif

        <span class="fw-semibold">
            {{ $perusahaan->nama_perusahaan }}
        </span>

    </div>
</td>

                        <td>
                            @forelse($perusahaan->jurusan_tersedia ?? [] as $jurusan)
                                <span class="badge bg-warning text-dark me-1">
                                    {{ $jurusan }}
                                </span>
                            @empty
                                <span class="text-secondary">Belum diisi</span>
                            @endforelse
                        </td>

                        <td>{{ $perusahaan->kota }}</td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.perusahaan.show', $perusahaan->id) }}"
                                   class="btn btn-view">
                                    Lihat
                                </a>

                                <form action="{{ route('admin.perusahaan.destroy', $perusahaan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-secondary">
                            <i class="fa-solid fa-building fa-2x mb-3"></i>
                            <p class="mb-0">Belum ada data perusahaan mitra.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="company-pagination mt-3">
        {{ $perusahaans->links() }}
    </div>

</div>

@endsection
