<?php

namespace App\Repositories\Eloquent\Staff;

use App\Models\Schedule;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Staff\ScheduleRepositoryInterface;

class ScheduleRepository extends BaseRepository implements ScheduleRepositoryInterface
{
    protected function model(): string
    {
        return Schedule::class;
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

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->orderBy('name')->get();
    }

    public function toggleStatus(int $id): mixed
    {
        $schedule = $this->query()->findOrFail($id);
        $schedule->update(['status' => $schedule->status === 'active' ? 'inactive' : 'active']);
        return $schedule->fresh();
    }
}
