<?php

namespace App\Repositories\Eloquent\POS;

use App\Models\Invoice;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\POS\InvoiceRepositoryInterface;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryInterface
{
    protected function model(): string
    {
        return Invoice::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with([
            'order.items.product:id,name,price',
            'customer:id,name,email',
        ]);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        if (!empty($filters['order_id'])) {
            $q->where('order_id', $filters['order_id']);
        }

        return $q->orderByDesc('issued_at')->get();
    }
}
