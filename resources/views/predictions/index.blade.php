<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Analisis keuangan</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Prediksi & Simulasi</h1>
            <p class="mt-1.5 text-sm text-slate-500">Lihat proyeksi saldo akhir bulan dan uji berbagai skenario.</p>
        </div>
    </x-slot>

    @php
        $isNegativeBalance = $prediction['predicted_end_balance'] < 0;
        $simulation = session('simulation');
    @endphp

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-5 text-white shadow-lg shadow-indigo-900/10 sm:p-6" aria-labelledby="prediction-heading">
                <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/10"></div>
                <div class="absolute bottom-0 left-1/3 h-32 w-32 rounded-full bg-violet-400/10"></div>

                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-indigo-200">Prediksi akhir bulan</p>
                        <h2 id="prediction-heading" class="mt-1 text-xl font-extrabold tracking-tight sm:text-2xl">Proyeksi keuangan Anda</h2>
                    </div>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/15 px-3 py-2 text-xs font-bold text-white backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                        Tingkat keyakinan {{ $prediction['confidence_level'] }}%
                    </span>
                </div>

                <div class="relative mt-6 grid gap-3 sm:grid-cols-3">
                    <article class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-sm font-semibold text-indigo-100">Saldo saat ini</p>
                        <p class="mt-2 text-xl font-extrabold tracking-tight sm:text-2xl">Rp {{ number_format($prediction['current_balance'], 0, ',', '.') }}</p>
                    </article>
                    <article class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-sm font-semibold text-indigo-100">Estimasi pemasukan</p>
                        <p class="mt-2 text-xl font-extrabold tracking-tight text-emerald-300 sm:text-2xl">+ Rp {{ number_format($prediction['predicted_income'], 0, ',', '.') }}</p>
                    </article>
                    <article class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-sm font-semibold text-indigo-100">Estimasi pengeluaran</p>
                        <p class="mt-2 text-xl font-extrabold tracking-tight text-rose-200 sm:text-2xl">− Rp {{ number_format($prediction['predicted_expense'], 0, ',', '.') }}</p>
                    </article>
                </div>

                <div class="relative mt-5 border-t border-white/15 pt-5">
                    <p class="text-sm font-semibold text-indigo-100">Prediksi saldo akhir bulan</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-white sm:text-4xl {{ $isNegativeBalance ? 'text-rose-200' : '' }}">
                        Rp {{ number_format($prediction['predicted_end_balance'], 0, ',', '.') }}
                    </p>
                </div>
            </section>

            <div class="grid gap-6 lg:grid-cols-2">
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="assumption-heading">
                    <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M4 18.5 9 13l3.5 3.5L20 8m-5 0h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                </svg>
                            </span>
                            <div>
                                <h2 id="assumption-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Asumsi perhitungan</h2>
                                <p class="mt-1 text-sm text-slate-500">Dasar yang digunakan untuk prediksi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 sm:p-6">
                        <dl class="divide-y divide-slate-100">
                            @foreach ($prediction['assumptions'] as $assumption)
                                <div class="flex items-center justify-between gap-4 py-3.5 first:pt-0 last:pb-0">
                                    <dt class="text-sm text-slate-500">{{ $assumption['label'] }}</dt>
                                    <dd class="text-right text-sm font-bold text-slate-900">
                                        @if ($assumption['type'] === 'currency')
                                            Rp {{ number_format($assumption['value'], 0, ',', '.') }}
                                        @else
                                            {{ $assumption['value'] }}
                                        @endif
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                        <p class="mt-5 flex items-start gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-3 text-xs leading-5 text-amber-800">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 8v4m0 4h.01M10.3 3.86 2.4 17.5a1.8 1.8 0 0 0 1.56 2.7h16.08a1.8 1.8 0 0 0 1.56-2.7L13.7 3.86a1.96 1.96 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                            Prediksi bukan angka pasti dan dapat berubah sesuai aktivitas keuangan Anda.
                        </p>
                    </div>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="simulation-heading">
                    <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M4.75 5.75h14.5v12.5H4.75zM8 9h8m-8 3h5m-5 3h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                </svg>
                            </span>
                            <div>
                                <h2 id="simulation-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Simulasi keuangan</h2>
                                <p class="mt-1 text-sm text-slate-500">Uji perubahan pemasukan atau pengeluaran.</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('predictions.simulate') }}" method="POST" class="space-y-5 p-5 sm:p-6">
                        @csrf
                        @if ($errors->any())
                            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                <ul class="space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div>
                            <label for="income_change" class="block text-sm font-bold text-slate-700">Tambahan pemasukan (Rp)</label>
                            <input id="income_change" type="number" name="income_change" value="{{ old('income_change', 0) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: 500000">
                        </div>
                        <div>
                            <label for="expense_change" class="block text-sm font-bold text-slate-700">Perubahan pengeluaran (Rp)</label>
                            <input id="expense_change" type="number" name="expense_change" value="{{ old('expense_change', 0) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: 300000">
                        </div>
                        <div>
                            <label for="new_purchase" class="block text-sm font-bold text-slate-700">Rencana pembelian baru (Rp)</label>
                            <input id="new_purchase" type="number" name="new_purchase" value="{{ old('new_purchase', 0) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: 3000000">
                        </div>
                        <button type="submit" class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M4 18.5 9 13l3.5 3.5L20 8m-5 0h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                            Hitung simulasi
                        </button>
                    </form>
                </section>
            </div>

            @if ($simulation)
                @php
                    $impact = $simulation['impact'];
                @endphp
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="simulation-result-heading">
                    <div class="grid sm:grid-cols-[1fr_auto] sm:items-center">
                        <div class="p-5 sm:p-6">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-indigo-600">Hasil simulasi</p>
                            <h2 id="simulation-result-heading" class="mt-1 text-lg font-extrabold tracking-tight text-slate-900">Prediksi saldo setelah skenario</h2>
                            <p class="mt-2 text-3xl font-extrabold tracking-tight {{ $impact < 0 ? 'text-rose-600' : 'text-indigo-700' }}">
                                Rp {{ number_format($simulation['simulated_end_balance'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="border-t border-slate-100 px-5 py-5 sm:border-l sm:border-t-0 sm:px-6">
                            @if ($impact < 0)
                                <p class="max-w-xs text-sm font-bold text-rose-600">Saldo turun Rp {{ number_format(abs($impact), 0, ',', '.') }} dibanding prediksi awal.</p>
                            @elseif ($impact > 0)
                                <p class="max-w-xs text-sm font-bold text-emerald-700">Saldo meningkat Rp {{ number_format($impact, 0, ',', '.') }} dibanding prediksi awal.</p>
                            @else
                                <p class="max-w-xs text-sm font-bold text-slate-600">Tidak ada perubahan terhadap prediksi awal.</p>
                            @endif
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
