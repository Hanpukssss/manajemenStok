@extends('layouts.marketing')

@section('title', 'Beranda')

@section('content')
    <section class="relative overflow-hidden bg-emerald-950 text-white">
        <img
            src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1800&q=80"
            alt="Dapur usaha kuliner yang sedang menyiapkan pesanan"
            class="absolute inset-0 h-full w-full object-cover opacity-45"
        >
        <div class="absolute inset-0 bg-emerald-950/60"></div>

        <div class="relative mx-auto grid min-h-[640px] max-w-7xl items-end gap-8 px-4 py-16 sm:px-6 lg:grid-cols-[1.08fr_0.92fr] lg:px-8">
            <div class="animate-fade-up pb-8">
                <p class="w-fit rounded-lg bg-emerald-300 px-3 py-1.5 text-sm font-bold text-emerald-950">Sistem stok bahan baku untuk UMKM kuliner</p>
                <h1 class="mt-5 max-w-3xl text-4xl font-semibold tracking-normal sm:text-5xl lg:text-6xl">Kelola stok, omset, dan laba harian dalam satu sistem.</h1>
                <p class="mt-5 max-w-2xl text-base leading-8 text-emerald-50/85">DapurUMKM membantu pemilik warkop, angkringan, kedai minuman, katering kecil, dan dapur rumahan mencatat bahan masuk, bahan terpakai, pendapatan harian, serta stok yang perlu dibeli kembali.</p>
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="pressable rounded-lg bg-emerald-500 px-5 py-3 text-center font-semibold text-zinc-950 hover:bg-emerald-400">Daftar Akun</a>
                    <a href="{{ route('marketing.features') }}" class="pressable rounded-lg border border-white/30 bg-white/10 px-5 py-3 text-center font-semibold text-white hover:bg-white/15">Lihat Fitur</a>
                </div>
            </div>

            <div class="animate-fade-up mb-8 rounded-lg border border-white/15 bg-white/12 p-5 backdrop-blur">
                <p class="text-sm font-semibold text-emerald-200">Kebutuhan operasional</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-3 lg:grid-cols-1 xl:grid-cols-3">
                    <div class="rounded-lg bg-white p-4 text-zinc-950">
                        <p class="text-2xl font-black">Stok</p>
                        <p class="mt-1 text-sm text-zinc-600">Sisa bahan dan batas minimum</p>
                    </div>
                    <div class="rounded-lg bg-white p-4 text-zinc-950">
                        <p class="text-2xl font-black">Omset</p>
                        <p class="mt-1 text-sm text-zinc-600">Pendapatan harian usaha</p>
                    </div>
                    <div class="rounded-lg bg-white p-4 text-zinc-950">
                        <p class="text-2xl font-black">Laba</p>
                        <p class="mt-1 text-sm text-zinc-600">Profit dari omset dan biaya bahan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-emerald-900/10 bg-white py-16">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Masalah yang diselesaikan</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-normal sm:text-4xl">Pencatatan bahan menjadi lebih rapi dan mudah dicek.</h2>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <article class="pressable rounded-lg border border-emerald-100 bg-[#f8faf8] p-5">
                    <h3 class="font-semibold">Stok tidak jelas</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Pemilik bisa melihat stok bahan baku dan batas minimum dalam satu dashboard.</p>
                </article>
                <article class="pressable rounded-lg border border-emerald-100 bg-[#f8faf8] p-5">
                    <h3 class="font-semibold">Catatan tercecer</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Pemakaian harian dan stok masuk tercatat digital dengan riwayat transaksi.</p>
                </article>
                <article class="pressable rounded-lg border border-emerald-100 bg-[#f8faf8] p-5">
                    <h3 class="font-semibold">Profit sulit dipantau</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Omset dikurangi biaya bahan terpakai untuk melihat untung rugi harian.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="stok-live" data-stock-endpoint="{{ route('marketing.stock-snapshot') }}" class="border-b border-emerald-900/10 bg-[#f4f7f2] py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Kondisi stok</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-normal sm:text-4xl">Informasi bahan baku yang tersedia saat ini.</h2>
                    <p class="mt-4 max-w-2xl text-sm leading-6 text-zinc-600">Pantau nama bahan, sisa stok, harga per satuan, nilai persediaan, dan status aman atau perlu restock.</p>
                </div>
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900">
                    Diperbarui: <span data-stock-updated>baru saja</span>
                </div>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-zinc-500">Total bahan</p>
                    <p class="mt-2 text-3xl font-black text-zinc-950"><span data-stock-total-items>{{ $stockSummary['total_items'] }}</span></p>
                </div>
                <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-zinc-500">Stok menipis</p>
                    <p class="mt-2 text-3xl font-black text-red-700"><span data-stock-low-items>{{ $stockSummary['low_stock_items'] }}</span></p>
                </div>
                <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-zinc-500">Nilai persediaan</p>
                    <p class="mt-2 text-3xl font-black text-zinc-950"><span data-stock-value>Rp {{ number_format($stockSummary['inventory_value'], 0, ',', '.') }}</span></p>
                </div>
            </div>

            <div data-stock-list class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($stockSnapshot as $ingredient)
                    <article class="pressable rounded-lg border bg-white p-5 shadow-sm ring-1 ring-zinc-200 {{ $ingredient['is_low_stock'] ? 'border-red-200' : 'border-zinc-200' }}" data-stock-card>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-zinc-950">{{ $ingredient['name'] }}</h3>
                                <p class="mt-1 text-sm text-zinc-500">Minimum {{ number_format($ingredient['minimum_stock'], 2, ',', '.') }} {{ $ingredient['unit'] }}</p>
                            </div>
                            <span class="rounded-lg px-3 py-1 text-xs font-bold {{ $ingredient['is_low_stock'] ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800' }}">{{ $ingredient['status'] }}</span>
                        </div>
                        <div class="mt-5 flex items-end justify-between gap-4 border-b border-zinc-100 pb-4">
                            <p>
                                <span class="block text-3xl font-black text-zinc-950">{{ number_format($ingredient['current_stock'], 2, ',', '.') }}</span>
                                <span class="text-sm font-semibold text-zinc-500">{{ $ingredient['unit'] }} tersedia</span>
                            </p>
                            <p class="text-right text-xs font-medium text-zinc-500">{{ $ingredient['updated_at'] ?? 'Belum diperbarui' }}</p>
                        </div>
                        <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="font-semibold text-zinc-500">Harga satuan</dt>
                                <dd class="mt-1 font-bold text-zinc-950">Rp {{ number_format($ingredient['unit_cost'], 0, ',', '.') }} / {{ $ingredient['unit'] }}</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-zinc-500">Nilai stok</dt>
                                <dd class="mt-1 font-bold text-zinc-950">Rp {{ number_format($ingredient['stock_value'], 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </article>
                @empty
                    <div class="rounded-lg border border-dashed border-zinc-300 bg-white p-6 text-sm text-zinc-600 md:col-span-2 xl:col-span-3">
                        Belum ada data stok. Data bahan baku akan tampil setelah pengelola menambahkan stok.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Nilai untuk usaha</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-normal sm:text-4xl">Data operasional yang membantu pemilik mengambil keputusan.</h2>
                </div>
                <a href="{{ route('marketing.solutions') }}" class="pressable w-fit rounded-lg bg-zinc-950 px-5 py-3 font-semibold text-white hover:bg-zinc-800">Pelajari Solusi</a>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-zinc-200">
                    <p class="text-sm font-semibold text-emerald-700">Efisiensi</p>
                    <h3 class="mt-3 text-lg font-semibold">Catatan harian lebih cepat</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Pencatatan stok dan omset lebih cepat melalui form yang sederhana.</p>
                </article>
                <article class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-zinc-200">
                    <p class="text-sm font-semibold text-emerald-700">Kontrol</p>
                    <h3 class="mt-3 text-lg font-semibold">Bahan kritis terlihat</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Stok menipis muncul sebagai prioritas belanja berikutnya.</p>
                </article>
                <article class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-zinc-200">
                    <p class="text-sm font-semibold text-emerald-700">Profit</p>
                    <h3 class="mt-3 text-lg font-semibold">Laba harian terbaca</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Pemilik melihat gambaran untung rugi dari omset dan biaya bahan.</p>
                </article>
                <article class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-zinc-200">
                    <p class="text-sm font-semibold text-emerald-700">Rapi</p>
                    <h3 class="mt-3 text-lg font-semibold">Riwayat transaksi jelas</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Setiap stok masuk dan bahan dipakai tersimpan sebagai data historis.</p>
                </article>
            </div>
        </div>
    </section>
@endsection
