<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Pengaturan keuangan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Kategori</h1>
                <p class="mt-1.5 text-sm text-slate-500">Atur kategori transaksi yang dipakai di pencatatan, dashboard, dan laporan.</p>
            </div>
            <a href="{{ route('categories.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                </svg>
                Tambah kategori
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section aria-label="Jumlah kategori" class="grid gap-4 sm:grid-cols-2">
                <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Kategori pemasukan</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-emerald-700">{{ $categories->where('type', 'income')->count() }}</p>
                </article>
                <article class="rounded-2xl border border-rose-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Kategori pengeluaran</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-rose-600">{{ $categories->where('type', 'expense')->count() }}</p>
                </article>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="category-list-heading">
                <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 id="category-list-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Semua kategori</h2>
                        <p class="mt-1 text-sm text-slate-500">Kategori digunakan untuk mengelompokkan nominal transaksi Anda.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                        {{ $categories->count() }} kategori
                    </span>
                </div>

                <div class="space-y-3 p-4">
                    @forelse ($categories as $category)
                        <article class="flex flex-col gap-4 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="truncate text-sm font-extrabold text-slate-900">{{ $category->name }}</h3>
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $category->type === 'income' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">{{ $category->transactions_count }} transaksi menggunakan kategori ini</p>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <a href="{{ route('categories.edit', $category) }}" class="js-confirm-edit inline-flex h-10 w-10 items-center justify-center rounded-xl border border-indigo-100 bg-indigo-50 text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" data-confirm-title="Ubah kategori?" data-confirm-message="Anda akan membuka formulir untuk mengubah {{ $category->name }}." aria-label="Ubah kategori {{ $category->name }}" title="Ubah kategori">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <path d="m15.25 5.25 3.5 3.5M4.5 19.5l4.25-.9L19 8.35a2.47 2.47 0 0 0-3.5-3.5L5.25 15.1l-.75 4.4Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                    </svg>
                                </a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="js-confirm-delete" data-confirm-title="Arsipkan kategori?" data-confirm-message="Kategori {{ $category->name }} tidak akan tersedia untuk transaksi baru. Riwayat transaksi tetap dipertahankan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Arsipkan kategori {{ $category->name }}" title="Arsipkan kategori" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-rose-50 text-rose-600 transition hover:border-rose-200 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="M4.75 7.25h14.5m-9.5 0V5.5A1.75 1.75 0 0 1 11.5 3.75h1A1.75 1.75 0 0 1 14.25 5.5v1.75m-7.5 0 .65 12a1.75 1.75 0 0 0 1.75 1.65h5.7a1.75 1.75 0 0 0 1.75-1.65l.65-12M10 10.75v6m4-6v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="flex flex-col items-center px-4 py-12 text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M3.75 12V4.75h7.5L20.25 13.75l-6.5 6.5L3.75 12Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                    <path d="M8.25 8.5h.01" stroke-linecap="round" stroke-width="2.5" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-sm font-bold text-slate-900">Belum ada kategori</h3>
                            <p class="mt-1 max-w-sm text-sm leading-6 text-slate-500">Tambahkan kategori agar transaksi, dashboard, dan laporan Anda tersusun lebih jelas.</p>
                            <a href="{{ route('categories.create') }}" class="mt-4 text-sm font-bold text-indigo-600 transition hover:text-indigo-800">Tambah kategori pertama</a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
