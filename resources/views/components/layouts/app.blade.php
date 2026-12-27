<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Poliklinik App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    @php
        $user = auth()->user();
        $role = $user?->role ?? '';
    @endphp

    <div class="min-h-screen flex">
        @auth
            <aside class="w-64 shrink-0 bg-slate-900 text-slate-100 flex flex-col justify-between p-4">
                <div>
                    <div class="px-3 py-2 mb-4 border-b border-slate-800">
                        <div class="font-bold text-base tracking-wide">Poliklinik App</div>
                        <div class="text-xs text-slate-400 capitalize">{{ $role ?: 'user' }}</div>
                    </div>

                    <nav class="space-y-1 text-sm">
                        @if($role === 'admin')
                            @if(Route::has('admin.dashboard'))
                                <a href="{{ route('admin.dashboard') }}"
                                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Dashboard
                                </a>
                            @endif

                            @foreach([
                                ['routes' => ['admin.polis.index', 'admin.poli.index'], 'pattern' => 'admin.poli*', 'label' => 'Data Poli'],
                                ['routes' => ['admin.dokters.index', 'admin.dokter.index'], 'pattern' => 'admin.dokter*', 'label' => 'Data Dokter'],
                                ['routes' => ['admin.pasiens.index', 'admin.pasien.index'], 'pattern' => 'admin.pasien*', 'label' => 'Data Pasien'],
                                ['routes' => ['admin.obats.index', 'admin.obat.index'], 'pattern' => 'admin.obat*', 'label' => 'Data Obat'],
                            ] as $menu)
                                @php
                                    $routeName = collect($menu['routes'])->first(fn ($r) => Route::has($r));
                                @endphp
                                @if($routeName)
                                    <a href="{{ route($routeName) }}"
                                       class="block px-3 py-2 rounded-lg {{ request()->routeIs($menu['pattern']) ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                                        {{ $menu['label'] }}
                                    </a>
                                @endif
                            @endforeach
                        @elseif($role === 'dokter')
                            @if(Route::has('dokter.dashboard'))
                                <a href="{{ route('dokter.dashboard') }}"
                                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('dokter.dashboard') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Dashboard
                                </a>
                            @endif

                            @foreach([
                                ['routes' => ['dokter.jadwal-periksa.index', 'dokter.jadwal.index'], 'pattern' => 'dokter.jadwal*', 'label' => 'Jadwal Periksa'],
                                ['routes' => ['dokter.periksa-pasien.index', 'dokter.periksa.index', 'dokter.memeriksa.index'], 'pattern' => 'dokter.periksa*', 'label' => 'Memeriksa Pasien'],
                                ['routes' => ['dokter.riwayat-pasien.index', 'dokter.riwayat.index'], 'pattern' => 'dokter.riwayat*', 'label' => 'Riwayat Pasien'],
                            ] as $menu)
                                @php
                                    $routeName = collect($menu['routes'])->first(fn ($r) => Route::has($r));
                                @endphp
                                @if($routeName)
                                    <a href="{{ route($routeName) }}"
                                       class="block px-3 py-2 rounded-lg {{ request()->routeIs($menu['pattern']) ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                                        {{ $menu['label'] }}
                                    </a>
                                @endif
                            @endforeach
                        @elseif($role === 'pasien')
                            @if(Route::has('pasien.dashboard'))
                                <a href="{{ route('pasien.dashboard') }}"
                                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('pasien.dashboard') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Dashboard
                                </a>
                            @endif

                            @if(Route::has('pasien.daftar-poli.index'))
                                <a href="{{ route('pasien.daftar-poli.index') }}"
                                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('pasien.daftar-poli.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Pendaftaran Periksa
                                </a>
                            @endif

                            @if(Route::has('pasien.riwayat.index'))
                                <a href="{{ route('pasien.riwayat.index') }}"
                                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('pasien.riwayat.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Riwayat Pasien
                                </a>
                            @endif
                        @endif
                    </nav>
                </div>

                <div class="pt-4 border-t border-slate-800 space-y-1 text-sm">
                    @if(Route::has('profile.password.edit'))
                        <a href="{{ route('profile.password.edit') }}"
                           class="block px-3 py-2 rounded-lg {{ request()->routeIs('profile.password.*') || request()->routeIs('profile.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Profil &amp; Ganti Password
                        </a>
                    @endif

                    @if(Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-300 hover:bg-slate-800">
                                Logout
                            </button>
                        </form>
                    @endif
                </div>
            </aside>
        @endauth

        <main class="flex-1 min-w-0 px-6 py-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
