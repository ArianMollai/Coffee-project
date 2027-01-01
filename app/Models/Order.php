<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Order_item;
use App\Models\Reservation;
use App\Models\OrderExtra;
use App\Models\Payment;


class Order extends Model
{
    protected $guarded = ['id'];
    protected $table = "orders";
    protected $casts = [
        'total_amount' => 'decimal:3',
        'paid_at' => 'datetime',
        'payment_expires_at' => 'datetime'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orderItems(){
        return $this->hasMany(Order_item::class);
    }

    public function reservation(){
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    public function orderExtras()
    {
        return $this->hasMany(OrderExtra::class);
    }

    public function payments(){
        return $this->morphMany(Payment::class, 'payable');
    }
}
