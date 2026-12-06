@php
    $colorMap = [
        'danger'  => ['bg' => 'bg-rose-50',    'border' => 'border-rose-200',    'icon_bg' => 'bg-rose-100',    'icon_text' => 'text-rose-600',    'title' => 'text-rose-900',    'msg' => 'text-rose-700',    'badge' => 'bg-rose-100 text-rose-700',     'bar' => 'bg-rose-500'],
        'warning' => ['bg' => 'bg-amber-50',    'border' => 'border-amber-200',   'icon_bg' => 'bg-amber-100',   'icon_text' => 'text-amber-600',   'title' => 'text-amber-900',   'msg' => 'text-amber-700',   'badge' => 'bg-amber-100 text-amber-700',    'bar' => 'bg-amber-500'],
        'success' => ['bg' => 'bg-emerald-50',  'border' => 'border-emerald-200', 'icon_bg' => 'bg-emerald-100', 'icon_text' => 'text-emerald-600', 'title' => 'text-emerald-900', 'msg' => 'text-emerald-700', 'badge' => 'bg-emerald-100 text-emerald-700', 'bar' => 'bg-emerald-500'],
        'info'    => ['bg' => 'bg-blue-50',     'border' => 'border-blue-200',    'icon_bg' => 'bg-blue-100',    'icon_text' => 'text-blue-600',    'title' => 'text-blue-900',    'msg' => 'text-blue-700',    'badge' => 'bg-blue-100 text-blue-700',     'bar' => 'bg-blue-500'],
    ];
    $c = $colorMap[$insight['type']] ?? $colorMap['info'];

    $labelMap = [
        'danger'  => 'Perhatian!',
        'warning' => 'Waspada',
        'success' => 'Positif',
        'info'    => 'Info',
    ];

    $actionMap = [
        'trending-up'           => ['label' => 'Lihat transaksi', 'route' => 'transactions.index'],
        'trending-down'         => ['label' => 'Lihat transaksi', 'route' => 'transactions.index'],
        'chart-pie'             => ['label' => 'Lihat kategori',  'route' => 'categories.index'],
        'exclamation-triangle'  => ['label' => 'Lihat laporan',   'route' => 'reports.index'],
        'shield-exclamation'    => ['label' => 'Lihat prediksi',  'route' => 'predictions.index'],
        'fire'                  => ['label' => 'Lihat transaksi', 'route' => 'transactions.index'],
        'savings'               => ['label' => 'Lihat tabungan',  'route' => 'savings.index'],
    ];
    $action = $actionMap[$insight['icon']] ?? null;
@endphp

<article class="rounded-2xl border {{ $c['border'] }} {{ $c['bg'] }} p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="flex items-start gap-3">
        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $c['icon_bg'] }} {{ $c['icon_text'] }}">
            @if ($insight['icon'] === 'trending-up')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.519l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                </svg>
            @elseif ($insight['icon'] === 'trending-down')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M2.25 6 9 12.75l4.306-4.306a11.95 11.95 0 0 1 5.814 5.519l2.74 1.22m0 0-5.94 2.281m5.94-2.28 2.28-5.941" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                </svg>
            @elseif ($insight['icon'] === 'chart-pie')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                    <path d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                </svg>
            @elseif ($insight['icon'] === 'exclamation-triangle')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                </svg>
            @elseif ($insight['icon'] === 'fire')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.036 7.046 8.287 8.287 0 0 1 9 9.601M8.741 15.113a3.75 3.75 0 0 1 7.412-.367c.34 1.4-.323 2.882-1.6 3.594a3.75 3.75 0 0 1-5.812-3.227Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                </svg>
            @elseif ($insight['icon'] === 'savings')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 3.75v16.5m5.25-12.75c0-1.24-2.35-2.25-5.25-2.25S6.75 6.26 6.75 7.5 9.1 9.75 12 9.75s5.25 1.01 5.25 2.25-2.35 2.25-5.25 2.25-5.25 1.01-5.25 2.25S9.1 18.75 12 18.75s5.25-1.01 5.25-2.25" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                </svg>
            @else
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                </svg>
            @endif
        </span>
        <div class="min-w-0 flex-1">
            <span class="rounded-full px-2 py-0.5 text-xs font-bold {{ $c['badge'] }}">
                {{ $labelMap[$insight['type']] ?? 'Info' }}
            </span>
            <p class="mt-1.5 text-sm font-extrabold leading-snug {{ $c['title'] }}">{{ $insight['title'] }}</p>
            <p class="mt-1 text-xs leading-relaxed {{ $c['msg'] }}">{{ $insight['message'] }}</p>

            @isset($insight['detail'])
                <div class="mt-3 rounded-xl bg-white/70 px-3 py-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-600">{{ $insight['detail']['label'] }}</span>
                        <span class="text-xs font-extrabold {{ $c['title'] }}">{{ $insight['detail']['display'] }}</span>
                    </div>
                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-200/80">
                        <div class="h-full rounded-full {{ $c['bar'] }}" style="width: {{ $insight['detail']['percent'] }}%"></div>
                    </div>
                </div>
            @endisset

            @if ($action)
                <a href="{{ route($action['route']) }}" class="mt-3 inline-flex items-center gap-1 text-xs font-bold {{ $c['icon_text'] }} transition hover:underline">
                    {{ $action['label'] }}
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>
</article>
