<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopIncompleteOrder extends Model
{
    use HasFactory;

    protected $table = 'shop_incomplete_orders';

    protected $guarded = [];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'float',
    ];

    public function convertedOrder()
    {
        return $this->belongsTo(ShopOrder::class, 'converted_order_id');
    }
}
