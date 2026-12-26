<?php

namespace App\Repositories\Eloquent\Discounts;

use App\Models\Discount;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Discounts\DiscountRepositoryInterface;

class DiscountRepository extends BaseRepository implements DiscountRepositoryInterface
{
    protected function model(): string
    {
        return Discount::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function all(array $filters = []): mixed
    {
        $q = $this->query()->with('products.product:id,name');
        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }
        return $q->orderBy('name')->get();
    }

    public function allActive(array $filters = []): mixed
    {
        $q = $this->query()->where('status', true)->with('products.product:id,name');
        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }
        return $q->orderBy('name')->get();
    }

    public function findActiveById(int $id): mixed
    {
        return $this->query()->where('status', true)->with('products.product:id,name')->findOrFail($id);
    }

    public function findById(int $id): mixed
    {
        return $this->query()->with('products.product:id,name')->findOrFail($id);
    }

    public function updateStatus(int $id, bool $status): mixed
    {
        $discount = $this->query()->findOrFail($id);
        $discount->update(['status' => !$discount->status]);
        return $discount->fresh();
    }
}
