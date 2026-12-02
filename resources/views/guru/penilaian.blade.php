
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian PKL | SIMPATI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F5F6FA]">

    <div class="flex min-h-screen">

        <x-guru.sidebar active="penilaian" />

        {{-- Konten Utama --}}
        <main class="ml-[220px] flex-1 min-w-0 min-h-screen">

            {{-- Topbar --}}
            <x-guru.topbar />

            <section class="px-5 py-5 lg:px-6">

                {{-- Banner --}}
                <section class="relative overflow-hidden rounded-xl bg-gradient-to-r from-[#132133] to-[#273D56] px-5 py-5 mb-5">
                    <div class="relative z-10">
                        <h2 class="text-xl font-bold text-white">
                            Penilaian PKL
                        </h2>
                        <p class="mt-1 text-xs text-gray-200">
                            Kelola dan pantau hasil penilaian siswa bimbingan.
                        </p>
                    </div>

                    <div class="absolute right-6 top-1/2 -translate-y-1/2 flex items-center gap-3 text-[#FFC107] opacity-80">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M12 3l2.2 4.5 5 .7-3.6 3.5.8 5-4.4-2.4-4.4 2.4.8-5-3.6-3.5 5-.7L12 3z"/>
                        </svg>

                        <svg class="w-12 h-12" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M9 3h6l1 2h3v16H5V5h3l1-2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M9 12l2 2 4-4M9 17h6"/>
                        </svg>

                        <svg class="w-9 h-9" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M14 3v5h5M9 13h6M9 17h6"/>
                        </svg>
                    </div>
                </section>

                {{-- Statistik --}}
                <section class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">

                    <div class="bg-white rounded-xl border border-gray-100 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                                <span class="text-base">▤</span>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-500 uppercase tracking-wide">
                                    Total Siswa Dinilai
                                </p>
                                <h3 class="text-xl font-bold text-[#132133]">12</h3>
                                <p class="text-[10px] text-gray-400">Siswa</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                <span class="text-base">◷</span>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-500 uppercase tracking-wide">
                                    Menunggu Verifikasi
                                </p>
                                <h3 class="text-xl font-bold text-[#132133]">4</h3>
                                <p class="text-[10px] text-gray-400">Siswa</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg bg-green-50 text-green-700 flex items-center justify-center">
                                <span class="text-base">✓</span>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-500 uppercase tracking-wide">
                                    Terverifikasi
                                </p>
                                <h3 class="text-xl font-bold text-[#132133]">8</h3>
                                <p class="text-[10px] text-gray-400">Siswa</p>
                            </div>
                        </div>
                    </div>

                </section>

                {{-- Tabel Penilaian --}}
                <section class="bg-white rounded-xl border border-gray-100 overflow-hidden">

                    {{-- Pencarian --}}
                    <div class="p-3 border-b border-gray-100">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
                            </svg>

                            <input
                                type="text"
                                id="searchPenilaian"
                                placeholder="Cari nama siswa atau perusahaan..."
                                class="w-full pl-9 pr-4 py-2 text-xs bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400"
                            >
                        </div>
                    </div>

                    {{-- Tabel --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left whitespace-nowrap">
                            <thead class="bg-[#132133] text-white">
                                <tr>
                                    <th class="px-3 py-3 font-medium text-center">No.</th>
                                    <th class="px-3 py-3 font-medium">Nama Siswa</th>
                                    <th class="px-3 py-3 font-medium">Kelas</th>
                                    <th class="px-3 py-3 font-medium">Perusahaan/DUDI</th>
                                    <th class="px-3 py-3 font-medium text-center">Status Terakhir</th>
                                    <th class="px-3 py-3 font-medium text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="tablePenilaian" class="divide-y divide-gray-100">

                                @php
                                    $siswaPenilaian = [
                                        [
                                            'nama' => 'Nurul Ainiyah',
                                            'kelas' => 'XII RPL',
                                            'perusahaan' => 'PT Aman Makmur',
                                            'status' => 'Menunggu'
                                        ],
                                        [
                                            'nama' => 'Ahmad Fauzi',
                                            'kelas' => 'XII RPL',
                                            'perusahaan' => 'PT Aman Makmur',
                                            'status' => 'Disetujui'
                                        ],
                                        [
                                            'nama' => 'Muhammad Rizky',
                                            'kelas' => 'XII TKJ',
                                            'perusahaan' => 'PLN Indonesia',
                                            'status' => 'Disetujui'
                                        ],
                                        [
                                            'nama' => 'Siti Nurhaliza',
                                            'kelas' => 'XII RPL',
                                            'perusahaan' => 'CV Digital Kreatif',
                                            'status' => 'Menunggu'
                                        ],
                                        [
                                            'nama' => 'Dimas Pratama',
                                            'kelas' => 'XII TKJ',
                                            'perusahaan' => 'PT Teknologi Nusantara',
                                            'status' => 'Disetujui'
                                        ],
                                    ];
                                @endphp

                                @foreach ($siswaPenilaian as $index => $siswa)
                                    <tr class="hover:bg-gray-50 transition">

                                        <td class="px-3 py-3 text-center text-gray-500">
                                            {{ $index + 1 }}.
                                        </td>

                                        <td class="px-3 py-3 font-medium text-gray-700">
                                            {{ $siswa['nama'] }}
                                        </td>

                                        <td class="px-3 py-3 text-gray-600">
                                            {{ $siswa['kelas'] }}
                                        </td>

                                        <td class="px-3 py-3 text-gray-600">
                                            {{ $siswa['perusahaan'] }}
                                        </td>

                                        <td class="px-3 py-3 text-center">
                                            @if ($siswa['status'] === 'Menunggu')
                                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-medium bg-amber-100 text-amber-700">
                                                    Menunggu
                                                </span>
                                            @else
                                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-medium bg-green-100 text-green-700">
                                                    Disetujui
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-3 py-3 text-center">
                                            <a href="#"
                                                class="inline-block px-4 py-1.5 rounded-md bg-[#FFC107] text-[#132133] text-[10px] font-semibold hover:bg-yellow-500 transition">
                                                Lihat
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination sementara --}}
                    <div class="flex justify-end items-center gap-2 p-3 text-[10px] text-gray-500">
                        <span>Sebelumnya</span>
                        <button class="w-6 h-6 rounded border border-gray-200">1</button>
                        <button class="w-6 h-6 rounded border border-gray-200">2</button>
                        <button class="w-6 h-6 rounded border border-gray-200">3</button>
                        <span>Selanjutnya</span>
                    </div>

                </section>

            </section>
        </main>
    </div>

    {{-- Pencarian Tabel --}}
    <script>
        document.getElementById('searchPenilaian').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tablePenilaian tr');

            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
            });
        });
    </script>

</body>
</html>
