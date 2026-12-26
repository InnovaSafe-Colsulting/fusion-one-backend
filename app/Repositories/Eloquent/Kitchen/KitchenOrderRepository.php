<?php

namespace App\Repositories\Eloquent\Kitchen;

use App\Models\KitchenOrder;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Kitchen\KitchenOrderRepositoryInterface;

class KitchenOrderRepository extends BaseRepository implements KitchenOrderRepositoryInterface
{
    protected function model(): string
    {
        return KitchenOrder::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with([
            'order.items.product:id,name,price',
            'order.table:id,name',
        ]);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->orderByDesc('received_at')->get();
    }

    public function updateStatus(int $id, string $status): mixed
    {
        $kitchenOrder = $this->query()->findOrFail($id);

        $timestamps = [
            'received'  => 'received_at',
            'started'   => 'started_at',
            'ready'     => 'ready_at',
            'delivered' => 'delivered_at',
        ];

        $data = ['status' => $status];

        if (isset($timestamps[$status])) {
            $data[$timestamps[$status]] = now();
        }

        $kitchenOrder->update($data);

        return $kitchenOrder->fresh()->load(['order.items.product:id,name,price', 'order.table:id,name']);
    }
}
