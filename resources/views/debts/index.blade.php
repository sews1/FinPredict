<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Pengelolaan kewajiban</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Manajemen Utang</h1>
                <p class="mt-1.5 text-sm text-slate-500">Pantau sisa kewajiban dan catat pembayaran cicilan.</p>
            </div>
            <a href="{{ route('debts.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                </svg>
                Tambah utang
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

            @php
                $activeDebts = $debts->filter(fn ($debt) => $debt->status === 'active');
                $paidDebts = $debts->filter(fn ($debt) => $debt->status === 'paid');
                $totalRemaining = $activeDebts->sum('remaining_amount');
                $monthlyInstallment = $activeDebts->sum('monthly_installment');
            @endphp

            <section aria-label="Ringkasan utang" class="grid gap-4 sm:grid-cols-3">
                <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-rose-600 to-red-700 p-5 text-white shadow-lg shadow-rose-900/10">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-rose-100">Total sisa utang</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M3.75 6.75h16.5v11.5H3.75zM3.75 10.5h16.5M7.5 15h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </div>
                    <p class="relative mt-5 text-2xl font-extrabold tracking-tight">@money($totalRemaining)</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Cicilan aktif/bulan</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <rect width="16.5" height="16.5" x="3.75" y="4.75" rx="2" stroke-width="1.7" />
                                <path d="M7.5 2.75v4M16.5 2.75v4M3.75 9h16.5" stroke-linecap="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">@money($monthlyInstallment)</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Status utang</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">{{ $activeDebts->count() }} <span class="text-sm font-bold text-slate-400">aktif</span></p>
                    <p class="mt-1 text-xs text-slate-400">{{ $paidDebts->count() }} utang telah lunas</p>
                </article>
            </section>

            <section aria-labelledby="debt-list-heading">
                <div class="mb-4">
                    <h2 id="debt-list-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Daftar utang</h2>
                    <p class="mt-1 text-sm text-slate-500">Pantau perkembangan pelunasan setiap kewajiban.</p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    @forelse ($debts as $debt)
                        @php
                            $isPaid = $debt->status === 'paid';
                            $progress = $debt->initial_amount > 0
                                ? min(100, ((float) $debt->initial_amount - (float) $debt->remaining_amount) / (float) $debt->initial_amount * 100)
                                : 0;
                            $daysRemaining = now()->startOfDay()->diffInDays($debt->due_date, false);
                        @endphp
                        <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm {{ $isPaid ? 'opacity-75' : '' }}">
                            <div class="p-5 sm:p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $isPaid ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                            @if ($isPaid)
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                                </svg>
                                            @else
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="M3.75 6.75h16.5v11.5H3.75zM3.75 10.5h16.5M7.5 15h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                                </svg>
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="truncate text-base font-extrabold text-slate-900">{{ $debt->name }}</h3>
                                            <span class="mt-1 inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $isPaid ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                                {{ $isPaid ? 'Lunas' : 'Aktif' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <a href="{{ route('debts.edit', $debt) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-indigo-100 bg-indigo-50 text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" aria-label="Ubah {{ $debt->name }}" title="Ubah utang">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                <path d="m15.25 5.25 3.5 3.5M4.5 19.5l4.25-.9L19 8.35a2.47 2.47 0 0 0-3.5-3.5L5.25 15.1l-.75 4.4Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('debts.destroy', $debt) }}" method="POST" class="js-confirm-delete" data-confirm-title="Hapus data utang?" data-confirm-message="Data utang {{ $debt->name }} akan dihapus. Pembayaran yang sudah tercatat tetap tersimpan di riwayat transaksi.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $debt->name }}" title="Hapus utang" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-rose-100 bg-rose-50 text-rose-600 transition hover:border-rose-200 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="M4.75 7.25h14.5m-9.5 0V5.5A1.75 1.75 0 0 1 11.5 3.75h1A1.75 1.75 0 0 1 14.25 5.5v1.75m-7.5 0 .65 12a1.75 1.75 0 0 0 1.75 1.65h5.7a1.75 1.75 0 0 0 1.75-1.65l.65-12M10 10.75v6m4-6v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="mt-5 grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-500">Sisa utang</p>
                                        <p class="mt-1 text-xl font-extrabold tracking-tight text-rose-600">@money($debt->remaining_amount)</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs font-semibold text-slate-500">Cicilan/bulan</p>
                                        <p class="mt-1 text-sm font-extrabold text-slate-900">@money($debt->monthly_installment)</p>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <div class="flex items-center justify-between text-xs font-semibold">
                                        <span class="text-slate-500">Terbayar</span>
                                        <span class="text-emerald-600">{{ number_format($progress, 0) }}%</span>
                                    </div>
                                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $isPaid ? 'bg-emerald-500' : 'bg-gradient-to-r from-rose-500 to-orange-500' }}" style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-500">
                                    <span>Total awal: <strong class="text-slate-700">@money($debt->initial_amount)</strong></span>
                                    <span>Jatuh tempo: <strong class="text-slate-700">{{ $debt->due_date->translatedFormat('d M Y') }}</strong></span>
                                    @if (! $isPaid)
                                        <span class="{{ $daysRemaining < 0 ? 'font-bold text-rose-600' : 'text-slate-400' }}">
                                            {{ $daysRemaining < 0 ? abs($daysRemaining) . ' hari terlambat' : $daysRemaining . ' hari tersisa' }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if (! $isPaid)
                                <form action="{{ route('debts.pay') }}" method="POST" class="grid gap-3 border-t border-slate-100 bg-slate-50/60 p-5 sm:grid-cols-[1fr_130px_auto] sm:items-end sm:p-6">
                                    @csrf
                                    <input type="hidden" name="debt_id" value="{{ $debt->id }}">
                                    <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                                    <div>
                                        <label for="account_id_{{ $debt->id }}" class="block text-xs font-bold text-slate-600">Rekening sumber</label>
                                        <select id="account_id_{{ $debt->id }}" name="account_id" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                            <option value="">Pilih rekening</option>
                                            @foreach ($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }} â€” Rp {{ number_format($account->current_balance, 0, ',', '.') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="amount_{{ $debt->id }}" class="block text-xs font-bold text-slate-600">Nominal</label>
                                        <input id="amount_{{ $debt->id }}" type="number" name="amount" min="1" max="{{ $debt->remaining_amount }}" step="1" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Rp" required>
                                    </div>
                                    <button type="submit" class="inline-flex h-[42px] items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="M12 5v14m6-6-6 6-6-6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                        </svg>
                                        Bayar
                                    </button>
                                </form>
                            @else
                                <div class="border-t border-slate-100 bg-emerald-50/60 px-5 py-4 text-sm font-bold text-emerald-700 sm:px-6">
                                    Utang telah lunas
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="col-span-full flex flex-col items-center rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-16 text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M3.75 6.75h16.5v11.5H3.75zM3.75 10.5h16.5M7.5 15h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-sm font-bold text-slate-900">Belum ada data utang</h3>
                            <p class="mt-1 max-w-sm text-sm leading-6 text-slate-500">Tambahkan utang pertama untuk mulai memantau kewajiban.</p>
                            <a href="{{ route('debts.create') }}" class="mt-4 text-sm font-bold text-indigo-600 hover:text-indigo-800">Tambah utang</a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
