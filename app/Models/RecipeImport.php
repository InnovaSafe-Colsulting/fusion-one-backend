<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeImport extends Model
{
    protected $fillable = ['tenant_id', 'row', 'name', 'description', 'is_active', 'status', 'error_message'];

    protected $casts = ['is_active' => 'boolean'];
}
