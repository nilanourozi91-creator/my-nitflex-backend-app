<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class review extends Model
{
     protected $fillable = [
        'rating',
        'comment',
        'pro_id',
        'user_id',
     ];
    public function product(){
        return $this->belongsTo(products::class,'pro_id');
    }
    public function User(){
        return $this->belongsTo(User::class,'user_id');
    }
}
