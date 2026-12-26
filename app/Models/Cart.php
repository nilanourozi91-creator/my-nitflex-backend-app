<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
      protected $fillable = [
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function cartItems(){
        return $this->hasMany(CartItem::class ,'cart_id');
    }
    public function orders(){
        return $this->hasMany(Order::class,'order_id');
    }
    public function getTotalAttribute(){
    return $this->items->sum(function ($item) {
        return $item->quantity * $item->price;
    });
}
}
