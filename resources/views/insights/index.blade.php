<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">AI Insights</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Smart Financial Insights</h1>
                <p class="mt-1.5 text-sm text-slate-500">Analisis pola keuangan Anda secara otomatis, diperbarui setiap saat.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Status banner --}}
            @if ($insights->isEmpty())
                <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center shadow-sm">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-500">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                        </svg>
                    </span>
                    <h2 class="mt-5 text-xl font-extrabold text-slate-800">Kondisi keuangan Anda sehat!</h2>
                    <p class="mt-2 max-w-md text-sm text-slate-500">
                        Tidak ada pola yang perlu diwaspadai saat ini. Sistem akan mendeteksi secara otomatis jika ada perubahan yang perlu diperhatikan.
                    </p>
                    <a href="{{ route('transactions.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M12 5v14m-7-7h14" stroke-linecap="round" stroke-width="2" />
                        </svg>
                        Catat transaksi baru
                    </a>
                </div>
            @else
                {{-- Health score + ringkasan severity --}}
                @php
                    $dangerCount  = $insights->where('type', 'danger')->count();
                    $warningCount = $insights->where('type', 'warning')->count();
                    $successCount = $insights->where('type', 'success')->count();
                    $infoCount    = $insights->where('type', 'info')->count();

                    $scoreLabel = $healthScore >= 80 ? 'Sangat Sehat'
                        : ($healthScore >= 60 ? 'Sehat'
                        : ($healthScore >= 40 ? 'Perlu Perhatian'
                        : 'Kritis'));
                    $scoreColor = $healthScore >= 80 ? 'text-emerald-600'
                        : ($healthScore >= 60 ? 'text-blue-600'
                        : ($healthScore >= 40 ? 'text-amber-600' : 'text-rose-600'));
                    $scoreStroke = $healthScore >= 80 ? '#059669'
                        : ($healthScore >= 60 ? '#2563eb'
                        : ($healthScore >= 40 ? '#d97706' : '#e11d48'));
                    $scoreOffset = 220 - (int) round(($healthScore / 100) * 220);
                @endphp

                <section aria-labelledby="score-heading">
                    <div class="flex flex-col items-center gap-6 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:gap-10 sm:p-8">
                        <div class="relative shrink-0">
                            <svg class="h-36 w-36 -rotate-90" viewBox="0 0 100 100" role="img" aria-label="Skor kesehatan keuangan {{ $healthScore }} dari 100">
                                <circle cx="50" cy="50" r="35" fill="none" stroke="#e2e8f0" stroke-width="8"/>
                                <circle cx="50" cy="50" r="35" fill="none" stroke="{{ $scoreStroke }}" stroke-width="8"
                                    stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="{{ $scoreOffset }}"
                                    style="transition: stroke-dashoffset 1s ease;"/>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <p class="text-3xl font-extrabold {{ $scoreColor }}">{{ $healthScore }}</p>
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">dari 100</p>
                            </div>
                        </div>
                        <div class="text-center sm:text-left">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Skor kesehatan keuangan</p>
                            <h2 id="score-heading" class="mt-1 text-2xl font-extrabold tracking-tight {{ $scoreColor }}">{{ $scoreLabel }}</h2>
                            <p class="mt-2 max-w-lg text-sm leading-6 text-slate-500">
                                Skor dihitung dari seluruh pola yang terdeteksi bulan ini: kenaikan pengeluaran,
                                rasio belanja terhadap pemasukan, laju pengeluaran, dan proyeksi saldo akhir bulan.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Ringkasan severity --}}
                    <h2 id="summary-heading" class="sr-only">Ringkasan insights</h2>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-center shadow-sm">
                            <p class="text-3xl font-extrabold text-rose-600">{{ $dangerCount }}</p>
                            <p class="mt-1 text-xs font-bold text-rose-700">Perhatian</p>
                        </div>
                        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-center shadow-sm">
                            <p class="text-3xl font-extrabold text-amber-600">{{ $warningCount }}</p>
                            <p class="mt-1 text-xs font-bold text-amber-700">Waspada</p>
                        </div>
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-center shadow-sm">
                            <p class="text-3xl font-extrabold text-emerald-600">{{ $successCount }}</p>
                            <p class="mt-1 text-xs font-bold text-emerald-700">Positif</p>
                        </div>
                        <div class="rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 text-center shadow-sm">
                            <p class="text-3xl font-extrabold text-blue-600">{{ $infoCount }}</p>
                            <p class="mt-1 text-xs font-bold text-blue-700">Info</p>
                        </div>
                    </div>
                </section>

                {{-- Grup per severity: Perhatian dulu, lalu Waspada, Positif, Info --}}
                @foreach ([
                    ['type' => 'danger',  'label' => 'Perlu Perhatian Segera',  'desc' => 'Kondisi keuangan yang membutuhkan tindakan secepatnya.'],
                    ['type' => 'warning', 'label' => 'Perlu Diwaspadai',         'desc' => 'Pola yang mulai menunjukkan tanda-tanda perlu diperhatikan.'],
                    ['type' => 'info',    'label' => 'Informasi',                'desc' => 'Fakta menarik tentang pola keuangan Anda bulan ini.'],
                    ['type' => 'success', 'label' => 'Kabar Baik',               'desc' => 'Pola positif yang perlu dipertahankan.'],
                ] as $group)
                    @php $grouped = $insights->where('type', $group['type']); @endphp
                    @if ($grouped->isNotEmpty())
                        <section aria-labelledby="group-{{ $group['type'] }}-heading">
                            <div class="mb-4">
                                <h2 id="group-{{ $group['type'] }}-heading" class="text-lg font-extrabold tracking-tight text-slate-900">
                                    {{ $group['label'] }}
                                </h2>
                                <p class="mt-0.5 text-sm text-slate-500">{{ $group['desc'] }}</p>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                @foreach ($grouped as $insight)
                                    @include('insights._card', ['insight' => $insight])
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach

                {{-- Disclaimer --}}
                <div class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-500 shadow-sm">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                    </svg>
                    <p class="leading-relaxed">
                        Insights ini dihasilkan otomatis berdasarkan data transaksi Anda dan bersifat informatif.
                        Untuk keputusan keuangan yang besar, pertimbangkan untuk berkonsultasi dengan konsultan keuangan bersertifikat.
                        Anda juga bisa mendiskusikan kondisi keuangan dengan <a href="{{ route('ai-consultant.index') }}" class="font-semibold text-indigo-600 hover:underline">Konsultan AI</a>.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
