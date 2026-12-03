
@extends('siswa.layouts.app')

@section('content')
@php
    $kelompokEvaluasi = [
        'A' => [
            'judul' => 'Aspek Personal',
            'indikator' => [
                'A1' => 'Menunjukkan kedisiplinan (ketaatan pada aturan/prosedur instansi)',
                'A2' => 'Menunjukkan perilaku jujur dalam bekerja',
                'A3' => 'Mempunyai tanggung jawab terhadap pekerjaan',
                'A4' => 'Memiliki ketelitian/kecermatan dalam bekerja',
                'A5' => 'Mempunyai sikap kepemimpinan / inisiatif',
                'A6' => 'Memiliki sikap kreatif dan inovatif ketika bekerja',
            ],
        ],
        'B' => [
            'judul' => 'Aspek Sosial',
            'indikator' => [
                'B1' => 'Dapat berkomunikasi dengan pimpinan & pembimbing lapangan',
                'B2' => 'Dapat berkomunikasi dan kerjasama dengan karyawan',
                'B3' => 'Mau berdiskusi dengan rekan sekelompok',
                'B4' => 'Dapat bekerjasama secara tim',
            ],
        ],
        'C' => [
            'judul' => 'Aspek Persiapan Kerja',
            'indikator' => [
                'C1' => 'Memahami Standart Operational Procedure (SOP)',
                'C2' => 'Dapat menyusun rencana kerja sesuai dengan SOP',
                'C3' => 'Menganalisis resiko kecelakaan kerja yang terjadi di lingkungan kerja',
                'C4' => 'Memperhatikan arahan /petunjuk yang diberikan',
            ],
        ],
        'D' => [
            'judul' => 'Aspek Pelaksanaan Kerja',
            'indikator' => [
                'D1' => 'Dapat melaksanakan pekerjaan yang diberikan',
                'D2' => 'Hasil pekerjaan yang dicapai sesuai dengan yang direncanakan',
                'D3' => 'Menerapkan budaya kerja 5S /R (ringkas, rapi, resik, rawat, rajin)',
                'D4' => 'Menerapkan prinsip keselamatan dan Kesehatan Kerja (K3)',
            ],
        ],
        'E' => [
            'judul' => 'Monitoring/Kunjungan Guru Pembimbing',
            'indikator' => [
                'E1' => 'Guru pembimbing setiap bulan melakukan monitoring/kunjungan',
                'E2' => 'Guru pembimbing melakukan komunikasi dengan industri/instansi diluar waktu monitoring untuk memantau kehadiran, kedisiplinan dan kualitas pekerjaan siswa',
                'E3' => 'Guru pembimbing menemui siswa ketika monitoring/kunjungan',
            ],
        ],
    ];

    $kelompokNilai = [
        '1' => [
            'judul' => 'Unsur Teknis dan Pengetahuan',
            'indikator' => [
                '1.1' => 'Minat terhadap pekerjaan',
                '1.2' => 'Memahami Standart Operasional Prosedur (SOP)',
                '1.3' => 'Pemeliharaan peralatan dan perlengkapan',
                '1.4' => 'Kualitas kerja yang dihasilkan',
                '1.5' => 'Penerapan keselamatan kerja',
                '1.6' => 'Penerapan budaya 5R (ringkas, rapi, resik, rawat, rajin)',
            ],
        ],
        '2' => [
            'judul' => 'Unsur Perilaku',
            'indikator' => [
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
        ],
        '3' => [
            'judul' => 'Keterampilan',
            'indikator' => [
                '3.1' => 'Penguasaan materi project',
                '3.2' => 'Problem solving (berpikir kritis)',
                '3.3' => 'Login dan navigasi sistem',
            ],
        ],
    ];
@endphp

<style>
    .penilaian-wrapper {
        max-width: 1150px;
        margin: 0 auto;
    }

    .penilaian-header {
        background: linear-gradient(135deg, #172b4d, #254b78);
        color: white;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .penilaian-header h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .penilaian-header p {
        margin: 0;
        color: #e2e8f0;
    }

    .penilaian-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .penilaian-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;
    }

    .penilaian-card-header h5 {
        color: #172b4d;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .penilaian-card-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .penilaian-table {
        width: 100%;
        border-collapse: collapse;
    }

    .penilaian-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .penilaian-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: #334155;
        font-size: 14px;
    }

    .penilaian-table tr:last-child td {
        border-bottom: none;
    }

    .kelompok-row td {
        background: #f1f5f9;
        color: #172b4d;
        font-weight: 700;
        padding: 12px 16px;
    }

    .kode-indikator {
        color: #64748b;
        font-weight: 600;
        white-space: nowrap;
    }

    .nilai-select,
    .nilai-input {
        width: 100%;
        max-width: 115px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 9px 10px;
        background: white;
        color: #172b4d;
        outline: none;
    }

    .nilai-select:focus,
    .nilai-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    .info-skala {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 16px 24px;
        background: #fffbeb;
        border-bottom: 1px solid #fde68a;
    }

    .info-skala span {
        font-size: 12px;
        color: #92400e;
    }

    .rekap-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .rekap-box label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .rekap-box input {
        background: white;
    }

    .btn-simpan {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 24px;
        font-weight: 600;
    }

    .btn-simpan:hover {
        background: #254b78;
        color: white;
    }

    @media (max-width: 768px) {
        .penilaian-header {
            padding: 20px;
        }

        .penilaian-table {
            min-width: 650px;
        }

        .table-responsive {
            overflow-x: auto;
        }
    }
</style>

<div class="container-fluid py-3">
    <div class="penilaian-wrapper">

        <div class="penilaian-header">
            <h3><i class="fas fa-clipboard-check me-2"></i>Penilaian PKL</h3>
            <p>Masukkan hasil penilaian dari formulir yang telah diisi oleh pihak DUDI.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data penilaian:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('siswa.penilaian.store') }}" method="POST">
            @csrf

            {{-- BAGIAN 1: EVALUASI --}}
            <div class="penilaian-card">
                <div class="penilaian-card-header">
                    <h5>1. Lembar Evaluasi Pelaksanaan PKL</h5>
                    <p>Isi nilai berdasarkan skala penilaian pada formulir sekolah.</p>
                </div>

                <div class="info-skala">
                    <span><strong>1</strong> = Sangat Jarang (SJ)</span>
                    <span><strong>2</strong> = Jarang (J)</span>
                    <span><strong>3</strong> = Cukup (C)</span>
                    <span><strong>4</strong> = Baik (B)</span>
                    <span><strong>5</strong> = Baik Sekali (BS)</span>
                </div>

                <div class="table-responsive">
                    <table class="penilaian-table">
                        <thead>
                            <tr>
                                <th width="80">Kode</th>
                                <th>Unsur yang Dievaluasi</th>
                                <th width="150">Skala Penilaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelompokEvaluasi as $kelompok => $data)
                                <tr class="kelompok-row">
                                    <td colspan="3">
                                        {{ $kelompok }}. {{ $data['judul'] }}
                                    </td>
                                </tr>

                                @foreach($data['indikator'] as $kode => $indikator)
                                    <tr>
                                        <td class="kode-indikator">{{ $kode }}</td>
                                        <td>{{ $indikator }}</td>
                                        <td>
                                            <select
                                                name="evaluasi[{{ $kode }}]"
                                                class="nilai-select"
                                                required
                                            >
                                                <option value="">Pilih</option>

                                                @for($i = 1; $i <= 5; $i++)
                                                    <option
                                                        value="{{ $i }}"
                                                        {{ (string) old('evaluasi.'.$kode, $evaluasi[$kode] ?? '') === (string) $i ? 'selected' : '' }}
                                                    >
                                                        {{ $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- BAGIAN 2: NILAI PKL --}}
            <div class="penilaian-card">
                <div class="penilaian-card-header">
                    <h5>2. Daftar Nilai Praktik Kerja Lapangan</h5>
                    <p>Masukkan nilai angka sesuai dengan formulir penilaian DUDI (0–100).</p>
                </div>

                <div class="table-responsive">
                    <table class="penilaian-table">
                        <thead>
                            <tr>
                                <th width="80">Kode</th>
                                <th>Aspek yang Dinilai</th>
                                <th width="150">Nilai (Angka)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelompokNilai as $kelompok => $data)
                                <tr class="kelompok-row">
                                    <td colspan="3">
                                        {{ $kelompok }}. {{ $data['judul'] }}
                                    </td>
                                </tr>

                                @foreach($data['indikator'] as $kode => $indikator)
                                    @php
                                        $kodeInput = str_replace('.', '_', $kode);
                                    @endphp

                                    <tr>
                                        <td class="kode-indikator">{{ $kode }}</td>
                                        <td>{{ $indikator }}</td>
                                        <td>
                                            <input
                                                type="number"
                                                name="nilai[{{ $kodeInput }}]"
                                                class="nilai-input"
                                                min="0"
                                                max="100"
                                                step="1"
                                                placeholder="0–100"
                                                value="{{ old('nilai.'.$kodeInput, $nilai[$kode] ?? '') }}"
                                                required
                                            >
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- BAGIAN 3: REKAP NILAI DAN KETIDAKHADIRAN --}}
            <div class="penilaian-card">
                <div class="penilaian-card-header">
                    <h5>3. Rekap Nilai dan Ketidakhadiran</h5>
                    <p>Jumlah nilai dan rata-rata dihitung otomatis oleh sistem.</p>
                </div>

                <div class="p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="rekap-box">
                                <label>Jumlah Nilai</label>
                                <input
                                    type="text"
                                    id="jumlahNilai"
                                    class="form-control"
                                    value="{{ $penilaian->jumlah_nilai ?? 0 }}"
                                    readonly
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="rekap-box">
                                <label>Rata-rata</label>
                                <input
                                    type="text"
                                    id="rataRata"
                                    class="form-control"
                                    value="{{ $penilaian->rata_rata ?? '0.00' }}"
                                    readonly
                                >
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3" style="color:#172b4d;">
                        Tidak Masuk PKL
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Sakit (Hari)</label>
                            <input
                                type="number"
                                name="sakit"
                                class="form-control"
                                min="0"
                                value="{{ old('sakit', $penilaian->sakit ?? 0) }}"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Izin (Hari)</label>
                            <input
                                type="number"
                                name="izin"
                                class="form-control"
                                min="0"
                                value="{{ old('izin', $penilaian->izin ?? 0) }}"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanpa Keterangan (Hari)</label>
                            <input
                                type="number"
                                name="tanpa_keterangan"
                                class="form-control"
                                min="0"
                                value="{{ old('tanpa_keterangan', $penilaian->tanpa_keterangan ?? 0) }}"
                                required
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mb-4">
                <button type="submit" class="btn-simpan">
                    <i class="fas fa-save me-2"></i>
                    Simpan Penilaian
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputNilai = document.querySelectorAll('input[name^="nilai["]');
    const jumlahNilai = document.getElementById('jumlahNilai');
    const rataRata = document.getElementById('rataRata');

    function hitungNilai() {
        let total = 0;
        let jumlah = 0;

        inputNilai.forEach(function (input) {
            if (input.value !== '') {
                total += Number(input.value);
                jumlah++;
            }
        });

        jumlahNilai.value = total;

        rataRata.value = jumlah > 0
            ? (total / jumlah).toFixed(2)
            : '0.00';
    }

    inputNilai.forEach(function (input) {
        input.addEventListener('input', hitungNilai);
    });

    hitungNilai();
});
</script>
@endsection