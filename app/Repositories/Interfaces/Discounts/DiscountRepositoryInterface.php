<?php

namespace App\Repositories\Interfaces\Discounts;

use App\Repositories\Interfaces\BaseRepositoryInterface;

interface DiscountRepositoryInterface extends BaseRepositoryInterface
{
    public function all(array $filters = []): mixed;
    public function allActive(array $filters = []): mixed;
    public function findActiveById(int $id): mixed;
    public function updateStatus(int $id): mixed;
}
