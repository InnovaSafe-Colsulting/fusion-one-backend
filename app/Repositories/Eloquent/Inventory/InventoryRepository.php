<?php

namespace App\Repositories\Eloquent\Inventory;

use App\Models\Inventory;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Inventory\InventoryRepositoryInterface;

class InventoryRepository extends BaseRepository implements InventoryRepositoryInterface
{
    protected function model(): string
    {
        return Inventory::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function updateQuantities(int $id, array $data): mixed
    {
        $record = $this->query()->findOrFail($id);
        $record->update($data);
        return $record->fresh();
    }

    public function sumAverageCost(): float
    {
        return (float) $this->query()->sum('average_cost');
    }

    public function findByProductAndWarehouse(int $productId, int $warehouseId): mixed
    {
        return $this->query()
            ->where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();
    }

    public function stock(array $filters = []): mixed
    {
        $query = $this->model->newQuery()
            ->join('products', 'products.id', '=', 'inventory.product_id')
            ->leftJoin('warehouses', 'warehouses.id', '=', 'inventory.warehouse_id')
            ->where('inventory.tenant_id', $this->getTenantId())
            ->select(
                'inventory.id',
                'inventory.product_id',
                'products.name as product_name',
                'products.sku',
                'inventory.warehouse_id',
                'warehouses.name as warehouse_name',
                'inventory.quantity',
                'inventory.reserved_quantity',
                'inventory.average_cost',
                'inventory.min_stock'
            );

        if (!empty($filters['warehouse_id'])) {
            $query->where('inventory.warehouse_id', $filters['warehouse_id']);
        }
        if (!empty($filters['product_id'])) {
            $query->where('inventory.product_id', $filters['product_id']);
        }
        if (isset($filters['search'])) {
            $query->where('products.name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('products.name')->paginate(20);
    }
}
