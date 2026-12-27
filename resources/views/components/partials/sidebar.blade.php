<aside class="w-full bg-transparent text-slate-300 flex flex-col min-h-screen">

    {{-- ================= BRAND ================= --}}
    <div class="px-5 py-5 border-b border-white/10">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-bengkot.png') }}" class="w-10 h-10 rounded-xl object-cover">

            <div>
                <div class="font-bold text-white text-lg leading-tight">
                    Poliklinik
                </div>

                @if(request()->is('admin*') || (auth()->check() && auth()->user()->role === 'admin' && request()->is('profile*')))
                <span class="text-[10px] font-bold uppercase tracking-wider bg-indigo-400/25 text-indigo-300 border border-indigo-400/30 px-2 py-0.5 rounded-md">
                    Admin
                </span>
                @elseif(request()->is('dokter*') || (auth()->check() && auth()->user()->role === 'dokter' && request()->is('profile*')))
                <span class="text-[10px] font-bold uppercase tracking-wider bg-purple-400/25 text-purple-300 border border-purple-400/30 px-2 py-0.5 rounded-md">
                    Dokter
                </span>
                @elseif(request()->is('pasien*') || (auth()->check() && auth()->user()->role === 'pasien' && request()->is('profile*')))
                <span class="text-[10px] font-bold uppercase tracking-wider bg-amber-400/25 text-amber-300 border border-amber-400/30 px-2 py-0.5 rounded-md">
                    Pasien
                </span>
                @endif
            </div>
        </div>
    </div>

    {{-- ================= MENU ================= --}}
    <div class="flex-1 overflow-y-auto px-3 py-4">

        @php
        $baseLink = "flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all duration-200";
        $inactive = "text-slate-300 hover:bg-white/10 hover:text-white";
        $active = "bg-gradient-to-r from-white/20 to-white/5 text-white font-semibold border border-indigo-400 border-2";
        @endphp


        {{-- ================= ADMIN ================= --}}
        @if(request()->is('admin*'))
        <p class="text-xs uppercase tracking-widest text-indigo-400 px-3 mb-3">
            Menu Admin
        </p>

        <div class="space-y-1">
            <a href="{{ route('admin.dashboard') }}"
                class="{{ $baseLink }} {{ request()->routeIs('admin.dashboard') ? $active : $inactive }}">
                <i class="fas fa-gauge-high w-4 text-center"></i>
                Dashboard Admin
            </a>

            <a href="{{ route('admin.polis.index') }}"
                class="{{ $baseLink }} {{ request()->routeIs('admin.polis.*') ? $active : $inactive }}">
                <i class="fas fa-hospital w-4 text-center"></i>
                Manajemen Poli
            </a>

            <a href="{{ route('admin.dokters.index') }}"
                class="{{ $baseLink }} {{ request()->routeIs('admin.dokters.*') ? $active : $inactive }}">
                <i class="fas fa-user-doctor w-4 text-center"></i>
                Manajemen Dokter
            </a>

            <a href="{{ route('admin.pasien.index') }}"
                class="{{ $baseLink }} {{ request()->routeIs('admin.pasien.*') ? $active : $inactive }}">
                <i class="fas fa-bed-pulse w-4 text-center"></i>
                Manajemen Pasien
            </a>

            <a href="{{ route('admin.obat.index') }}"
                class="{{ $baseLink }} {{ request()->routeIs('admin.obat.*') ? $active : $inactive }}">
                <i class="fas fa-pills w-4 text-center"></i>
                Manajemen Obat
            </a>
        </div>
        @endif


        {{-- ================= DOKTER ================= --}}
        @if(request()->is('dokter*'))
        <div class="px-1 py-2">
            <p class="text-xs uppercase tracking-widest text-indigo-400 font-semibold px-3 mb-3">Menu Dokter</p>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dokter.dashboard') }}"
                        class="{{ $baseLink }} {{ request()->routeIs('dokter.dashboard') ? $active : $inactive }}">
                        <i class="fas fa-stethoscope w-4 text-center"></i>
                        Dashboard Dokter
                    </a>
                </li>

                <li>
                    <a href="{{ route('dokter.jadwal-periksa.index') }}"
                        class="{{ $baseLink }} {{ request()->routeIs('dokter.jadwal-periksa.*') ? $active : $inactive }}">
                        <i class="fas fa-calendar-days w-4 text-center"></i>
                        Jadwal Periksa
                    </a>
                </li>

                <li>
                    <a href="{{ route('dokter.periksa-pasien.index') }}"
                        class="{{ $baseLink }} {{ request()->routeIs('dokter.periksa-pasien.*') ? $active : $inactive }}">
                        <i class="fas fa-user-doctor w-4 text-center"></i>
                        Periksa Pasien
                    </a>
                </li>

                <li>
                    <a href="{{ route('dokter.riwayat-pasien.index') }}"
                        class="{{ $baseLink }} {{ request()->routeIs('dokter.riwayat-pasien.*') ? $active : $inactive }}">
                        <i class="fas fa-history w-4 text-center"></i>
                        Riwayat Pasien
                    </a>
                </li>
            </ul>
        </div>
        @endif


        {{-- ================= PASIEN ================= --}}
        @if(request()->is('pasien*'))
        <p class="text-xs uppercase tracking-widest text-indigo-400 px-3 mb-3">
            Menu Pasien
        </p>

        <div class="space-y-1">
            <a href="{{ route('pasien.dashboard') }}"
                class="{{ $baseLink }} {{ request()->routeIs('pasien.dashboard') ? $active : $inactive }}">
                <i class="fas fa-house-medical w-4 text-center"></i>
                Dashboard Pasien
            </a>

            <a href="{{ route('pasien.daftar-poli.index') }}"
                class="{{ $baseLink }} {{ request()->routeIs('pasien.daftar-poli.*') ? $active : $inactive }}">
                <i class="fas fa-file-medical w-4 text-center"></i>
                Pendaftaran Periksa
            </a>

            <a href="{{ route('pasien.riwayat.index') }}"
                class="{{ $baseLink }} {{ request()->routeIs('pasien.riwayat.*') ? $active : $inactive }}">
                <i class="fas fa-clock-rotate-left w-4 text-center"></i>
                Riwayat Pendaftaran Poli
            </a>
        </div>
        @endif


        {{-- ================= MENU AKUN (SEMUA ROLE) ================= --}}
        @auth
        <div class="mt-6 pt-4 border-t border-white/10">
            <p class="text-xs uppercase tracking-widest text-indigo-400 px-3 mb-3">
                Pengaturan Akun
            </p>

            <div class="space-y-1">
                <a href="{{ route('profile.password.edit') }}"
                    class="{{ $baseLink }} {{ request()->routeIs('profile.password.*') ? $active : $inactive }}">
                    <i class="fas fa-key w-4 text-center"></i>
                    Ganti Password
                </a>
            </div>
        </div>
        @endauth

    </div>


    {{-- ================= LOGOUT ================= --}}
    <div class="p-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-red-500 hover:bg-red-600 text-white text-sm font-semibold transition-all">
                <i class="fas fa-right-from-bracket w-4"></i>
                Keluar
            </button>
        </form>
    </div>

</aside>
