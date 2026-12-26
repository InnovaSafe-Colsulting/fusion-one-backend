<?php

namespace App\Repositories\Eloquent\Kitchen;

use App\Models\Dish;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Kitchen\DishRepositoryInterface;

class DishRepository extends BaseRepository implements DishRepositoryInterface
{
    protected function model(): string
    {
        return Dish::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with([
            'category:id,name',
            'ingredients.product:id,name',
        ]);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        if (!empty($filters['category_id'])) {
            $q->where('category_id', $filters['category_id']);
        }

        return $q->orderBy('name')->get();
    }

    public function create(array $data): mixed
    {
        $tenantId = $this->tenantContext->hasTenant() ? $this->tenantContext->getTenantId() : null;

        $dish = Dish::create([
            'tenant_id'        => $tenantId,
            'branch_id'        => $data['branch_id'],
            'category_id'      => $data['category_id'] ?? null,
            'name'             => $data['name'],
            'description'      => $data['description'] ?? null,
            'preparation_time' => $data['preparation_time'] ?? 0,
            'status'           => $data['status'] ?? 'active',
        ]);

        if (!empty($data['ingredients'])) {
            foreach ($data['ingredients'] as $ingredient) {
                $dish->ingredients()->create([
                    'product_id' => $ingredient['product_id'],
                    'quantity'   => $ingredient['quantity'],
                    'unit'       => $ingredient['unit'],
                    'total'      => $ingredient['total'] ?? 0,
                    'is_active'  => true,
                ]);
            }
        }

        return $dish->load(['category:id,name', 'ingredients.product:id,name']);
    }

    public function update(int $id, array $data): mixed
    {
        $dish = $this->query()->findOrFail($id);
        $dish->update($data);

        if (isset($data['ingredients'])) {
            $dish->ingredients()->delete();
            foreach ($data['ingredients'] as $ingredient) {
                $dish->ingredients()->create([
                    'product_id' => $ingredient['product_id'],
                    'quantity'   => $ingredient['quantity'],
                    'unit'       => $ingredient['unit'],
                    'total'      => $ingredient['total'] ?? 0,
                    'is_active'  => true,
                ]);
            }
        }

        return $dish->fresh()->load(['category:id,name', 'ingredients.product:id,name']);
    }

    public function toggleStatus(int $id): mixed
    {
        $dish = $this->query()->findOrFail($id);
        $dish->update(['status' => $dish->status === 'active' ? 'inactive' : 'active']);
        return $dish->fresh();
    }

    public function prepare(int $id, int $kitchenOrderId): mixed
    {
        $dish        = $this->query()->with('ingredients.product')->findOrFail($id);
        $tenantId    = $this->tenantContext->hasTenant() ? $this->tenantContext->getTenantId() : null;
        $insufficient = [];

        foreach ($dish->ingredients()->where('is_active', true)->get() as $ingredient) {
            $inventory = Inventory::where('product_id', $ingredient->product_id)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$inventory || $inventory->quantity < $ingredient->quantity) {
                $insufficient[] = $ingredient->product->name;
                continue;
            }

            $inventory->decrement('quantity', $ingredient->quantity);

            InventoryMovement::create([
                'tenant_id'      => $tenantId,
                'warehouse_id'   => $inventory->warehouse_id,
                'product_id'     => $ingredient->product_id,
                'type'           => 'kitchen_use',
                'quantity'       => $ingredient->quantity,
                'unit_cost'      => $inventory->average_cost,
                'reference_type' => 'kitchen_order',
                'reference_id'   => $kitchenOrderId,
                'notes'          => "Uso en cocina - Plato: {$dish->name}",
                'created_at'     => now(),
            ]);
        }

        if (!empty($insufficient)) {
            $names = implode(', ', $insufficient);
            abort(422, "Stock insuficiente para: {$names}. Por favor contacta al administrador para reabastecer el inventario.");
        }

        return ['message' => 'Plato preparado correctamente.'];
    }
}
