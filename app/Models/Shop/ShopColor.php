<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

class ShopColor extends Model
{
    protected $table = 'shop_colors';
    protected $fillable = ['name', 'hex_code', 'order_num', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'order_num' => 'integer'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order_num')->orderBy('id');
    }
}
