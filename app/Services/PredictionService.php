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
     */
    public function predictEndOfMonth(): array
    {
        $userId = auth()->id();
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // 1. Saldo Saat Ini (Aktual)
        $currentBalance = Account::where('user_id', $userId)->where('is_active', true)->sum('current_balance');

        // 2. Estimasi Pemasukan (Rata-rata 3 bulan terakhir)
        $avgIncome = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn ($query) => $query->where('code', 'income'))
            ->where('date', '>=', $now->copy()->subMonths(3)->startOfMonth())
            ->where('date', '<', $startOfMonth)
            ->sum('amount') / 3;

        // 3. Estimasi Pengeluaran Harian (Rata-rata 3 bulan terakhir)
        $avgMonthlyExpense = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn ($query) => $query->where('code', 'expense'))
            ->where('date', '>=', $now->copy()->subMonths(3)->startOfMonth())
            ->where('date', '<', $startOfMonth)
            ->sum('amount') / 3;

        // 4. Sisa Hari & Pengeluaran yang Sudah Terjadi Bulan Ini
        $daysInMonth = $now->daysInMonth;
        $daysPassed = $now->day;
        $daysRemaining = $daysInMonth - $daysPassed;

        $actualIncomeThisMonth = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn ($query) => $query->where('code', 'income'))
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $actualExpenseThisMonth = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn ($query) => $query->where('code', 'expense'))
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        // 5. Proyeksi Pengeluaran Sisa Bulan Ini (Berdasarkan rata-rata harian historis)
        $avgDailyExpense = $avgMonthlyExpense / 30;
        $predictedRemainingExpense = $avgDailyExpense * $daysRemaining;

        // 6. Kewajiban Rutin (Sisa Cicilan Utang yang jatuh tempo bulan ini)
        // Asumsi sederhana: Menambahkan total cicilan utang aktif sebagai pengeluaran wajib
        $monthlyDebtInstallments = Debt::where('user_id', $userId)
            ->where('status', 'active')
            ->sum('monthly_installment');

        // 7. Kalkulasi Prediksi
        // Prediksi Pemasukan = Aktual bulan ini + (Rata-rata Historis - Aktual) -> Jika aktual 0, pakai rata-rata. Jika ada aktual, anggap aktual adalah total bulan ini.
        $predictedTotalIncome = max($actualIncomeThisMonth, $avgIncome);

        // Prediksi Pengeluaran = Aktual bulan ini + Proyeksi sisa hari + Cicilan Utang
        // (Mencegah double counting jika cicilan utang sudah dicatat manual di transaksi, kita asumsikan cicilan di tabel debt belum dibayar bulan ini)
        $predictedTotalExpense = $actualExpenseThisMonth + $predictedRemainingExpense + $monthlyDebtInstallments;

        // Prediksi Saldo Akhir
        $predictedEndBalance = $currentBalance + ($predictedTotalIncome - $actualIncomeThisMonth) - $predictedTotalExpense;

        return [
            'current_balance' => $currentBalance,
            'predicted_income' => $predictedTotalIncome,
            'predicted_expense' => $predictedTotalExpense,
            'predicted_end_balance' => $predictedEndBalance,
            'assumptions' => [
                ['label' => 'Data historis', 'value' => 'Rata-rata 3 bulan terakhir', 'type' => 'text'],
                ['label' => 'Rata-rata pengeluaran/bulan', 'value' => $avgMonthlyExpense, 'type' => 'currency'],
                ['label' => 'Rata-rata pemasukan/bulan', 'value' => $avgIncome, 'type' => 'currency'],
                ['label' => 'Sisa hari di bulan ini', 'value' => $daysRemaining.' Hari', 'type' => 'text'],
                ['label' => 'Estimasi pengeluaran sisa hari', 'value' => $predictedRemainingExpense, 'type' => 'currency'],
                ['label' => 'Total cicilan utang aktif', 'value' => $monthlyDebtInstallments, 'type' => 'currency'],
            ],
            'confidence_level' => $avgMonthlyExpense > 0 ? 85 : 50,
        ];
    }

    /**
     * Simulasi Keuangan
     */
    public function simulate(float $incomeChange, float $expenseChange, float $newPurchase): array
    {
        $basePrediction = $this->predictEndOfMonth();

        $simulatedBalance = $basePrediction['current_balance']
            + ($basePrediction['predicted_income'] + $incomeChange)
            - ($basePrediction['predicted_expense'] + $expenseChange)
            - $newPurchase;

        return [
            'base' => $basePrediction,
            'simulated_end_balance' => $simulatedBalance,
            'impact' => $simulatedBalance - $basePrediction['predicted_end_balance'],
        ];
    }
}
