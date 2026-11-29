<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialGoal extends Model {
    use SoftDeletes;
    protected $fillable = ['user_id', 'name', 'target_amount', 'current_amount', 'deadline', 'priority', 'monthly_allocation'];
    protected $casts = ['target_amount' => 'decimal:2', 'current_amount' => 'decimal:2', 'deadline' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function contributions() { return $this->hasMany(GoalContribution::class, 'goal_id'); }
}