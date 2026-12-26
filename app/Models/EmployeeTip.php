<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeTip extends Model
{
    protected $fillable = [
        'tenant_id', 'branch_id', 'tip_id', 'employee_id', 'amount', 'status', 'paid_at',
    ];

    protected $casts = [
        'amount'  => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function tip(): BelongsTo
    {
        return $this->belongsTo(Tip::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
