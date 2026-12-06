@php
    $navigationGroups = [
        [
            'title' => 'Utama',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard',
                    'active' => 'dashboard',
                    'paths' => ['m3 10.75 9-7.5 9 7.5', 'M5.25 9.5V20h13.5V9.5', 'M9 20v-6h6v6'],
                ],
                [
                    'label' => 'Transaksi',
                    'route' => 'transactions.index',
                    'active' => 'transactions.*',
                    'paths' => ['M7 3.75h7l5 5V20a.75.75 0 0 1-.75.75h-11.5A.75.75 0 0 1 6 20V4.5a.75.75 0 0 1 .75-.75Z', 'M14 3.75V9h5', 'M9 13h6', 'M9 16.5h6'],
                ],
                [
                    'label' => 'Rekening',
                    'route' => 'accounts.index',
                    'active' => 'accounts.*',
                    'paths' => ['M3.75 7.5h16.5v11.25H3.75z', 'M3.75 10.5h16.5', 'M7.5 15h3'],
                ],
                [
                    'label' => 'Kategori',
                    'route' => 'categories.index',
                    'active' => 'categories.*',
                    'paths' => ['M3.75 12V4.75h7.5L20.25 13.75l-6.5 6.5L3.75 12Z', 'M8.25 8.5h.01'],
                ],
            ],
        ],
        [
            'title' => 'Perencanaan',
            'items' => [
                [
                    'label' => 'Tabungan',
                    'route' => 'savings.index',
                    'active' => 'savings.*',
                    'paths' => ['M12 3.75v16.5', 'M17.25 7.5c0-1.24-2.35-2.25-5.25-2.25S6.75 6.26 6.75 7.5 9.1 9.75 12 9.75s5.25 1.01 5.25 2.25-2.35 2.25-5.25 2.25-5.25 1.01-5.25 2.25S9.1 18.75 12 18.75s5.25-1.01 5.25-2.25'],
                ],
                [
                    'label' => 'Target',
                    'route' => 'goals.index',
                    'active' => 'goals.*',
                    'paths' => ['M20.25 12a8.25 8.25 0 1 1-2.42-5.83', 'M12 12l5.83-5.83', 'M17.25 4.5v3.75H21'],
                ],
                [
                    'label' => 'Utang',
                    'route' => 'debts.index',
                    'active' => 'debts.*',
                    'paths' => ['M12 3.75a8.25 8.25 0 1 0 0 16.5 8.25 8.25 0 0 0 0-16.5Z', 'M8.25 15.75 15.75 8.25', 'M9 10.5h.01M15 13.5h.01'],
                ],
                [
                    'label' => 'Wishlist',
                    'route' => 'wishlists.index',
                    'active' => 'wishlists.*',
                    'paths' => ['M20.25 8.5c0 5.25-8.25 10-8.25 10s-8.25-4.75-8.25-10a4.25 4.25 0 0 1 8.25-1.5 4.25 4.25 0 0 1 8.25 1.5Z'],
                ],
            ],
        ],
        [
            'title' => 'Analisis & Laporan',
            'items' => [
                [
                    'label' => 'Prediksi',
                    'route' => 'predictions.index',
                    'active' => 'predictions.*',
                    'paths' => ['M4 18.5 9 13l3.5 3.5L20 8', 'M15 8h5v5'],
                ],
                [
                    'label' => 'Insights',
                    'route' => 'insights.index',
                    'active' => 'insights.*',
                    'paths' => ['M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z'],
                ],
                [
                    'label' => 'Konsultan AI',
                    'route' => 'ai-consultant.index',
                    'active' => 'ai-consultant.*',
                    'paths' => ['M12 3.75c4.56 0 8.25 3.13 8.25 7 0 3.86-3.69 7-8.25 7a9.8 9.8 0 0 1-3.78-.75L4 18.75l1.4-3.6A6.5 6.5 0 0 1 3.75 10.75c0-3.87 3.69-7 8.25-7Z', 'M8.5 11h.01M12 11h.01M15.5 11h.01'],
                ],
                [
                    'label' => 'Laporan',
                    'route' => 'reports.index',
                    'active' => 'reports.*',
                    'paths' => ['M4 19.25h16', 'M7 16V10', 'M12 16V5', 'M17 16v-8'],
                ],
            ],
        ],
    ];
@endphp

<nav x-data="{ open: false }" class="relative">
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-slate-800/80 bg-slate-950 text-white lg:flex" aria-label="Navigasi utama">
        <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-white/10 pl-6 pr-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-slate-950">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500 text-white shadow-lg shadow-indigo-950/40">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M4 17.5 9 12l3.5 3.5L20 7m-5 0h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                    </svg>
                </span>
                <span>
                    <span class="block text-base font-extrabold tracking-tight text-white">FinPredict</span>
                    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Keuangan lebih jelas</span>
                </span>
            </a>
            <button
                type="button"
                class="js-toggle-amount inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-slate-400 transition hover:bg-white/5 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400"
                aria-pressed="false"
                aria-label="Tampilkan atau sembunyikan nominal"
                title="Tampilkan atau sembunyikan nominal"
            >
                <svg data-icon="hide" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M3 3l18 18M10.6 10.7a2.25 2.25 0 0 0 3.17 3.17M7.4 7.5C5.2 8.8 3.75 10.7 3.75 12c0 2.9 3.7 6.75 8.25 6.75 1.5 0 2.9-.36 4.1-.96m2.9-2.1c1.3-1.2 2.25-2.6 2.25-3.69 0-2.9-3.7-6.75-8.25-6.75-.7 0-1.4.08-2 .23" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                </svg>
                <svg data-icon="show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true" style="display: none;">
                    <path d="M3.75 12S6.5 5.25 12 5.25 20.25 12 20.25 12 17.5 18.75 12 18.75 3.75 12 3.75 12Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                    <circle cx="12" cy="12" r="2.5" stroke-width="1.7" />
                </svg>
            </button>
        </div>

        <div class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
            @foreach ($navigationGroups as $group)
                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">{{ $group['title'] }}</p>
                    <div class="mt-2 space-y-0.5">
                        @foreach ($group['items'] as $item)
                            @php($isActive = request()->routeIs($item['active']))
                            <a
                                href="{{ route($item['route']) }}"
                                @if ($isActive) aria-current="page" @endif
                                class="group relative flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition {{ $isActive ? 'bg-indigo-500/15 text-indigo-200' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"
                            >
                                @if ($isActive)
                                    <span class="absolute inset-y-1.5 left-0 w-1 rounded-full bg-indigo-400"></span>
                                @endif
                                <svg class="h-5 w-5 shrink-0 {{ $isActive ? 'text-indigo-300' : 'text-slate-500 transition group-hover:text-slate-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    @foreach ($item['paths'] as $path)
                                        <path d="{{ $path }}" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                    @endforeach
                                </svg>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="shrink-0 border-t border-white/10 p-3">
            <div class="flex items-center gap-3 rounded-xl bg-white/[0.04] p-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-800 text-slate-200">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M20 20.25a8 8 0 0 0-16 0M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                    <p class="mt-0.5 text-xs text-slate-400">Akun aktif</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-rose-500/10 hover:text-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-400" aria-label="Keluar dari akun" title="Keluar dari akun">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M10 17l5-5-5-5m5 5H3.75M14.25 4.75h4A2.75 2.75 0 0 1 21 7.5v9a2.75 2.75 0 0 1-2.75 2.75h-4" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 lg:hidden sm:px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M4 17.5 9 12l3.5 3.5L20 7m-5 0h5v5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                </svg>
            </span>
            <span class="text-base font-extrabold tracking-tight text-slate-950">FinPredict</span>
        </a>
        <div class="flex items-center gap-2">
            <button
                type="button"
                class="js-toggle-amount inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                aria-pressed="false"
                aria-label="Tampilkan atau sembunyikan nominal"
                title="Tampilkan atau sembunyikan nominal"
            >
                <svg data-icon="hide" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M3 3l18 18M10.6 10.7a2.25 2.25 0 0 0 3.17 3.17M7.4 7.5C5.2 8.8 3.75 10.7 3.75 12c0 2.9 3.7 6.75 8.25 6.75 1.5 0 2.9-.36 4.1-.96m2.9-2.1c1.3-1.2 2.25-2.6 2.25-3.69 0-2.9-3.7-6.75-8.25-6.75-.7 0-1.4.08-2 .23" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                </svg>
                <svg data-icon="show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true" style="display: none;">
                    <path d="M3.75 12S6.5 5.25 12 5.25 20.25 12 20.25 12 17.5 18.75 12 18.75 3.75 12 3.75 12Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                    <circle cx="12" cy="12" r="2.5" stroke-width="1.7" />
                </svg>
            </button>
            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                aria-label="Buka menu navigasi"
                aria-controls="mobile-navigation"
                :aria-expanded="open.toString()"
                @click="open = !open"
            >
                <svg x-show="!open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-width="1.8" />
                </svg>
                <svg x-show="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" stroke-width="1.8" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-navigation" x-show="open" x-transition style="display: none;" class="border-b border-slate-200 bg-white px-3 py-4 shadow-lg shadow-slate-900/5 lg:hidden sm:px-6">
        @foreach ($navigationGroups as $group)
            <p class="px-3 pb-2 pt-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">{{ $group['title'] }}</p>
            <div class="grid gap-1 sm:grid-cols-2">
                @foreach ($group['items'] as $item)
                    @php($isActive = request()->routeIs($item['active']))
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($isActive) aria-current="page" @endif
                        @click="open = false"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isActive ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}"
                    >
                        <svg class="h-5 w-5 shrink-0 {{ $isActive ? 'text-indigo-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            @foreach ($item['paths'] as $path)
                                <path d="{{ $path }}" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                            @endforeach
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        @endforeach

        <div class="mt-4 flex items-center justify-between gap-4 border-t border-slate-100 px-3 pt-4">
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-500">Akun aktif</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-lg px-3 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>
