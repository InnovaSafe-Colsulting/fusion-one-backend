<?php

namespace App\Services\Staff;

use App\Repositories\Interfaces\Staff\ShiftRepositoryInterface;

class ShiftService
{
    public function __construct(private ShiftRepositoryInterface $repository) {}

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

    public function toggleStatus(int $id, string $status): mixed
    {
        return $this->repository->toggleStatus($id, $status);
    }
}
