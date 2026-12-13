<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Order_item;


class Order extends Model
{
    protected $guarded = ['id'];
    protected $table = "orders";

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orderItems(){
        return $this->hasMany(Order_item::class);
    }
}
