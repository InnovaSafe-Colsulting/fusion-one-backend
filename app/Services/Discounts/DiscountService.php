<?php

namespace App\Services\Discounts;

use App\Repositories\Interfaces\Discounts\DiscountRepositoryInterface;
use Illuminate\Support\Facades\DB;

class DiscountService
{
    public function __construct(private DiscountRepositoryInterface $repository) {}

    public function getAll(array $filters = []): mixed
    {
        return $this->repository->all($filters);
    }

    public function getActive(array $filters = []): mixed
    {
        return $this->repository->allActive($filters);
    }

    public function getActiveById(int $id): mixed
    {
        return $this->repository->findActiveById($id);
    }

    public function getById(int $id): mixed
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): mixed
    {
        return DB::transaction(function () use ($data) {
            $discount = $this->repository->create($data);
            $this->syncProducts($discount, $data['products'] ?? []);
            return $discount->load('products.product:id,name');
        });
    }

    public function update(int $id, array $data): mixed
    {
        return DB::transaction(function () use ($id, $data) {
            $discount = $this->repository->update($id, $data);
            if (isset($data['products'])) {
                $this->syncProducts($discount, $data['products']);
            }
            return $discount->load('products.product:id,name');
        });
    }

    public function updateStatus(int $id): mixed
    {
        return $this->repository->updateStatus($id);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    private function syncProducts($discount, array $products): void
    {
        $discount->products()->delete();
        foreach ($products as $item) {
            $discount->products()->create([
                'product_id'       => $item['product_id'],
                'original_price'   => $item['original_price'],
                'discounted_price' => $item['discounted_price'],
            ]);
        }
    }
}
