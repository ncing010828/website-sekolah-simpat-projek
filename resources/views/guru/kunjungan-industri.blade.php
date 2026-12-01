
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunjungan Industri | SIMPATI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-[#132133]">

    <x-guru.sidebar active="kunjungan" />

    <div class="ml-[220px] min-h-screen">

        <!-- HEADER -->
        <header class="flex h-[65px] items-center justify-between border-b border-gray-100 bg-white px-7">
            <span class="text-xs font-medium text-[#132133]">
                Guru Pembimbing PKL
            </span>

            <button class="relative text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-[18px] w-[18px]"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                </svg>
                <span class="absolute -right-0.5 top-0 h-2 w-2 rounded-full bg-[#FFC107]"></span>
            </button>
        </header>


        <!-- CONTENT -->
        <main class="px-7 py-7">

            <!-- TITLE -->
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h1 class="text-[20px] font-semibold text-[#132133]">
                        Kunjungan Industri
                    </h1>

                    <p class="mt-1 text-[11px] text-gray-500">
                        Kelola jadwal dan dokumentasi kunjungan industri siswa bimbingan.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="bukaModalTambah()"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-[#FFC107] px-4 py-2.5 text-xs font-medium text-[#132133] transition hover:bg-yellow-500">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 5v14m7-7H5"/>
                    </svg>

                    Buat Jadwal Kunjungan
                </button>

            </div>


            <!-- SEARCH -->
            <div class="mb-4">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m21 21-4.35-4.35m1.35-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0z"/>
                    </svg>

                    <input
                        type="text"
                        id="searchKunjungan"
                        placeholder="Cari nama kegiatan, perusahaan, atau lokasi..."
                        class="h-[38px] w-full rounded-md border border-gray-200 bg-gray-100 px-3 pl-9 text-[11px] text-gray-700 outline-none transition focus:border-[#FFC107] focus:bg-white"
                    />
                </div>
            </div>


            <!-- TABLE -->
            <div class="overflow-hidden rounded-md border border-gray-200 bg-white shadow-sm">

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-[11px]" id="tabelKunjungan">

                        <thead>
                            <tr class="bg-[#132133] text-white">

                                <th class="w-[40px] px-2 py-3 text-center font-medium">
                                    No.
                                </th>

                                <th class="px-3 py-3 text-left font-medium">
                                    Nama Kegiatan
                                </th>

                                <th class="px-3 py-3 text-left font-medium">
                                    Perusahaan
                                </th>

                                <th class="w-[120px] px-3 py-3 text-left font-medium">
                                    Tanggal
                                </th>

                                <th class="px-3 py-3 text-left font-medium">
                                    Lokasi
                                </th>

                                <th class="w-[130px] px-3 py-3 text-center font-medium">
                                    Status
                                </th>

                                <th class="w-[100px] px-2 py-3 text-center font-medium">
                                    Aksi
                                </th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700" id="tbodyKunjungan">

                            @php
                                $dataKunjungan = [
                                    [
                                        'Seminar Industri Teknologi',
                                        'PT Teknologi Nusantara',
                                        '15 Jan 2026',
                                        'Malang',
                                        'Belum Dilaksanakan',
                                        'Seminar industri dan pengenalan teknologi'
                                    ],
                                    [
                                        'Observasi Dunia Kerja',
                                        'CV Digital Kreatif',
                                        '20 Jan 2026',
                                        'Surabaya',
                                        'Belum Dilaksanakan',
                                        'Observasi proses kerja di perusahaan'
                                    ],
                                    [
                                        'Studi Industri',
                                        'PT Maju Bersama',
                                        '05 Jan 2026',
                                        'Sidoarjo',
                                        'Selesai',
                                        'Kunjungan dan pengenalan lingkungan kerja'
                                    ],
                                ];
                            @endphp

                            @foreach ($dataKunjungan as $index => $kunjungan)
                                <tr class="kunjungan-row transition hover:bg-gray-50">

                                    <td class="bg-[#FFF3CD] px-2 py-3 text-center">
                                        {{ $index + 1 }}.
                                    </td>

                                    <td class="px-3 py-3 font-medium">
                                        {{ $kunjungan[0] }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ $kunjungan[1] }}
                                    </td>

                                    <td class="px-3 py-3 whitespace-nowrap">
                                        {{ $kunjungan[2] }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ $kunjungan[3] }}
                                    </td>

                                    <td class="px-3 py-3 text-center">
                                        @if ($kunjungan[4] == 'Selesai')
                                            <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-medium text-emerald-700">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="inline-block rounded-full bg-yellow-100 px-3 py-1 text-[10px] font-medium text-yellow-700">
                                                Belum Dilaksanakan
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-2 py-3 text-center">
                                        <button
                                            type="button"
                                            onclick="bukaModalEdit({{ $index }})"
                                            class="rounded-sm bg-[#FFC107] px-2.5 py-1.5 text-[10px] font-medium text-[#132133] transition hover:bg-yellow-500">
                                            Lihat
                                        </button>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>


                <!-- TABLE FOOTER -->
<div class="flex flex-col items-center justify-between gap-3 border-t border-gray-100 px-4 py-3 sm:flex-row">

    <p class="text-[10px] text-gray-400" id="infoKunjungan">
        Menampilkan 0 data
    </p>

    <div id="paginationKunjungan" class="flex items-center gap-1.5">
    </div>

</div>
            </div>

        </main>
    </div>


    <!-- MODAL -->
    <div id="modalKunjungan"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-[#132133]/40 p-4">

        <div class="max-h-[90vh] w-full max-w-[480px] overflow-y-auto rounded-xl bg-white shadow-xl">

            <!-- MODAL HEADER -->
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">

                <div>
                    <h2 id="judulModal" class="text-sm font-semibold text-[#132133]">
                        Buat Jadwal Kunjungan
                    </h2>

                    <p class="mt-1 text-[10px] text-gray-400">
                        Lengkapi informasi kunjungan industri.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="tutupModal()"
                    class="rounded-md p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6 6l12 12M18 6 6 18"/>
                    </svg>
                </button>

            </div>


            <!-- MODAL FORM -->
            <form id="formKunjungan" onsubmit="simpanKunjungan(event)">

                <div class="space-y-4 px-5 py-4">

                    <!-- NAMA KEGIATAN -->
                    <div>
                        <label class="mb-1.5 block text-[11px] font-medium text-gray-700">
                            Nama Kegiatan
                        </label>

                        <input
                            type="text"
                            id="namaKegiatan"
                            placeholder="Masukkan nama kegiatan"
                            required
                            class="w-full rounded-md border border-gray-200 px-3 py-2.5 text-[11px] outline-none transition focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/20">
                    </div>


                    <!-- PERUSAHAAN -->
                    <div>
                        <label class="mb-1.5 block text-[11px] font-medium text-gray-700">
                            Perusahaan
                        </label>

                        <select
                            id="perusahaanKunjungan"
                            required
                            class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-[11px] outline-none transition focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/20">

                            <option value="">
                                Pilih perusahaan
                            </option>

                            <option value="PT Teknologi Nusantara">
                                PT Teknologi Nusantara
                            </option>

                            <option value="CV Digital Kreatif">
                                CV Digital Kreatif
                            </option>

                            <option value="PT Maju Bersama">
                                PT Maju Bersama
                            </option>

                        </select>

                        <p class="mt-1 text-[10px] text-gray-400">
                            Perusahaan berasal dari data tempat PKL siswa bimbingan.
                        </p>
                    </div>


                    <!-- TANGGAL -->
                    <div>
                        <label class="mb-1.5 block text-[11px] font-medium text-gray-700">
                            Tanggal Kunjungan
                        </label>

                        <input
                            type="date"
                            id="tanggalKunjungan"
                            required
                            class="w-full rounded-md border border-gray-200 px-3 py-2.5 text-[11px] outline-none transition focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/20">
                    </div>


                    <!-- LOKASI -->
                    <div>
                        <label class="mb-1.5 block text-[11px] font-medium text-gray-700">
                            Lokasi
                        </label>

                        <input
                            type="text"
                            id="lokasiKunjungan"
                            placeholder="Masukkan lokasi kunjungan"
                            required
                            class="w-full rounded-md border border-gray-200 px-3 py-2.5 text-[11px] outline-none transition focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/20">
                    </div>


                    <!-- CATATAN -->
                    <div>
                        <label class="mb-1.5 block text-[11px] font-medium text-gray-700">
                            Catatan <span class="font-normal text-gray-400">(Opsional)</span>
                        </label>

                        <textarea
                            id="catatanKunjungan"
                            rows="3"
                            placeholder="Tambahkan catatan kunjungan..."
                            class="w-full resize-none rounded-md border border-gray-200 px-3 py-2.5 text-[11px] outline-none transition focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/20"></textarea>
                    </div>


                    <!-- DOKUMENTASI -->
                    <div>
                        <label class="mb-1.5 block text-[11px] font-medium text-gray-700">
                            Dokumentasi <span class="font-normal text-gray-400">(Opsional)</span>
                        </label>

                        <input
                            type="file"
                            id="dokumentasiKunjungan"
                            accept="image/*"
                            class="w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-[10px] text-gray-500">

                        <p class="mt-1 text-[10px] text-gray-400">
                            Unggah foto dokumentasi kegiatan jika tersedia.
                        </p>
                    </div>


                    <!-- STATUS -->
                    <div id="bagianStatus" class="hidden">
                        <label class="mb-1.5 block text-[11px] font-medium text-gray-700">
                            Status Kunjungan
                        </label>

                        <select
                            id="statusKunjungan"
                            class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-[11px] outline-none transition focus:border-[#FFC107]">

                            <option value="Belum Dilaksanakan">
                                Belum Dilaksanakan
                            </option>

                            <option value="Selesai">
                                Selesai
                            </option>

                        </select>
                    </div>

                </div>


                <!-- MODAL FOOTER -->
                <div class="flex items-center justify-end gap-2 border-t border-gray-100 px-5 py-4">

                    <button
                        type="button"
                        onclick="tutupModal()"
                        class="rounded-md border border-gray-200 px-4 py-2 text-[11px] text-gray-600 transition hover:bg-gray-50">
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="rounded-md bg-[#FFC107] px-4 py-2 text-[11px] font-medium text-[#132133] transition hover:bg-yellow-500">
                        Simpan
                    </button>

                </div>

            </form>

        </div>
    </div>


    <!-- SCRIPT -->
    
<script>
    let dataKunjungan = @json($dataKunjungan);

    let modeModal = 'tambah';
    let indexEdit = null;

    const searchInput = document.getElementById('searchKunjungan');
    const tbody = document.getElementById('tbodyKunjungan');
    const infoKunjungan = document.getElementById('infoKunjungan');
    const modal = document.getElementById('modalKunjungan');

    // Format tanggal untuk tampilan tabel
    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const date = new Date(tanggal + 'T00:00:00');

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    // Render tabel
    function renderTabel() {
        const keyword = searchInput.value.toLowerCase();

        const dataFiltered = dataKunjungan.filter(data =>
            data.join(' ').toLowerCase().includes(keyword)
        );

        tbody.innerHTML = '';

        dataFiltered.forEach((data, index) => {

            const status = data[4];

            const statusHTML = status === 'Selesai'
                ? `<span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-medium text-emerald-700">Selesai</span>`
                : `<span class="inline-block rounded-full bg-yellow-100 px-3 py-1 text-[10px] font-medium text-yellow-700">Belum Dilaksanakan</span>`;

            const row = document.createElement('tr');

            row.className = 'kunjungan-row transition hover:bg-gray-50';

            row.innerHTML = `
                <td class="bg-[#FFF3CD] px-2 py-3 text-center">
                    ${index + 1}.
                </td>

                <td class="px-3 py-3 font-medium">
                    ${data[0]}
                </td>

                <td class="px-3 py-3">
                    ${data[1]}
                </td>

                <td class="px-3 py-3 whitespace-nowrap">
                    ${formatTanggal(data[2])}
                </td>

                <td class="px-3 py-3">
                    ${data[3]}
                </td>

                <td class="px-3 py-3 text-center">
                    ${statusHTML}
                </td>

                <td class="px-2 py-3 text-center">
                    <button
                        type="button"
                        class="rounded-sm bg-[#FFC107] px-2.5 py-1.5 text-[10px] font-medium text-[#132133] transition hover:bg-yellow-500"
                        onclick="bukaModalEdit(${dataKunjungan.indexOf(data)})">
                        Lihat
                    </button>
                </td>
            `;

            tbody.appendChild(row);
        });

        infoKunjungan.textContent = `Menampilkan ${dataFiltered.length} data`;

        if (dataFiltered.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                        Data kunjungan tidak ditemukan.
                    </td>
                </tr>
            `;
        }
    }


    // SEARCH
    searchInput.addEventListener('input', renderTabel);


    // BUKA MODAL TAMBAH
    function bukaModalTambah() {

        modeModal = 'tambah';
        indexEdit = null;

        document.getElementById('formKunjungan').reset();

        document.getElementById('judulModal').textContent =
            'Buat Jadwal Kunjungan';

        document.getElementById('bagianStatus').classList.add('hidden');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }


    // BUKA MODAL EDIT
    function bukaModalEdit(index) {

        modeModal = 'edit';
        indexEdit = index;

        const data = dataKunjungan[index];

        document.getElementById('formKunjungan').reset();

        document.getElementById('judulModal').textContent =
            'Edit Jadwal Kunjungan';

        document.getElementById('namaKegiatan').value = data[0];
        document.getElementById('perusahaanKunjungan').value = data[1];
        document.getElementById('tanggalKunjungan').value = data[2];
        document.getElementById('lokasiKunjungan').value = data[3];
        document.getElementById('catatanKunjungan').value = data[5] || '';
        document.getElementById('statusKunjungan').value = data[4];

        document.getElementById('bagianStatus').classList.remove('hidden');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }


    // TUTUP MODAL
    function tutupModal() {

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }


    // SIMPAN DATA
    function simpanKunjungan(event) {

        event.preventDefault();

        const nama = document.getElementById('namaKegiatan').value.trim();
        const perusahaan = document.getElementById('perusahaanKunjungan').value;
        const tanggal = document.getElementById('tanggalKunjungan').value;
        const lokasi = document.getElementById('lokasiKunjungan').value.trim();
        const catatan = document.getElementById('catatanKunjungan').value.trim();

        const status = modeModal === 'edit'
            ? document.getElementById('statusKunjungan').value
            : 'Belum Dilaksanakan';

        const dataBaru = [
            nama,
            perusahaan,
            tanggal,
            lokasi,
            status,
            catatan
        ];

        if (modeModal === 'tambah') {

            dataKunjungan.push(dataBaru);

        } else {

            dataKunjungan[indexEdit] = dataBaru;

        }

        renderTabel();
        tutupModal();

        document.getElementById('formKunjungan').reset();

        alert(
            modeModal === 'tambah'
                ? 'Jadwal berhasil ditambahkan ke tabel!'
                : 'Jadwal berhasil diperbarui!'
        );
    }


    // KLIK DI LUAR MODAL
    modal.addEventListener('click', function(event) {

        if (event.target === modal) {
            tutupModal();
        }
    });


    // TAMPILKAN DATA AWAL
    renderTabel();

</script>


</body>
</html>
