<?php

namespace App\Repositories\Interfaces\POS;

use App\Repositories\Interfaces\BaseRepositoryInterface;

interface PaymentRepositoryInterface extends BaseRepositoryInterface
{
    public function allWithFilters(array $filters): mixed;
}
