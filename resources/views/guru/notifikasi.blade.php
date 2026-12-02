
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi | SIMPATI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F5F6FA]">

    <div class="flex min-h-screen">

        <x-guru.sidebar active="notifikasi" />

        <main class="ml-[220px] flex-1 min-w-0 min-h-screen">

            {{-- Topbar --}}
            <x-guru.topbar />

            <section class="px-5 py-5 lg:px-6">

                {{-- Banner --}}
                <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-[#132133] via-[#182B40] to-[#D6A900] px-6 py-6 mb-5">

                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-1.5 bg-[#FFC107] text-[#132133] text-[9px] font-bold px-2.5 py-1 rounded-full mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#132133]"></span>
                            PUSAT INFORMASI
                        </span>

                        <h1 class="text-xl font-bold text-white">
                            Pusat Notifikasi
                        </h1>

                        <p class="text-[11px] text-gray-200 mt-1">
                            Lihat informasi dan aktivitas terbaru dari siswa bimbingan Anda.
                        </p>
                    </div>

                    {{-- Hiasan --}}
                    <div class="absolute right-5 top-1/2 -translate-y-1/2 opacity-20">
                        <svg class="w-24 h-24 text-yellow-300" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2a6 6 0 0 0-6 6v3.2c0 1.2-.5 2.4-1.4 3.3L3 16h18l-1.6-1.5a4.7 4.7 0 0 1-1.4-3.3V8a6 6 0 0 0-6-6zm-2 17a2 2 0 0 0 4 0z"/>
                        </svg>
                    </div>

                </div>

                {{-- Daftar Notifikasi --}}
                <section class="bg-white rounded-xl border border-gray-100 overflow-hidden">

                    {{-- Tab --}}
                    <div class="flex items-center gap-2 px-4 py-3 border-b border-gray-100">

                        <button
                            type="button"
                            id="tabSemua"
                            onclick="gantiTab('semua')"
                            class="px-3 py-1.5 rounded-full text-[10px] font-semibold bg-[#FFF3CD] text-[#132133]">
                            Semua
                            <span id="jumlahSemua" class="ml-1">3</span>
                        </button>

                        <button
                            type="button"
                            id="tabBelum"
                            onclick="gantiTab('belum')"
                            class="px-3 py-1.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500">
                            Belum Dibaca
                            <span id="jumlahBelum" class="ml-1">3</span>
                        </button>

                    </div>

                    {{-- List --}}
                    <div id="daftarNotifikasi" class="divide-y divide-gray-100">

                        {{-- Notifikasi 1 --}}
                        <a
                            href="{{ url('/guru/jurnal-harian') }}"
                            data-id="notif-1"
                            data-status="belum"
                            onclick="bacaNotifikasi(event, this)"
                            class="notifikasi-item flex items-start gap-3 px-4 py-4 hover:bg-gray-50 transition">

                            <div class="w-9 h-9 shrink-0 rounded-lg bg-[#FFF8DE] flex items-center justify-center">
                                <svg class="w-4 h-4 text-[#E5AC00]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                </svg>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-[11px] font-semibold text-[#132133]">
                                            Jurnal Harian Terbaru
                                        </h3>
                                        <span class="badge-belum text-[8px] font-semibold text-[#B78600] bg-[#FFF3CD] px-2 py-0.5 rounded-full">
                                            Belum Dibaca
                                        </span>
                                    </div>

                                    <span class="text-[9px] text-gray-400 whitespace-nowrap">
                                        25 Menit yang lalu
                                    </span>
                                </div>

                                <p class="text-[10px] text-gray-500 mt-1 leading-relaxed">
                                    Siswa Nurul Ainiyah telah mengunggah jurnal harian terbaru. Silakan periksa aktivitas PKL siswa.
                                </p>
                            </div>

                            <span class="titik-belum w-2 h-2 rounded-full bg-[#FFC107] shrink-0 mt-1.5"></span>

                        </a>

                        {{-- Notifikasi 2 --}}
                        <a
                            href="{{ url('/guru/siswa-bimbingan') }}"
                            data-id="notif-2"
                            data-status="belum"
                            onclick="bacaNotifikasi(event, this)"
                            class="notifikasi-item flex items-start gap-3 px-4 py-4 hover:bg-gray-50 transition">

                            <div class="w-9 h-9 shrink-0 rounded-lg bg-[#FFF8DE] flex items-center justify-center">
                                <svg class="w-4 h-4 text-[#E5AC00]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm10-3v6m3-3h-6"/>
                                </svg>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-[11px] font-semibold text-[#132133]">
                                            Data PKL Siswa Dilengkapi
                                        </h3>
                                        <span class="badge-belum text-[8px] font-semibold text-[#B78600] bg-[#FFF3CD] px-2 py-0.5 rounded-full">
                                            Belum Dibaca
                                        </span>
                                    </div>

                                    <span class="text-[9px] text-gray-400 whitespace-nowrap">
                                        25 Menit yang lalu
                                    </span>
                                </div>

                                <p class="text-[10px] text-gray-500 mt-1 leading-relaxed">
                                    Siswa Nurul Ainiyah telah melengkapi data PKL dan informasi DUDI. Silakan periksa data PKL siswa.
                                </p>
                            </div>

                            <span class="titik-belum w-2 h-2 rounded-full bg-[#FFC107] shrink-0 mt-1.5"></span>

                        </a>

                        {{-- Notifikasi 3 --}}
                        <a
                            href="{{ url('/guru/penilaian') }}"
                            data-id="notif-3"
                            data-status="belum"
                            onclick="bacaNotifikasi(event, this)"
                            class="notifikasi-item flex items-start gap-3 px-4 py-4 hover:bg-gray-50 transition">

                            <div class="w-9 h-9 shrink-0 rounded-lg bg-[#FFF8DE] flex items-center justify-center">
                                <svg class="w-4 h-4 text-[#E5AC00]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 4h8l4 4v12H4V4h4zm2 8 2 2 4-4M8 17h8"/>
                                </svg>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-[11px] font-semibold text-[#132133]">
                                            Penilaian PKL Menunggu Verifikasi
                                        </h3>
                                        <span class="badge-belum text-[8px] font-semibold text-[#B78600] bg-[#FFF3CD] px-2 py-0.5 rounded-full">
                                            Belum Dibaca
                                        </span>
                                    </div>

                                    <span class="text-[9px] text-gray-400 whitespace-nowrap">
                                        25 Menit yang lalu
                                    </span>
                                </div>

                                <p class="text-[10px] text-gray-500 mt-1 leading-relaxed">
                                    Siswa Ahmad Fauzi telah mengunggah nilai dari DUDI beserta bukti penilaian. Silakan lakukan verifikasi.
                                </p>
                            </div>

                            <span class="titik-belum w-2 h-2 rounded-full bg-[#FFC107] shrink-0 mt-1.5"></span>

                        </a>

                    </div>

                    {{-- Kosong --}}
                    <div id="notifikasiKosong" class="hidden px-4 py-12 text-center">
                        <div class="w-12 h-12 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                            </svg>
                        </div>

                        <p class="text-xs font-semibold text-gray-600">
                            Tidak ada notifikasi
                        </p>

                        <p class="text-[10px] text-gray-400 mt-1">
                            Belum ada notifikasi pada kategori ini.
                        </p>
                    </div>

                </section>

            </section>
        </main>
    </div>

    {{-- Interaksi Notifikasi --}}
    <script>
        let tabAktif = 'semua';

        function ambilStatusBaca() {
            return JSON.parse(localStorage.getItem('notifikasiGuruDibaca') || '[]');
        }

        function simpanStatusBaca(id) {
            const dibaca = ambilStatusBaca();

            if (!dibaca.includes(id)) {
                dibaca.push(id);
                localStorage.setItem('notifikasiGuruDibaca', JSON.stringify(dibaca));
            }
        }

        function perbaruiNotifikasi() {
            const dibaca = ambilStatusBaca();
            const semuaItem = document.querySelectorAll('.notifikasi-item');
            let jumlahBelum = 0;
            let jumlahSemua = semuaItem.length;

            semuaItem.forEach(item => {
                const sudahDibaca = dibaca.includes(item.dataset.id);

                item.dataset.status = sudahDibaca ? 'dibaca' : 'belum';

                const badge = item.querySelector('.badge-belum');
                const titik = item.querySelector('.titik-belum');

                if (sudahDibaca) {
                    badge.classList.add('hidden');
                    titik.classList.add('hidden');
                    item.classList.add('bg-gray-50');
                } else {
                    badge.classList.remove('hidden');
                    titik.classList.remove('hidden');
                    item.classList.remove('bg-gray-50');
                    jumlahBelum++;
                }

                item.classList.toggle(
                    'hidden',
                    tabAktif === 'belum' && sudahDibaca
                );
            });

            document.getElementById('jumlahSemua').textContent = jumlahSemua;
            document.getElementById('jumlahBelum').textContent = jumlahBelum;

            const kosong = tabAktif === 'belum' && jumlahBelum === 0;
            document.getElementById('notifikasiKosong').classList.toggle('hidden', !kosong);
        }

        function gantiTab(tab) {
            tabAktif = tab;

            const tabSemua = document.getElementById('tabSemua');
            const tabBelum = document.getElementById('tabBelum');

            tabSemua.className = tab === 'semua'
                ? 'px-3 py-1.5 rounded-full text-[10px] font-semibold bg-[#FFF3CD] text-[#132133]'
                : 'px-3 py-1.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500';

            tabBelum.className = tab === 'belum'
                ? 'px-3 py-1.5 rounded-full text-[10px] font-semibold bg-[#FFF3CD] text-[#132133]'
                : 'px-3 py-1.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500';

            perbaruiNotifikasi();
        }

        function bacaNotifikasi(event, item) {
            event.preventDefault();

            const tujuan = item.href;

            simpanStatusBaca(item.dataset.id);
            perbaruiNotifikasi();

            setTimeout(() => {
                window.location.href = tujuan;
            }, 150);
        }

        document.addEventListener('DOMContentLoaded', perbaruiNotifikasi);
    </script>

</body>
</html>
