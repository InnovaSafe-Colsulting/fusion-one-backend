<?php

namespace App\Observers;

use App\Enums\AlertType;
use App\Models\Alert;
use App\Models\InventoryLot;
use App\Models\Product;
use App\Models\Warehouse;
use Carbon\Carbon;

class InventoryLotObserver
{
    public function created(InventoryLot $lot): void
    {
        $this->checkAndAlert($lot);
    }

    public function updated(InventoryLot $lot): void
    {
        if ($lot->isDirty('expiration_date')) {
            $this->checkAndAlert($lot);
        }
    }

    private function checkAndAlert(InventoryLot $lot): void
    {
        if (!$lot->expiration_date) {
            return;
        }

        $today          = Carbon::today();
        $expirationDate = Carbon::parse($lot->expiration_date);

        $isExpired   = $expirationDate->lt($today);
        $isNearExpiry = !$isExpired && $expirationDate->diffInDays($today) <= 20;

        if (!$isExpired && !$isNearExpiry) {
            return;
        }

        $warehouse = Warehouse::find($lot->warehouse_id);
        if (!$warehouse) {
            return;
        }

        $alreadyExists = Alert::where('tenant_id', $lot->tenant_id)
            ->where('branch_id', $warehouse->branch_id)
            ->where('type', AlertType::PRODUCT_NEAR_EXPIRY->value)
            ->whereNull('resolved_at')
            ->whereJsonContains('message', (string) $lot->product_id)
            ->exists();

        if ($alreadyExists) {
            return;
        }

        $product  = Product::find($lot->product_id);
        $name     = $product?->name ?? "Producto #{$lot->product_id}";
        $date     = $expirationDate->format('d/m/Y');
        $severity = $isExpired ? 'critical' : 'info';
        $message  = $isExpired
            ? "El producto '{$name}' (lote {$lot->lot_number}) venció el {$date}."
            : "El producto '{$name}' (lote {$lot->lot_number}) vence el {$date}.";

        Alert::create([
            'tenant_id'  => $lot->tenant_id,
            'branch_id'  => $warehouse->branch_id,
            'type'       => AlertType::PRODUCT_NEAR_EXPIRY->value,
            'message'    => $message,
            'severity'   => $severity,
            'resolved_at' => null,
        ]);
    }
}
