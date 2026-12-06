@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
        <meta http-equiv="Pragma" content="no-cache">
        <meta http-equiv="Expires" content="0">
        <meta name="theme-color" content="#f8fafc">
        <title>{{ $title }} | FinPredict</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased selection:bg-indigo-500 selection:text-white">
        <div class="relative isolate flex min-h-screen flex-col overflow-hidden">
            <div class="pointer-events-none absolute -left-40 -top-40 -z-10 h-96 w-96 rounded-full bg-indigo-200/50 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-48 -right-32 -z-10 h-96 w-96 rounded-full bg-blue-100/70 blur-3xl"></div>

            <div class="mx-auto flex min-h-screen w-full max-w-7xl flex-1 flex-col px-4 py-5 sm:px-6 sm:py-7 lg:px-8">
                <header class="flex items-center justify-between gap-4">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" aria-label="FinPredict, halaman utama">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M4 17.5 9 12l3.5 3.5L20 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                <path d="M15 7h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                        </span>
                        <span class="text-xl font-extrabold tracking-tight text-slate-950">FinPredict</span>
                    </a>

                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-semibold text-slate-600 transition hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:px-3">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="m15 18-6-6 6-6M9 12h12" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                        </svg>
                        <span class="hidden sm:inline">Kembali ke beranda</span>
                    </a>
                </header>

                <main class="flex flex-1 items-center py-8 sm:py-10 lg:py-12">
                    <div class="mx-auto grid w-full max-w-6xl overflow-hidden rounded-3xl border border-white bg-white shadow-2xl shadow-slate-900/10 lg:min-h-[650px] lg:grid-cols-2">
                        <section class="flex items-center px-6 py-9 sm:px-10 sm:py-12 lg:px-14 lg:py-14">
                            <div class="mx-auto w-full max-w-md">
                                {{ $slot }}
                            </div>
                        </section>

                        <aside class="relative hidden overflow-hidden bg-slate-950 text-white lg:flex">
                            <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900"></div>
                            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-indigo-500/25 blur-3xl"></div>
                            <div class="pointer-events-none absolute -bottom-28 -left-24 h-80 w-80 rounded-full bg-blue-500/15 blur-3xl"></div>
                            <div class="absolute inset-0 opacity-[0.08]" style="background-image: radial-gradient(#c7d2fe 1px, transparent 1px); background-size: 24px 24px;"></div>

                            <div class="relative z-10 flex w-full flex-col justify-between p-10 xl:p-14">
                                <div class="inline-flex w-fit items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-2 text-xs font-semibold tracking-wide text-indigo-100">
                                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                    Rencanakan dengan lebih jelas
                                </div>

                                <div class="py-12">
                                    <div class="mb-7 flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-indigo-200 shadow-lg shadow-black/10 backdrop-blur">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6m4 6V9" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                        </svg>
                                    </div>
                                    <h2 class="max-w-lg text-3xl font-extrabold leading-tight tracking-tight xl:text-4xl">
                                        Keuangan tertata,
                                        <span class="block text-indigo-300">langkah lebih terarah.</span>
                                    </h2>
                                    <p class="mt-5 max-w-lg text-base leading-7 text-slate-300">
                                        Satukan catatan transaksi dan tujuan keuangan Anda, lalu gunakan ringkasan sebagai bahan untuk merencanakan langkah berikutnya.
                                    </p>

                                    <div class="mt-9 grid gap-3">
                                        <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.06] px-4 py-3.5">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-400/10 text-emerald-300">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                                </svg>
                                            </span>
                                            <span class="text-sm font-semibold text-slate-100">Pencatatan yang terpusat</span>
                                        </div>
                                        <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.06] px-4 py-3.5">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-400/10 text-emerald-300">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                                </svg>
                                            </span>
                                            <span class="text-sm font-semibold text-slate-100">Ringkasan yang mudah dipahami</span>
                                        </div>
                                        <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.06] px-4 py-3.5">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-400/10 text-emerald-300">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                                </svg>
                                            </span>
                                            <span class="text-sm font-semibold text-slate-100">Proyeksi sebagai bahan pertimbangan</span>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-xs font-medium tracking-wide text-slate-400">&copy; {{ date('Y') }} FinPredict</p>
                            </div>
                        </aside>
                    </div>
                </main>

                <footer class="py-2 text-center text-xs text-slate-500">
                    Keuangan lebih jelas. Keputusan lebih percaya diri.
                </footer>
            </div>
        </div>
    </body>
</html>
