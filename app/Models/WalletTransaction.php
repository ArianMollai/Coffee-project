<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Wallet;
use App\Models\Payment;

class WalletTransaction extends Model
{
    protected $guarded = ['id'];
    protected $table = "wallet_transactions";
    protected $casts = [
        'amount' => 'decimal:3',
        'balance_before' => 'decimal:3',
        'balance_after' => 'decimal:3'
    ];

    public function wallet(){
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function payment(){
        return $this->hasOne(Payment::class, 'wallet_transaction_id');
    }
}
