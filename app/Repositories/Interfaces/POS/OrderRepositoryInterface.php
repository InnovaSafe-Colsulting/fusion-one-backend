<?php

namespace App\Repositories\Interfaces\POS;

use App\Repositories\Interfaces\BaseRepositoryInterface;

interface OrderRepositoryInterface extends BaseRepositoryInterface
{
    public function addItem(int $orderId, array $data): mixed;
    public function patch(int $id, string $field, mixed $value): mixed;
}
