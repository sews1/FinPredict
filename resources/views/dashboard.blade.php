<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Pusat kendali keuangan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Dashboard</h1>
                <p class="mt-1.5 text-sm text-slate-500">Pantau arus kas dan kondisi keuangan Anda dalam satu tampilan.</p>
            </div>
            <a href="{{ route('transactions.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                </svg>
                Catat transaksi
            </a>
        </div>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section aria-label="Ringkasan keuangan" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-5 text-white shadow-lg shadow-indigo-900/10">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-indigo-100">Total saldo</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M3.75 7.5h16.5v11.25H3.75zM3.75 10.5h16.5M7.5 15h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </div>
                    <p class="relative mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">@money($totalBalance)</p>
                    <p class="relative mt-1 text-xs font-medium text-indigo-100">Dari seluruh rekening aktif</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Pemasukan bulan ini</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 19V5m-6 6 6-6 6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-emerald-700 sm:text-3xl">@money($incomeThisMonth)</p>
                    <p class="mt-1 text-xs font-medium text-slate-400">Akumulasi pemasukan tercatat</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Pengeluaran bulan ini</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 5v14m6-6-6 6-6-6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-rose-600 sm:text-3xl">@money($expenseThisMonth)</p>
                    <p class="mt-1 text-xs font-medium text-slate-400">Akumulasi pengeluaran tercatat</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Prediksi saldo akhir bulan</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M4 18.5 9 13l3.5 3.5L20 8m-5 0h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl {{ $prediction['predicted_end_balance'] < 0 ? 'text-rose-600' : 'text-slate-900' }}">
                        @money($prediction['predicted_end_balance'])
                    </p>
                    <a href="{{ route('predictions.index') }}" class="mt-1 inline-flex items-center gap-1 text-xs font-bold text-indigo-600 transition hover:text-indigo-800">
                        Lihat rincian prediksi
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                        </svg>
                    </a>
                </article>
            </section>

            <section aria-labelledby="insights-heading">
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">AI Insights</p>
                        <h2 id="insights-heading" class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">Smart Financial Insights</h2>
                        <p class="mt-1 text-sm text-slate-500">Pola keuangan yang terdeteksi otomatis dari data transaksi Anda.</p>
                    </div>
                    <div class="flex items-center gap-4">
                        @php
                            $scoreColorDb = $healthScore >= 80 ? 'text-emerald-600' : ($healthScore >= 60 ? 'text-blue-600' : ($healthScore >= 40 ? 'text-amber-600' : 'text-rose-600'));
                            $scoreBgDb    = $healthScore >= 80 ? 'bg-emerald-50 border-emerald-200' : ($healthScore >= 60 ? 'bg-blue-50 border-blue-200' : ($healthScore >= 40 ? 'bg-amber-50 border-amber-200' : 'bg-rose-50 border-rose-200'));
                        @endphp
                        <div class="flex items-center gap-2 rounded-xl border {{ $scoreBgDb }} px-3 py-1.5">
                            <span class="text-lg font-extrabold {{ $scoreColorDb }}">{{ $healthScore }}</span>
                            <span class="text-xs font-semibold text-slate-500">skor kesehatan</span>
                        </div>
                        <a href="{{ route('insights.index') }}" class="inline-flex w-fit items-center gap-2 text-sm font-bold text-indigo-600 transition hover:text-indigo-800">
                            Lihat semua
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                        </a>
                    </div>
                </div>

                @if ($financialInsights->isNotEmpty())
                    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($financialInsights->take(4) as $insight)
                            @include('insights._card', ['insight' => $insight])
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-400">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <p class="mt-4 text-sm font-bold text-slate-700">Keuangan Anda terlihat sehat!</p>
                        <p class="mt-1.5 max-w-xs text-xs text-slate-500">Tidak ada pola yang perlu diwaspadai saat ini. Terus catat transaksi agar analisis makin akurat.</p>
                    </div>
                @endif
            </section>

            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2" aria-labelledby="cash-flow-heading">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h2 id="cash-flow-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Tren arus kas</h2>
                            <p class="mt-1 text-sm text-slate-500">Perbandingan pemasukan dan pengeluaran selama enam bulan.</p>
                        </div>
                        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                            <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                            6 bulan terakhir
                        </span>
                    </div>
                    <div class="relative mt-6 h-72 w-full sm:h-80">
                        <canvas id="cashFlowChart" role="img" aria-label="Grafik pemasukan dan pengeluaran enam bulan terakhir"></canvas>
                    </div>
                </section>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    <article class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Total tabungan</p>
                            <p class="mt-2 text-xl font-extrabold tracking-tight text-slate-900">@money($totalSavings)</p>
                            <p class="mt-1 text-xs text-slate-400">Dana yang terkumpul</p>
                        </div>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 3.75v16.5m5.25-12.75c0-1.24-2.35-2.25-5.25-2.25S6.75 6.26 6.75 7.5 9.1 9.75 12 9.75s5.25 1.01 5.25 2.25-2.35 2.25-5.25 2.25-5.25 1.01-5.25 2.25S9.1 18.75 12 18.75s5.25-1.01 5.25-2.25" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </article>

                    <article class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Sisa utang aktif</p>
                            <p class="mt-2 text-xl font-extrabold tracking-tight text-rose-600">@money($totalDebt)</p>
                            <p class="mt-1 text-xs text-slate-400">Total kewajiban tersisa</p>
                        </div>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M3.75 6.75h16.5v11.5H3.75zM3.75 10.5h16.5M7.5 15h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </article>

                    <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 to-indigo-950 p-5 text-white shadow-lg shadow-slate-900/10">
                        <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-indigo-400/10"></div>
                        <div class="relative">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-indigo-200">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M12 3.75v16.5m8.25-8.25H3.75" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                </svg>
                            </span>
                            <h2 class="mt-4 text-base font-bold">Jaga catatan tetap rutin</h2>
                            <p class="mt-1.5 text-sm leading-6 text-slate-300">Catat transaksi agar ringkasan dan proyeksi keuangan lebih mencerminkan aktivitas Anda.</p>
                            <a href="{{ route('transactions.create') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-indigo-200 transition hover:text-white">
                                Tambah transaksi
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                </svg>
                            </a>
                        </div>
                    </article>
                </div>
            </div>

            <section class="space-y-4" aria-labelledby="dashboard-category-heading">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Rincian bulan ini</p>
                        <h2 id="dashboard-category-heading" class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">Arus kas per kategori</h2>
                        <p class="mt-1 text-sm text-slate-500">Jumlah transaksi dan nominal pada setiap kategori bulan berjalan.</p>
                    </div>
                    <a href="{{ route('categories.index') }}" class="inline-flex w-fit items-center gap-2 text-sm font-bold text-indigo-600 transition hover:text-indigo-800">
                        Kelola kategori
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                        </svg>
                    </a>
                </div>

                <div class="grid gap-5 lg:grid-cols-2">
                    @foreach ([
                        ['label' => 'Pemasukan', 'stats' => $incomeCategoryStats, 'type' => 'income'],
                        ['label' => 'Pengeluaran', 'stats' => $expenseCategoryStats, 'type' => 'expense'],
                    ] as $group)
                        <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                                <h3 class="font-extrabold text-slate-900">{{ $group['label'] }} per kategori</h3>
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $group['type'] === 'income' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $group['stats']->count() }} kategori
                                </span>
                            </div>
                            <div class="divide-y divide-slate-100 px-5">
                                @forelse ($group['stats'] as $stat)
                                    <div class="flex items-center justify-between gap-4 py-4">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-slate-900">{{ $stat->category?->name ?? 'Tanpa kategori' }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ $stat->transaction_count }} transaksi</p>
                                        </div>
                                        <p class="shrink-0 text-right text-sm font-extrabold {{ $group['type'] === 'income' ? 'text-emerald-700' : 'text-rose-600' }}">
                                            @money($stat->total_amount)
                                        </p>
                                    </div>
                                @empty
                                    <p class="py-8 text-center text-sm text-slate-500">Belum ada transaksi {{ strtolower($group['label']) }} bulan ini.</p>
                                @endforelse
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    <script>
        const chartCanvas = document.getElementById('cashFlowChart');
        const chartContext = chartCanvas.getContext('2d');
        const incomeGradient = chartContext.createLinearGradient(0, 0, 0, 320);
        incomeGradient.addColorStop(0, 'rgba(79, 70, 229, 0.18)');
        incomeGradient.addColorStop(1, 'rgba(79, 70, 229, 0)');
        const expenseGradient = chartContext.createLinearGradient(0, 0, 0, 320);
        expenseGradient.addColorStop(0, 'rgba(244, 63, 94, 0.13)');
        expenseGradient.addColorStop(1, 'rgba(244, 63, 94, 0)');

        new Chart(chartContext, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($chartIncome),
                        borderColor: '#4f46e5',
                        backgroundColor: incomeGradient,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#4f46e5',
                        tension: 0.35,
                        fill: true,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chartExpense),
                        borderColor: '#f43f5e',
                        backgroundColor: expenseGradient,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#f43f5e',
                        tension: 0.35,
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 7,
                            padding: 20,
                            color: '#64748b',
                            font: {
                                family: 'Figtree, sans-serif',
                                size: 12,
                                weight: '600',
                            },
                        },
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label(context) {
                                const amount = new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    maximumFractionDigits: 0,
                                }).format(context.parsed.y);

                                return `${context.dataset.label}: ${amount}`;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                family: 'Figtree, sans-serif',
                                size: 11,
                            },
                        },
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(148, 163, 184, 0.16)',
                            drawBorder: false,
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                family: 'Figtree, sans-serif',
                                size: 11,
                            },
                            callback(value) {
                                return `Rp ${new Intl.NumberFormat('id-ID', {
                                    notation: 'compact',
                                    maximumFractionDigits: 1,
                                }).format(value)}`;
                            },
                        },
                    },
                },
            },
        });
    </script>
</x-app-layout>
