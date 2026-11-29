<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Ringkasan keuangan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Laporan Keuangan</h1>
                <p class="mt-1.5 text-sm text-slate-500">Analisis pemasukan dan pengeluaran berdasarkan periode.</p>
            </div>
            <a href="{{ route('reports.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-rose-600/15 transition hover:-translate-y-0.5 hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M7 3.75h7l5 5V20a.75.75 0 0 1-.75.75H7.75A.75.75 0 0 1 7 20V3.75Zm7 0V9h5M10 13h6m-6 3h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                </svg>
                Export PDF
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="report-filter-heading">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 id="report-filter-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Periode laporan</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('reports.index') }}" method="GET" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto] lg:items-end">
                    <div>
                        <label for="start_date" class="block text-sm font-bold text-slate-700">Dari tanggal</label>
                        <input id="start_date" type="date" name="start_date" value="{{ $startDate }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-bold text-slate-700">Sampai tanggal</label>
                        <input id="end_date" type="date" name="end_date" value="{{ $endDate }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="inline-flex h-[42px] items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="10.75" cy="10.75" r="6.75" stroke-width="1.8" />
                            <path d="m16 16 4 4" stroke-linecap="round" stroke-width="1.8" />
                        </svg>
                        Terapkan filter
                    </button>
                </form>
            </section>

            <section aria-label="Ringkasan periode" class="grid gap-4 sm:grid-cols-3">
                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Total pemasukan</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 19V5m-6 6 6-6 6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-emerald-700">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Total pengeluaran</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 5v14m6-6-6 6-6-6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-rose-600">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                </article>

                <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-5 text-white shadow-lg shadow-indigo-900/10">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-indigo-100">Selisih periode</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M4 7.5h16M4 12h16M4 16.5h16" stroke-linecap="round" stroke-width="1.8" />
                            </svg>
                        </span>
                    </div>
                    <p class="relative mt-5 text-2xl font-extrabold tracking-tight">Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}</p>
                </article>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="category-summary-heading">
                <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 id="category-summary-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Statistik per kategori</h2>
                        <p class="mt-1 text-sm text-slate-500">Jumlah transaksi dan total nominal pada periode yang dipilih.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                        {{ $categoryStats->count() }} kategori
                    </span>
                </div>
                <div class="grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($categoryStats as $stat)
                        @php($isIncome = $stat->transactionType->code === 'income')
                        <article class="rounded-xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $isIncome ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $isIncome ? 'Pemasukan' : 'Pengeluaran' }}
                                    </span>
                                    <h3 class="mt-2 truncate text-sm font-extrabold text-slate-900">{{ $stat->category?->name ?? 'Tanpa kategori' }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $stat->transaction_count }} transaksi</p>
                                </div>
                                <p class="shrink-0 text-right text-sm font-extrabold {{ $isIncome ? 'text-emerald-700' : 'text-rose-600' }}">
                                    Rp {{ number_format($stat->total_amount, 0, ',', '.') }}
                                </p>
                            </div>
                        </article>
                    @empty
                        <p class="px-2 py-8 text-center text-sm text-slate-500 sm:col-span-2 lg:col-span-3">Belum ada transaksi berkategori pada periode ini.</p>
                    @endforelse
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="report-list-heading">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 id="report-list-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Detail transaksi</h2>
                        <p class="mt-1 text-sm text-slate-500">Daftar aktivitas dalam periode yang dipilih.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                        {{ $transactions->count() }} transaksi
                    </span>
                </div>

                <div class="space-y-3 p-4 sm:hidden">
                    @forelse ($transactions as $trx)
                        @php($isIncome = $trx->transactionType->code === 'income')
                        <article class="rounded-xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $isIncome ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $trx->transactionType->name }}
                                    </span>
                                    <p class="mt-2 truncate text-sm font-bold text-slate-900">{{ $trx->description ?: 'Transaksi' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }} <span class="px-1 text-slate-300">•</span> {{ $trx->category->name ?? 'Tanpa kategori' }}</p>
                                </div>
                                <p class="shrink-0 text-right text-sm font-extrabold {{ $isIncome ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $isIncome ? '+' : '−' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </p>
                            </div>
                            <p class="mt-3 border-t border-slate-100 pt-3 text-xs font-medium text-slate-500">{{ $trx->account->name ?? '-' }}</p>
                        </article>
                    @empty
                        <div class="flex flex-col items-center px-4 py-12 text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M7 3.75h7l5 5V20a.75.75 0 0 1-.75.75h-11.5A.75.75 0 0 1 6 20V4.5a.75.75 0 0 1 .75-.75ZM14 3.75V9h5M9 13h6m-6 3.5h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-sm font-bold text-slate-900">Tidak ada transaksi</h3>
                            <p class="mt-1 max-w-xs text-sm leading-6 text-slate-500">Coba ubah rentang tanggal untuk melihat aktivitas lain.</p>
                        </div>
                    @endforelse
                </div>

                <div class="hidden overflow-x-auto sm:block">
                    <table class="min-w-full divide-y divide-slate-100 text-left">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500">Tanggal</th>
                                <th scope="col" class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan</th>
                                <th scope="col" class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500">Kategori</th>
                                <th scope="col" class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500">Rekening</th>
                                <th scope="col" class="whitespace-nowrap px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($transactions as $trx)
                                @php($isIncome = $trx->transactionType->code === 'income')
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-600">{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</td>
                                    <td class="max-w-xs px-6 py-4 text-sm font-bold text-slate-900">{{ $trx->description ?: 'Transaksi' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $trx->category->name ?? 'Tanpa kategori' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $trx->account->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-extrabold {{ $isIncome ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $isIncome ? '+' : '−' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16">
                                        <div class="flex flex-col items-center text-center">
                                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="M7 3.75h7l5 5V20a.75.75 0 0 1-.75.75h-11.5A.75.75 0 0 1 6 20V4.5a.75.75 0 0 1 .75-.75ZM14 3.75V9h5M9 13h6m-6 3.5h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                                </svg>
                                            </span>
                                            <h3 class="mt-4 text-sm font-bold text-slate-900">Tidak ada transaksi</h3>
                                            <p class="mt-1 text-sm text-slate-500">Coba ubah rentang tanggal untuk melihat aktivitas lain.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
