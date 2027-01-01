<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\WalletTransaction;

class Payment extends Model
{
    protected $guarded = ['id'];
    protected $table = "payments";
    protected $casts = [
        'amount' => 'decimal:3'
    ];

    public function payable(){
        return $this->morphTo();
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function walletTransaction(){
        return $this->belongsTo(WalletTransaction::class, 'wallet_transaction_id');
    }
}
