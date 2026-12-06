<?php

namespace App\Observers;

use App\Models\Account;
use App\Services\FinancialInsightsService;

class AccountObserver
{
    public function __construct(private readonly FinancialInsightsService $insights) {}

    public function created(Account $account): void
    {
        $this->flush($account);
    }

    public function updated(Account $account): void
    {
        $this->flush($account);
    }

    public function deleted(Account $account): void
    {
        $this->flush($account);
    }

    public function restored(Account $account): void
    {
        $this->flush($account);
    }

    private function flush(Account $account): void
    {
        if ($account->user !== null) {
            $this->insights->flush($account->user);
        }
    }
}
