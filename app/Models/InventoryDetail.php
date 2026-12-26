<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryDetail extends Model
{
    protected $table = 'inventory_details';

    protected $fillable = [
        'tenant_id', 'category_id', 'name', 'sku', 'unit', 'cost',
        'stock_min', 'stock_max', 'purchase_price', 'purchase_unit',
        'conversion_factor', 'location', 'is_active',
    ];

    protected $casts = [
        'cost'              => 'float',
        'stock_min'         => 'float',
        'stock_max'         => 'float',
        'purchase_price'    => 'float',
        'conversion_factor' => 'float',
        'is_active'         => 'boolean',
    ];
}
