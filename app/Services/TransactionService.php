<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\TransactionType;
use Exception;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    public function createTransaction(array $data)
    {
        return DB::transaction(function () use ($data) {
            $account = Account::findOrFail($data['account_id']);
            $type = TransactionType::findOrFail($data['transaction_type_id']);

            // Simpan transaksi
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'account_id' => $account->id,
                'category_id' => $data['category_id'],
                'transaction_type_id' => $type->id,
                'amount' => $data['amount'],
                'date' => $data['date'],
                'description' => $data['description'] ?? null,
            ]);

            // Update Saldo Rekening
            if ($type->code === 'income') {
                $account->increment('current_balance', $data['amount']);
            } elseif ($type->code === 'expense') {
                // Cek kecukupan saldo (Opsional: Bisa diubah jadi peringatan jika ingin saldo minus diizinkan)
                if ($account->current_balance < $data['amount']) {
                    throw new Exception('Saldo rekening tidak mencukupi untuk pengeluaran ini.');
                }
                $account->decrement('current_balance', $data['amount']);
            }

            return $transaction;
        });
    }

    public function updateTransaction(Transaction $transaction, array $data): Transaction
    {
        return DB::transaction(function () use ($transaction, $data) {
            $oldAmount = $transaction->amount;
            $oldAccount = $transaction->account;
            $oldType = $transaction->transactionType;

            // 1. Kembalikan saldo ke kondisi awal (Rollback)
            if ($oldType->code === 'income') {
                $oldAccount->decrement('current_balance', $oldAmount);
            } else {
                $oldAccount->increment('current_balance', $oldAmount);
            }

            // 2. Update data transaksi
            $transaction->update([
                'account_id' => $data['account_id'],
                'category_id' => $data['category_id'],
                'transaction_type_id' => $data['transaction_type_id'],
                'amount' => $data['amount'],
                'date' => $data['date'],
                'description' => $data['description'] ?? null,
            ]);

            // 3. Terapkan saldo baru berdasarkan data terbaru
            $newAccount = Account::findOrFail($data['account_id']);
            $newType = TransactionType::findOrFail($data['transaction_type_id']);

            if ($newType->code === 'income') {
                $newAccount->increment('current_balance', $data['amount']);
            } elseif ($newType->code === 'expense') {
                if ($newAccount->current_balance < $data['amount']) {
                    throw new Exception('Saldo rekening tidak mencukupi untuk pengeluaran ini.');
                }

                $newAccount->decrement('current_balance', $data['amount']);
            }

            return $transaction;
        });
    }

    public function deleteTransaction(Transaction $transaction)
    {
        return DB::transaction(function () use ($transaction) {
            $account = $transaction->account;
            $type = $transaction->transactionType;

            // Kembalikan saldo seperti semula (Rollback)
            if ($type->code === 'income') {
                $account->decrement('current_balance', $transaction->amount);
            } elseif ($type->code === 'expense') {
                $account->increment('current_balance', $transaction->amount);
            }

            $transaction->delete(); // Menggunakan SoftDeletes
        });
    }
}
