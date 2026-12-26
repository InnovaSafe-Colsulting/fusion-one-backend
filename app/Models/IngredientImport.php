<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientImport extends Model
{
    protected $fillable = ['tenant_id', 'row', 'name', 'sku', 'unit', 'cost', 'is_active', 'status', 'error_message'];

    protected $casts = [
        'cost'      => 'float',
        'is_active' => 'boolean',
    ];
}
