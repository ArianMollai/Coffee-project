<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Price;

class Cart_item extends Model
{
    protected $guarded =['id'];
    protected $table = "cart_items";

    public function cart(){
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function Product(){
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function price(){
        return $this->belongsTo(Price::class, 'price_id');
    }
}
