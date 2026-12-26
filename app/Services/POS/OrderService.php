<?php

namespace App\Services\POS;

use App\Repositories\Interfaces\POS\OrderRepositoryInterface;

class OrderService
{
    public function __construct(private OrderRepositoryInterface $repository) {}

    public function getAll(array $filters = []): mixed
    {
        return $this->repository->all($filters);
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

    public function patch(int $id, string $field, mixed $value): mixed
    {
        return $this->repository->patch($id, $field, $value);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function addItem(int $orderId, array $data): mixed
    {
        return $this->repository->addItem($orderId, $data);
    }
}
