<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Kelola transaksi, rekening, target, dan prediksi keuangan dalam satu tempat.">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>FinPredict — Rencanakan Keuangan dengan Lebih Jelas</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-slate-950 font-sans text-slate-900 antialiased selection:bg-indigo-500 selection:text-white">
        <nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:h-20 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="FinPredict, halaman utama">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 17.5 9 12l3.5 3.5L20 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            <path d="M15 7h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight text-slate-950">FinPredict</span>
                </a>

                <div class="hidden items-center gap-8 md:flex">
                    <a href="#fitur" class="text-sm font-semibold text-slate-600 transition hover:text-indigo-600">Fitur</a>
                    <a href="#cara-kerja" class="text-sm font-semibold text-slate-600 transition hover:text-indigo-600">Cara Kerja</a>
                    <a href="#prediksi" class="text-sm font-semibold text-slate-600 transition hover:text-indigo-600">Prediksi</a>
                </div>

                <div class="hidden items-center gap-3 md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-950">
                            Masuk
                        </a>
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Buat Akun
                            </a>
                        @endif
                    @endauth
                </div>

                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-indigo-500 md:hidden"
                    aria-label="Buka menu navigasi"
                    :aria-expanded="open.toString()"
                    @click="open = !open"
                >
                    <svg x-show="!open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-width="2" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div x-show="open" x-transition class="border-t border-slate-200 bg-white px-4 py-4 md:hidden">
                <div class="flex flex-col gap-1">
                    <a @click="open = false" href="#fitur" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Fitur</a>
                    <a @click="open = false" href="#cara-kerja" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cara Kerja</a>
                    <a @click="open = false" href="#prediksi" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Prediksi</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="mt-2 rounded-lg bg-indigo-600 px-3 py-2.5 text-center text-sm font-bold text-white">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="mt-2 rounded-lg px-3 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-100">Masuk</a>
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-3 py-2.5 text-center text-sm font-bold text-white">Buat Akun</a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>

        <main>
            <section class="relative isolate overflow-hidden bg-slate-950">
                <div class="absolute inset-0 -z-10 bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950"></div>
                <div class="absolute -right-32 -top-32 -z-10 h-96 w-96 rounded-full bg-indigo-500/20 blur-3xl"></div>
                <div class="absolute -bottom-48 left-1/4 -z-10 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl"></div>

                <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 py-20 sm:px-6 sm:py-24 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-32">
                    <div class="max-w-2xl">
                        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-2 text-xs font-semibold tracking-wide text-indigo-200">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Kelola hari ini, rencanakan esok
                        </div>

                        <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                            Keuangan lebih jelas.
                            <span class="block text-indigo-300">Keputusan lebih percaya diri.</span>
                        </h1>

                        <p class="mt-6 max-w-xl text-base leading-7 text-slate-300 sm:text-lg sm:leading-8">
                            Catat pemasukan dan pengeluaran, pantau rekening, lalu lihat proyeksi saldo akhir bulan berdasarkan kebiasaan keuangan Anda.
                        </p>

                        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-950/30 transition hover:-translate-y-0.5 hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-950">
                                    Buka Dashboard
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                    </svg>
                                </a>
                            @else
                                @if(Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-950/30 transition hover:-translate-y-0.5 hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-950">
                                        Mulai Kelola Keuangan
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                        </svg>
                                    </a>
                                @endif
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                                    Masuk ke Akun
                                </a>
                            @endauth
                            <a href="#fitur" class="inline-flex items-center justify-center rounded-xl border border-white/15 px-6 py-3.5 text-sm font-bold text-slate-200 transition hover:bg-white/10">
                                Jelajahi Fitur
                            </a>
                        </div>

                        <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 text-sm text-slate-300">
                            <span class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                </svg>
                                Pencatatan terpusat
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                </svg>
                                Proyeksi yang transparan
                            </span>
                        </div>
                    </div>

                    <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
                        <div class="absolute -inset-4 rounded-[2rem] bg-indigo-500/20 blur-2xl"></div>
                        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-white p-5 shadow-2xl shadow-black/30 sm:p-7">
                            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-5">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pratinjau dashboard</p>
                                    <h2 class="mt-1 text-lg font-bold text-slate-950">Ringkasan keuangan</h2>
                                </div>
                                <span class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">Contoh data</span>
                            </div>

                            <div class="mt-5 rounded-xl bg-slate-950 p-5 text-white sm:p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-medium text-slate-300">Total saldo aktif</p>
                                        <p class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Rp 12.450.000</p>
                                    </div>
                                    <span class="rounded-lg bg-white/10 p-2.5 text-indigo-200">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="M4 17.5 9 12l3.5 3.5L20 7m-5 0h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                        </svg>
                                    </span>
                                </div>

                                <div class="mt-6 grid grid-cols-2 gap-3">
                                    <div class="rounded-lg bg-white/5 p-3.5">
                                        <p class="text-xs font-medium text-slate-400">Pemasukan</p>
                                        <p class="mt-1 text-base font-bold text-emerald-300">Rp 8.000.000</p>
                                    </div>
                                    <div class="rounded-lg bg-white/5 p-3.5">
                                        <p class="text-xs font-medium text-slate-400">Pengeluaran</p>
                                        <p class="mt-1 text-base font-bold text-rose-300">Rp 3.500.000</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 rounded-xl border border-indigo-100 bg-indigo-50 p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-indigo-900">Prediksi saldo akhir bulan</p>
                                        <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950">Rp 15.200.000</p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-white px-3 py-1 text-xs font-bold text-indigo-700 shadow-sm">Contoh 85%</span>
                                </div>
                                <div class="mt-4 h-2 overflow-hidden rounded-full bg-indigo-100">
                                    <div class="h-full w-3/4 rounded-full bg-indigo-500"></div>
                                </div>
                                <p class="mt-2 text-xs leading-5 text-slate-600">Ilustrasi proyeksi berdasarkan data transaksi dan asumsi historis.</p>
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-500">
                                <span>Saldo, arus kas, dan proyeksi</span>
                                <span class="font-semibold text-indigo-700">Satu tampilan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="fitur" class="scroll-mt-24 bg-white py-20 sm:py-24">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-2xl text-center">
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-indigo-600">Fitur utama</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Semua gambaran keuangan, lebih tertata.</h2>
                        <p class="mt-4 text-base leading-7 text-slate-600">Kelola aktivitas finansial sehari-hari dan pahami dampaknya sebelum mengambil keputusan.</p>
                    </div>

                    <div class="mt-12 grid gap-5 md:grid-cols-3">
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M4 5h16v14H4zM8 9h8M8 13h5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-950">Catat arus kas</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Kelompokkan pemasukan dan pengeluaran berdasarkan kategori dan rekening.</p>
                        </article>

                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M4 18V6m0 12h16M7 14l4-4 3 3 5-6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-950">Pahami proyeksi</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Lihat estimasi saldo akhir bulan dengan asumsi perhitungan yang dapat ditinjau.</p>
                        </article>

                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M12 3v18m9-9H3m15.36-6.36-12.72 12.72m12.72 0L5.64 5.64" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-950">Rencanakan tujuan</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Pantau tabungan, target, utang, dan rencana pembelian dalam satu aplikasi.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="cara-kerja" class="scroll-mt-24 bg-slate-50 py-20 sm:py-24">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                        <div class="max-w-xl">
                            <p class="text-sm font-bold uppercase tracking-[0.18em] text-indigo-600">Cara kerja</p>
                            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Mulai sederhana, ambil keputusan dengan konteks.</h2>
                            <p class="mt-4 leading-7 text-slate-600">FinPredict membantu menyusun catatan dan menampilkan gambaran yang lebih mudah dipahami—Anda tetap memegang kendali atas keputusan finansial.</p>
                        </div>

                        <ol class="space-y-4">
                            <li class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-extrabold text-white">1</span>
                                <div>
                                    <h3 class="font-bold text-slate-950">Masukkan transaksi</h3>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">Catat pemasukan dan pengeluaran pada rekening yang sesuai.</p>
                                </div>
                            </li>
                            <li class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-extrabold text-white">2</span>
                                <div>
                                    <h3 class="font-bold text-slate-950">Tinjau ringkasan</h3>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">Pantau arus kas dan target keuangan Anda dari dashboard.</p>
                                </div>
                            </li>
                            <li class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-extrabold text-white">3</span>
                                <div>
                                    <h3 class="font-bold text-slate-950">Gunakan simulasi</h3>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">Bandingkan skenario pemasukan atau pengeluaran sebelum menyusun rencana.</p>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            <section id="prediksi" class="scroll-mt-24 bg-white py-20 sm:py-24">
                <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">
                    <div class="rounded-2xl bg-indigo-950 p-6 text-white shadow-xl sm:p-8">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-indigo-200">Ringkasan proyeksi</p>
                                <p class="mt-1 text-xs text-indigo-300">Contoh tampilan</p>
                            </div>
                            <span class="rounded-full border border-indigo-400/30 bg-indigo-500/20 px-3 py-1 text-xs font-bold text-indigo-100">Berdasarkan asumsi</span>
                        </div>
                        <div class="mt-7 space-y-4">
                            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                                <span class="text-sm text-indigo-200">Saldo saat ini</span>
                                <span class="font-bold">Rp 12.450.000</span>
                            </div>
                            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                                <span class="text-sm text-indigo-200">Estimasi pemasukan</span>
                                <span class="font-bold text-emerald-300">+ Rp 4.000.000</span>
                            </div>
                            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                                <span class="text-sm text-indigo-200">Estimasi pengeluaran</span>
                                <span class="font-bold text-rose-300">− Rp 2.150.000</span>
                            </div>
                            <div class="flex items-end justify-between gap-4 pt-1">
                                <span class="text-sm font-semibold text-white">Prediksi akhir bulan</span>
                                <span class="text-right text-2xl font-extrabold">Rp 14.300.000</span>
                            </div>
                        </div>
                    </div>

                    <div class="max-w-xl">
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-indigo-600">Prediksi keuangan</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Bukan angka pasti—melainkan alat bantu merencanakan.</h2>
                        <p class="mt-4 leading-7 text-slate-600">Proyeksi menggunakan ringkasan transaksi historis, aktivitas pada bulan berjalan, dan cicilan utang aktif. Periksa asumsi yang ditampilkan dan sesuaikan rencana berdasarkan kondisi Anda.</p>
                        <ul class="mt-6 space-y-3 text-sm text-slate-700">
                            <li class="flex gap-3">
                                <span class="mt-0.5 text-emerald-600">✓</span>
                                Rata-rata pemasukan dan pengeluaran historis.
                            </li>
                            <li class="flex gap-3">
                                <span class="mt-0.5 text-emerald-600">✓</span>
                                Transaksi aktual pada bulan berjalan.
                            </li>
                            <li class="flex gap-3">
                                <span class="mt-0.5 text-emerald-600">✓</span>
                                Simulasi perubahan pemasukan, pengeluaran, atau pembelian.
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="bg-gradient-to-br from-indigo-700 to-indigo-950 py-16 text-white sm:py-20">
                <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-indigo-200">Mulai sekarang</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Buat keputusan keuangan dengan gambaran yang lebih utuh.</h2>
                    <p class="mx-auto mt-4 max-w-2xl leading-7 text-indigo-100">Susun catatan, tinjau tujuan, dan gunakan proyeksi sebagai bahan pertimbangan.</p>
                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-indigo-800 transition hover:bg-indigo-50">Buka Dashboard</a>
                        @else
                            @if(Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-indigo-800 transition hover:bg-indigo-50">Buat Akun</a>
                            @endif
                            <a href="{{ route('login') }}" class="rounded-xl border border-white/30 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">Masuk</a>
                        @endauth
                    </div>
                </div>
            </section>
        </main>

        <footer class="bg-slate-950 text-slate-300">
            <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-8 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-white" aria-label="FinPredict, halaman utama">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 17.5 9 12l3.5 3.5L20 7m-5 0h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                        </svg>
                    </span>
                    <span class="font-bold tracking-tight">FinPredict</span>
                </a>

                <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                    <a href="#fitur" class="transition hover:text-white">Fitur</a>
                    <a href="#cara-kerja" class="transition hover:text-white">Cara Kerja</a>
                    <a href="#prediksi" class="transition hover:text-white">Prediksi</a>
                </div>

                <p class="text-sm text-slate-400">&copy; {{ date('Y') }} FinPredict. Semua hak dilindungi.</p>
            </div>
        </footer>
    </body>
</html>
