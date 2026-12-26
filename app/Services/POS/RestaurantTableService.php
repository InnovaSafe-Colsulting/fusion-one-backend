<?php

namespace App\Services\POS;

use App\Repositories\Interfaces\POS\RestaurantTableRepositoryInterface;

class RestaurantTableService
{
    public function __construct(private RestaurantTableRepositoryInterface $repository) {}

    public function getAll(array $filters = []): mixed
    {
        return $this->repository->all($filters);
    }

    public function getActive(): mixed
    {
        return $this->repository->allActive();
    }

    public function getById(int $id): mixed
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): mixed
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): mixed
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function tableStatus(int $id): mixed
    {
        return $this->repository->tableStatus($id);
    }

    public function activeOrder(int $tableId): mixed
    {
        return $this->repository->activeOrder($tableId);
    }

    public function openOrder(int $tableId, array $data): mixed
    {
        return $this->repository->openOrder($tableId, $data);
    }

    public function transferOrder(int $tableId, int $targetTableId): mixed
    {
        return $this->repository->transferOrder($tableId, $targetTableId);
    }

    public function mergeOrders(int $tableId, int $sourceTableId): mixed
    {
        return $this->repository->mergeOrders($tableId, $sourceTableId);
    }

    public function closeOrder(int $tableId): mixed
    {
        return $this->repository->closeOrder($tableId);
    }
}
