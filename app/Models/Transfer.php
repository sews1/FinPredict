<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transfer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'source_account_id', 'destination_account_id',
        'amount', 'date', 'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sourceAccount()
    {
        return $this->belongsTo(Account::class, 'source_account_id')->withTrashed();
    }

    public function destinationAccount()
    {
        return $this->belongsTo(Account::class, 'destination_account_id')->withTrashed();
    }
}
