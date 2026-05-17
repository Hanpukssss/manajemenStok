@php
    use Illuminate\Support\Number;

    $money = fn (int|float $amount): string => Number::currency($amount, 'IDR', 'id');
@endphp

@extends('layouts.inventory')

@section('title', 'Transaksi Stok')
@section('eyebrow', 'Transaksi')
@section('page-title', 'Riwayat Transaksi Stok')

@section('content')
    <section class="rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-zinc-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div>
                <h2 class="text-lg font-semibold">Transaksi stok</h2>
                <p class="mt-1 text-sm text-zinc-500">Catatan stok masuk dan bahan yang dipakai.</p>
            </div>
            <a href="{{ route('inventory.input') }}" class="w-fit rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Catat Stok</a>
        </div>

        <div class="grid gap-3 p-4 sm:p-5">
            @forelse ($allMovements as $movement)
                <article class="flex gap-3 rounded-lg border border-zinc-200 p-4">
                    <span @class([
                        'mt-1 size-2.5 rounded-full',
                        'bg-emerald-500' => $movement->type === 'in',
                        'bg-red-500' => $movement->type !== 'in',
                    ])></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-semibold">{{ $movement->ingredient->name }}</p>
                                <p class="mt-1 text-sm text-zinc-500">{{ $movement->movement_date->format('d M Y') }} &middot; {{ number_format((float) $movement->quantity, 2, ',', '.') }} {{ $movement->ingredient->unit }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span @class([
                                    'rounded-md px-2 py-1 text-xs font-semibold',
                                    'bg-emerald-100 text-emerald-900' => $movement->type === 'in',
                                    'bg-red-100 text-red-900' => $movement->type !== 'in',
                                ])>{{ $movement->type === 'in' ? 'Masuk' : 'Dipakai' }}</span>
                                <span class="text-sm font-semibold text-zinc-800">{{ $money($movement->total_cost) }}</span>
                            </div>
                        </div>
                        @if ($movement->note)
                            <p class="mt-3 rounded-md bg-zinc-50 px-3 py-2 text-sm text-zinc-600">{{ $movement->note }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-zinc-300 p-8 text-center">
                    <p class="font-semibold text-zinc-800">Belum ada transaksi stok.</p>
                    <p class="mt-1 text-sm text-zinc-500">Catat stok masuk atau bahan dipakai dari halaman Input Data.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
