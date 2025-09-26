<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id','product_id','name','price','tax','quantity','description'
    ];

    protected $casts = [
        'description' => 'array', // JSON decode automático
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
