
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Harian | SIMPATI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-[#132133]">

    <x-guru.sidebar active="jurnal" />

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
            <div class="mb-5">
                <h1 class="text-[20px] font-semibold text-[#132133]">
                    Jurnal Harian
                </h1>

                <p class="mt-1 text-[11px] text-gray-500">
                    Periksa dan validasi aktivitas PKL siswa bimbingan.
                </p>
            </div>


            <!-- STATISTICS -->
            <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-3">

                <!-- TOTAL JURNAL -->
                <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">
                                TOTAL JURNAL
                            </p>

                            <h2 class="mt-2 text-xl font-semibold text-[#132133]">
                                160
                            </h2>

                            <p class="mt-1 text-xs text-gray-400">
                                Seluruh jurnal
                            </p>
                        </div>

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#132133]/5">
                            <svg class="h-4 w-4 text-[#132133]" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M8 3h8l4 4v14H4V3h4Zm8 0v4h4M8 11h8M8 15h8"/>
                            </svg>
                        </div>
                    </div>
                </div>


                <!-- WAITING -->
                <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">
                                MENUNGGU DITINJAU
                            </p>

                            <h2 class="mt-2 text-xl font-semibold text-[#132133]">
                                32
                            </h2>

                            <p class="mt-1 text-xs text-gray-400">
                                Jurnal menunggu ditinjau
                            </p>
                        </div>

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#132133]/5">
                            <svg class="h-4 w-4 text-[#132133]" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </div>
                    </div>
                </div>


                <!-- APPROVED -->
                <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">
                                DISETUJUI
                            </p>

                            <h2 class="mt-2 text-xl font-semibold text-[#132133]">
                                128
                            </h2>

                            <p class="mt-1 text-xs text-gray-400">
                                Jurnal telah disetujui
                            </p>
                        </div>

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#132133]/5">
                            <svg class="h-4 w-4 text-[#132133]" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="m5 12 4 4L19 6"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>


            <!-- SEARCH -->
            <div class="mb-4 rounded-xl border border-gray-100 bg-white p-3 shadow-sm">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m21 21-4.35-4.35m1.35-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0z"/>
                    </svg>

                    <input
                        type="text"
                        id="searchJurnal"
                        placeholder="Cari nama siswa, NISN, atau DUDI..."
                        class="h-[38px] w-full rounded-md border border-gray-200 bg-gray-100 px-3 pl-9 text-[11px] text-gray-700 outline-none transition focus:border-[#FFC107] focus:bg-white"
                    />
                </div>
            </div>


            <!-- TABLE -->
            <div class="overflow-hidden rounded-md border border-gray-200 bg-white shadow-sm">

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-[11px]" id="tabelJurnal">

                        <thead>
                            <tr class="bg-[#132133] text-white">
                                <th class="w-[40px] px-2 py-3 text-center font-medium">
                                    No.
                                </th>

                                <th class="px-3 py-3 text-left font-medium">
                                    Nama Siswa
                                </th>

                                <th class="w-[100px] px-3 py-3 text-left font-medium">
                                    Kelas
                                </th>

                                <th class="w-[130px] px-3 py-3 text-left font-medium">
                                    Jurnal Terbaru
                                </th>

                                <th class="w-[100px] px-3 py-3 text-center font-medium">
                                    Total Jurnal
                                </th>

                                <th class="w-[140px] px-3 py-3 text-center font-medium">
                                    Status Terakhir
                                </th>

                                <th class="w-[80px] px-2 py-3 text-center font-medium">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700">

                            @php
                                $dataJurnal = [
                                    ['Nurl Aminah', 'XII RPL', '10 Jan 2026', 5, 'Menunggu'],
                                    ['Ahmad Fauzi', 'XII RPL', '10 Jan 2026', 5, 'Disetujui'],
                                    ['Muhammad Rizky', 'XII TKJ', '10 Jan 2026', 5, 'Disetujui'],
                                    ['Muhammad Rizky', 'XII TKJ', '10 Jan 2026', 5, 'Disetujui'],
                                    ['Muhammad Rizky', 'XII TKJ', '10 Jan 2026', 5, 'Disetujui'],
                                    ['Muhammad Rizky', 'XII TKJ', '10 Jan 2026', 5, 'Disetujui'],
                                    ['Muhammad Rizky', 'XII TKJ', '10 Jan 2026', 5, 'Disetujui'],
                                    ['Muhammad Rizky', 'XII TKJ', '10 Jan 2026', 5, 'Disetujui'],
                                    ['Muhammad Rizky', 'XII TKJ', '10 Jan 2026', 5, 'Disetujui'],
                                    ['Muhammad Rizky', 'XII TKJ', '10 Jan 2026', 5, 'Disetujui'],
                                ];
                            @endphp

                            @foreach ($dataJurnal as $index => $jurnal)
                                <tr class="jurnal-row transition hover:bg-gray-50">

                                    <td class="bg-[#FFF3CD] px-2 py-3 text-center">
                                        {{ $index + 1 }}.
                                    </td>

                                    <td class="px-3 py-3 font-medium">
                                        {{ $jurnal[0] }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ $jurnal[1] }}
                                    </td>

                                    <td class="px-3 py-3 whitespace-nowrap">
                                        {{ $jurnal[2] }}
                                    </td>

                                    <td class="px-3 py-3 text-center">
                                        {{ $jurnal[3] }}
                                    </td>

                                    <td class="px-3 py-3 text-center">
                                        @if ($jurnal[4] == 'Menunggu')
                                            <span class="inline-block rounded-full bg-yellow-100 px-3 py-1 text-[10px] font-medium text-yellow-700">
                                                Menunggu
                                            </span>
                                        @else
                                            <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-medium text-emerald-700">
                                                Disetujui
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-2 py-3 text-center">
                                        <button
                                            type="button"
                                            onclick="bukaJurnal('{{ $jurnal[0] }}')"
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

                    <p class="text-[10px] text-gray-400" id="infoTabel">
                        Menampilkan 10 data
                    </p>

                    <div class="flex items-center gap-1.5">

                        <button
                            type="button"
                            class="rounded-sm border border-gray-200 bg-white px-2.5 py-1.5 text-[10px] text-gray-400 transition hover:bg-gray-50">
                            Sebelumnya
                        </button>

                        <button
                            type="button"
                            class="flex h-6 w-6 items-center justify-center rounded-sm bg-[#FFF3CD] text-[10px] text-[#132133]">
                            1
                        </button>

                        <button
                            type="button"
                            class="flex h-6 w-6 items-center justify-center rounded-sm border border-gray-200 bg-white text-[10px] text-gray-600">
                            2
                        </button>

                        <button
                            type="button"
                            class="flex h-6 w-6 items-center justify-center rounded-sm border border-gray-200 bg-white text-[10px] text-gray-600">
                            3
                        </button>

                        <button
                            type="button"
                            class="rounded-sm border border-gray-200 bg-white px-2.5 py-1.5 text-[10px] text-gray-600 transition hover:bg-gray-50">
                            Selanjutnya
                        </button>

                    </div>
                </div>

            </div>

        </main>
    </div>


    <!-- SEARCH -->
    <script>
        const searchInput = document.getElementById('searchJurnal');
        const rows = document.querySelectorAll('.jurnal-row');
        const infoTabel = document.getElementById('infoTabel');

        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            let visible = 0;

            rows.forEach(row => {
                const match = row.innerText.toLowerCase().includes(keyword);

                row.style.display = match ? '' : 'none';

                if (match) visible++;
            });

            infoTabel.textContent = `Menampilkan ${visible} data`;
        });

        function bukaJurnal(nama) {
            alert('Popup daftar jurnal milik ' + nama + ' akan dibuat pada langkah selanjutnya.');
        }
    </script>

</body>
</html>
