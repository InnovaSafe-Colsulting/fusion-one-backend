<?php

namespace App\Models;

use App\Enums\DiscountType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Discount extends Model
{
    protected $fillable = [
        'tenant_id', 'branch_id', 'name', 'description', 'type', 'value_discount', 'slug',
        'max_amount', 'min_order_total', 'valid_from', 'valid_until', 'status',
    ];

    protected $casts = [
        'type'            => DiscountType::class,
        'value_discount'  => 'decimal:2',
        'max_amount'      => 'decimal:2',
        'min_order_total' => 'decimal:2',
        'valid_from'      => 'date',
        'valid_until'     => 'date',
        'status'          => 'boolean',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(DiscountProduct::class);
    }
}
