<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Aktivitas keuangan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Transaksi</h1>
                <p class="mt-1.5 text-sm text-slate-500">Tinjau dan kelola pemasukan serta pengeluaran Anda.</p>
            </div>
            <a href="{{ route('transactions.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                </svg>
                Catat transaksi
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm font-medium text-rose-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M12 8v4m0 4h.01M10.3 3.86 2.4 17.5a1.8 1.8 0 0 0 1.56 2.7h16.08a1.8 1.8 0 0 0 1.56-2.7L13.7 3.86a1.96 1.96 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="transaction-list-heading">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 id="transaction-list-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Riwayat transaksi</h2>
                        <p class="mt-1 text-sm text-slate-500">Semua aktivitas keuangan yang tercatat.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                        {{ $transactions->total() }} transaksi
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
                            <div class="mt-3 flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                                <span class="truncate text-xs font-medium text-slate-500">{{ $trx->account->name }}</span>
                                <div class="flex shrink-0 items-center gap-2">
                                    <a href="{{ route('transactions.edit', $trx) }}" class="js-confirm-edit inline-flex h-10 w-10 items-center justify-center rounded-xl border border-indigo-100 bg-indigo-50 text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" data-confirm-title="Ubah transaksi?" data-confirm-message="Anda akan membuka formulir untuk mengubah transaksi ini." aria-label="Ubah transaksi {{ $trx->id }}" title="Ubah transaksi">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="m15.25 5.25 3.5 3.5M4.5 19.5l4.25-.9L19 8.35a2.47 2.47 0 0 0-3.5-3.5L5.25 15.1l-.75 4.4Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('transactions.destroy', $trx) }}" method="POST" class="js-confirm-delete" data-confirm-title="Hapus transaksi?" data-confirm-message="Transaksi ini akan dihapus dan saldo akan dikembalikan sesuai tipe transaksi.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus transaksi {{ $trx->id }}" title="Hapus transaksi" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-rose-50 text-rose-600 transition hover:border-rose-200 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                <path d="M4.75 7.25h14.5m-9.5 0V5.5A1.75 1.75 0 0 1 11.5 3.75h1A1.75 1.75 0 0 1 14.25 5.5v1.75m-7.5 0 .65 12a1.75 1.75 0 0 0 1.75 1.65h5.7a1.75 1.75 0 0 0 1.75-1.65l.65-12M10 10.75v6m4-6v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="flex flex-col items-center px-4 py-12 text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M7 3.75h7l5 5V20a.75.75 0 0 1-.75.75h-11.5A.75.75 0 0 1 6 20V4.5a.75.75 0 0 1 .75-.75ZM14 3.75V9h5M9 13h6m-6 3.5h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-sm font-bold text-slate-900">Belum ada transaksi</h3>
                            <p class="mt-1 max-w-xs text-sm leading-6 text-slate-500">Catat transaksi pertama untuk mulai melihat aktivitas keuangan Anda.</p>
                            <a href="{{ route('transactions.create') }}" class="mt-4 text-sm font-bold text-indigo-600 hover:text-indigo-800">Catat transaksi</a>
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
                                <th scope="col" class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500">Tipe</th>
                                <th scope="col" class="whitespace-nowrap px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Nominal</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($transactions as $trx)
                                @php($isIncome = $trx->transactionType->code === 'income')
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-600">{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</td>
                                    <td class="max-w-xs px-6 py-4">
                                        <p class="truncate text-sm font-bold text-slate-900">{{ $trx->description ?: 'Transaksi' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $trx->category->name ?? 'Tanpa kategori' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $trx->account->name }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $isIncome ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                            {{ $trx->transactionType->name }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-extrabold {{ $isIncome ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $isIncome ? '+' : '−' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('transactions.edit', $trx) }}" class="js-confirm-edit inline-flex h-9 w-9 items-center justify-center rounded-lg border border-indigo-100 bg-indigo-50 text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" data-confirm-title="Ubah transaksi?" data-confirm-message="Anda akan membuka formulir untuk mengubah transaksi ini." aria-label="Ubah transaksi {{ $trx->id }}" title="Ubah transaksi">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="m15.25 5.25 3.5 3.5M4.5 19.5l4.25-.9L19 8.35a2.47 2.47 0 0 0-3.5-3.5L5.25 15.1l-.75 4.4Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('transactions.destroy', $trx) }}" method="POST" class="js-confirm-delete" data-confirm-title="Hapus transaksi?" data-confirm-message="Transaksi ini akan dihapus dan saldo akan dikembalikan sesuai tipe transaksi.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Hapus transaksi {{ $trx->id }}" title="Hapus transaksi" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-rose-100 bg-rose-50 text-rose-600 transition hover:border-rose-200 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                        <path d="M4.75 7.25h14.5m-9.5 0V5.5A1.75 1.75 0 0 1 11.5 3.75h1A1.75 1.75 0 0 1 14.25 5.5v1.75m-7.5 0 .65 12a1.75 1.75 0 0 0 1.75 1.65h5.7a1.75 1.75 0 0 0 1.75-1.65l.65-12M10 10.75v6m4-6v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16">
                                        <div class="flex flex-col items-center text-center">
                                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="M7 3.75h7l5 5V20a.75.75 0 0 1-.75.75h-11.5A.75.75 0 0 1 6 20V4.5a.75.75 0 0 1 .75-.75ZM14 3.75V9h5M9 13h6m-6 3.5h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                                </svg>
                                            </span>
                                            <h3 class="mt-4 text-sm font-bold text-slate-900">Belum ada transaksi</h3>
                                            <p class="mt-1 text-sm text-slate-500">Catat transaksi pertama Anda untuk mulai mengelola arus kas.</p>
                                            <a href="{{ route('transactions.create') }}" class="mt-4 text-sm font-bold text-indigo-600 hover:text-indigo-800">Catat transaksi</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($transactions->hasPages())
                    <div class="border-t border-slate-100 px-4 py-4 sm:px-6">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
