<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class Order_item extends Model
{
    protected $guarded = ['id'];
    protected $table = "order_items";

    public function order(){
        return $this->belongsTo(Order::class, 'order_id');
    }
}
