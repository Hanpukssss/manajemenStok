@extends('layouts.marketing')

@section('title', 'Fitur')

@section('content')
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl animate-fade-up">
                <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Fitur utama</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-normal sm:text-5xl">Fitur yang fokus pada operasional UMKM kuliner.</h1>
                <p class="mt-5 text-base leading-8 text-zinc-600">Setiap fitur dibuat untuk membantu pemilik mencatat bahan baku, memantau pendapatan, dan melihat kondisi usaha harian.</p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['title' => 'Master bahan baku', 'body' => 'Tambah nama bahan, satuan, harga satuan, stok awal, dan batas minimum.'],
                    ['title' => 'Transaksi stok', 'body' => 'Catat stok masuk dari belanja dan pemakaian bahan untuk produksi harian.'],
                    ['title' => 'Omset harian', 'body' => 'Input pendapatan harian agar sistem menghitung hasil usaha lebih cepat.'],
                    ['title' => 'Peringatan stok', 'body' => 'Bahan yang menyentuh batas minimum tampil sebagai alert di dashboard.'],
                    ['title' => 'Laporan profit', 'body' => 'Lihat omset, biaya bahan, dan untung rugi tujuh hari terakhir.'],
                    ['title' => 'Riwayat aktivitas', 'body' => 'Pantau kapan stok masuk dan kapan bahan dipakai oleh operasional.'],
                    ['title' => 'Dashboard adaptif', 'body' => 'Tampilan tetap rapi saat dibuka dari laptop, tablet, atau HP.'],
                    ['title' => 'Penyimpanan data', 'body' => 'Data bahan, transaksi stok, omset, dan laporan tersimpan dalam database.'],
                ] as $feature)
                    <article class="pressable rounded-lg bg-white p-6 shadow-sm ring-1 ring-emerald-100">
                        <h2 class="text-lg font-semibold">{{ $feature['title'] }}</h2>
                        <p class="mt-3 text-sm leading-6 text-zinc-600">{{ $feature['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
