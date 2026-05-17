@php
    use Illuminate\Support\Number;

    $money = fn (int|float $amount): string => Number::currency($amount, 'IDR', 'id');
@endphp

@extends('layouts.inventory')

@section('title', 'Stok Bahan')
@section('eyebrow', 'Inventori')
@section('page-title', 'Stok Bahan Baku')

@section('content')
    <section class="@container rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-zinc-200 px-4 py-4 sm:px-5 @md:flex-row @md:items-center @md:justify-between">
            <div>
                <h2 class="text-lg font-semibold">Inventori bahan</h2>
                <p class="mt-1 text-sm text-zinc-500">{{ $ingredients->count() }} bahan tersimpan di database.</p>
            </div>
            <a href="{{ route('inventory.input') }}" class="w-fit rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Tambah Bahan</a>
        </div>

        <div class="grid gap-3 p-4 sm:p-5 @3xl:hidden">
            @forelse ($ingredients as $ingredient)
                <article class="rounded-lg border border-zinc-200 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-emerald-100 text-sm font-bold text-emerald-800">{{ str($ingredient->name)->substr(0, 2)->upper() }}</span>
                            <div class="min-w-0">
                                <p class="truncate font-semibold">{{ $ingredient->name }}</p>
                                <p class="text-xs text-zinc-500">Harga {{ $money($ingredient->unit_cost) }} / {{ $ingredient->unit }}</p>
                            </div>
                        </div>
                        <span @class([
                            'shrink-0 rounded-md px-2 py-1 text-xs font-semibold',
                            'bg-amber-100 text-amber-900' => $ingredient->hasLowStock(),
                            'bg-emerald-100 text-emerald-900' => ! $ingredient->hasLowStock(),
                        ])>{{ $ingredient->hasLowStock() ? 'Menipis' : 'Aman' }}</span>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                        <div class="rounded-md bg-zinc-50 px-3 py-2">
                            <p class="text-xs text-zinc-500">Stok</p>
                            <p class="font-semibold">{{ number_format((float) $ingredient->current_stock, 2, ',', '.') }} {{ $ingredient->unit }}</p>
                        </div>
                        <div class="rounded-md bg-zinc-50 px-3 py-2">
                            <p class="text-xs text-zinc-500">Minimum</p>
                            <p class="font-semibold">{{ number_format((float) $ingredient->minimum_stock, 2, ',', '.') }} {{ $ingredient->unit }}</p>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-zinc-300 p-8 text-center">
                    <p class="font-semibold text-zinc-800">Belum ada bahan baku.</p>
                    <p class="mt-1 text-sm text-zinc-500">Tambahkan bahan pertama dari halaman Input Data.</p>
                </div>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto @3xl:block">
            <table class="w-full min-w-3xl text-left text-sm">
                <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Bahan</th>
                        <th class="px-5 py-3 font-semibold">Stok tersedia</th>
                        <th class="px-5 py-3 font-semibold">Batas minimum</th>
                        <th class="px-5 py-3 font-semibold">Harga satuan</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($ingredients as $ingredient)
                        <tr class="hover:bg-zinc-50">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-10 place-items-center rounded-lg bg-emerald-100 text-sm font-bold text-emerald-800">{{ str($ingredient->name)->substr(0, 2)->upper() }}</span>
                                    <div>
                                        <p class="font-semibold text-zinc-950">{{ $ingredient->name }}</p>
                                        <p class="text-xs text-zinc-500">Satuan {{ $ingredient->unit }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-medium">{{ number_format((float) $ingredient->current_stock, 2, ',', '.') }} {{ $ingredient->unit }}</td>
                            <td class="px-5 py-4 text-zinc-600">{{ number_format((float) $ingredient->minimum_stock, 2, ',', '.') }} {{ $ingredient->unit }}</td>
                            <td class="px-5 py-4 text-zinc-600">{{ $money($ingredient->unit_cost) }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'rounded-md px-2.5 py-1.5 text-xs font-semibold',
                                    'bg-amber-100 text-amber-900' => $ingredient->hasLowStock(),
                                    'bg-emerald-100 text-emerald-900' => ! $ingredient->hasLowStock(),
                                ])>{{ $ingredient->hasLowStock() ? 'Stok menipis' : 'Aman' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="font-semibold text-zinc-800">Belum ada bahan baku.</p>
                                <p class="mt-1 text-sm text-zinc-500">Tambahkan bahan pertama dari halaman Input Data.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
