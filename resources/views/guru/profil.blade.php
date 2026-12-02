
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Guru | SIMPATI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FC]">

    <div class="flex min-h-screen">

        <x-guru.sidebar active="profil" />

        <main class="ml-[220px] min-w-0 flex-1">

            <x-guru.topbar />

            <div class="mx-auto max-w-[1100px] space-y-5 px-7 py-6">

                {{-- Banner Sapaan --}}
                <section
                    id="greetingBanner"
                    class="relative flex min-h-[112px] items-center overflow-hidden rounded-lg bg-[#132133] bg-cover bg-center px-6"
                    style="background-image: url('{{ asset('images/container.svg') }}')">

                    <div class="relative z-10">
                        <h2 class="text-lg font-semibold text-white">
                            Halo, Pak Ahmad Syaifudin!
                        </h2>

                        <p class="mt-1 text-xs text-white/80">
                            Selamat datang di halaman profil Guru Pembimbing.
                        </p>
                    </div>

                </section>


                {{-- Card Data Guru --}}
                <section class="rounded-lg border border-gray-100 bg-white p-6 shadow-sm">

                    <div class="mb-5">
                        <h2 class="text-base font-semibold text-[#132133]">
                            Data Guru
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Informasi data diri Guru Pembimbing.
                        </p>
                    </div>

                    <form id="profileForm">

                        <div class="grid grid-cols-1 gap-x-7 gap-y-5 md:grid-cols-2">

                            {{-- Nama Lengkap --}}
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-[#132133]">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    value="Ahmad Syaifudin"
                                    readonly
                                    class="w-full rounded-md border border-gray-200 bg-gray-100 px-3.5 py-2.5 text-sm text-gray-600 outline-none">
                            </div>

                            {{-- NIP --}}
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-[#132133]">
                                    Nomor Induk Pegawai
                                </label>

                                <input
                                    type="text"
                                    value="19780412 200312 1 004"
                                    readonly
                                    class="w-full rounded-md border border-gray-200 bg-gray-100 px-3.5 py-2.5 text-sm text-gray-600 outline-none">
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-[#132133]">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    value="ahmad.syaifudin@gmail.com"
                                    readonly
                                    class="profile-input w-full rounded-md border border-gray-200 bg-gray-100 px-3.5 py-2.5 text-sm text-gray-600 outline-none transition">
                            </div>

                            {{-- WhatsApp --}}
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-[#132133]">
                                    Nomor WhatsApp Aktif
                                </label>

                                <input
                                    type="tel"
                                    id="whatsapp"
                                    value="0812345678910"
                                    readonly
                                    class="profile-input w-full rounded-md border border-gray-200 bg-gray-100 px-3.5 py-2.5 text-sm text-gray-600 outline-none transition">
                            </div>

                        </div>

                        {{-- Tombol --}}
                        <div class="mt-6 flex justify-end gap-2.5">

                            <button
                                type="button"
                                id="cancelButton"
                                class="hidden rounded-md border border-gray-300 px-5 py-2 text-xs font-medium text-gray-600 transition hover:bg-gray-50">
                                Batal
                            </button>

                            <button
                                type="button"
                                id="editButton"
                                class="rounded-md bg-[#FFC107] px-5 py-2 text-xs font-semibold text-[#132133] transition hover:bg-[#eeb300]">
                                Edit Data
                            </button>

                            <button
                                type="submit"
                                id="saveButton"
                                class="hidden rounded-md bg-[#132133] px-5 py-2 text-xs font-semibold text-white transition hover:bg-[#1d3049]">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </section>

            </div>

        </main>

    </div>


    {{-- JavaScript --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('profileForm');
            const greetingBanner = document.getElementById('greetingBanner');

            const emailInput = document.getElementById('email');
            const whatsappInput = document.getElementById('whatsapp');

            const editButton = document.getElementById('editButton');
            const cancelButton = document.getElementById('cancelButton');
            const saveButton = document.getElementById('saveButton');

            const inputs = [emailInput, whatsappInput];

            const savedData = JSON.parse(localStorage.getItem('guruProfile'));

            if (savedData) {
                emailInput.value = savedData.email;
                whatsappInput.value = savedData.whatsapp;
            }

            let originalData = {};

            function setEditMode(isEditing) {
                inputs.forEach(input => {
                    input.readOnly = !isEditing;

                    input.classList.toggle('bg-white', isEditing);
                    input.classList.toggle('border-[#FFC107]', isEditing);
                    input.classList.toggle('bg-gray-100', !isEditing);
                    input.classList.toggle('border-gray-200', !isEditing);
                });

                greetingBanner.classList.toggle('hidden', isEditing);

                editButton.classList.toggle('hidden', isEditing);
                cancelButton.classList.toggle('hidden', !isEditing);
                saveButton.classList.toggle('hidden', !isEditing);
            }

            editButton.addEventListener('click', function () {
                originalData = {
                    email: emailInput.value,
                    whatsapp: whatsappInput.value
                };

                setEditMode(true);
            });

            cancelButton.addEventListener('click', function () {
                emailInput.value = originalData.email;
                whatsappInput.value = originalData.whatsapp;

                setEditMode(false);
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const email = emailInput.value.trim();
                const whatsapp = whatsappInput.value.trim();

                if (!email || !whatsapp) {
                    alert('Email dan nomor WhatsApp tidak boleh kosong.');
                    return;
                }

                localStorage.setItem('guruProfile', JSON.stringify({
                    email: email,
                    whatsapp: whatsapp
                }));

                setEditMode(false);

                alert('Data profil berhasil diperbarui!');
            });

        });
    </script>

</body>
</html>
