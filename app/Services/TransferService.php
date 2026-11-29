<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;
use Exception;

class TransferService
{
    public function executeTransfer(array $data)
    {
        return DB::transaction(function () use ($data) {
            $source = Account::findOrFail($data['source_account_id']);
            $destination = Account::findOrFail($data['destination_account_id']);

            if ($source->id === $destination->id) {
                throw new Exception("Rekening asal dan tujuan tidak boleh sama.");
            }

            if ($source->current_balance < $data['amount']) {
                throw new Exception("Saldo rekening asal tidak mencukupi.");
            }

            // Catat di tabel transfers (TIDAK masuk tabel transactions agar tidak dihitung sebagai income/expense)
            Transfer::create([
                'user_id' => auth()->id(),
                'source_account_id' => $source->id,
                'destination_account_id' => $destination->id,
                'amount' => $data['amount'],
                'date' => $data['date'],
                'description' => $data['description'] ?? null,
            ]);

            // Update Saldo
            $source->decrement('current_balance', $data['amount']);
            $destination->increment('current_balance', $data['amount']);
        });
    }
}