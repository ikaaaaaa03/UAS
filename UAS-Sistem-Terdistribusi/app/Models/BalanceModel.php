<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BalanceModel extends Model
{
    use HasFactory;
    
    protected $table = 'balances';
    protected $fillable = [
        'user_id',
        'amount',
    ];

    public function histories()
    {
        return $this->hasMany(BalanceHistory::class, 'user_id', 'user_id');
    }
}
