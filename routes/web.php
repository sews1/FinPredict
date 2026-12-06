<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AiConsultantController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\FinancialGoalController;
use App\Http\Controllers\InsightsController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul Rekening
    Route::resource('accounts', AccountController::class);

    // Modul Transaksi (Pemasukan & Pengeluaran)
    Route::resource('transactions', TransactionController::class);
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Modul Transfer
    Route::get('transfers/create', [TransferController::class, 'create'])->name('transfers.create');
    Route::post('transfers', [TransferController::class, 'store'])->name('transfers.store');

    Route::resource('goals', FinancialGoalController::class);
    Route::post('goals/contribute', [FinancialGoalController::class, 'contribute'])->name('goals.contribute');

    // Savings
    Route::resource('savings', SavingsController::class);
    Route::post('savings/deposit', [SavingsController::class, 'deposit'])->name('savings.deposit');

    // Debts
    Route::resource('debts', DebtController::class);
    Route::post('debts/pay', [DebtController::class, 'pay'])->name('debts.pay');

    // Wishlists
    Route::resource('wishlists', WishlistController::class);

    // Prediction Engine
    Route::get('predictions', [PredictionController::class, 'index'])->name('predictions.index');
    Route::post('predictions/simulate', [PredictionController::class, 'simulate'])->name('predictions.simulate');

    // Smart Financial Insights
    Route::get('insights', [InsightsController::class, 'index'])->name('insights.index');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');

    Route::get('ai-consultant', [AiConsultantController::class, 'index'])->name('ai-consultant.index');
    Route::post('ai-consultant', [AiConsultantController::class, 'store'])->name('ai-consultant.store');
    Route::delete('ai-consultant', [AiConsultantController::class, 'clear'])->name('ai-consultant.clear');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
