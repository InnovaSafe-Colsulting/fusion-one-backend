<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    protected $fillable = ['tenant_id', 'name', 'value', 'code', 'description', 'configuration', 'is_active'];

    protected $casts = [
        'is_active'     => 'boolean',
        'configuration' => 'array',
    ];

    public function configs(): HasMany
    {
        return $this->hasMany(PaymentMethodConfig::class);
    }
}
