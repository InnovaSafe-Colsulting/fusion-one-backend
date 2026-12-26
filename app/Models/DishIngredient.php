<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DishIngredient extends Model
{
    protected $fillable = [
        'dish_id', 'product_id', 'quantity', 'unit', 'total', 'is_active',
    ];

    protected $casts = [
        'quantity'  => 'decimal:4',
        'total'     => 'decimal:4',
        'is_active' => 'boolean',
    ];

    public function dish(): BelongsTo
    {
        return $this->belongsTo(Dish::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
