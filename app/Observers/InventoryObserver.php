<?php

namespace App\Observers;

use App\Enums\AlertType;
use App\Models\Alert;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Warehouse;

class InventoryObserver
{
    public function updated(Inventory $inventory): void
    {
        if (!$inventory->isDirty('quantity')) {
            return;
        }

        if ($inventory->min_stock === null || $inventory->quantity > $inventory->min_stock) {
            return;
        }

        $warehouse = Warehouse::find($inventory->warehouse_id);
        if (!$warehouse) {
            return;
        }

        $alreadyExists = Alert::where('tenant_id', $inventory->tenant_id)
            ->where('branch_id', $warehouse->branch_id)
            ->where('type', AlertType::CRITICAL_INVENTORY->value)
            ->whereNull('resolved_at')
            ->where('message', 'like', "%#{$inventory->product_id}%")
            ->exists();

        if ($alreadyExists) {
            return;
        }

        $product = Product::find($inventory->product_id);
        $name    = $product?->name ?? "Producto #{$inventory->product_id}";

        Alert::create([
            'tenant_id'   => $inventory->tenant_id,
            'branch_id'   => $warehouse->branch_id,
            'type'        => AlertType::CRITICAL_INVENTORY->value,
            'message'     => "Stock crítico: '{$name}' tiene {$inventory->quantity} unidades (mínimo: {$inventory->min_stock}).",
            'severity'    => AlertType::CRITICAL_INVENTORY->severity(),
            'resolved_at' => null,
        ]);
    }
}
