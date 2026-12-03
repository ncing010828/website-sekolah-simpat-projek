
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIMPATI</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #f5f6fa;
            color: #253047;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172b4d;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            color: white;
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .brand {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .brand span {
            color: #ffc928;
        }

        .menu-label {
            color: #aab8ce;
            font-size: 11px;
            margin: 20px 12px 10px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 7px;
            color: #dce4f0;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #ffc928;
            color: #172b4d;
            font-weight: 600;
        }

        /* TOMBOL MENU LAPORAN */
        .report-toggle {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 7px;
            background: transparent;
            border: none;
            border-radius: 9px;
            color: #dce4f0;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
            transition: .2s ease;
        }

        .report-toggle:hover,
        .report-toggle.active {
            background: #ffc928;
            color: #172b4d;
            font-weight: 600;
        }

        .report-toggle .report-arrow {
            margin-left: auto;
            font-size: 11px;
            transition: transform .25s ease;
        }

        .report-toggle.open .report-arrow {
            transform: rotate(180deg);
        }

        /* SUBMENU */
        .submenu {
            margin-left: 15px;
            padding-left: 10px;
            border-left: 1px solid rgba(255,255,255,.2);

            max-height: 0;
            opacity: 0;
            overflow: hidden;
            visibility: hidden;

            transition:
                max-height .3s ease,
                opacity .25s ease,
                margin .3s ease;
        }

        .submenu.open {
            max-height: 200px;
            opacity: 1;
            visibility: visible;
        }

        .submenu a {
            font-size: 12px;
            padding: 10px 12px;
            margin-bottom: 5px;
        }

        .submenu a.active {
            background: #ffc928;
            color: #172b4d;
            font-weight: 600;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 25px 30px;
        }

        .topbar {
            background: white;
            padding: 17px 22px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        .content-card {
            background: white;
            border-radius: 13px;
            padding: 22px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                font-size: 15px;
                text-align: center;
            }

            .sidebar a {
                justify-content: center;
                font-size: 0;
                padding: 12px 8px;
            }

            .sidebar a i {
                font-size: 18px;
            }

            .report-toggle {
                justify-content: center;
                padding: 12px 8px;
                font-size: 0;
            }

            .report-toggle > i:first-child {
                font-size: 18px;
            }

            .report-toggle .report-arrow {
                display: none;
            }

            .menu-label {
                display: none;
            }

            .submenu {
                margin-left: 0;
                padding-left: 0;
                border-left: none;
            }

            .submenu a {
                justify-content: center;
                padding: 12px 8px;
            }

            .main-content {
                margin-left: 75px;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="brand">SIM<span>PATI</span></div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.siswa.index') }}"
           class="{{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i>
            Data Siswa
        </a>

        <a href="{{ route('admin.guru.index') }}"
           class="{{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
            <i class="fa-solid fa-chalkboard-user"></i>
            Data Guru
        </a>

        <a href="{{ route('admin.perusahaan.index') }}"
           class="{{ request()->routeIs('admin.perusahaan.*') ? 'active' : '' }}">
            <i class="fa-solid fa-building"></i>
            Perusahaan Mitra
        </a>

        <a href="{{ route('admin.pengajuan-perusahaan.index') }}"
           class="{{ request()->routeIs('admin.pengajuan-perusahaan.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-circle-plus"></i>
            Pengajuan Perusahaan
        </a>

        <a href="{{ route('admin.pengajuan-pkl.index') }}"
           class="{{ request()->routeIs('admin.pengajuan-pkl.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-circle-check"></i>
            Pengajuan PKL
        </a>

        <a href="#">
            <i class="fa-solid fa-route"></i>
            Kunjungan Industri
        </a>

        <div class="menu-label">LAINNYA</div>

        <!-- MENU LAPORAN -->
        <button type="button"
                class="report-toggle {{ request()->routeIs('admin.presensi.*') ? 'active open' : '' }}"
                id="reportToggle"
                aria-expanded="{{ request()->routeIs('admin.presensi.*') ? 'true' : 'false' }}"
                aria-controls="reportSubmenu">

            <i class="fa-solid fa-file-lines"></i>
            <span>Laporan</span>

            <i class="fa-solid fa-chevron-down report-arrow"></i>
        </button>

     <!-- SUBMENU LAPORAN -->
<div class="submenu {{ request()->routeIs('admin.presensi.*', 'admin.rekap-jurnal.*') ? 'open' : '' }}"
     id="reportSubmenu">

    <a href="{{ route('admin.laporan-siswa.index') }}"
       class="{{ request()->routeIs('admin.laporan-siswa.*') ? 'active' : '' }}">
        <i class="fa-solid fa-file-lines"></i>
        Laporan Siswa
    </a>

    <a href="{{ route('admin.presensi.index') }}"
       class="{{ request()->routeIs('admin.presensi.*') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-check"></i>
        Rekap Presensi PKL
    </a>
    <a href="{{ route('admin.penilaian-pkl.index') }}"
   class="{{ request()->routeIs('admin.penilaian-pkl.*') ? 'active' : '' }}">
    <i class="fa-solid fa-star"></i>
    <span>Rekap Penilaian PKL</span>
</a>

    {{-- TAMBAHAN BARU --}}
    <a href="{{ route('admin.rekap-jurnal.index') }}"
       class="{{ request()->routeIs('admin.rekap-jurnal.*') ? 'active' : '' }}">
        <i class="fa-solid fa-book"></i>
        Rekap Jurnal Harian
    </a>

</div>

        <a href="#">
            <i class="fa-solid fa-bell"></i>
            Notifikasi
        </a>

        <a href="#">
            <i class="fa-solid fa-gear"></i>
            Pengaturan
        </a>

        <div class="menu-label">AKUN</div>

        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fa-solid fa-right-from-bracket"></i>
            Keluar
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">

            <div>
                <h6 class="fw-bold mb-1">@yield('page-heading')</h6>

                <small class="text-secondary">
                    Sistem Informasi Manajemen PKL dan Kunjungan Industri
                </small>
            </div>

            <div class="d-flex align-items-center gap-3">

                <i class="fa-regular fa-bell fs-5"></i>

                <div class="text-end">
                    <div class="fw-semibold small">
                        {{ auth()->user()->name }}
                    </div>

                    <small class="text-secondary">Administrator</small>
                </div>

                <i class="fa-solid fa-circle-user fs-3 text-secondary"></i>

            </div>

        </div>

        @yield('content')

    </main>

    <!-- JAVASCRIPT MENU LAPORAN -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const reportToggle = document.getElementById('reportToggle');
            const reportSubmenu = document.getElementById('reportSubmenu');

            if (reportToggle && reportSubmenu) {

                reportToggle.addEventListener('click', function () {

                    const isOpen = reportSubmenu.classList.toggle('open');

                    reportToggle.classList.toggle('open', isOpen);

                    reportToggle.setAttribute('aria-expanded', isOpen);

                });

            }

        });
    </script>

    @stack('scripts')

</body>
</html>
