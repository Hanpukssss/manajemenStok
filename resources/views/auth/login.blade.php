<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - DapurUMKM</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite('resources/js/app.js')
        @endif
    </head>
    <body class="min-h-screen bg-[#f7f5ef] text-zinc-950 antialiased">
        <main class="grid min-h-screen lg:grid-cols-[1fr_0.9fr]">
            <section class="relative hidden overflow-hidden bg-zinc-950 text-white lg:block">
                <img
                    src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1400&q=80"
                    alt="Persiapan bahan makanan di dapur"
                    class="absolute inset-0 h-full w-full object-cover opacity-45"
                >
                <div class="absolute inset-0 bg-zinc-950/50"></div>
                <div class="relative flex h-full flex-col justify-end p-10">
                    <p class="w-fit rounded-lg bg-emerald-400 px-3 py-1.5 text-sm font-bold text-zinc-950">DapurUMKM</p>
                    <h1 class="mt-5 max-w-2xl text-5xl font-semibold tracking-normal">Masuk ke sistem pengelolaan stok bahan baku.</h1>
                    <p class="mt-5 max-w-xl text-sm leading-7 text-zinc-300">Masuk untuk mengelola dashboard, stok bahan, transaksi, laporan, dan input data harian secara aman.</p>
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
                            <h2 class="text-2xl font-semibold tracking-normal">Login akun</h2>
                            <p class="mt-2 text-sm text-zinc-600">Masukkan email dan password yang terdaftar untuk melanjutkan.</p>
                        </div>

                        @if ($errors->any())
                            <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.store') }}" class="mt-6 grid gap-4">
                            @csrf
                            <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                                Email
                                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@usaha.com" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                            </label>

                            <label class="grid gap-1.5 text-sm font-semibold text-zinc-700">
                                Password
                                <input type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-950 outline-none transition focus:border-emerald-600 focus:ring-3 focus:ring-emerald-100">
                            </label>

                            <label class="flex items-center gap-2 text-sm text-zinc-600">
                                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-zinc-300 text-emerald-700">
                                Ingat saya
                            </label>

                            <button class="pressable rounded-lg bg-emerald-700 px-4 py-3 font-semibold text-white shadow-sm hover:bg-emerald-800">Login</button>
                        </form>

                        <p class="mt-5 text-center text-sm text-zinc-600">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Daftar sekarang</a>
                        </p>
                    </div>

                    <a href="{{ route('home') }}" class="pressable mt-5 inline-flex rounded-lg border border-zinc-300 bg-white px-4 py-2 text-sm font-semibold text-zinc-800 hover:bg-zinc-50">Kembali ke website utama</a>
                </div>
            </section>
        </main>
    </body>
</html>
