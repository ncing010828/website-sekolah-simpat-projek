
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa | SIMPATI</title>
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
        <main class="px-7 py-6">

            <!-- BACK -->
            <a href="{{ url('/guru/siswa-bimbingan') }}"
               class="mb-5 inline-flex items-center gap-2 rounded-md border border-gray-200 bg-white px-3 py-2 text-[11px] text-gray-600 transition hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-3.5 w-3.5"
                    fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 18l-6-6 6-6"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h12"/>
                </svg>
                Kembali ke Halaman Sebelumnya
            </a>

            <!-- STUDENT HEADER -->
            <section class="mb-5 flex flex-col justify-between gap-4 rounded-lg bg-[#132133] px-5 py-5 text-white sm:flex-row sm:items-center">

                <div>
                    <p class="mb-1 text-[10px] text-gray-300">
                        NISN 0058291042 • XII RPL
                    </p>

                    <h1 class="text-xl font-semibold">
                        Nurul Aminah
                    </h1>
                </div>

                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFC107] px-3 py-1.5 text-[10px] font-semibold text-[#132133]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#132133]"></span>
                        PKL Aktif Berjalan
                    </span>
                </div>

            </section>

            <!-- INFORMATION GRID -->
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                <!-- DATA SISWA -->
                <section class="rounded-lg border border-gray-100 bg-white p-5 shadow-sm">

                    <h2 class="mb-5 text-[13px] font-semibold text-[#132133]">
                        Data Siswa
                    </h2>

                    <div class="space-y-5">

                        <!-- NAMA -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21a8 8 0 0 1 16 0"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Nama Lengkap</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">Nurul Aminah</p>
                            </div>
                        </div>

                        <!-- KELAS -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <rect x="4" y="4" width="16" height="16" rx="2"/>
                                    <path d="M8 8h8M8 12h8M8 16h5"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Kelas</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">XII RPL</p>
                            </div>
                        </div>

                        <!-- WHATSAPP -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 11.5a8.5 8.5 0 01-12.5 7.5L3 21l2-5.5A8.5 8.5 0 1121 11.5z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 9c.5 2 2 3.5 4 4.5"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Nomor WhatsApp</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">081234567891</p>
                            </div>
                        </div>

                        <!-- NISN -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="M7 9h4M7 13h2M14 9h3M14 13h3"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">NISN</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">0058291042</p>
                            </div>
                        </div>

                        <!-- PROGRAM -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h4"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Program Keahlian</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">Rekayasa Perangkat Lunak</p>
                            </div>
                        </div>

                        <!-- EMAIL -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m3 7 9 6 9-6"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Email Siswa</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">NurulAminah@gmail.com</p>
                            </div>
                        </div>

                    </div>
                </section>

                <!-- DATA PKL -->
                <section class="rounded-lg border border-gray-100 bg-white p-5 shadow-sm">

                    <h2 class="mb-5 text-[13px] font-semibold text-[#132133]">
                        Data PKL
                    </h2>

                    <div class="grid grid-cols-1 gap-x-5 gap-y-5 sm:grid-cols-2">

                        <!-- DUDI -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 21h18M5 21V7l7-4 7 4v14M9 9h2M9 13h2M9 17h2M15 9h2M15 13h2M15 17h2"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Nama DUDI</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">PT Aman Makmur</p>
                            </div>
                        </div>

                        <!-- KOTA -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21s7-6.5 7-12a7 7 0 10-14 0c0 5.5 7 12 7 12z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Kota/Kabupaten Penempatan</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">Kota Malang</p>
                            </div>
                        </div>

                        <!-- ALAMAT -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21s7-6.5 7-12a7 7 0 10-14 0c0 5.5 7 12 7 12z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Alamat Lengkap DUDI</p>
                                <p class="mt-1 text-[11px] leading-relaxed font-medium text-gray-700">
                                    Jl. Raya Sejahtera, Kec. Terserah, Kota Malang, Jawa Timur 65149
                                </p>
                            </div>
                        </div>

                        <!-- PEMBIMBING -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21a8 8 0 0 1 16 0"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Nama Pembimbing DUDI</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">Muhammad Rudi, S.Kom</p>
                            </div>
                        </div>

                        <!-- DIVISI -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <rect x="4" y="4" width="16" height="16" rx="2"/>
                                    <path d="M8 8h8M8 12h8M8 16h5"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Divisi Magang</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">Web Development</p>
                            </div>
                        </div>

                        <!-- KONTAK -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3l2 5-2 2a12 12 0 006 6l2-2 5 2v3a2 2 0 01-2 2C10 21 3 14 3 5z"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Kontak Pembimbing DUDI</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">081234567890</p>
                            </div>
                        </div>

                        <!-- MULAI PKL -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                                    <path d="M8 2v4M16 2v4M3 9h18"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Mulai PKL</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">05 Januari 2026</p>
                            </div>
                        </div>

                        <!-- SELESAI PKL -->
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                                    <path d="M8 2v4M16 2v4M3 9h18"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] text-gray-400">Selesai PKL</p>
                                <p class="mt-1 text-[11px] font-medium text-gray-700">30 Juni 2026</p>
                            </div>
                        </div>

                    </div>
                </section>

            </div>

            <!-- QUICK ACTION -->
            <section class="mt-5 rounded-lg border border-gray-100 bg-white p-5 shadow-sm">

                <h2 class="mb-4 flex items-center gap-2 text-[13px] font-semibold text-[#132133]">
                    <span class="flex h-7 w-7 items-center justify-center rounded-md bg-[#FFF3CD] text-[#D49A00]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 2L4 14h7l-1 8 10-12h-7l1-8z"/>
                        </svg>
                    </span>
                    Aksi Cepat
                </h2>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                    <!-- JURNAL -->
                    <a href="{{ url('/guru/jurnal-harian') }}"
                       class="flex items-center justify-between rounded-md bg-[#132133] px-4 py-3 text-white transition hover:bg-[#1d314b]">

                        <span class="flex items-center gap-2 text-[11px] font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 text-[#FFC107]"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <rect x="5" y="3" width="14" height="18" rx="2"/>
                                <path d="M9 8h6M9 12h6M9 16h4"/>
                            </svg>
                            Lihat Jurnal
                        </span>

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-3.5 w-3.5"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 12h14m-6-6l6 6-6 6"/>
                        </svg>
                    </a>

                    <!-- PENILAIAN -->
                    <a href="{{ url('/guru/penilaian') }}"
                       class="flex items-center justify-between rounded-md bg-[#132133] px-4 py-3 text-white transition hover:bg-[#1d314b]">

                        <span class="flex items-center gap-2 text-[11px] font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 text-[#FFC107]"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <rect x="5" y="3" width="14" height="18" rx="2"/>
                                <path d="M9 8h6M9 12h6M9 16h4"/>
                            </svg>
                            Lihat Penilaian
                        </span>

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-3.5 w-3.5"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 12h14m-6-6l6 6-6 6"/>
                        </svg>
                    </a>

                </div>
            </section>

        </main>
    </div>

</body>
</html>
