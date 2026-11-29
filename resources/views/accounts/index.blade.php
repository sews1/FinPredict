<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Pengelolaan aset</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Daftar Rekening</h1>
                <p class="mt-1.5 text-sm text-slate-500">Pantau semua rekening dan saldo keuangan Anda.</p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('transfers.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M7 7h12m0 0-3-3m3 3-3 3M17 17H5m0 0 3 3m-3-3 3-3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                    Transfer
                </a>
                <a href="{{ route('accounts.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                    </svg>
                    Tambah rekening
                </a>
            </div>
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

            <section aria-label="Ringkasan rekening" class="grid gap-4 sm:grid-cols-2">
                <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-5 text-white shadow-lg shadow-indigo-900/10">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-indigo-100">Total saldo</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M3.75 7.5h16.5v11.25H3.75zM3.75 10.5h16.5M7.5 15h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </div>
                    <p class="relative mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">Rp {{ number_format($accounts->sum('current_balance'), 0, ',', '.') }}</p>
                </article>

                <article class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Jumlah rekening</p>
                        <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">{{ $accounts->count() }}</p>
                        <p class="mt-1 text-xs text-slate-400">Rekening yang aktif</p>
                    </div>
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect width="16.5" height="12.5" x="3.75" y="5.75" rx="2" stroke-width="1.7" />
                            <path d="M3.75 10h16.5M7.5 14.5h3" stroke-linecap="round" stroke-width="1.7" />
                        </svg>
                    </span>
                </article>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="account-list-heading">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 id="account-list-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Semua rekening</h2>
                        <p class="mt-1 text-sm text-slate-500">Nama, tipe, platform, dan saldo terbaru.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                        {{ $accounts->count() }} rekening
                    </span>
                </div>

                <div class="space-y-3 p-4 sm:hidden">
                    @forelse ($accounts as $account)
                        <article class="rounded-xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-slate-900">{{ $account->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $account->bank_name ?: 'Tanpa nama platform' }}</p>
                                </div>
                                <span class="inline-flex shrink-0 rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">
                                    {{ $account->accountType->name ?? '-' }}
                                </span>
                            </div>
                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                                <p class="text-sm font-extrabold text-emerald-700">Rp {{ number_format($account->current_balance, 0, ',', '.') }}</p>
                                <div class="flex shrink-0 items-center gap-2">
                                    <a href="{{ route('accounts.edit', $account) }}" class="js-confirm-edit inline-flex h-10 w-10 items-center justify-center rounded-xl border border-indigo-100 bg-indigo-50 text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" data-confirm-title="Ubah rekening?" data-confirm-message="Anda akan membuka formulir untuk mengubah {{ $account->name }}." aria-label="Ubah rekening {{ $account->name }}" title="Ubah rekening">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="m15.25 5.25 3.5 3.5M4.5 19.5l4.25-.9L19 8.35a2.47 2.47 0 0 0-3.5-3.5L5.25 15.1l-.75 4.4Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('accounts.destroy', $account) }}" method="POST" class="js-confirm-delete" data-confirm-title="Hapus rekening?" data-confirm-message="Rekening {{ $account->name }} akan dihapus dan tidak dapat dikembalikan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus rekening {{ $account->name }}" title="Hapus rekening" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-rose-50 text-rose-600 transition hover:border-rose-200 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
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
                                    <rect width="16.5" height="12.5" x="3.75" y="5.75" rx="2" stroke-width="1.7" />
                                    <path d="M3.75 10h16.5M7.5 14.5h3" stroke-linecap="round" stroke-width="1.7" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-sm font-bold text-slate-900">Belum ada rekening</h3>
                            <p class="mt-1 max-w-xs text-sm leading-6 text-slate-500">Tambahkan rekening pertama untuk mulai mengelola saldo.</p>
                            <a href="{{ route('accounts.create') }}" class="mt-4 text-sm font-bold text-indigo-600 hover:text-indigo-800">Tambah rekening</a>
                        </div>
                    @endforelse
                </div>

                <div class="hidden overflow-x-auto sm:block">
                    <table class="min-w-full divide-y divide-slate-100 text-left">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500">Nama rekening</th>
                                <th scope="col" class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500">Tipe</th>
                                <th scope="col" class="whitespace-nowrap px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Saldo saat ini</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($accounts as $account)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-slate-900">{{ $account->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $account->bank_name ?: 'Tanpa nama platform' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">
                                            {{ $account->accountType->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-extrabold text-emerald-700">
                                        Rp {{ number_format($account->current_balance, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('accounts.edit', $account) }}" class="js-confirm-edit inline-flex h-9 w-9 items-center justify-center rounded-lg border border-indigo-100 bg-indigo-50 text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" data-confirm-title="Ubah rekening?" data-confirm-message="Anda akan membuka formulir untuk mengubah {{ $account->name }}." aria-label="Ubah rekening {{ $account->name }}" title="Ubah rekening">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="m15.25 5.25 3.5 3.5M4.5 19.5l4.25-.9L19 8.35a2.47 2.47 0 0 0-3.5-3.5L5.25 15.1l-.75 4.4Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('accounts.destroy', $account) }}" method="POST" class="js-confirm-delete" data-confirm-title="Hapus rekening?" data-confirm-message="Rekening {{ $account->name }} akan dihapus dan tidak dapat dikembalikan.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Hapus rekening {{ $account->name }}" title="Hapus rekening" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-rose-100 bg-rose-50 text-rose-600 transition hover:border-rose-200 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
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
                                    <td colspan="4" class="px-6 py-16">
                                        <div class="flex flex-col items-center text-center">
                                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <rect width="16.5" height="12.5" x="3.75" y="5.75" rx="2" stroke-width="1.7" />
                                                    <path d="M3.75 10h16.5M7.5 14.5h3" stroke-linecap="round" stroke-width="1.7" />
                                                </svg>
                                            </span>
                                            <h3 class="mt-4 text-sm font-bold text-slate-900">Belum ada rekening</h3>
                                            <p class="mt-1 text-sm text-slate-500">Tambahkan rekening pertama untuk mulai mengelola saldo.</p>
                                            <a href="{{ route('accounts.create') }}" class="mt-4 text-sm font-bold text-indigo-600 hover:text-indigo-800">Tambah rekening</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="flex justify-end">
                <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-indigo-600 transition hover:text-indigo-800">
                    Lihat semua transaksi
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>