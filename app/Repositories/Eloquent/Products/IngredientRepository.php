<?php

namespace App\Repositories\Eloquent\Products;

use App\Models\Ingredient;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Products\IngredientRepositoryInterface;

class IngredientRepository extends BaseRepository implements IngredientRepositoryInterface
{
    protected function model(): string
    {
        return Ingredient::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function all(array $filters = []): mixed
    {
        $query = $this->model->newQuery()
            ->leftJoin('categories', 'categories.id', '=', 'inventory_details.category_id')
            ->where('inventory_details.tenant_id', $this->getTenantId())
            ->select(
                'inventory_details.id', 'inventory_details.name', 'inventory_details.sku',
                'inventory_details.unit', 'inventory_details.cost', 'inventory_details.is_active',
                'inventory_details.category_id', 'categories.name as category_name'
            )
            ->orderBy('inventory_details.name');

        if (!empty($filters['name'])) {
            $query->where('inventory_details.name', 'like', '%' . $filters['name'] . '%');
        }

        return $query->paginate(20);
    }

    public function allActive(): mixed
    {
        return $this->query()
            ->select('id', 'name', 'sku', 'unit', 'cost')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->toArray();
    }

    public function updateStatus(int $id): mixed
    {
        $record = $this->findById($id);
        $record->update(['is_active' => !$record->is_active]);
        return $record->fresh();
    }
}
