<?php

namespace App\Repositories\Interfaces\Admin;

use App\Repositories\Interfaces\BaseRepositoryInterface;

interface PaymentMethodConfigRepositoryInterface extends BaseRepositoryInterface
{
    public function findByPaymentMethod(int $paymentMethodId): mixed;
    public function upsert(array $data): mixed;
}
