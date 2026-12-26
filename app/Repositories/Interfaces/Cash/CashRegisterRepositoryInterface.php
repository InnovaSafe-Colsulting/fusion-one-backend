<?php

namespace App\Repositories\Interfaces\Cash;

interface CashRegisterRepositoryInterface
{
    public function allWithFilters(array $filters): mixed;
    public function findById(int $id): mixed;
    public function create(array $data): mixed;
    public function update(int $id, array $data): mixed;
    public function delete(int $id): bool;
    public function current(array $filters): mixed;
    public function close(int $id, array $data): mixed;
}
