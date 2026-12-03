
@php
    $menus = [
        ['label' => 'Dashboard', 'url' => '/guru/dashboard', 'icon' => 'dashboard'],
        ['label' => 'Siswa Bimbingan', 'url' => '/guru/siswa-bimbingan', 'icon' => 'siswa'],
        ['label' => 'Jurnal Harian', 'url' => '/guru/jurnal-harian', 'icon' => 'jurnal'],
        ['label' => 'Kunjungan Industri', 'url' => '/guru/kunjungan-industri', 'icon' => 'kunjungan'],
        ['label' => 'Penilaian', 'url' => '/guru/penilaian', 'icon' => 'penilaian'],
        ['label' => 'Notifikasi', 'url' => '/guru/notifikasi', 'icon' => 'notifikasi'],
        ['label' => 'Profil', 'url' => '/guru/profil', 'icon' => 'profil'],
    ];
@endphp

<aside class="fixed inset-y-0 left-0 z-40 flex w-[220px] flex-col bg-[#132133] text-white">

    {{-- LOGO --}}
    <div class="flex h-[65px] shrink-0 items-center gap-2.5 border-b border-white/10 px-3.5">
        <img src="{{ asset('images/logo.png') }}"
             alt="Logo Sekolah"
             class="h-8 w-8 shrink-0 object-contain">

        <div>
            <p class="text-[13px] font-semibold leading-tight">SIMPATI</p>
            <p class="text-[8px] text-[#FFC107]">PORTAL GURU PKL</p>
        </div>
    </div>

    {{-- MENU --}}
    <nav class="flex-1 px-2.5 pt-5">

        @foreach ($menus as $menu)

            @php
                $isActive = $active === $menu['icon'];
            @endphp

            <a href="{{ $menu['url'] }}"
               class="mb-1 flex h-[39px] items-center gap-3 rounded-lg px-3 transition
               {{ $isActive
                    ? 'bg-[#FFC107] text-[#132133]'
                    : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">

                {{-- ICON --}}
                @if ($menu['icon'] === 'dashboard')
                    <svg class="h-[15px] w-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5L12 3l9 7.5"/>
                        <path d="M5 9.5V21h14V9.5"/>
                        <path d="M9 21v-7h6v7"/>
                    </svg>

                @elseif ($menu['icon'] === 'siswa')
                    <svg class="h-[15px] w-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>

                @elseif ($menu['icon'] === 'jurnal')
                    <svg class="h-[15px] w-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="4" width="14" height="16" rx="1"/>
                        <path d="M9 8h6M9 12h6M9 16h4"/>
                        <path d="M3 7h2M3 12h2M3 17h2"/>
                    </svg>

                @elseif ($menu['icon'] === 'kunjungan')
                    <svg class="h-[15px] w-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="5" width="16" height="16" rx="2"/>
                        <path d="M8 3v4M16 3v4M4 10h16M8 14h3M8 17h5"/>
                    </svg>

                @elseif ($menu['icon'] === 'penilaian')
                    <svg class="h-[15px] w-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="3" width="14" height="18" rx="2"/>
                        <path d="M9 8h6M9 12h6M9 16h3"/>
                    </svg>

                @elseif ($menu['icon'] === 'notifikasi')
                    <svg class="h-[15px] w-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        <path d="M10 21h4"/>
                    </svg>

                @elseif ($menu['icon'] === 'profil')
                    <svg class="h-[15px] w-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                @endif

                <span class="text-[12px]">{{ $menu['label'] }}</span>

            </a>

        @endforeach

    </nav>

{{-- KELUAR --}}
<div class="shrink-0 border-t border-white/10 px-2.5 py-3">

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit"
            class="flex h-[38px] w-full items-center gap-3 rounded-lg px-3 text-left text-[#E58B91] transition hover:bg-white/5">

            <svg class="h-[15px] w-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 17l5-5-5-5"/>
                <path d="M15 12H3"/>
                <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
            </svg>

            <span class="text-[12px]">Keluar</span>

        </button>
    </form>

</div>

</aside>
