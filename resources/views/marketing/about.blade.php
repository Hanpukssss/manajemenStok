@extends('layouts.marketing')

@section('title', 'Tentang')

@section('content')
    <section class="bg-emerald-950 py-16 text-white sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
            <div class="animate-fade-up">
                <p class="text-sm font-bold uppercase tracking-wide text-emerald-300">Tentang produk</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-normal sm:text-5xl">DapurUMKM hadir untuk usaha kuliner yang ingin mengelola stok dengan lebih tertib.</h1>
            </div>
            <div class="grid gap-4 text-sm leading-7 text-emerald-50/80">
                <p>Banyak UMKM kuliner masih mencatat stok secara manual. Cara ini cepat di awal, tetapi sulit ketika bahan makin banyak, transaksi makin sering, dan pemilik perlu tahu apakah usaha sedang untung atau rugi.</p>
                <p>DapurUMKM membantu memindahkan pencatatan bahan, omset, dan pemakaian harian ke sistem digital yang sederhana. Fokusnya adalah efisiensi waktu, kejelasan stok, dan gambaran profit harian.</p>
                <p>Target pengguna mencakup warkop, angkringan, kedai minuman, katering kecil, dapur rumahan, dan usaha makanan yang butuh kontrol bahan baku tanpa sistem besar yang mahal.</p>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 md:grid-cols-3 lg:px-8">
            <article class="rounded-lg border border-emerald-100 bg-white p-6">
                <p class="text-sm font-semibold text-emerald-700">Misi</p>
                <h2 class="mt-3 text-xl font-semibold">Membantu UMKM lebih rapi</h2>
                <p class="mt-3 text-sm leading-6 text-zinc-600">Membuat pengelolaan bahan baku harian terasa ringan dan mudah dilakukan.</p>
            </article>
            <article class="rounded-lg border border-emerald-100 bg-white p-6">
                <p class="text-sm font-semibold text-emerald-700">Pendekatan</p>
                <h2 class="mt-3 text-xl font-semibold">Mulai dari kebiasaan nyata</h2>
                <p class="mt-3 text-sm leading-6 text-zinc-600">Alur sistem mengikuti aktivitas belanja bahan, produksi, dan pencatatan omset.</p>
            </article>
            <article class="rounded-lg border border-emerald-100 bg-white p-6">
                <p class="text-sm font-semibold text-emerald-700">Tujuan</p>
                <h2 class="mt-3 text-xl font-semibold">Efisiensi waktu dan tenaga</h2>
                <p class="mt-3 text-sm leading-6 text-zinc-600">Membantu pemilik usaha melihat kondisi operasional tanpa menghitung manual terus-menerus.</p>
            </article>
        </div>
    </section>
@endsection
