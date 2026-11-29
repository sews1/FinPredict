<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Rencana pembelian</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Wishlist</h1>
                <p class="mt-1.5 text-sm text-slate-500">Susun kebutuhan dan lihat apakah pembelian sudah aman.</p>
            </div>
            <a href="{{ route('wishlists.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                </svg>
                Tambah barang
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

            @php
                $affordableCount = $wishlists->filter(fn ($item) => $totalBalance >= $item->estimated_price)->count();
            @endphp

            <section aria-label="Ringkasan wishlist" class="grid gap-4 sm:grid-cols-3">
                <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-5 text-white shadow-lg shadow-indigo-900/10">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-indigo-100">Total saldo tersedia</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M3.75 7.5h16.5v11.25H3.75zM3.75 10.5h16.5M7.5 15h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </div>
                    <p class="relative mt-5 text-2xl font-extrabold tracking-tight">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Jumlah wishlist</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 20.25 4.5 13V5.75a1.75 1.75 0 0 1 1.75-1.75h11.5A1.75 1.75 0 0 1 19.5 5.75V13l-7.5 7.25Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                <path d="M8.25 8.25h7.5" stroke-linecap="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">{{ $wishlists->count() }}</p>
                    <p class="mt-1 text-xs text-slate-400">Barang dalam daftar</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Sudah terjangkau</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">{{ $affordableCount }} <span class="text-sm font-bold text-slate-400">barang</span></p>
                </article>
            </section>

            <section aria-labelledby="wishlist-list-heading">
                <div class="mb-4">
                    <h2 id="wishlist-list-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Daftar keinginan</h2>
                    <p class="mt-1 text-sm text-slate-500">Nilai prioritas dan kelayakan berdasarkan saldo saat ini.</p>
                </div>

                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @forelse ($wishlists as $item)
                        @php
                            $isAffordable = $totalBalance >= $item->estimated_price;
                            $priorityStyles = [
                                'high' => 'bg-rose-50 text-rose-700',
                                'medium' => 'bg-amber-50 text-amber-700',
                                'low' => 'bg-slate-100 text-slate-600',
                            ];
                            $priorityLabels = ['high' => 'Prioritas tinggi', 'medium' => 'Prioritas sedang', 'low' => 'Prioritas rendah'];
                            $needLabels = ['need' => 'Kebutuhan', 'want' => 'Keinginan'];
                        @endphp
                        <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $isAffordable ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                <path d="M6.75 8.25h10.5l1 11h-12.5l1-11ZM9.25 8.25V6.5a2.75 2.75 0 0 1 5.5 0v1.75" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="truncate text-base font-extrabold text-slate-900">{{ $item->name }}</h3>
                                            <p class="mt-1 text-xs text-slate-500">{{ $needLabels[$item->need_level] ?? $item->need_level }}</p>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <a href="{{ route('wishlists.edit', $item) }}" class="js-confirm-edit inline-flex h-9 w-9 items-center justify-center rounded-lg border border-indigo-100 bg-indigo-50 text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" data-confirm-title="Ubah wishlist?" data-confirm-message="Anda akan membuka formulir untuk mengubah {{ $item->name }}." aria-label="Ubah {{ $item->name }}" title="Ubah wishlist">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                <path d="m15.25 5.25 3.5 3.5M4.5 19.5l4.25-.9L19 8.35a2.47 2.47 0 0 0-3.5-3.5L5.25 15.1l-.75 4.4Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('wishlists.destroy', $item) }}" method="POST" class="js-confirm-delete" data-confirm-title="Hapus wishlist?" data-confirm-message="Barang {{ $item->name }} akan dihapus dari daftar wishlist.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $item->name }}" title="Hapus wishlist" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-rose-100 bg-rose-50 text-rose-600 transition hover:border-rose-200 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="M4.75 7.25h14.5m-9.5 0V5.5A1.75 1.75 0 0 1 11.5 3.75h1A1.75 1.75 0 0 1 14.25 5.5v1.75m-7.5 0 .65 12a1.75 1.75 0 0 0 1.75 1.65h5.7a1.75 1.75 0 0 0 1.75-1.65l.65-12M10 10.75v6m4-6v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <p class="text-xs font-semibold text-slate-500">Estimasi harga</p>
                                    <p class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">Rp {{ number_format($item->estimated_price, 0, ',', '.') }}</p>
                                </div>

                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $priorityStyles[$item->priority] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $priorityLabels[$item->priority] ?? $item->priority }}
                                    </span>
                                    @if ($item->target_date)
                                        <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-500">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                <rect width="16.5" height="16.5" x="3.75" y="4.75" rx="2" stroke-width="1.7" />
                                                <path d="M7.5 2.75v4M16.5 2.75v4M3.75 9h16.5" stroke-linecap="round" stroke-width="1.7" />
                                            </svg>
                                            {{ $item->target_date->translatedFormat('d M Y') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-4 flex items-start gap-2 rounded-xl border px-3 py-3 text-sm {{ $isAffordable ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        @if ($isAffordable)
                                            <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                        @else
                                            <path d="M12 8v4m0 4h.01M10.3 3.86 2.4 17.5a1.8 1.8 0 0 0 1.56 2.7h16.08a1.8 1.8 0 0 0 1.56-2.7L13.7 3.86a1.96 1.96 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                        @endif
                                    </svg>
                                    <span>
                                        @if ($isAffordable)
                                            <strong>Aman dibeli.</strong> Saldo Anda mencukupi.
                                        @else
                                            <strong>Belum cukup.</strong> Kurang Rp {{ number_format($item->estimated_price - $totalBalance, 0, ',', '.') }}.
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full flex flex-col items-center rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-16 text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M6.75 8.25h10.5l1 11h-12.5l1-11ZM9.25 8.25V6.5a2.75 2.75 0 0 1 5.5 0v1.75" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-sm font-bold text-slate-900">Belum ada daftar keinginan</h3>
                            <p class="mt-1 max-w-sm text-sm leading-6 text-slate-500">Tambahkan barang untuk mulai merencanakan pembelian.</p>
                            <a href="{{ route('wishlists.create') }}" class="mt-4 text-sm font-bold text-indigo-600 hover:text-indigo-800">Tambah barang</a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>