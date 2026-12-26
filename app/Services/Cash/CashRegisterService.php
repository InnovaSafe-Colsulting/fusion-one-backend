<?php

namespace App\Services\Cash;

use App\Repositories\Interfaces\Cash\CashRegisterRepositoryInterface;

class CashRegisterService
{
    public function __construct(private CashRegisterRepositoryInterface $repository) {}

    public function getAll(array $filters = []): mixed
    {
        return $this->repository->allWithFilters($filters);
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

    public function current(array $filters): mixed
    {
        return $this->repository->current($filters);
    }

    public function close(int $id, array $data): mixed
    {
        return $this->repository->close($id, $data);
    }
}
