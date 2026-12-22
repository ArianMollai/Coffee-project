<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use App\Models\Price;
use App\Models\Product;

class Order_item extends Model
{
    protected $guarded = ['id'];
    protected $table = "order_items";

    public function order(){
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function price(){
        return $this->belongsTo(Price::class, 'price_id');
    }

    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
}
