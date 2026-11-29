<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\JoinClause;

class TransactionCategorySummary
{
    /**
     * @return Collection<int, Transaction>
     */
    public function forPeriod(int $userId, string $startDate, string $endDate): Collection
    {
        return Transaction::query()
            ->leftJoin('categories', function (JoinClause $join): void {
                $join->on('categories.id', '=', 'transactions.category_id')
                    ->on('categories.user_id', '=', 'transactions.user_id');
            })
            ->selectRaw('categories.id as category_id, transactions.transaction_type_id, COUNT(*) as transaction_count, SUM(transactions.amount) as total_amount')
            ->where('transactions.user_id', $userId)
            ->whereBetween('transactions.date', [$startDate, $endDate])
            ->whereHas('transactionType', fn (Builder $query): Builder => $query->whereIn('code', ['income', 'expense']))
            ->with(['category:id,name', 'transactionType:id,code,name'])
            ->groupBy('categories.id', 'transactions.transaction_type_id')
            ->orderByDesc('total_amount')
            ->get();
    }
}
