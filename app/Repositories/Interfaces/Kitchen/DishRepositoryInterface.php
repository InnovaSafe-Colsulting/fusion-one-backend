<?php

namespace App\Repositories\Interfaces\Kitchen;

interface DishRepositoryInterface
{
    public function allWithFilters(array $filters): mixed;
    public function findById(int $id): mixed;
    public function create(array $data): mixed;
    public function update(int $id, array $data): mixed;
    public function delete(int $id): bool;
    public function toggleStatus(int $id): mixed;
    public function prepare(int $id, int $kitchenOrderId): mixed;
}
