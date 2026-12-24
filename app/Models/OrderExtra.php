<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use App\Models\Extra;

class OrderExtra extends Model
{
    protected $guarded = ['id'];

    protected $table = 'order_extras';

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function extra()
    {
        return $this->belongsTo(Extra::class);
    }
}
