<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Debt;
use App\Models\Transaction;
use Carbon\Carbon;

class PredictionService
{
    /**
     * Memprediksi kondisi keuangan akhir bulan berjalan.
     *
     * Logika:
     * - Saldo saat ini sudah mencerminkan semua transaksi yang terjadi (pemasukan & pengeluaran sudah masuk).
     * - Yang diprediksi adalah: pemasukan dan pengeluaran yang BELUM terjadi (sisa bulan ini).
     * - Prediksi saldo akhir = saldo saat ini + estimasi pemasukan sisa bulan + estimasi pengeluaran sisa bulan.
     */
    public function predictEndOfMonth(): array
    {
        $userId = auth()->id();
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // 1. Saldo saat ini (sudah mencerminkan semua transaksi yang tercatat)
        $currentBalance = Account::where('user_id', $userId)->where('is_active', true)->sum('current_balance');

        // 2. Pemasukan & pengeluaran aktual bulan ini (sudah terjadi, sudah masuk saldo)
        $actualIncomeThisMonth = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn ($q) => $q->where('code', 'income'))
            ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->sum('amount');

        $actualExpenseThisMonth = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn ($q) => $q->where('code', 'expense'))
            ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->sum('amount');

        // 3. Rata-rata historis 3 bulan terakhir (bulan penuh, bukan bulan berjalan)
        $historicalStart = $now->copy()->subMonths(3)->startOfMonth()->toDateString();
        $historicalEnd = $now->copy()->subMonths(1)->endOfMonth()->toDateString();

        $historicalIncome = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn ($q) => $q->where('code', 'income'))
            ->whereBetween('date', [$historicalStart, $historicalEnd])
            ->sum('amount');

        $historicalExpense = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn ($q) => $q->where('code', 'expense'))
            ->whereBetween('date', [$historicalStart, $historicalEnd])
            ->sum('amount');

        $daysInMonth = $now->daysInMonth;
        $daysPassed = $now->day;
        $daysRemaining = max(0, $daysInMonth - $daysPassed);

        // Rata-rata per bulan (dari 3 bulan historis)
        // Jika tidak ada data historis, gunakan data bulan berjalan sebagai estimasi
        $avgMonthlyIncome = $historicalIncome > 0
            ? $historicalIncome / 3
            : ($actualIncomeThisMonth / $daysPassed) * $daysInMonth;

        $avgMonthlyExpense = $historicalExpense > 0
            ? $historicalExpense / 3
            : ($actualExpenseThisMonth / $daysPassed) * $daysInMonth;

        // 5. Estimasi pemasukan & pengeluaran yang masih akan terjadi (sisa bulan)
        $avgDailyIncome = $avgMonthlyIncome / $daysInMonth;
        $avgDailyExpense = $avgMonthlyExpense / $daysInMonth;

        $estimatedRemainingIncome = $avgDailyIncome * $daysRemaining;
        $estimatedRemainingExpense = $avgDailyExpense * $daysRemaining;

        // 6. Cicilan utang aktif sebagai tambahan pengeluaran wajib sisa bulan
        // Hanya tambahkan jika belum mendekati akhir bulan (ada sisa hari)
        $monthlyDebtInstallments = Debt::where('user_id', $userId)
            ->where('status', 'active')
            ->sum('monthly_installment');

        // Proporsikan cicilan sesuai sisa hari (jika sudah hari terakhir, tidak ada lagi)
        $remainingDebtInstallments = $daysRemaining > 0
            ? $monthlyDebtInstallments * ($daysRemaining / $daysInMonth)
            : 0;

        // 7. Prediksi saldo akhir bulan
        // Saldo saat ini sudah include semua transaksi yang terjadi.
        // Tambahkan estimasi yang BELUM terjadi: pemasukan sisa - pengeluaran sisa - cicilan sisa.
        $predictedEndBalance = $currentBalance
            + $estimatedRemainingIncome
            - $estimatedRemainingExpense
            - $remainingDebtInstallments;

        // Estimasi total pemasukan & pengeluaran bulan ini (aktual + sisa)
        $predictedTotalIncome = $actualIncomeThisMonth + $estimatedRemainingIncome;
        $predictedTotalExpense = $actualExpenseThisMonth + $estimatedRemainingExpense + $remainingDebtInstallments;

        return [
            'current_balance' => $currentBalance,
            'predicted_income' => $predictedTotalIncome,
            'predicted_expense' => $predictedTotalExpense,
            'predicted_end_balance' => $predictedEndBalance,
            'assumptions' => [
                ['label' => 'Data historis',               'value' => 'Rata-rata 3 bulan terakhir',                        'type' => 'text'],
                ['label' => 'Rata-rata pemasukan/bulan',   'value' => $avgMonthlyIncome,                                   'type' => 'currency'],
                ['label' => 'Rata-rata pengeluaran/bulan', 'value' => $avgMonthlyExpense,                                  'type' => 'currency'],
                ['label' => 'Sisa hari di bulan ini',      'value' => $daysRemaining.' Hari',                           'type' => 'text'],
                ['label' => 'Estimasi pemasukan sisa',     'value' => $estimatedRemainingIncome,                           'type' => 'currency'],
                ['label' => 'Estimasi pengeluaran sisa',   'value' => $estimatedRemainingExpense,                          'type' => 'currency'],
                ['label' => 'Cicilan utang sisa bulan',    'value' => $remainingDebtInstallments,                          'type' => 'currency'],
            ],
            'confidence_level' => ($historicalIncome > 0 || $historicalExpense > 0) ? 85 : 50,
        ];
    }

    /**
     * Simulasi Keuangan — menguji dampak perubahan skenario terhadap prediksi.
     */
    public function simulate(float $incomeChange, float $expenseChange, float $newPurchase): array
    {
        $basePrediction = $this->predictEndOfMonth();

        // Simulasi: ubah prediksi saldo akhir berdasarkan skenario tambahan
        $simulatedBalance = $basePrediction['predicted_end_balance']
            + $incomeChange
            - $expenseChange
            - $newPurchase;

        return [
            'base' => $basePrediction,
            'simulated_end_balance' => $simulatedBalance,
            'impact' => $simulatedBalance - $basePrediction['predicted_end_balance'],
        ];
    }
}
