
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">

    @php
        $pengajuan = $penilaian->penempatan?->pengajuan;
        $siswa = $pengajuan?->siswa;
        $perusahaan = $pengajuan?->perusahaan;

        $evaluasi = $penilaian->detailEvaluasi->keyBy('kode_indikator');
        $nilai = $penilaian->detailNilai->keyBy('kode_indikator');

        $kelompokEvaluasi = [
            'Personal' => [
                'A1' => 'Menunjukkan kedisiplinan (ketaatan pada aturan/prosedur instansi)',
                'A2' => 'Menunjukkan perilaku jujur',
                'A3' => 'Menunjukkan tanggung jawab',
                'A4' => 'Menunjukkan ketelitian dan kecermatan',
                'A5' => 'Menunjukkan kepemimpinan dan inisiatif',
                'A6' => 'Menunjukkan kreativitas dan inovasi',
            ],
            'Sosial' => [
                'B1' => 'Komunikasi dengan pimpinan/pembimbing',
                'B2' => 'Komunikasi dan kerja sama dengan karyawan',
                'B3' => 'Berdiskusi dengan rekan kerja',
                'B4' => 'Mampu bekerja dalam tim',
            ],
            'Persiapan Kerja' => [
                'C1' => 'Memahami SOP',
                'C2' => 'Menyusun rencana kerja sesuai SOP',
                'C3' => 'Menganalisis risiko kecelakaan kerja',
                'C4' => 'Memperhatikan arahan',
            ],
            'Pelaksanaan Kerja' => [
                'D1' => 'Melaksanakan pekerjaan',
                'D2' => 'Hasil pekerjaan sesuai rencana',
                'D3' => 'Menerapkan budaya 5S/R',
                'D4' => 'Menerapkan K3',
            ],
            'Monitoring/Kunjungan Guru Pembimbing' => [
                'E1' => 'Monitoring bulanan oleh Guru Pembimbing',
                'E2' => 'Komunikasi di luar monitoring terkait kehadiran, kedisiplinan, dan kualitas kerja',
                'E3' => 'Guru Pembimbing menemui siswa saat kunjungan',
            ],
        ];

        $kelompokNilai = [
            'Unsur Teknis dan Pengetahuan' => [
                '1.1' => 'Minat terhadap pekerjaan',
                '1.2' => 'Memahami Standart Operasional Prosedur (SOP)',
                '1.3' => 'Pemeliharaan peralatan dan perlengkapan',
                '1.4' => 'Kualitas kerja yang dihasilkan',
                '1.5' => 'Penerapan keselamatan kerja',
                '1.6' => 'Penerapan budaya 5R (ringkas, rapi, resik, rawat, rajin)',
            ],
            'Unsur Perilaku' => [
                '2.1' => 'Inisiatif dan Kreatifitas',
                '2.2' => 'Ketangguhan /Resilience',
                '2.3' => 'Kedisiplinan',
                '2.4' => 'Kerjasama',
                '2.5' => 'Keyakinan diri /Self-Efficacy',
                '2.6' => 'Kelincahan & dapat diandalkan /Learning agility',
                '2.7' => 'Tata krama dan kejujuran',
                '2.8' => 'Ketekunan dalam latihan, konsistensi dalam proses kerja, dan komitmen untuk mencapai hasil sesuai standar industri (Persistensi)',
                '2.9' => 'Tanggung jawab',
            ],
            'Keterampilan' => [
                '3.1' => 'Penguasaan materi project',
                '3.2' => 'Problem solving (berpikir kritis)',
                '3.3' => 'Login dan navigasi sistem',
            ],
        ];

        $skalaEvaluasi = [
            1 => 'Sangat Jarang (SJ)',
            2 => 'Jarang (J)',
            3 => 'Cukup (C)',
            4 => 'Baik (B)',
            5 => 'Baik Sekali (BS)',
        ];
    @endphp

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Detail Penilaian PKL</h4>
            <p class="text-muted mb-0">
                Rincian hasil penilaian Praktik Kerja Lapangan siswa
            </p>
        </div>

        <a href="{{ route('admin.penilaian-pkl.index') }}"
           class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- IDENTITAS SISWA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fa-solid fa-user-graduate text-primary me-2"></i>
                Identitas Siswa dan Tempat PKL
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Nama Siswa</small>
                    <div class="fw-semibold">{{ $siswa?->nama ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">NISN</small>
                    <div class="fw-semibold">{{ $siswa?->nisn ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Kelas</small>
                    <div class="fw-semibold">{{ $siswa?->kelas ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Jurusan</small>
                    <div class="fw-semibold">{{ $siswa?->jurusan ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Perusahaan</small>
                    <div class="fw-semibold">{{ $perusahaan?->nama_perusahaan ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Posisi PKL</small>
                    <div class="fw-semibold">{{ $pengajuan?->posisi_pkl ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Mulai</small>
                    <div class="fw-semibold">
                        {{ $pengajuan?->tanggal_mulai?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Selesai</small>
                    <div class="fw-semibold">
                        {{ $pengajuan?->tanggal_selesai?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- RINGKASAN NILAI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Jumlah Nilai</small>
                    <h3 class="fw-bold text-primary mb-0">
                        {{ number_format($penilaian->jumlah_nilai, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">Akumulasi 18 indikator</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Rata-rata Nilai</small>
                    <h3 class="fw-bold text-success mb-0">
                        {{ number_format($penilaian->rata_rata, 2, ',', '.') }}
                    </h3>
                    <small class="text-muted">Skala 0–100</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Total Indikator Terisi</small>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ $penilaian->detailNilai->count() + $penilaian->detailEvaluasi->count() }}
                    </h3>
                    <small class="text-muted">21 evaluasi dan 18 nilai</small>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM EVALUASI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-1">
                <i class="fa-solid fa-clipboard-check text-primary me-2"></i>
                Form Evaluasi Pelaksanaan PKL
            </h6>
            <small class="text-muted">
                Skala: 1 Sangat Jarang, 2 Jarang, 3 Cukup, 4 Baik, 5 Baik Sekali
            </small>
        </div>

        <div class="card-body">
            @foreach ($kelompokEvaluasi as $kelompok => $indikators)
                <h6 class="fw-bold text-primary mt-3 mb-3">
                    {{ $kelompok }}
                </h6>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="75">Kode</th>
                                <th>Indikator Penilaian</th>
                                <th width="220">Nilai</th>
                                <th width="180">Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($indikators as $kode => $indikator)
                                @php
                                    $nilaiEvaluasi = $evaluasi->get($kode)?->nilai;
                                @endphp

                                <tr>
                                    <td class="fw-semibold">{{ $kode }}</td>
                                    <td>{{ $indikator }}</td>
                                    <td class="text-center">
                                        @if ($nilaiEvaluasi !== null)
                                            <span class="badge bg-primary px-3 py-2">
                                                {{ $nilaiEvaluasi }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $nilaiEvaluasi !== null ? ($skalaEvaluasi[$nilaiEvaluasi] ?? '-') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>

    {{-- DAFTAR NILAI PKL --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-1">
                <i class="fa-solid fa-chart-column text-success me-2"></i>
                Daftar Nilai Praktik Kerja Lapangan
            </h6>
            <small class="text-muted">
                Penilaian setiap indikator menggunakan skala 0–100
            </small>
        </div>

        <div class="card-body">
            @foreach ($kelompokNilai as $kelompok => $indikators)
                <h6 class="fw-bold text-success mt-3 mb-3">
                    {{ $kelompok }}
                </h6>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="75">Kode</th>
                                <th>Indikator Penilaian</th>
                                <th width="150" class="text-center">Nilai</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($indikators as $kode => $indikator)
                                @php
                                    $nilaiIndikator = $nilai->get($kode)?->nilai;
                                @endphp

                                <tr>
                                    <td class="fw-semibold">{{ $kode }}</td>
                                    <td>{{ $indikator }}</td>
                                    <td class="text-center">
                                        @if ($nilaiIndikator !== null)
                                            <span class="badge bg-success px-3 py-2">
                                                {{ $nilaiIndikator }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>

    {{-- REKAP KETIDAKHADIRAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fa-solid fa-calendar-xmark text-warning me-2"></i>
                Rekap Ketidakhadiran
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 rounded bg-light">
                        <small class="text-muted">Sakit</small>
                        <h4 class="fw-bold mb-0">
                            {{ $penilaian->sakit }} hari
                        </h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded bg-light">
                        <small class="text-muted">Izin</small>
                        <h4 class="fw-bold mb-0">
                            {{ $penilaian->izin }} hari
                        </h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded bg-light">
                        <small class="text-muted">Tanpa Keterangan</small>
                        <h4 class="fw-bold mb-0">
                            {{ $penilaian->tanpa_keterangan }} hari
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection