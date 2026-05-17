@extends('layouts.marketing')

@section('title', 'Solusi')

@section('content')
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl animate-fade-up">
                <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Solusi DapurUMKM</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-normal sm:text-5xl">Alur kerja yang membantu stok, omset, dan biaya bahan tetap terkendali.</h1>
                <p class="mt-5 text-base leading-8 text-zinc-600">DapurUMKM dirancang untuk usaha kuliner kecil yang membutuhkan pencatatan praktis, cepat dipahami, dan mudah dipakai setiap hari.</p>
            </div>

            <div class="mt-10 grid gap-5 lg:grid-cols-3">
                <article class="pressable rounded-lg border border-emerald-100 bg-[#f8faf8] p-6">
                    <p class="text-sm font-semibold text-emerald-700">Untuk pemilik</p>
                    <h2 class="mt-3 text-xl font-semibold">Pantau kondisi usaha harian</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Pemilik melihat stok menipis, omset, dan profit dari ringkasan yang mudah dibaca.</p>
                </article>
                <article class="pressable rounded-lg border border-emerald-100 bg-[#f8faf8] p-6">
                    <p class="text-sm font-semibold text-emerald-700">Untuk operasional</p>
                    <h2 class="mt-3 text-xl font-semibold">Catatan bahan lebih tertib</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Bahan masuk dan bahan terpakai tercatat sesuai aktivitas belanja dan produksi harian.</p>
                </article>
                <article class="pressable rounded-lg border border-emerald-100 bg-[#f8faf8] p-6">
                    <p class="text-sm font-semibold text-emerald-700">Untuk belanja</p>
                    <h2 class="mt-3 text-xl font-semibold">Prioritas restock jelas</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Batas minimum membantu pemilik menentukan bahan yang perlu dibeli lebih dulu.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80" alt="Persiapan bahan makanan di dapur" class="h-full min-h-80 rounded-lg object-cover shadow-sm">
            <div class="grid content-center gap-4">
                <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Dampak operasional</p>
                <h2 class="text-3xl font-semibold tracking-normal">Catatan lebih mudah ditemukan, keputusan belanja lebih cepat diambil.</h2>
                <p class="text-sm leading-7 text-zinc-600">Dengan pencatatan digital, pemilik usaha dapat melihat pemakaian bahan, mengurangi risiko kehabisan stok, dan menjaga keputusan belanja tetap berdasarkan data.</p>
                <a href="{{ route('marketing.features') }}" class="pressable mt-2 w-fit rounded-lg bg-emerald-700 px-5 py-3 font-semibold text-white hover:bg-emerald-800">Lihat Fitur</a>
            </div>
        </div>
    </section>
@endsection
