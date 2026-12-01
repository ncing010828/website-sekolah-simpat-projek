
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Bimbingan | SIMPATI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-[#132133]">

    <x-guru.sidebar active="siswa" />

    <div class="ml-[220px] min-h-screen">

        <!-- HEADER -->
        <header class="flex h-[65px] items-center justify-between border-b border-gray-100 bg-white px-7">
            <span class="text-xs font-medium text-[#132133]">
                Guru Pembimbing PKL
            </span>

            <button class="text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-[18px] w-[18px]"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 17h5l-1.5-1.5V11a4.5 4.5 0 00-9 0v4.5L8 17h5m2 0v1a2 2 0 01-4 0v-1"/>
                </svg>
            </button>
        </header>

        <!-- CONTENT -->
        <main class="px-7 py-7">

            <!-- TITLE -->
            <div class="mb-5">
                <h1 class="text-[20px] font-semibold text-[#132133]">
                    Siswa Bimbingan
                </h1>

                <p class="mt-1 text-[11px] text-gray-500">
                    Daftar siswa yang menjadi tanggung jawab Anda selama kegiatan PKL.
                </p>
            </div>

            <!-- SEARCH -->
            <div class="mb-4">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m21 21-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>

                    <input
                        type="text"
                        placeholder="Cari nama siswa, NISN, atau DUDI..."
                        class="h-[38px] w-full rounded-md border border-gray-200 bg-gray-100 px-3 pl-9 text-[11px] text-gray-700 outline-none focus:border-[#FFC107] focus:bg-white"
                    />
                </div>
            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto rounded-md border border-gray-200 bg-white">
                <table class="w-full border-collapse text-[11px]">

                    <thead>
                        <tr class="bg-[#132133] text-white">
                            <th class="w-[40px] border border-gray-300 px-2 py-2.5 text-center font-medium">No.</th>
                            <th class="border border-gray-300 px-3 py-2.5 text-left font-medium">Nama Siswa</th>
                            <th class="w-[100px] border border-gray-300 px-3 py-2.5 text-left font-medium">Kelas</th>
                            <th class="w-[115px] border border-gray-300 px-3 py-2.5 text-left font-medium">NISN</th>
                            <th class="border border-gray-300 px-3 py-2.5 text-left font-medium">Tempat PKL</th>
                            <th class="w-[70px] border border-gray-300 px-2 py-2.5 text-center font-medium">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">

                        @forelse ($students as $index => $student)
                            <tr class="hover:bg-gray-50">

                                <td class="border border-gray-300 bg-[#FFF3CD] px-2 py-2.5 text-center">
                                    {{ $index + 1 }}.
                                </td>

                                <td class="border border-gray-300 px-3 py-2.5">
                                    {{ $student->nama }}
                                </td>

                                <td class="border border-gray-300 px-3 py-2.5">
                                    {{ $student->kelas }}
                                </td>

                                <td class="border border-gray-300 px-3 py-2.5">
                                    {{ $student->nisn }}
                                </td>

                                <td class="border border-gray-300 px-3 py-2.5">
                                    -
                                </td>

                                <td class="border border-gray-300 px-2 py-2.5 text-center">
                                    <a href="{{ url('/guru/detail-siswa/' . $student->id) }}"
                                       class="inline-block rounded-sm bg-[#FFC107] px-2.5 py-1.5 text-[10px] font-medium text-[#132133] transition hover:bg-yellow-500">
                                        Detail
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border border-gray-300 px-4 py-10 text-center text-gray-400">
                                    Belum ada siswa yang terhubung dengan Anda.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="flex items-center justify-end gap-1.5 py-3">

                <span class="mr-3 text-[10px] text-gray-400">
                    Sebelumnya
                </span>

                <button class="flex h-6 w-6 items-center justify-center rounded-sm bg-[#FFF3CD] text-[10px] text-[#132133]">
                    1
                </button>

                <button class="flex h-6 w-6 items-center justify-center rounded-sm border border-gray-200 bg-white text-[10px] text-gray-600">
                    2
                </button>

                <button class="flex h-6 w-6 items-center justify-center rounded-sm border border-gray-200 bg-white text-[10px] text-gray-600">
                    3
                </button>

                <button class="ml-2 rounded-sm border border-gray-200 bg-white px-2.5 py-1.5 text-[10px] text-gray-600">
                    Selanjutnya
                </button>

            </div>

        </main>
    </div>

</body>
</html>
