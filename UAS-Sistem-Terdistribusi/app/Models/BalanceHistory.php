<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BalanceHistory extends Model
{
    use HasFactory;

    protected $table = 'balance_histories';

    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'reference_id',
        'description',
    ];

    public function balance()
    {
        return $this->belongsTo(BalanceModel::class, 'user_id', 'user_id');
    }
}
