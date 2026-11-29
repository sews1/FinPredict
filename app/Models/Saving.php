<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Saving extends Model {
    use SoftDeletes;
    protected $fillable = ['user_id', 'name', 'type', 'target_amount', 'current_amount'];
    protected $casts = ['target_amount' => 'decimal:2', 'current_amount' => 'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
}