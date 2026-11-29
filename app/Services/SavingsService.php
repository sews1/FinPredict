<?php
namespace App\Services;

use App\Models\Account;
use App\Models\Saving;
use App\Models\FinancialGoal;
use App\Models\GoalContribution;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Exception;

class SavingsService
{
    // Fungsi untuk setor ke Tabungan Umum
    public function depositToSaving(array $data)
    {
        return DB::transaction(function () use ($data) {
            $account = Account::findOrFail($data['account_id']);
            $saving = Saving::findOrFail($data['saving_id']);
            $amount = $data['amount'];

            if ($account->current_balance < $amount) {
                throw new Exception("Saldo rekening tidak mencukupi untuk menabung.");
            }

            // 1. Buat transaksi pengeluaran (agar tercatat di cashflow)
            $expenseType = TransactionType::where('code', 'expense')->first();
            
            // Cari/buat kategori "Tabungan"
            $category = Category::firstOrCreate(
                ['user_id' => auth()->id(), 'name' => 'Tabungan/Investasi', 'type' => 'expense']
            );

            Transaction::create([
                'user_id' => auth()->id(),
                'account_id' => $account->id,
                'category_id' => $category->id,
                'transaction_type_id' => $expenseType->id,
                'amount' => $amount,
                'date' => $data['date'],
                'description' => "Setoran Tabungan: " . $saving->name,
            ]);

            // 2. Kurangi saldo rekening
            $account->decrement('current_balance', $amount);

            // 3. Tambah saldo tabungan
            $saving->increment('current_amount', $amount);

            return true;
        });
    }

    // Fungsi untuk setor ke Target Finansial (Goal)
    public function contributeToGoal(array $data)
    {
        return DB::transaction(function () use ($data) {
            $account = Account::findOrFail($data['account_id']);
            $goal = FinancialGoal::findOrFail($data['goal_id']);
            $amount = $data['amount'];

            if ($account->current_balance < $amount) {
                throw new Exception("Saldo rekening tidak mencukupi untuk kontribusi target.");
            }

            // 1. Buat transaksi pengeluaran
            $expenseType = TransactionType::where('code', 'expense')->first();
            $category = Category::firstOrCreate(
                ['user_id' => auth()->id(), 'name' => 'Target Keuangan', 'type' => 'expense']
            );

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'account_id' => $account->id,
                'category_id' => $category->id,
                'transaction_type_id' => $expenseType->id,
                'amount' => $amount,
                'date' => $data['date'],
                'description' => "Kontribusi Target: " . $goal->name,
            ]);

            // 2. Catat di tabel goal_contributions
            GoalContribution::create([
                'goal_id' => $goal->id,
                'account_id' => $account->id,
                'transaction_id' => $transaction->id,
                'amount' => $amount,
                'date' => $data['date'],
            ]);

            // 3. Kurangi saldo rekening & tambah dana target
            $account->decrement('current_balance', $amount);
            $goal->increment('current_amount', $amount);

            return true;
        });
    }
}