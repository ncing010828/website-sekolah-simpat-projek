
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Guru - SIMPATI</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F5F6F8] font-sans text-[#132133]">

    {{-- SIDEBAR --}}
    <x-guru.sidebar active="dashboard" />

    {{-- MAIN --}}
    <main class="ml-[220px] min-h-screen">

        {{-- HEADER --}}
        <header class="flex h-[65px] items-center justify-between border-b border-gray-100 bg-white px-6">

            <h1 class="text-[13px] font-medium text-[#132133]">
                Guru Pembimbing PKL
            </h1>

            <a href="/guru/notifikasi"
               class="relative flex h-8 w-8 items-center justify-center text-gray-500 hover:text-[#132133]">

                <svg class="h-[17px] w-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                </svg>

                <span class="absolute right-[8px] top-[5px] h-[5px] w-[5px] rounded-full bg-[#FFC107]"></span>

            </a>

        </header>


        {{-- DASHBOARD CONTENT --}}
        <div class="space-y-5 p-6">


            {{-- STATISTICS --}}
            <section class="grid grid-cols-1 gap-4 md:grid-cols-2">

                {{-- SISWA --}}
                <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-white px-5 py-4">

                    <div>
                        <p class="text-[11px] font-medium uppercase text-gray-500">
                            Siswa Bimbingan
                        </p>

                        <h2 class="mt-1 text-[25px] font-semibold leading-none text-[#132133]">
                            {{ $stats['jumlah_siswa'] }}
                        </h2>

                        <p class="mt-2 text-[11px] text-gray-500">
                            Siswa yang menjadi tanggung jawab Anda.
                        </p>
                    </div>

                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EEF3FF] text-[#132133]">

                        <svg class="h-[17px] w-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>

                    </div>

                </div>


                {{-- JURNAL --}}
                <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-white px-5 py-4">

                    <div>
                        <p class="text-[11px] font-medium uppercase text-gray-500">
                            Jurnal Perlu Ditinjau
                        </p>

                        <h2 class="mt-1 text-[25px] font-semibold leading-none text-[#132133]">
                            {{ $stats['jurnal_perlu_ditinjau'] }}
                        </h2>

                        <p class="mt-2 text-[11px] text-gray-500">
                            Jurnal yang belum dibuka.
                        </p>
                    </div>

                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EEF3FF] text-[#132133]">

                        <svg class="h-[17px] w-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="5" y="4" width="14" height="16" rx="1"/>
                            <path d="M9 8h6M9 12h6M9 16h4"/>
                        </svg>

                    </div>

                </div>

            </section>


            {{-- NOTIFICATION --}}
            <section class="rounded-lg border border-gray-100 bg-white">

                {{-- HEADER --}}
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-3">

                    <h2 class="text-[13px] font-semibold text-[#132133]">
                        Notifikasi Terbaru
                    </h2>

                    <a href="/guru/notifikasi"
                       class="text-[10px] font-medium text-[#E6A900] hover:text-[#132133]">
                        Lihat Semua &gt;
                    </a>

                </div>


                {{-- NOTIFICATION ITEMS --}}
                <div class="divide-y divide-gray-100 px-4">

                    @foreach ($notifications as $notification)

                        <a href="{{ $notification['url'] }}"
                           class="flex items-center gap-3 py-3 transition hover:bg-gray-50">

                            {{-- ICON --}}
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF8DE] text-[#FFC107]">

                                <svg class="h-[15px] w-[15px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                                    <path d="M10 21h4"/>
                                </svg>

                            </div>


                            {{-- CONTENT --}}
                            <div class="min-w-0 flex-1">

                                <h3 class="text-[12px] font-semibold text-[#132133]">
                                    {{ $notification['title'] }}
                                </h3>

                                <p class="mt-1 text-[11px] text-gray-500">
                                    {{ $notification['desc'] }}
                                </p>

                            </div>


                            {{-- TIME --}}
                            <span class="shrink-0 text-[9px] text-gray-400">
                                {{ $notification['time'] }}
                            </span>

                        </a>

                    @endforeach

                </div>

            </section>


            {{-- STUDENT TABLE --}}
            <section class="overflow-hidden rounded-lg border border-gray-100 bg-white">


                {{-- TABLE HEADER --}}
                <div class="flex items-center justify-between px-5 py-4">

                    <h2 class="text-[13px] font-semibold text-[#132133]">
                        Daftar Siswa Bimbingan
                    </h2>

                    <a href="/guru/siswa-bimbingan"
                       class="text-[10px] font-medium text-[#132133] hover:text-[#E6A900]">
                        Lihat Semua &gt;
                    </a>

                </div>


                {{-- SEARCH --}}
                <div class="px-4 pb-4">

                    <div class="relative">

                        <svg class="absolute left-3 top-1/2 h-[14px] w-[14px] -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>

                        <input type="text"
                               placeholder="Cari nama siswa, NISN, atau DUDI..."
                               class="h-[34px] w-full rounded-md border border-gray-100 bg-[#F4F5F7] pl-9 pr-3 text-[11px] outline-none transition focus:border-[#132133]">

                    </div>

                </div>


                {{-- TABLE --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[650px] border-collapse text-left">

                        <thead class="bg-[#132133] text-white">

                            <tr>

                                <th class="w-[35px] bg-[#FFC107] px-2 py-2.5 text-center text-[11px] font-semibold text-[#132133]">
                                    No.
                                </th>

                                <th class="px-3 py-2.5 text-[11px] font-semibold">
                                    Nama Siswa
                                </th>

                                <th class="px-3 py-2.5 text-[11px] font-semibold">
                                    Kelas
                                </th>

                                <th class="px-3 py-2.5 text-[11px] font-semibold">
                                    NISN
                                </th>

                                <th class="px-3 py-2.5 text-[11px] font-semibold">
                                    Tempat PKL
                                </th>

                                <th class="w-[70px] px-2 py-2.5 text-center text-[11px] font-semibold">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200">

                            @foreach ($students as $index => $student)

                                <tr class="transition hover:bg-gray-50">

                                    <td class="bg-[#FFF4D1] px-2 py-2 text-center text-[11px] text-gray-600">
                                        {{ $index + 1 }}.
                                    </td>

                                    <td class="px-3 py-2 text-[11px] text-gray-700">
                                        {{ $student['name'] }}
                                    </td>

                                    <td class="px-3 py-2 text-[11px] text-gray-700">
                                        {{ $student['class'] }}
                                    </td>

                                    <td class="px-3 py-2 text-[11px] text-gray-700">
                                        {{ $student['nisn'] }}
                                    </td>

                                    <td class="px-3 py-2 text-[11px] text-gray-700">
                                        {{ $student['company'] }}
                                    </td>

                                    <td class="px-2 py-2 text-center">

                                        <button class="rounded-[3px] bg-[#FFC107] px-3 py-1 text-[10px] font-medium text-[#132133] transition hover:bg-yellow-500">
                                            Detail
                                        </button>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- PAGINATION --}}
                <div class="flex items-center justify-end gap-1.5 border-t border-gray-100 px-3 py-2.5">

                    <span class="mr-2 text-[9px] text-gray-400">
                        Sebelumnya
                    </span>

                    <button class="flex h-[20px] w-[20px] items-center justify-center rounded-sm bg-[#FFF4D1] text-[9px] text-[#132133]">
                        1
                    </button>

                    <button class="flex h-[20px] w-[20px] items-center justify-center rounded-sm border border-gray-100 text-[9px] text-gray-600">
                        2
                    </button>

                    <button class="flex h-[20px] w-[20px] items-center justify-center rounded-sm border border-gray-100 text-[9px] text-gray-600">
                        3
                    </button>

                    <button class="rounded-sm border border-gray-100 px-2 py-1 text-[9px] text-gray-600">
                        Selanjutnya
                    </button>

                </div>

            </section>

        </div>

    </main>

</body>
</html>
