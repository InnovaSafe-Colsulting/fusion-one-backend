<?php

namespace App\Repositories\Eloquent\Cash;

use App\Models\CashMovement;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Cash\CashMovementRepositoryInterface;

class CashMovementRepository extends BaseRepository implements CashMovementRepositoryInterface
{
    protected function model(): string
    {
        return CashMovement::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query();

        if (!empty($filters['cash_session_id'])) {
            $q->where('cash_session_id', $filters['cash_session_id']);
        }

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['type'])) {
            $q->where('type', $filters['type']);
        }

        return $q->orderByDesc('created_at')->get();
    }
}
