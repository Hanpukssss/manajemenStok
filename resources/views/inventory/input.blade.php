@extends('layouts.inventory')

@section('title', 'Input Data')
@section('eyebrow', 'Input')
@section('page-title', 'Input Data Harian')

@section('content')
    <section class="rounded-lg border border-emerald-100 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid gap-4 lg:grid-cols-[1fr_auto] lg:items-end">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Input operasional</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-normal">Masukkan data yang benar-benar dipakai harian.</h2>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-zinc-600">Gunakan halaman ini untuk mencatat omset, perubahan stok, dan bahan baru. Isi dari atas ke bawah sesuai kebutuhan, tidak harus semua form dipakai setiap hari.</p>
            </div>
            <div class="rounded-lg border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900">
                Tanggal default: {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>
    </section>

    <section class="grid gap-5 xl:grid-cols-3">
        <form method="POST" action="{{ route('daily-revenues.store') }}" class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            @csrf
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-sky-700">Langkah 1</p>
                    <h2 class="mt-1 text-lg font-semibold">Catat omset harian</h2>
                    <p class="mt-1 text-sm text-zinc-500">Untuk menghitung untung rugi dari penjualan hari itu.</p>
                </div>
                <span class="rounded-md bg-sky-100 px-2.5 py-1 text-xs font-semibold text-sky-800">Revenue</span>
            </div>
            <div class="mt-5 grid gap-4">
                <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                    Tanggal omset
                    <input type="date" name="revenue_date" value="{{ old('revenue_date', now()->toDateString()) }}" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                </label>
                <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                    Total omset penjualan
                    <input type="number" name="amount" min="0" value="{{ old('amount') }}" placeholder="Contoh: 500000" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                    <span class="text-xs font-medium text-zinc-500">Isi angka tanpa titik/koma. Contoh Rp 500.000 ditulis 500000.</span>
                </label>
                <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                    Catatan omset
                    <input name="note" value="{{ old('note') }}" placeholder="Opsional, contoh: ramai karena promo" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                </label>
                <button class="pressable rounded-lg bg-zinc-950 px-4 py-2.5 font-semibold text-white shadow-sm hover:bg-zinc-800">Simpan omset</button>
            </div>
        </form>

        <form method="POST" action="{{ route('stock-movements.store') }}" class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            @csrf
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-emerald-700">Langkah 2</p>
                    <h2 class="mt-1 text-lg font-semibold">Catat perubahan stok</h2>
                    <p class="mt-1 text-sm text-zinc-500">Pilih stok masuk saat belanja, atau dipakai saat bahan digunakan.</p>
                </div>
                <span class="rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">Stok</span>
            </div>
            <div class="mt-5 grid gap-4">
                <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                    Bahan yang berubah
                    <select name="ingredient_id" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                        <option value="">Pilih bahan baku</option>
                        @foreach ($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}" @selected(old('ingredient_id') == $ingredient->id)>{{ $ingredient->name }} - stok {{ number_format((float) $ingredient->current_stock, 2, ',', '.') }} {{ $ingredient->unit }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                        Tanggal
                        <input type="date" name="movement_date" value="{{ old('movement_date', now()->toDateString()) }}" class="min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                        Jenis transaksi
                        <select name="type" class="min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                            <option value="out" @selected(old('type') === 'out')>Dipakai / keluar</option>
                            <option value="in" @selected(old('type') === 'in')>Masuk / belanja</option>
                        </select>
                    </label>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                        Jumlah
                        <input type="number" step="0.01" name="quantity" value="{{ old('quantity') }}" placeholder="Contoh: 2.5" class="min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                        Harga satuan
                        <input type="number" name="unit_cost" value="{{ old('unit_cost') }}" placeholder="Opsional" class="min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                    </label>
                </div>
                <p class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-medium leading-5 text-emerald-900">Jika harga satuan dikosongkan, sistem memakai harga bahan yang sudah tersimpan. Harga baru akan memperbarui master bahan saat jenis transaksi adalah masuk.</p>
                <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                    Catatan transaksi
                    <input name="note" value="{{ old('note') }}" placeholder="Opsional, contoh: belanja pasar pagi" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                </label>
                <button class="pressable rounded-lg bg-emerald-700 px-4 py-2.5 font-semibold text-white shadow-sm hover:bg-emerald-800">Simpan stok</button>
            </div>
        </form>

        <form method="POST" action="{{ route('ingredients.store') }}" class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            @csrf
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-zinc-600">Langkah 3</p>
                    <h2 class="mt-1 text-lg font-semibold">Tambah bahan baru</h2>
                    <p class="mt-1 text-sm text-zinc-500">Dipakai jika bahan belum ada di daftar stok.</p>
                </div>
                <span class="rounded-md bg-zinc-100 px-2.5 py-1 text-xs font-semibold text-zinc-700">Master</span>
            </div>
            <div class="mt-5 grid gap-4">
                <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                    Nama bahan baku
                    <input name="name" value="{{ old('name') }}" placeholder="Contoh: Kopi bubuk" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                        Satuan
                        <input name="unit" value="{{ old('unit') }}" placeholder="kg, liter, pcs" class="min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                        Stok awal
                        <input type="number" step="0.01" name="current_stock" value="{{ old('current_stock', 0) }}" placeholder="Contoh: 10" class="min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                    </label>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                        Batas minimum
                        <input type="number" step="0.01" name="minimum_stock" value="{{ old('minimum_stock', 0) }}" placeholder="Contoh: 3" class="min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                        Harga per satuan
                        <input type="number" name="unit_cost" value="{{ old('unit_cost', 0) }}" placeholder="Contoh: 40000" class="min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                    </label>
                </div>
                <p class="rounded-lg bg-zinc-50 px-3 py-2 text-xs font-medium leading-5 text-zinc-600">Batas minimum dipakai untuk memunculkan peringatan stok menipis di dashboard dan website utama.</p>
                <button class="pressable rounded-lg border border-zinc-300 bg-white px-4 py-2.5 font-semibold text-zinc-900 shadow-sm hover:bg-zinc-50">Tambah bahan</button>
            </div>
        </form>
    </section>
@endsection
