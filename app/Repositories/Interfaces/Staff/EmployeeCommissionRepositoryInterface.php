<?php

namespace App\Repositories\Interfaces\Staff;

interface EmployeeCommissionRepositoryInterface
{
    public function allWithFilters(array $filters): mixed;
    public function findById(int $id): mixed;
    public function toggleStatus(int $id): mixed;
}
