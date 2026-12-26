<?php

namespace App\Repositories\Eloquent\Cash;

use App\Models\CashRegister;
use App\Models\CashSession;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Cash\CashRegisterRepositoryInterface;

class CashRegisterRepository extends BaseRepository implements CashRegisterRepositoryInterface
{
    protected function model(): string
    {
        return CashRegister::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query();

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        return $q->get();
    }

    public function current(array $filters): mixed
    {
        $q = $this->query()->with([
            'activeSession.movements',
        ]);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        return $q->where('is_active', true)->first();
    }

    public function close(int $id, array $data): mixed
    {
        $session = CashSession::where('cash_register_id', $id)
            ->where('status', 'open')
            ->firstOrFail();

        $income = $session->movements()->where('type', 'income')->sum('amount');
        $withdrawal = $session->movements()->where('type', 'withdrawal')->sum('amount');

        $expected = $session->opening_amount + $income - $withdrawal;
        $actual   = $data['actual_amount'];

        $session->update([
            'expected_amount' => $expected,
            'actual_amount'   => $actual,
            'difference'      => $actual - $expected,
            'closed_at'       => now(),
            'status'          => 'closed',
        ]);

        return $session->fresh();
    }
}
