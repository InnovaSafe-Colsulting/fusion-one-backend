<?php

namespace App\Repositories\Eloquent\Staff;

use App\Models\Shift;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Staff\ShiftRepositoryInterface;

class ShiftRepository extends BaseRepository implements ShiftRepositoryInterface
{
    protected function model(): string
    {
        return Shift::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with(['employee:id,first_name,last_name', 'schedule:id,name']);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['employee_id'])) {
            $q->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->orderByDesc('starts_at')->get();
    }

    public function toggleStatus(int $id, string $status): mixed
    {
        $shift = $this->query()->findOrFail($id);
        $shift->update(['status' => $status]);
        return $shift->fresh()->load(['employee:id,first_name,last_name', 'schedule:id,name']);
    }
}
