<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;
use App\Models\Extra;

class CartExtra extends Model
{
    protected $guarded = ['id'];
    protected $table = "cart_extras";

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function extra()
    {
        return $this->belongsTo(Extra::class);
    }
}
