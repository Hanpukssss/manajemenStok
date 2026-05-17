@php
    use Illuminate\Support\Number;

    $money = fn (int|float $amount): string => Number::currency($amount, 'IDR', 'id');
    $stockTotal = $ingredients->sum(fn ($ingredient): float => (float) $ingredient->current_stock);
    $profitIsPositive = $todayProfit >= 0;
@endphp

@extends('layouts.inventory')

@section('title', 'Dashboard')
@section('eyebrow', 'Dashboard')
@section('page-title', 'Ringkasan Operasional')

@section('content')
    <section class="overflow-hidden rounded-lg border border-emerald-900/10 bg-emerald-950 text-white shadow-sm">
        <div class="grid gap-0 xl:grid-cols-[1.1fr_0.9fr]">
            <div class="p-5 sm:p-6 lg:p-7">
                <p class="text-sm font-semibold text-emerald-300">Ringkasan hari ini</p>
                <div class="mt-3 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h2 class="max-w-2xl text-2xl font-semibold tracking-normal sm:text-3xl">Pantau stok, pemakaian bahan, dan profit harian dari satu dashboard.</h2>
                        <p class="mt-3 max-w-2xl text-sm leading-6 text-emerald-50/75">Angka di bawah berasal dari input omset, transaksi stok, dan master bahan baku.</p>
                    </div>
                    <div @class([
                        'w-fit rounded-lg px-4 py-3',
                        'bg-emerald-400 text-zinc-950' => $profitIsPositive,
                        'bg-red-400 text-zinc-950' => ! $profitIsPositive,
                    ])>
                        <p class="text-xs font-semibold uppercase tracking-wide">{{ $profitIsPositive ? 'Profit hari ini' : 'Rugi hari ini' }}</p>
                        <p class="mt-1 text-2xl font-black">{{ $money($todayProfit) }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 border-t border-white/10 bg-white/5 sm:grid-cols-4 xl:grid-cols-2 xl:border-l xl:border-t-0">
                <div class="border-r border-white/10 p-4 sm:p-5">
                    <p class="text-xs font-medium text-emerald-50/65">Omset hari ini</p>
                    <p class="mt-2 text-lg font-semibold sm:text-xl">{{ $money($todayRevenue?->amount ?? 0) }}</p>
                </div>
                <div class="border-r border-white/10 p-4 sm:p-5 xl:border-r-0">
                    <p class="text-xs font-medium text-emerald-50/65">Biaya bahan terpakai</p>
                    <p class="mt-2 text-lg font-semibold sm:text-xl">{{ $money($todayIngredientCost) }}</p>
                </div>
                <div class="border-r border-white/10 p-4 sm:p-5">
                    <p class="text-xs font-medium text-emerald-50/65">Total stok tersedia</p>
                    <p class="mt-2 text-lg font-semibold sm:text-xl">{{ number_format($stockTotal, 2, ',', '.') }}</p>
                </div>
                <div class="p-4 sm:p-5">
                    <p class="text-xs font-medium text-emerald-50/65">Bahan stok menipis</p>
                    <p class="mt-2 text-lg font-semibold sm:text-xl">{{ $lowStockIngredients->count() }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-3">
        <a href="{{ route('inventory.input') }}" class="pressable rounded-lg border border-emerald-100 bg-white p-5 shadow-sm hover:border-emerald-200">
            <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Input utama</p>
            <h2 class="mt-2 text-lg font-semibold">Catat omset dan stok</h2>
            <p class="mt-2 text-sm leading-6 text-zinc-600">Gunakan untuk omset harian, stok masuk, dan bahan yang dipakai.</p>
        </a>
        <a href="{{ route('inventory.ingredients') }}" class="pressable rounded-lg border border-zinc-200 bg-white p-5 shadow-sm hover:border-emerald-200">
            <p class="text-sm font-bold uppercase tracking-wide text-zinc-500">Inventori</p>
            <h2 class="mt-2 text-lg font-semibold">Lihat daftar bahan</h2>
            <p class="mt-2 text-sm leading-6 text-zinc-600">Cek stok tersisa, harga satuan, dan batas minimum bahan.</p>
        </a>
        <a href="{{ route('inventory.reports') }}" class="pressable rounded-lg border border-zinc-200 bg-white p-5 shadow-sm hover:border-emerald-200">
            <p class="text-sm font-bold uppercase tracking-wide text-zinc-500">Laporan</p>
            <h2 class="mt-2 text-lg font-semibold">Pantau profit</h2>
            <p class="mt-2 text-sm leading-6 text-zinc-600">Profit dihitung dari omset dikurangi biaya bahan terpakai.</p>
        </a>
    </section>

    <section class="grid gap-5 xl:grid-cols-[1fr_380px]">
        <div class="grid gap-5 2xl:grid-cols-2">
            <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">Aktivitas terbaru</h2>
                        <p class="mt-1 text-sm text-zinc-500">Riwayat stok masuk dan bahan dipakai.</p>
                    </div>
                    <a href="{{ route('inventory.movements') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Lihat semua</a>
                </div>

                <div class="mt-5 grid gap-3">
                    @forelse ($recentMovements as $movement)
                        <article class="flex gap-3 rounded-lg border border-zinc-200 p-4">
                            <span @class([
                                'mt-1 size-2.5 rounded-full',
                                'bg-emerald-500' => $movement->type === 'in',
                                'bg-red-500' => $movement->type !== 'in',
                            ])></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="truncate font-semibold">{{ $movement->ingredient->name }}</p>
                                    <span @class([
                                        'shrink-0 rounded-md px-2 py-1 text-xs font-semibold',
                                        'bg-emerald-100 text-emerald-900' => $movement->type === 'in',
                                        'bg-red-100 text-red-900' => $movement->type !== 'in',
                                    ])>{{ $movement->type === 'in' ? 'Masuk' : 'Dipakai' }}</span>
                                </div>
                                <p class="mt-1 text-sm text-zinc-500">{{ $movement->movement_date->format('d M Y') }} &middot; {{ number_format((float) $movement->quantity, 2, ',', '.') }} {{ $movement->ingredient->unit }} &middot; {{ $money($movement->total_cost) }}</p>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-lg bg-zinc-50 p-4 text-sm text-zinc-600">Belum ada catatan stok.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">Laporan 7 hari</h2>
                        <p class="mt-1 text-sm text-zinc-500">Omset, biaya, dan profit.</p>
                    </div>
                    <a href="{{ route('inventory.reports') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Detail</a>
                </div>

                <div class="mt-5 grid gap-3">
                    @forelse ($dailyReports as $report)
                        <article class="rounded-lg border border-zinc-200 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-semibold">{{ $report['date']->format('d M Y') }}</p>
                                <p @class([
                                    'font-semibold',
                                    'text-emerald-700' => $report['profit'] >= 0,
                                    'text-red-700' => $report['profit'] < 0,
                                ])>{{ $money($report['profit']) }}</p>
                            </div>
                            <p class="mt-2 text-sm text-zinc-500">Omset {{ $money($report['revenue']) }} &middot; Bahan {{ $money($report['ingredient_cost']) }}</p>
                        </article>
                    @empty
                        <p class="rounded-lg bg-zinc-50 p-4 text-sm text-zinc-600">Belum ada pendapatan harian yang dicatat.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <aside class="rounded-lg border border-amber-200 bg-amber-50 p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-amber-950">Stok perlu perhatian</h2>
                    <p class="mt-1 text-sm text-amber-800">{{ $lowStockIngredients->count() }} bahan di bawah batas.</p>
                </div>
                <span class="rounded-md bg-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-950">Alert</span>
            </div>

            <div class="mt-4 grid gap-3">
                @forelse ($lowStockIngredients as $ingredient)
                    <article class="rounded-lg border border-amber-200 bg-white/75 p-3">
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-semibold text-amber-950">{{ $ingredient->name }}</p>
                            <span class="text-xs font-semibold text-amber-800">Min {{ number_format((float) $ingredient->minimum_stock, 2, ',', '.') }}</span>
                        </div>
                        <p class="mt-1 text-sm text-amber-800">Sisa {{ number_format((float) $ingredient->current_stock, 2, ',', '.') }} {{ $ingredient->unit }}</p>
                    </article>
                @empty
                    <p class="rounded-lg bg-white/75 p-4 text-sm text-amber-800">Semua stok masih di atas batas minimum.</p>
                @endforelse
            </div>
        </aside>
    </section>
@endsection
