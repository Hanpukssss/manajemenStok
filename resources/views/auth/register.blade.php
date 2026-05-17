<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Daftar - DapurUMKM</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite('resources/js/app.js')
        @endif
    </head>
    <body class="min-h-screen bg-[#f7f5ef] text-zinc-950 antialiased">
        <main class="grid min-h-screen lg:grid-cols-[0.9fr_1fr]">
            <section class="relative hidden overflow-hidden bg-zinc-950 text-white lg:block">
                <img
                    src="https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=1400&q=80"
                    alt="Pemilik usaha kuliner menyiapkan bahan baku"
                    class="absolute inset-0 h-full w-full object-cover opacity-45"
                >
                <div class="absolute inset-0 bg-zinc-950/50"></div>
                <div class="relative flex h-full flex-col justify-end p-10">
                    <p class="w-fit rounded-lg bg-emerald-400 px-3 py-1.5 text-sm font-bold text-zinc-950">DapurUMKM</p>
                    <h1 class="mt-5 max-w-2xl text-5xl font-semibold tracking-normal">Buat akun untuk mulai memakai sistem stok kuliner.</h1>
                    <p class="mt-5 max-w-xl text-sm leading-7 text-zinc-300">User biasa dapat memiliki akun sendiri. Akses dashboard pengelolaan tetap khusus untuk admin.</p>
                </div>
            </section>

            <section class="flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
                <div class="w-full max-w-md animate-fade-up">
                    <a href="{{ route('home') }}" class="pressable inline-flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-lg bg-zinc-950 text-base font-black text-white">DU</span>
                        <span>
                            <span class="block text-lg font-semibold leading-tight">DapurUMKM</span>
                            <span class="block text-xs font-medium text-zinc-500">Food & Beverage Stock System</span>
                        </span>
                    </a>

                    <div class="mt-8 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                        <div>
                            <h2 class="text-2xl font-semibold tracking-normal">Daftar akun</h2>
                            <p class="mt-2 text-sm text-zinc-600">Masukkan nama, email, dan password untuk membuat akun user.</p>
                        </div>

                        @if ($errors->any())
                            <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.store') }}" class="mt-6 grid gap-4">
                            @csrf
                            <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                                Nama
                                <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Nama pemilik atau usaha" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                            </label>

                            <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                                Email
                                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@usaha.com" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                            </label>

                            <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                                Password
                                <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                            </label>

                            <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                                Konfirmasi password
                                <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                            </label>

                            <button class="pressable rounded-lg bg-emerald-700 px-4 py-3 font-semibold text-white shadow-sm hover:bg-emerald-800">Daftar</button>
                        </form>

                        <p class="mt-5 text-center text-sm text-zinc-600">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Login</a>
                        </p>
                    </div>

                    <a href="{{ route('home') }}" class="pressable mt-5 inline-flex rounded-lg border border-zinc-300 bg-white px-4 py-2 text-sm font-semibold text-zinc-800 hover:bg-zinc-50">Kembali ke website utama</a>
                </div>
            </section>
        </main>
    </body>
</html>
