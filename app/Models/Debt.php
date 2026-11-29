<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Debt extends Model {
    use SoftDeletes;
    protected $fillable = ['user_id', 'name', 'initial_amount', 'remaining_amount', 'start_date', 'due_date', 'monthly_installment', 'interest_rate', 'status'];
    protected $casts = ['initial_amount' => 'decimal:2', 'remaining_amount' => 'decimal:2', 'monthly_installment' => 'decimal:2', 'start_date' => 'date', 'due_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function payments() { return $this->hasMany(DebtPayment::class); }
}