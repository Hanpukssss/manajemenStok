@php
    use Illuminate\Support\Number;

    $money = fn (int|float $amount): string => Number::currency($amount, 'IDR', 'id');
@endphp

@extends('layouts.inventory')

@section('title', 'Laporan')
@section('eyebrow', 'Laporan')
@section('page-title', 'Laporan Untung Rugi')

@section('content')
    <section class="grid gap-5 xl:grid-cols-[1fr_360px]">
        <div class="rounded-lg border border-zinc-200 bg-white shadow-sm">
            <div class="border-b border-zinc-200 px-4 py-4 sm:px-5">
                <h2 class="text-lg font-semibold">Laporan 7 hari terakhir</h2>
                <p class="mt-1 text-sm text-zinc-500">Profit dihitung dari omset dikurangi biaya bahan terpakai.</p>
            </div>

            <div class="grid gap-3 p-4 sm:p-5">
                @forelse ($dailyReports as $report)
                    <article class="rounded-lg border border-zinc-200 p-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-semibold">{{ $report['date']->format('d M Y') }}</p>
                                <p class="mt-1 text-sm text-zinc-500">Omset {{ $money($report['revenue']) }} &middot; Bahan {{ $money($report['ingredient_cost']) }}</p>
                            </div>
                            <p @class([
                                'text-xl font-semibold',
                                'text-emerald-700' => $report['profit'] >= 0,
                                'text-red-700' => $report['profit'] < 0,
                            ])>{{ $money($report['profit']) }}</p>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-dashed border-zinc-300 p-8 text-center">
                        <p class="font-semibold text-zinc-800">Belum ada laporan.</p>
                        <p class="mt-1 text-sm text-zinc-500">Input omset harian untuk mulai melihat laporan.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm xl:sticky xl:top-20 xl:self-start">
            <p class="text-sm font-semibold text-zinc-500">Profit hari ini</p>
            <p @class([
                'mt-2 text-3xl font-black',
                'text-emerald-700' => $todayProfit >= 0,
                'text-red-700' => $todayProfit < 0,
            ])>{{ $money($todayProfit) }}</p>
            <dl class="mt-5 grid gap-3 text-sm">
                <div class="flex items-center justify-between gap-3 rounded-md bg-zinc-50 px-3 py-2">
                    <dt class="text-zinc-500">Omset</dt>
                    <dd class="font-semibold">{{ $money($todayRevenue?->amount ?? 0) }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-md bg-zinc-50 px-3 py-2">
                    <dt class="text-zinc-500">Biaya bahan</dt>
                    <dd class="font-semibold">{{ $money($todayIngredientCost) }}</dd>
                </div>
            </dl>
            <a href="{{ route('inventory.input') }}" class="mt-5 block rounded-lg bg-zinc-950 px-4 py-2.5 text-center font-semibold text-white hover:bg-zinc-800">Input Omset</a>
        </aside>
    </section>
@endsection
