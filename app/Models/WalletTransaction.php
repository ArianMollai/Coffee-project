<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Wallet;

class WalletTransaction extends Model
{
    protected $guarded = ['id'];
    protected $table = "wallet_transactions";
    protected $casts = [
        'balance' => 'decimal:3',
        'balance_before' => 'decimal:3',
        'balance_after' => 'decimal:3'
    ];

    public function wallet(){
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }
}
