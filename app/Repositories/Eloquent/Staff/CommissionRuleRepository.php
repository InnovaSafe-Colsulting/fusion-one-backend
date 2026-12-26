<?php

namespace App\Repositories\Eloquent\Staff;

use App\Models\CommissionRule;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Staff\CommissionRuleRepositoryInterface;

class CommissionRuleRepository extends BaseRepository implements CommissionRuleRepositoryInterface
{
    protected function model(): string
    {
        return CommissionRule::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with(['position:id,name']);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->orderBy('name')->get();
    }

    public function types(): array
    {
        return ['percentage', 'fixed_per_order'];
    }

    public function toggleStatus(int $id): mixed
    {
        $rule = $this->query()->findOrFail($id);
        $rule->update(['status' => $rule->status === 'active' ? 'inactive' : 'active']);
        return $rule->fresh();
    }
}
