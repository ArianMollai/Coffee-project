<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Table;
use App\Models\Order;
use App\Models\Payment;

class Reservation extends Model
{
    protected $guarded=['id'];
    protected $table='reservation';
    protected $casts = [
        'price' => 'decimal:3',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'paid_at' => 'datetime',
        'payment_expires_at' => 'datetime'
    ];

    public function User(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function Table(){
        return $this->belongsTo(Table::class, 'table_id');
    }

    public function Orders(){
        return $this->hasMany(Order::class, 'reservation_id');
    }

    public function payments(){
        return $this->morphMany(Payment::class, 'payable');
    }
}
