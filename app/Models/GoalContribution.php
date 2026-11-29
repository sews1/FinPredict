<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoalContribution extends Model
{
    protected $fillable = ['goal_id', 'account_id', 'transaction_id', 'amount', 'date'];

    protected $casts = ['amount' => 'decimal:2', 'date' => 'date'];

    public function goal()
    {
        return $this->belongsTo(FinancialGoal::class, 'goal_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class)->withTrashed();
    }
}
