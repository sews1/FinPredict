<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class FinancialInsightsService
{
    /**
     * TTL cache insight per pengguna.
     */
    private const CACHE_TTL = 600;

    /**
     * Deteksi pola keuangan otomatis.
     *
     * Setiap insight berisi:
     *   - type    : 'warning' | 'danger' | 'info' | 'success'
     *   - icon    : kunci ikon untuk view
     *   - title   : judul singkat
     *   - message : penjelasan detail
     *   - value   : nilai numerik terkait
     *   - detail  : (opsional) label, display, percent untuk progress bar
     */
    public function generate(?User $user = null): Collection
    {
        $user ??= auth()->user();

        if ($user === null) {
            return collect();
        }

        $cached = Cache::remember(
            $this->cacheKey($user),
            self::CACHE_TTL,
            fn () => $this->compute($user)->all(),  // simpan sebagai plain array
        );

        // Pastikan selalu Collection — lindungi dari cached value yang rusak.
        if (! is_array($cached)) {
            $this->flush($user);

            return $this->compute($user);
        }

        return collect($cached);
    }

    /**
     * Skor kesehatan keuangan 0-100 berdasarkan insight yang terdeteksi.
     */
    public function healthScore(?User $user = null): int
    {
        $insights = $this->generate($user);

        $score = 100;

        foreach ($insights as $insight) {
            $score -= match ($insight['type']) {
                'danger' => 30,
                'warning' => 12,
                'success' => -8,
                default => 0,
            };
        }

        return max(0, min(100, $score));
    }

    /**
     * Hapus cache insight pengguna (dipanggil saat data berubah).
     */
    public function flush(User $user): void
    {
        Cache::forget($this->cacheKey($user));
    }

    public function flushCurrent(): void
    {
        if (($user = auth()->user()) !== null) {
            $this->flush($user);
        }
    }

    // -------------------------------------------------------------------------
    // Perhitungan inti
    // -------------------------------------------------------------------------

    private function compute(User $user): Collection
    {
        $now = Carbon::now();

        $data = $this->collectData($user, $now);

        $insights = collect()
            ->merge($this->detectSpendingIncrease($data))
            ->merge($this->detectTopExpenseCategory($user, $now, $data))
            ->merge($this->detectOverspending($data))
            ->merge($this->detectExpensePacing($data, $now))
            ->merge($this->detectSavingsRate($data, $now))
            ->merge($this->detectLowBalanceRisk($data, $now));

        // Insight paling kritis tampil lebih dulu.
        $order = ['danger' => 0, 'warning' => 1, 'success' => 2, 'info' => 3];

        return $insights
            ->sortBy(fn (array $insight) => $order[$insight['type']] ?? 9)
            ->values();
    }

    /**
     * Kumpulkan semua angka yang dibutuhkan detektor dalam jumlah query minimal.
     */
    private function collectData(User $user, Carbon $now): array
    {
        $currentStart = $now->copy()->startOfMonth();
        $currentEnd = $now->copy()->endOfMonth();
        $previousStart = $now->copy()->subMonth()->startOfMonth();
        $previousEnd = $now->copy()->subMonth()->endOfMonth();
        $historyStart = $now->copy()->subMonths(3)->startOfMonth();
        $historyEnd = $previousEnd;

        $uid = $user->id;

        // Fungsi bantu: sum transaksi dalam rentang tanggal.
        $sum = function (string $typeCode, string $from, string $to) use ($uid): float {
            return (float) Transaction::query()
                ->where('user_id', $uid)
                ->whereBetween('date', [$from, $to])
                ->whereHas('transactionType', fn ($q) => $q->where('code', $typeCode))
                ->sum('amount');
        };

        // Baseline historis 3 bulan penuh.
        $historyExpense = $sum('expense', $historyStart->toDateString(), $historyEnd->toDateString());
        $historyIncome = $sum('income', $historyStart->toDateString(), $historyEnd->toDateString());

        return [
            'now' => $now,
            'income_this' => $sum('income', $currentStart->toDateString(), $currentEnd->toDateString()),
            'expense_this' => $sum('expense', $currentStart->toDateString(), $currentEnd->toDateString()),
            'income_prev' => $sum('income', $previousStart->toDateString(), $previousEnd->toDateString()),
            'expense_prev' => $sum('expense', $previousStart->toDateString(), $previousEnd->toDateString()),
            'avg_income' => $historyIncome / 3,
            'avg_expense' => $historyExpense / 3,
            'has_history' => $historyExpense > 0,
            'current_balance' => (float) Account::where('user_id', $uid)
                ->where('is_active', true)
                ->sum('current_balance'),
        ];
    }

    // -------------------------------------------------------------------------
    // 1. Pengeluaran meningkat dibanding bulan sebelumnya
    // -------------------------------------------------------------------------

    private function detectSpendingIncrease(array $data): array
    {
        $thisMonth = $data['expense_this'];

        if ($data['expense_prev'] <= 0 || $thisMonth <= 0) {
            return [];
        }

        $changePercent = (($thisMonth - $data['expense_prev']) / $data['expense_prev']) * 100;

        if ($changePercent >= 20) {
            $rounded = round($changePercent, 1);

            return [[
                'type' => $changePercent >= 50 ? 'danger' : 'warning',
                'icon' => 'trending-up',
                'title' => 'Pengeluaran naik '.$rounded.'% dari bulan lalu',
                'message' => 'Pengeluaran bulan ini Rp '.number_format($thisMonth, 0, ',', '.')
                    .', naik dari Rp '.number_format($data['expense_prev'], 0, ',', '.')
                    .' bulan lalu. Periksa kategori mana yang melonjak.',
                'value' => $changePercent,
                'detail' => [
                    'label' => 'Kenaikan dari bulan lalu',
                    'display' => '+'.$rounded.'%',
                    'percent' => min(100, (int) round(abs($changePercent))),
                ],
            ]];
        }

        if ($changePercent <= -15) {
            return [[
                'type' => 'success',
                'icon' => 'trending-down',
                'title' => 'Pengeluaran turun '.abs(round($changePercent, 1)).'%',
                'message' => 'Bagus! Pengeluaran bulan ini Rp '.number_format($thisMonth, 0, ',', '.')
                    .', lebih hemat dari bulan lalu (Rp '.number_format($data['expense_prev'], 0, ',', '.').').',
                'value' => $changePercent,
                'detail' => [
                    'label' => 'Penurunan dari bulan lalu',
                    'display' => abs(round($changePercent, 1)).'%',
                    'percent' => min(100, (int) round(abs($changePercent))),
                ],
            ]];
        }

        return [];
    }

    // -------------------------------------------------------------------------
    // 2. Kategori pengeluaran terbesar bulan ini
    // -------------------------------------------------------------------------

    private function detectTopExpenseCategory(User $user, Carbon $now, array $data): array
    {
        if ($data['expense_this'] <= 0) {
            return [];
        }

        $topCategory = Transaction::query()
            ->where('transactions.user_id', $user->id)
            ->whereHas('transactionType', fn ($q) => $q->where('code', 'expense'))
            ->whereMonth('transactions.date', $now->month)
            ->whereYear('transactions.date', $now->year)
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->selectRaw('categories.name as category_name, SUM(transactions.amount) as total')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->first();

        if (! $topCategory) {
            return [];
        }

        $percent = round(($topCategory->total / $data['expense_this']) * 100, 1);

        return [[
            'type' => $percent >= 50 ? 'warning' : 'info',
            'icon' => 'chart-pie',
            'title' => '"'.$topCategory->category_name.'" adalah pengeluaran terbesar',
            'message' => 'Kategori ini menyerap '.$percent.'% dari total pengeluaran bulan ini'
                .' (Rp '.number_format($topCategory->total, 0, ',', '.').').',
            'value' => (float) $topCategory->total,
            'detail' => [
                'label' => 'Porsi dari total pengeluaran',
                'display' => $percent.'%',
                'percent' => min(100, (int) $percent),
            ],
        ]];
    }

    // -------------------------------------------------------------------------
    // 3. Kebiasaan belanja berlebihan — expense > income bulan ini
    // -------------------------------------------------------------------------

    private function detectOverspending(array $data): array
    {
        $income = $data['income_this'];
        $expense = $data['expense_this'];

        if ($income <= 0 || $expense <= 0) {
            return [];
        }

        $ratio = $expense / $income;
        $percent = round($ratio * 100, 1);

        if ($ratio < 0.9) {
            return [];
        }

        return [[
            'type' => $ratio >= 1.0 ? 'danger' : 'warning',
            'icon' => 'exclamation-triangle',
            'title' => $ratio >= 1.0
                ? 'Pengeluaran melebihi pemasukan!'
                : 'Pengeluaran hampir menyamai pemasukan ('.$percent.'%)',
            'message' => 'Pemasukan bulan ini Rp '.number_format($income, 0, ',', '.')
                .', pengeluaran Rp '.number_format($expense, 0, ',', '.')
                .'. '.($ratio >= 1.0
                    ? 'Anda menggunakan tabungan atau saldo cadangan. Segera kurangi pengeluaran.'
                    : 'Hanya tersisa '.round((1 - $ratio) * 100, 1).'% dari pemasukan. Waspadai pengeluaran sisa bulan.'),
            'value' => $ratio,
            'detail' => [
                'label' => 'Rasio pengeluaran terhadap pemasukan',
                'display' => $percent.'%',
                'percent' => min(100, (int) $percent),
            ],
        ]];
    }

    // -------------------------------------------------------------------------
    // 4. Laju pengeluaran lebih cepat dari biasanya (expense pacing)
    // -------------------------------------------------------------------------

    private function detectExpensePacing(array $data, Carbon $now): array
    {
        if (! $data['has_history']) {
            return [];
        }

        $daysInMonth = $now->daysInMonth;
        $elapsed = $now->day;
        $elapsedPct = $elapsed / $daysInMonth;

        // Posisi pengeluaran dibanding kebiasaan: seharusnya sudah terpakai
        // avg_expense * elapsedPct pada titik ini di bulan.
        $expectedByNow = $data['avg_expense'] * $elapsedPct;
        $actual = $data['expense_this'];

        if ($expectedByNow <= 0 || $actual <= 0) {
            return [];
        }

        $pacingRatio = $actual / $expectedByNow;

        if ($pacingRatio < 1.4) {
            return [];
        }

        $percent = round($pacingRatio * 100, 1);

        return [[
            'type' => $pacingRatio >= 2.0 ? 'danger' : 'warning',
            'icon' => 'fire',
            'title' => 'Laju pengeluaran '.$percent.'% lebih cepat dari biasanya',
            'message' => 'Pada hari ke-'.$elapsed.' dari '.$daysInMonth
                .', biasanya Anda sudah mengeluarkan sekitar Rp '.number_format($expectedByNow, 0, ',', '.')
                .'. Bulan ini sudah Rp '.number_format($actual, 0, ',', '.')
                .'. Jika terus berlanjut, total bulan ini bisa mencapai Rp '
                .number_format($actual / max($elapsedPct, 0.01), 0, ',', '.').'.',
            'value' => $pacingRatio,
            'detail' => [
                'label' => 'Kecepatan pengeluaran vs kebiasaan',
                'display' => $percent.'%',
                'percent' => min(100, (int) $percent),
            ],
        ]];
    }

    // -------------------------------------------------------------------------
    // 5. Rasio tabungan positif (savings rate)
    // -------------------------------------------------------------------------

    private function detectSavingsRate(array $data, Carbon $now): array
    {
        $income = $data['income_this'];
        $expense = $data['expense_this'];

        // Minimal bulan sudah berjalan separuh agar rasio bermakna.
        if ($income <= 0 || $now->day < ($now->daysInMonth / 2)) {
            return [];
        }

        $rate = ($income - $expense) / $income;

        if ($rate < 0.2) {
            return [];
        }

        $percent = round($rate * 100, 1);

        return [[
            'type' => 'success',
            'icon' => 'savings',
            'title' => 'Anda menyimpan '.$percent.'% dari pemasukan',
            'message' => 'Dari pemasukan Rp '.number_format($income, 0, ',', '.')
                .', sejauh ini Rp '.number_format($income - $expense, 0, ',', '.')
                .' belum terpakai. Di atas standar sehat 20%. Pertahankan!',
            'value' => $rate,
            'detail' => [
                'label' => 'Rasio tabungan dari pemasukan',
                'display' => $percent.'%',
                'percent' => min(100, (int) $percent),
            ],
        ]];
    }

    // -------------------------------------------------------------------------
    // 6. Potensi kekurangan saldo — memperhitungkan pemasukan yang diharapkan
    // -------------------------------------------------------------------------

    private function detectLowBalanceRisk(array $data, Carbon $now): array
    {
        $daysInMonth = $now->daysInMonth;
        $daysRemaining = $daysInMonth - $now->day;

        if ($daysRemaining <= 0) {
            return [];
        }

        $currentBalance = $data['current_balance'];

        // Laju pengeluaran & pemasukan harian: pakai bulan berjalan,
        // jatuh kembali ke rata-rata historis bila bulan baru dimulai.
        $daysPassed = max($now->day, 1);

        $avgDailyExpense = $data['expense_this'] > 0
            ? $data['expense_this'] / $daysPassed
            : $data['avg_expense'] / $daysInMonth;

        $avgDailyIncome = $data['income_this'] > 0
            ? $data['income_this'] / $daysPassed
            : $data['avg_income'] / $daysInMonth;

        if ($avgDailyExpense <= 0) {
            return [];
        }

        $estimatedRemainingExpense = $avgDailyExpense * $daysRemaining;
        $estimatedRemainingIncome = $avgDailyIncome * $daysRemaining;

        $projectedBalance = $currentBalance
            - $estimatedRemainingExpense
            + $estimatedRemainingIncome;

        if ($projectedBalance < 0) {
            return [[
                'type' => 'danger',
                'icon' => 'shield-exclamation',
                'title' => 'Risiko kekurangan saldo akhir bulan',
                'message' => 'Berdasarkan pola harian (keluar Rp '.number_format($avgDailyExpense, 0, ',', '.')
                    .($estimatedRemainingIncome > 0 ? ', masuk Rp '.number_format($avgDailyIncome, 0, ',', '.') : '')
                    .' per hari), saldo diperkirakan defisit Rp '.number_format(abs($projectedBalance), 0, ',', '.')
                    .' pada akhir bulan. Kurangi pengeluaran atau siapkan dana cadangan.',
                'value' => $projectedBalance,
                'detail' => [
                    'label' => 'Proyeksi saldo tersisa',
                    'display' => 'Defisit Rp '.number_format(abs($projectedBalance), 0, ',', '.'),
                    'percent' => 0,
                ],
            ]];
        }

        if ($projectedBalance < $currentBalance * 0.15 && $currentBalance > 0) {
            $safetyPercent = (int) min(100, round(($projectedBalance / $currentBalance) * 100));

            return [[
                'type' => 'warning',
                'icon' => 'shield-exclamation',
                'title' => 'Saldo akhir bulan diperkirakan tipis',
                'message' => 'Proyeksi saldo tersisa hanya Rp '.number_format($projectedBalance, 0, ',', '.')
                    .' setelah estimasi pengeluaran sisa '.$daysRemaining.' hari ke depan.',
                'value' => $projectedBalance,
                'detail' => [
                    'label' => 'Saldo tersisa vs saldo sekarang',
                    'display' => 'Rp '.number_format($projectedBalance, 0, ',', '.'),
                    'percent' => $safetyPercent,
                ],
            ]];
        }

        return [];
    }

    private function cacheKey(User $user): string
    {
        return 'financial-insights:'.$user->id.':'.now()->format('Y-m');
    }
}
