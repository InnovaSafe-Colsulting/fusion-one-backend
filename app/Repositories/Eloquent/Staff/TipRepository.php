<?php

namespace App\Repositories\Eloquent\Staff;

use App\Models\EmployeeTip;
use App\Models\Tip;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Staff\TipRepositoryInterface;

class TipRepository extends BaseRepository implements TipRepositoryInterface
{
    protected function model(): string
    {
        return Tip::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with([
            'invoice:id,invoice_number,total,order_id',
            'employeeTips.employee:id,first_name,last_name',
        ]);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        if (!empty($filters['invoice_id'])) {
            $q->where('invoice_id', $filters['invoice_id']);
        }

        return $q->orderByDesc('created_at')->get();
    }

    public function create(array $data): mixed
    {
        $tenantId = $this->tenantContext->hasTenant() ? $this->tenantContext->getTenantId() : null;

        $tip = Tip::create([
            'tenant_id'  => $tenantId,
            'branch_id'  => $data['branch_id'],
            'invoice_id' => $data['invoice_id'],
            'amount'     => $data['amount'],
            'status'     => $data['status'] ?? 'pending',
            'paid_at'    => $data['paid_at'] ?? null,
        ]);

        if (!empty($data['employees'])) {
            foreach ($data['employees'] as $emp) {
                EmployeeTip::create([
                    'tenant_id'   => $tenantId,
                    'branch_id'   => $data['branch_id'],
                    'tip_id'      => $tip->id,
                    'employee_id' => $emp['employee_id'],
                    'amount'      => $emp['amount'],
                    'status'      => 'pending',
                ]);
            }
        }

        return $tip->load(['invoice:id,invoice_number,total,order_id', 'employeeTips.employee:id,first_name,last_name']);
    }

    public function update(int $id, array $data): mixed
    {
        $tip = $this->query()->findOrFail($id);
        $tip->update($data);

        if (!empty($data['amounts'])) {
            $first = $tip->employeeTips()->first();

            if ($first) {
                $amounts = $data['amounts'];
                $first->update(['amount' => array_shift($amounts)]);

                foreach ($amounts as $amount) {
                    EmployeeTip::create([
                        'tenant_id'   => $first->tenant_id,
                        'branch_id'   => $first->branch_id,
                        'tip_id'      => $first->tip_id,
                        'employee_id' => $first->employee_id,
                        'amount'      => $amount,
                        'status'      => $first->status,
                        'paid_at'     => $first->paid_at,
                    ]);
                }
            }
        }

        return ['message' => 'Propina actualizada correctamente.'];
    }

    public function toggleStatus(int $id): mixed
    {
        $tip       = $this->query()->findOrFail($id);
        $newStatus = $tip->status === 'pending' ? 'paid' : 'pending';
        $tip->update([
            'status'  => $newStatus,
            'paid_at' => $newStatus === 'paid' ? now() : null,
        ]);

        if ($newStatus === 'paid') {
            $tip->employeeTips()->update(['status' => 'paid', 'paid_at' => now()]);
        } else {
            $tip->employeeTips()->update(['status' => 'pending', 'paid_at' => null]);
        }

        return $tip->fresh()->load(['invoice:id,invoice_number,total,order_id', 'employeeTips.employee:id,first_name,last_name']);
    }
}
