<?php

namespace App\Services\Staff;

use App\Repositories\Interfaces\Staff\EmployeeCommissionRepositoryInterface;

class EmployeeCommissionService
{
    public function __construct(private EmployeeCommissionRepositoryInterface $repository) {}

    public function getAll(array $filters = []): mixed
    {
        return $this->repository->allWithFilters($filters);
    }

    public function getById(int $id): mixed
    {
        return $this->repository->findById($id);
    }

    public function toggleStatus(int $id): mixed
    {
        return $this->repository->toggleStatus($id);
    }
}
