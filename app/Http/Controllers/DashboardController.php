<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\Saving;
use App\Models\Debt;
use App\Services\PredictionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(PredictionService $predictionService)
    {
        $userId = auth()->id();
        $now = Carbon::now();

        // 1. Ringkasan Data
        $totalBalance = Account::where('user_id', $userId)->where('is_active', true)->sum('current_balance');
        
        $incomeThisMonth = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn($q) => $q->where('code', 'income'))
            ->whereMonth('date', $now->month)
            ->whereYear('date', $now->year)
            ->sum('amount');

        $expenseThisMonth = Transaction::where('user_id', $userId)
            ->whereHas('transactionType', fn($q) => $q->where('code', 'expense'))
            ->whereMonth('date', $now->month)
            ->whereYear('date', $now->year)
            ->sum('amount');

        $totalSavings = Saving::where('user_id', $userId)->sum('current_amount');
        $totalDebt = Debt::where('user_id', $userId)->where('status', 'active')->sum('remaining_amount');

        // 2. Data Grafik (6 Bulan Terakhir)
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $chartLabels[] = $month->format('M Y');

            $chartIncome[] = Transaction::where('user_id', $userId)
                ->whereHas('transactionType', fn($q) => $q->where('code', 'income'))
                ->whereMonth('date', $month->month)
                ->whereYear('date', $month->year)
                ->sum('amount');

            $chartExpense[] = Transaction::where('user_id', $userId)
                ->whereHas('transactionType', fn($q) => $q->where('code', 'expense'))
                ->whereMonth('date', $month->month)
                ->whereYear('date', $month->year)
                ->sum('amount');
        }

        // 3. Data Prediksi
        $prediction = $predictionService->predictEndOfMonth();

        return view('dashboard', compact(
            'totalBalance', 'incomeThisMonth', 'expenseThisMonth', 
            'totalSavings', 'totalDebt', 'chartLabels', 'chartIncome', 'chartExpense', 'prediction'
        ));
    }
}