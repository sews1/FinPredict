<?php
namespace App\Services;

use App\Models\Account;
use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Exception;

class DebtService
{
    public function payDebt(array $data)
    {
        return DB::transaction(function () use ($data) {
            $account = Account::findOrFail($data['account_id']);
            $debt = Debt::findOrFail($data['debt_id']);
            $amount = $data['amount'];

            if ($account->current_balance < $amount) {
                throw new Exception("Saldo rekening tidak mencukupi untuk membayar utang.");
            }

            if ($amount > $debt->remaining_amount) {
                throw new Exception("Nominal pembayaran melebihi sisa utang.");
            }

            // 1. Catat sebagai Pengeluaran (Expense)
            $expenseType = TransactionType::where('code', 'expense')->first();
            $category = Category::firstOrCreate(
                ['user_id' => auth()->id(), 'name' => 'Cicilan & Utang', 'type' => 'expense']
            );

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'account_id' => $account->id,
                'category_id' => $category->id,
                'transaction_type_id' => $expenseType->id,
                'amount' => $amount,
                'date' => $data['date'],
                'description' => "Pembayaran Utang: " . $debt->name,
            ]);

            // 2. Catat di tabel debt_payments
            DebtPayment::create([
                'debt_id' => $debt->id,
                'transaction_id' => $transaction->id,
                'amount' => $amount,
                'payment_date' => $data['date'],
            ]);

            // 3. Potong saldo rekening & kurangi sisa utang
            $account->decrement('current_balance', $amount);
            $debt->decrement('remaining_amount', $amount);

            // 4. Jika lunas, ubah status
            if ($debt->remaining_amount <= 0) {
                $debt->update(['status' => 'paid']);
            }

            return true;
        });
    }
}