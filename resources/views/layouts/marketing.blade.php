@php
    $marketingNavigation = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Solusi', 'route' => 'marketing.solutions'],
        ['label' => 'Fitur', 'route' => 'marketing.features'],
        ['label' => 'Tentang', 'route' => 'marketing.about'],
        ['label' => 'Kontak', 'route' => 'marketing.contact'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'DapurUMKM') - Sistem Stok UMKM Kuliner</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite('resources/js/app.js')
        @endif
    </head>
    <body class="bg-[#f4f7f2] text-zinc-950 antialiased">
        <header class="sticky top-0 z-30 border-b border-emerald-900/10 bg-[#fbfcf7]/92 backdrop-blur">
            <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="pressable flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-lg bg-emerald-950 text-base font-black text-white shadow-sm">DU</span>
                    <span>
                        <span class="block text-lg font-semibold leading-tight">DapurUMKM</span>
                        <span class="block text-xs font-medium text-zinc-500">Sistem stok UMKM kuliner</span>
                    </span>
                </a>

                <div class="hidden items-center gap-2 text-sm font-semibold text-zinc-700 lg:flex">
                    @foreach ($marketingNavigation as $item)
                        <a href="{{ route($item['route']) }}" @class([
                            'pressable rounded-lg px-3 py-2',
                            'bg-emerald-800 text-white shadow-sm' => request()->routeIs($item['route']),
                            'hover:bg-emerald-50 hover:text-emerald-950' => ! request()->routeIs($item['route']),
                        ])>{{ $item['label'] }}</a>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    @auth
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('inventory.index') }}" class="pressable rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-800">Dashboard</a>
                        @else
                            <span class="hidden rounded-lg bg-white px-3 py-2 text-sm font-semibold text-zinc-700 sm:inline-flex">Akun aktif</span>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="pressable rounded-lg border border-zinc-300 bg-white px-4 py-2 text-sm font-semibold text-zinc-800 hover:bg-zinc-50">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="pressable rounded-lg border border-zinc-300 bg-white px-4 py-2 text-sm font-semibold text-zinc-800 hover:bg-zinc-50">Login</a>
                        <a href="{{ route('register') }}" class="pressable rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-800">Daftar</a>
                    @endauth
                </div>
            </nav>

            <div class="border-t border-emerald-900/10 px-4 py-2 lg:hidden">
                <div class="flex gap-2 overflow-x-auto text-sm font-semibold text-zinc-700">
                    @foreach ($marketingNavigation as $item)
                        <a href="{{ route($item['route']) }}" @class([
                            'pressable shrink-0 rounded-lg px-3 py-2',
                            'bg-emerald-800 text-white' => request()->routeIs($item['route']),
                            'bg-white hover:bg-zinc-100' => ! request()->routeIs($item['route']),
                        ])>{{ $item['label'] }}</a>
                    @endforeach
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-emerald-900/10 bg-[#fbfcf7] py-8">
            <div class="mx-auto grid max-w-7xl gap-6 px-4 text-sm text-zinc-600 sm:px-6 lg:grid-cols-[1fr_auto] lg:items-center lg:px-8">
                <div>
                    <p class="font-semibold text-zinc-900">DapurUMKM</p>
                    <p class="mt-1">Sistem stok bahan baku untuk digitalisasi UMKM kuliner.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('marketing.contact') }}" class="pressable rounded-lg border border-zinc-200 bg-white px-4 py-2 font-semibold text-zinc-800 hover:bg-zinc-50">Hubungi Kami</a>
                </div>
            </div>
        </footer>
    </body>
</html>
