<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wishlist extends Model {
    use SoftDeletes;
    protected $fillable = ['user_id', 'name', 'estimated_price', 'priority', 'need_level', 'target_date', 'status'];
    protected $casts = ['estimated_price' => 'decimal:2', 'target_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}