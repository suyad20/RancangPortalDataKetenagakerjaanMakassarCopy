<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SKSU Disnaker Kota Makassar')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f7fb] text-[#11243f] antialiased">
    <div id="root" tabIndex="-1">
        <header class="sticky top-0 z-40 border-b border-white/10 bg-[#082c5c] text-white shadow-sm print:hidden">
            <div class="mx-auto flex h-[76px] max-w-[1240px] items-center justify-between px-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('sksu-logo.png') }}" alt="Logo SKSU" class="size-10 rounded-xl border border-white/15 bg-white/10 object-cover">
                    <div>
                        <span class="block text-sm font-black tracking-tight text-white">SKSU Makassar</span>
                        <span class="block text-[11px] font-semibold text-blue-200">Disnaker Kota Makassar · Bidang Penta</span>
                    </div>
                </a>
                <nav class="flex items-center gap-1.5 sm:gap-2">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'bg-white/15 text-white' : '' }}">
                        <x-icon name="home" class="size-4" /> <span class="hidden sm:inline">Beranda</span>
                    </a>
                    <a href="{{ route('sksu.form') }}" class="nav-link {{ request()->routeIs('sksu.form') ? 'bg-white/15 text-white' : '' }}">
                        <x-icon name="form" class="size-4" /> <span>Formulir</span>
                    </a>
                    <a href="{{ route('sksu.monitoring') }}" class="nav-link {{ request()->routeIs('sksu.monitoring') ? 'bg-white/15 text-white' : '' }}">
                        <x-icon name="chart" class="size-4" /> <span>Monitoring</span>
                    </a>

                    @auth
                        @if (auth()->user()->role === 'super_admin')
                            <a href="{{ route('admin.profile-changes.index') }}" class="nav-link {{ request()->routeIs('admin.profile-changes.*') ? 'bg-white/15 text-white' : '' }}">
                                <x-icon name="building" class="size-4" /> <span class="hidden md:inline">Perubahan Profil</span>
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="nav-link text-amber-200 hover:text-white">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link border border-white/15 bg-white/10 text-white">
                            <x-icon name="lock" class="size-4" /> <span class="hidden sm:inline">Admin</span>
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        @yield('content')
    </div>
</body>
</html>