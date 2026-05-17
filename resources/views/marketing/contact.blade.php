@extends('layouts.marketing')

@section('title', 'Kontak')

@section('content')
    <section class="py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
            <div class="animate-fade-up">
                <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Kontak</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-normal sm:text-5xl">Mulai kelola stok bahan baku dengan lebih rapi.</h1>
                <p class="mt-5 text-base leading-8 text-zinc-600">Gunakan DapurUMKM untuk mencatat bahan, stok masuk, bahan terpakai, omset harian, dan laporan profit usaha kuliner.</p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="pressable rounded-lg bg-emerald-700 px-5 py-3 text-center font-semibold text-white hover:bg-emerald-800">Daftar Akun</a>
                    <a href="{{ route('marketing.features') }}" class="pressable rounded-lg border border-zinc-300 bg-white px-5 py-3 text-center font-semibold text-zinc-900 hover:bg-zinc-50">Lihat Fitur</a>
                </div>
            </div>

            <div class="rounded-lg border border-emerald-100 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold">Informasi layanan</h2>
                <div class="mt-5 grid gap-4 text-sm">
                    <div class="rounded-lg bg-[#f8faf8] p-4">
                        <p class="font-semibold text-zinc-900">Nama produk</p>
                        <p class="mt-1 text-zinc-600">DapurUMKM</p>
                    </div>
                    <div class="rounded-lg bg-[#f8faf8] p-4">
                        <p class="font-semibold text-zinc-900">Pengguna utama</p>
                        <p class="mt-1 text-zinc-600">Warkop, angkringan, katering, kedai minuman, dan dapur rumahan.</p>
                    </div>
                    <div class="rounded-lg bg-[#f8faf8] p-4">
                        <p class="font-semibold text-zinc-900">Fitur pengelolaan</p>
                        <p class="mt-1 text-zinc-600">Stok bahan, transaksi stok, omset harian, laporan profit, dan peringatan stok menipis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
