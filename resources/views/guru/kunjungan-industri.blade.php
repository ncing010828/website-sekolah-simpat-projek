
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunjungan Industri | SIMPATI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F6FA]">

    <x-guru.sidebar active="kunjungan" />

    <main class="ml-[220px] min-h-screen">

        {{-- Topbar --}}
        <x-guru.topbar />

        <section class="px-7 py-6">

            {{-- Banner --}}
            <div class="relative overflow-hidden rounded-xl mb-6 h-[135px]">
                <img
                    src="{{ asset('images/kunjungan-industri.png') }}"
                    alt="Banner Kunjungan Industri"
                    class="absolute inset-0 w-full h-full object-cover"
                >

                <div class="absolute inset-0 px-6 py-5 flex flex-col justify-center">
                    <h1 class="text-xl font-semibold text-white">
                        Kunjungan Industri
                    </h1>

                    <p class="text-[11px] text-gray-200 mt-1">
                        Lihat jadwal dan informasi kunjungan industri siswa bimbingan.
                    </p>

                    <button
                        type="button"
                        onclick="document.getElementById('modalJadwal').classList.remove('hidden')"
                        class="mt-4 w-fit bg-[#FFC107] hover:bg-yellow-400 text-[#132133] text-[11px] font-semibold px-4 py-2 rounded-md shadow-sm">
                        + Buat Jadwal Kunjungan
                    </button>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead class="bg-[#132133] text-white text-[11px]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Tanggal</th>
                                <th class="px-4 py-3 font-medium">Kelas</th>
                                <th class="px-4 py-3 font-medium">Perusahaan/DUDI</th>
                                <th class="px-4 py-3 font-medium text-center">Peserta</th>
                                <th class="px-4 py-3 font-medium text-center">Status</th>
                                <th class="px-4 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="text-[11px] text-gray-700 divide-y divide-gray-200">
                            @forelse ($dataKunjungan as $kunjungan)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        {{ $kunjungan['tanggal'] }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $kunjungan['kelas'] }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $kunjungan['perusahaan'] }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        {{ $kunjungan['peserta'] }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        @if ($kunjungan['status'] === 'Selesai')
                                            <span class="inline-block bg-[#D1F5E8] text-[#198754] px-2.5 py-1 rounded-full text-[10px]">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="inline-block bg-[#FFF3CD] text-[#997404] px-2.5 py-1 rounded-full text-[10px]">
                                                Belum Dilaksanakan
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        <button
                                            type="button"
                                            class="bg-[#FFC107] hover:bg-yellow-400 text-[#132133] px-3 py-1.5 rounded text-[10px] font-medium">
                                            Lihat Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                                        Belum ada jadwal kunjungan industri.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination sementara --}}
                <div class="flex items-center justify-end gap-1 px-4 py-3 text-[10px] text-gray-500">
                    <span class="mr-2">Sebelumnya</span>
                    <button class="px-2 py-1 bg-[#FFF3CD] text-[#132133] rounded">1</button>
                    <button class="px-2 py-1 border border-gray-200 rounded">2</button>
                    <button class="px-2 py-1 border border-gray-200 rounded">3</button>
                    <span class="ml-2">Selanjutnya</span>
                </div>
            </div>

        </section>
    </main>

    {{-- Modal Buat Jadwal --}}
    <div id="modalJadwal"
        class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-lg rounded-xl shadow-xl max-h-[90vh] overflow-y-auto">

            {{-- Header Modal --}}
            <div class="px-6 pt-5 pb-3">
                <h2 class="text-sm font-bold text-[#132133]">
                    Buat Jadwal Kunjungan
                </h2>
                <p class="text-[10px] text-gray-500 mt-1">
                    Tentukan jadwal kunjungan untuk memantau perkembangan siswa selama PKL.
                </p>
            </div>

            {{-- Form --}}
            <form action="{{ route('guru.kunjungan-industri.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="px-6 pb-5 space-y-3">

                @csrf

                {{-- Guru Pembimbing --}}
                <div>
                    <label class="block text-[10px] font-semibold text-gray-600 mb-1">
                        Guru Pembimbing*
                    </label>

                    <select
                        class="w-full bg-[#F1F4FC] border-0 rounded-md px-3 py-2 text-[11px] text-gray-700"
                        disabled>
                        <option>
                            {{ auth()->user()->name ?? 'Guru Pembimbing' }}
                        </option>
                    </select>
                </div>

                {{-- Perusahaan dan Status --}}
                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="block text-[10px] font-semibold text-gray-600 mb-1">
                            Pilih Perusahaan/DUDI*
                        </label>

                        <select name="perusahaan" required
                            class="w-full bg-[#F1F4FC] border-0 rounded-md px-3 py-2 text-[11px] text-gray-700">

                            <option value="">Pilih Perusahaan</option>

                            @forelse(($perusahaanBimbingan ?? []) as $perusahaan)
                                <option value="{{ $perusahaan->nama_perusahaan }}">
                                    {{ $perusahaan->nama_perusahaan }}
                                </option>
                            @empty
                                <option value="" disabled>
                                    Belum ada perusahaan siswa bimbingan
                                </option>
                            @endforelse

                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold text-gray-600 mb-1">
                            Status*
                        </label>

                        <select name="status" required
                            class="w-full bg-[#F1F4FC] border-0 rounded-md px-3 py-2 text-[11px] text-gray-700">

                            <option value="Belum Dilaksanakan">
                                Belum Dilaksanakan
                            </option>

                            <option value="Selesai">
                                Selesai
                            </option>
                        </select>
                    </div>

                </div>

                {{-- Tanggal dan Waktu --}}
                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="block text-[10px] font-semibold text-gray-600 mb-1">
                            Tanggal Kunjungan*
                        </label>

                        <input type="date"
                            name="tanggal_kunjungan"
                            required
                            class="w-full bg-[#F1F4FC] border-0 rounded-md px-3 py-2 text-[11px] text-gray-700">
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold text-gray-600 mb-1">
                            Waktu Kunjungan*
                        </label>

                        <input type="time"
                            name="waktu_kunjungan"
                            required
                            class="w-full bg-[#F1F4FC] border-0 rounded-md px-3 py-2 text-[11px] text-gray-700">
                    </div>

                </div>

                {{-- Catatan --}}
                <div>
                    <label class="block text-[10px] font-semibold text-gray-600 mb-1">
                        Catatan Hasil Kunjungan
                    </label>

                    <textarea
                        name="catatan"
                        rows="2"
                        placeholder="Tuliskan catatan hasil kunjungan..."
                        class="w-full bg-[#F1F4FC] border-0 rounded-md px-3 py-2 text-[11px] text-gray-700 resize-none"></textarea>
                </div>

                {{-- Dokumentasi --}}
                <div>
                    <label class="block text-[10px] font-semibold text-gray-600 mb-1">
                        Dokumentasi Kunjungan
                    </label>

                    <label
                        class="border border-dashed border-gray-300 rounded-lg bg-[#F8F9FC] h-28 flex flex-col items-center justify-center cursor-pointer hover:bg-gray-50">

                        <span class="text-yellow-500 text-xl mb-1">♧</span>

                        <span class="text-[10px] font-semibold text-gray-600">
                            Tarik & lepas berkas foto atau klik di sini
                        </span>

                        <span class="text-[9px] text-gray-400 mt-1">
                            Maksimal 3 berkas, JPG/PNG
                        </span>

                        <input
                            type="file"
                            name="dokumentasi[]"
                            multiple
                            accept="image/jpeg,image/png,image/webp"
                            class="hidden">
                    </label>
                </div>

                {{-- Error Validasi --}}
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-md p-3">
                        @foreach ($errors->all() as $error)
                            <p class="text-[10px] text-red-600">
                                {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                {{-- Tombol --}}
                <div class="flex justify-end gap-2 pt-2">

                    <button type="button"
                        onclick="document.getElementById('modalJadwal').classList.add('hidden')"
                        class="px-4 py-2 text-[10px] font-medium bg-gray-100 text-gray-600 rounded-md">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2 text-[10px] font-semibold bg-[#FFC107] hover:bg-yellow-400 text-[#132133] rounded-md">
                        Simpan Jadwal
                    </button>

                </div>

            </form>
        </div>
    </div>

</body>
</html>
