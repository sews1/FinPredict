<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Perencanaan keuangan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Pos Tabungan</h1>
                <p class="mt-1.5 text-sm text-slate-500">Kelola dana, pantau target, dan lakukan setoran rutin.</p>
            </div>
            <a href="{{ route('savings.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                </svg>
                Buat pos tabungan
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
                $totalSaved = $savings->sum('current_amount');
                $totalTarget = $savings->whereNotNull('target_amount')->sum('target_amount');
            @endphp

            <section aria-label="Ringkasan tabungan" class="grid gap-4 sm:grid-cols-3">
                <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-5 text-white shadow-lg shadow-indigo-900/10">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-indigo-100">Total tabungan</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 3.75v16.5m5.25-12.75c0-1.24-2.35-2.25-5.25-2.25S6.75 6.26 6.75 7.5 9.1 9.75 12 9.75s5.25 1.01 5.25 2.25-2.35 2.25-5.25 2.25-5.25 1.01-5.25 2.25S9.1 18.75 12 18.75s5.25-1.01 5.25-2.25" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </div>
                    <p class="relative mt-5 text-2xl font-extrabold tracking-tight">@money($totalSaved)</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Jumlah pos</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M4.75 7.25h14.5v11H4.75zM7.75 7.25V5.5h8.5v1.75M8 12h8" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">{{ $savings->count() }}</p>
                    <p class="mt-1 text-xs text-slate-400">Pos yang aktif</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-500">Total target</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <circle cx="12" cy="12" r="8.25" stroke-width="1.7" />
                                <circle cx="12" cy="12" r="4.25" stroke-width="1.7" />
                                <circle cx="12" cy="12" r="1" fill="currentColor" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">@money($totalTarget)</p>
                </article>
            </section>

            <section aria-labelledby="savings-list-heading">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 id="savings-list-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Daftar tabungan</h2>
                        <p class="mt-1 text-sm text-slate-500">Pantau perkembangan setiap pos tabungan.</p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    @forelse ($savings as $saving)
                        @php
                            $typeLabels = [
                                'emergency' => 'Dana Darurat',
                                'goal' => 'Tabungan Tujuan',
                                'short_term' => 'Jangka Pendek',
                                'long_term' => 'Jangka Panjang',
                                'investment' => 'Investasi',
                            ];
                            $progress = $saving->target_amount > 0
                                ? min(100, (float) $saving->current_amount / (float) $saving->target_amount * 100)
                                : 0;
                        @endphp
                        <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                            <div class="p-5 sm:p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                <path d="M12 3.75v16.5m5.25-12.75c0-1.24-2.35-2.25-5.25-2.25S6.75 6.26 6.75 7.5 9.1 9.75 12 9.75s5.25 1.01 5.25 2.25-2.35 2.25-5.25 2.25-5.25 1.01-5.25 2.25S9.1 18.75 12 18.75s5.25-1.01 5.25-2.25" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="truncate text-base font-extrabold text-slate-900">{{ $saving->name }}</h3>
                                            <span class="mt-1 inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">
                                                {{ $typeLabels[$saving->type] ?? $saving->type }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <a href="{{ route('savings.edit', $saving) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-indigo-100 bg-indigo-50 text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" aria-label="Ubah {{ $saving->name }}" title="Ubah pos tabungan">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                <path d="m15.25 5.25 3.5 3.5M4.5 19.5l4.25-.9L19 8.35a2.47 2.47 0 0 0-3.5-3.5L5.25 15.1l-.75 4.4Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('savings.destroy', $saving) }}" method="POST" class="js-confirm-delete" data-confirm-title="Hapus pos tabungan?" data-confirm-message="Pos tabungan {{ $saving->name }} akan dihapus. Setoran yang sudah tercatat tetap tersimpan di riwayat transaksi.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $saving->name }}" title="Hapus pos tabungan" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-rose-100 bg-rose-50 text-rose-600 transition hover:border-rose-200 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path d="M4.75 7.25h14.5m-9.5 0V5.5A1.75 1.75 0 0 1 11.5 3.75h1A1.75 1.75 0 0 1 14.25 5.5v1.75m-7.5 0 .65 12a1.75 1.75 0 0 0 1.75 1.65h5.7a1.75 1.75 0 0 0 1.75-1.65l.65-12M10 10.75v6m4-6v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="mt-5 flex items-end justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-500">Saldo terkumpul</p>
                                        <p class="mt-1 text-xl font-extrabold tracking-tight text-emerald-700">@money($saving->current_amount)</p>
                                    </div>
                                    @if ($saving->target_amount)
                                        <p class="text-right text-xs font-semibold text-slate-500">Target<br><span class="text-sm text-slate-700">@money($saving->target_amount)</span></p>
                                    @endif
                                </div>

                                @if ($saving->target_amount)
                                    <div class="mt-4">
                                        <div class="flex items-center justify-between text-xs font-semibold">
                                            <span class="text-slate-500">Progres</span>
                                            <span class="text-indigo-600">{{ number_format($progress, 0) }}%</span>
                                        </div>
                                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500" style="width: {{ $progress }}%"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <form action="{{ route('savings.deposit') }}" method="POST" class="grid gap-3 border-t border-slate-100 bg-slate-50/60 p-5 sm:grid-cols-[1fr_130px_auto] sm:items-end sm:p-6">
                                @csrf
                                <input type="hidden" name="saving_id" value="{{ $saving->id }}">
                                <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                                <div>
                                    <label for="account_id_{{ $saving->id }}" class="block text-xs font-bold text-slate-600">Rekening sumber</label>
                                    <select id="account_id_{{ $saving->id }}" name="account_id" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">Pilih rekening</option>
                                        @foreach ($accounts as $account)
                                            <option value="{{ $account->id }}">{{ $account->name }} â€” Rp {{ number_format($account->current_balance, 0, ',', '.') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="amount_{{ $saving->id }}" class="block text-xs font-bold text-slate-600">Nominal</label>
                                    <input id="amount_{{ $saving->id }}" type="number" name="amount" min="1" step="1" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Rp" required>
                                </div>
                                <button type="submit" class="inline-flex h-[42px] items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                                    </svg>
                                    Setor
                                </button>
                            </form>
                        </article>
                    @empty
                        <div class="col-span-full flex flex-col items-center rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-16 text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M12 3.75v16.5m5.25-12.75c0-1.24-2.35-2.25-5.25-2.25S6.75 6.26 6.75 7.5 9.1 9.75 12 9.75s5.25 1.01 5.25 2.25-2.35 2.25-5.25 2.25-5.25 1.01-5.25 2.25S9.1 18.75 12 18.75s5.25-1.01 5.25-2.25" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-sm font-bold text-slate-900">Belum ada pos tabungan</h3>
                            <p class="mt-1 max-w-sm text-sm leading-6 text-slate-500">Buat pos pertama untuk mulai menyisihkan dana sesuai tujuan.</p>
                            <a href="{{ route('savings.create') }}" class="mt-4 inline-flex text-sm font-bold text-indigo-600 hover:text-indigo-800">Buat pos tabungan</a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
