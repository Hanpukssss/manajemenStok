@php
    use Illuminate\Support\Number;

    $money = fn (int|float $amount): string => Number::currency($amount, 'IDR', 'id');
    $stockTotal = isset($ingredients) ? $ingredients->sum(fn ($ingredient): float => (float) $ingredient->current_stock) : 0;
    $navigation = [
        ['label' => 'Dashboard', 'route' => 'inventory.index', 'match' => 'inventory.index'],
        ['label' => 'Stok Bahan', 'route' => 'inventory.ingredients', 'match' => 'inventory.ingredients'],
        ['label' => 'Transaksi', 'route' => 'inventory.movements', 'match' => 'inventory.movements'],
        ['label' => 'Laporan', 'route' => 'inventory.reports', 'match' => 'inventory.reports'],
        ['label' => 'Input Data', 'route' => 'inventory.input', 'match' => 'inventory.input'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'DapurUMKM') - Manajemen Stok Bahan Baku</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite('resources/js/app.js')
        @endif
    </head>
    <body class="min-h-screen bg-[#f4f7f2] text-zinc-950 antialiased">
        <div class="min-h-screen pb-20 lg:grid lg:grid-cols-[268px_1fr] lg:pb-0">
            <aside class="hidden border-r border-emerald-900/10 bg-[#fbfcf7] lg:block">
                <div class="sticky top-0 flex h-screen flex-col px-4 py-5">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-2 py-2">
                        <span class="grid size-11 place-items-center rounded-lg bg-emerald-950 text-base font-black text-white shadow-sm">DU</span>
                        <span>
                            <span class="block text-lg font-semibold leading-tight">DapurUMKM</span>
                            <span class="block text-xs font-medium text-zinc-500">Admin inventory</span>
                        </span>
                    </a>

                    <nav class="mt-8 grid gap-1 text-sm">
                        @foreach ($navigation as $item)
                            <a href="{{ route($item['route']) }}" @class([
                                'rounded-lg px-3 py-2.5 font-medium transition',
                                'bg-emerald-800 text-white shadow-sm' => request()->routeIs($item['match']),
                                'text-zinc-600 hover:bg-emerald-50 hover:text-emerald-950' => ! request()->routeIs($item['match']),
                            ])>{{ $item['label'] }}</a>
                        @endforeach
                    </nav>

                    <div class="mt-8 rounded-lg border border-emerald-100 bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-semibold text-zinc-900">Operasi Hari Ini</p>
                            <span class="rounded-md bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-800">Live</span>
                        </div>
                        <dl class="mt-4 grid gap-3 text-sm">
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-zinc-500">Bahan aktif</dt>
                                <dd class="font-semibold">{{ $ingredients->count() ?? 0 }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-zinc-500">Stok menipis</dt>
                                <dd class="font-semibold text-amber-700">{{ $lowStockIngredients->count() ?? 0 }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-zinc-500">Total stok</dt>
                                <dd class="font-semibold">{{ number_format($stockTotal, 2, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-auto rounded-lg bg-emerald-950 p-4 text-white shadow-sm">
                        <p class="text-sm font-semibold">UMKM Kuliner</p>
                        <p class="mt-2 text-xs leading-5 text-zinc-400">Pantau bahan baku, pemakaian, dan laba harian dari dashboard sederhana yang siap dipakai.</p>
                        <a href="{{ route('home') }}" class="pressable mt-4 inline-flex rounded-md bg-white/10 px-3 py-2 text-xs font-semibold text-emerald-300 hover:bg-white/15 hover:text-emerald-200">Kembali ke Website</a>
                    </div>
                </div>
            </aside>

            <main class="min-w-0">
                <header class="sticky top-0 z-20 border-b border-emerald-900/10 bg-[#fbfcf7]/92 backdrop-blur">
                    <div class="flex items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 lg:hidden">
                            <span class="grid size-10 place-items-center rounded-lg bg-emerald-950 text-sm font-black text-white">DU</span>
                            <span>
                                <span class="block text-base font-semibold leading-tight">DapurUMKM</span>
                                <span class="block text-xs text-zinc-500">F&B inventory</span>
                            </span>
                        </a>

                        <div class="hidden min-w-0 lg:block">
                            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">@yield('eyebrow', 'Dashboard')</p>
                            <h1 class="truncate text-xl font-semibold tracking-normal">@yield('page-title', 'Manajemen stok bahan baku')</h1>
                        </div>

                        <div class="flex items-center gap-2 text-sm">
                            <a href="{{ route('home') }}" class="pressable hidden rounded-lg border border-zinc-200 bg-white px-3 py-2 font-semibold text-zinc-700 shadow-sm hover:bg-zinc-50 lg:inline-flex">Kembali ke Website</a>
                            <span class="hidden rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2 font-medium text-zinc-700 sm:inline-flex">{{ now()->translatedFormat('d F Y') }}</span>
                            <a href="{{ route('inventory.input') }}" class="pressable rounded-lg bg-emerald-700 px-3 py-2 font-semibold text-white shadow-sm hover:bg-emerald-800 sm:px-4">Input Harian</a>
                        </div>
                    </div>
                </header>

                <div class="mx-auto flex max-w-[1440px] flex-col gap-5 px-4 py-5 sm:px-6 lg:px-8">
                    @if (session('status'))
                        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 shadow-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 shadow-sm">
                            <p class="font-semibold">Ada data yang perlu diperbaiki.</p>
                            <ul class="mt-2 list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-zinc-200 bg-white/95 px-2 py-2 shadow-[0_-8px_30px_rgba(24,24,27,0.08)] backdrop-blur lg:hidden">
                <div class="grid grid-cols-6 gap-1 text-center text-[11px] font-semibold text-zinc-600">
                    <a href="{{ route('home') }}" class="pressable rounded-lg px-1 py-2 hover:bg-zinc-100">Website</a>
                    @foreach ($navigation as $item)
                        <a href="{{ route($item['route']) }}" @class([
                            'pressable rounded-lg px-1 py-2',
                            'bg-zinc-950 text-white' => request()->routeIs($item['match']),
                            'hover:bg-zinc-100' => ! request()->routeIs($item['match']),
                        ])>{{ $item['label'] }}</a>
                    @endforeach
                </div>
            </nav>
        </div>
    </body>
</html>
