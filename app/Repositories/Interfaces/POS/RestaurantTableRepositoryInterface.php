<?php

namespace App\Repositories\Interfaces\POS;

use App\Repositories\Interfaces\BaseRepositoryInterface;

interface RestaurantTableRepositoryInterface extends BaseRepositoryInterface
{
    public function allActive(): mixed;
    public function tableStatus(int $id): mixed;
    public function activeOrder(int $tableId): mixed;
    public function openOrder(int $tableId, array $data): mixed;
    public function transferOrder(int $tableId, int $targetTableId): mixed;
    public function mergeOrders(int $tableId, int $sourceTableId): mixed;
    public function closeOrder(int $tableId): mixed;
}
