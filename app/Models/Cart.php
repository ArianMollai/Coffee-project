<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Cart_item;
use App\Models\CartExtra;

class Cart extends Model
{
    protected $guarded=['id'];
    protected $table="carts";

    public function User(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cart_items(){
        return $this->hasMany(Cart_item::class, 'cart_id');
    }

    public function cartExtras(){
        return $this->hasMany(CartExtra::class);
    }
}
