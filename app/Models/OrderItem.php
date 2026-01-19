<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'qty',
        'price_khc_at_purchase',
        'price_idr_at_purchase'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
