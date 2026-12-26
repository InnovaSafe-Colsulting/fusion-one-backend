<?php

namespace App\Repositories\Eloquent\Staff;

use App\Models\EmployeeCommission;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Staff\EmployeeCommissionRepositoryInterface;

class EmployeeCommissionRepository extends BaseRepository implements EmployeeCommissionRepositoryInterface
{
    protected function model(): string
    {
        return EmployeeCommission::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with([
            'employee:id,first_name,last_name',
            'commissionRule:id,name,type',
            'invoice:id,invoice_number,total',
        ]);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['employee_id'])) {
            $q->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->orderByDesc('created_at')->get();
    }

    public function toggleStatus(int $id): mixed
    {
        $commission = $this->query()->findOrFail($id);
        $newStatus  = $commission->status === 'pending' ? 'paid' : 'pending';
        $commission->update([
            'status'  => $newStatus,
            'paid_at' => $newStatus === 'paid' ? now() : null,
        ]);
        return $commission->fresh();
    }
}
