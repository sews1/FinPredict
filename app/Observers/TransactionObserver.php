<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Services\FinancialInsightsService;

/**
 * Flush insights cache setiap kali transaksi berubah sehingga
 * pengguna selalu melihat insight yang segar setelah mencatat data baru.
 */
class TransactionObserver
{
    public function __construct(private readonly FinancialInsightsService $insights) {}

    public function created(Transaction $transaction): void
    {
        $this->flush($transaction);
    }

    public function updated(Transaction $transaction): void
    {
        $this->flush($transaction);
    }

    public function deleted(Transaction $transaction): void
    {
        $this->flush($transaction);
    }

    private function flush(Transaction $transaction): void
    {
        if ($transaction->user !== null) {
            $this->insights->flush($transaction->user);
        }
    }
}
