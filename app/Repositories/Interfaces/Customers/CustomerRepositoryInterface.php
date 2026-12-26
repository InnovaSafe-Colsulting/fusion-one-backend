<?php

namespace App\Repositories\Interfaces\Customers;

use App\Repositories\Interfaces\BaseRepositoryInterface;

interface CustomerRepositoryInterface extends BaseRepositoryInterface
{
    public function allActive(): mixed;
}
