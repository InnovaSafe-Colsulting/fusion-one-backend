<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id', 'branch_id', 'order_id', 'customer_id', 'invoice_number',
        'prefix', 'subtotal', 'discount', 'tax', 'tip', 'total', 'status', 'issued_at',
    ];

    protected $casts = [
        'subtotal'  => 'decimal:2',
        'discount'  => 'decimal:2',
        'tax'       => 'decimal:2',
        'tip'       => 'decimal:2',
        'total'     => 'decimal:2',
        'issued_at' => 'datetime',
        'status'    => InvoiceStatus::class,
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
