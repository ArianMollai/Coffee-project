<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Models\Payment;

class Wallet extends Model
{
    protected $guarded = ['id'];
    protected $table = "wallets";
    protected $casts = [
        'balance' => 'decimal:3'
    ];

    public function User(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function walletTransactions(){
        return $this->hasMany(WalletTransaction::class, 'wallet_id');
    }

    public function payments(){
        return $this->morphMany(Payment::class, 'payable');
    }
}