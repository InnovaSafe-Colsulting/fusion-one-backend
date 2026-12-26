<?php

namespace App\Repositories\Eloquent\Staff;

use App\Models\Employee;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\User;
use App\Models\UserRole;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\Staff\EmployeeRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class EmployeeRepository extends BaseRepository implements EmployeeRepositoryInterface
{
    protected function model(): string
    {
        return Employee::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with(['user', 'positions:id,name']);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->orderBy('first_name')->get();
    }

    public function create(array $data): mixed
    {
        $tenantId = $this->tenantContext->hasTenant() ? $this->tenantContext->getTenantId() : null;

        $user = User::create([
            'tenant_id'  => $tenantId,
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'] ?? null,
            'email'      => $data['email'],
            'password'   => Hash::make($data['document_number']),
            'is_active'  => true,
        ]);

        if (!empty($data['role_id'])) {
            UserRole::create(['user_id' => $user->id, 'role_id' => $data['role_id']]);
        }

        $employee = Employee::create([
            'tenant_id'       => $tenantId,
            'user_id'         => $user->id,
            'branch_id'       => $data['branch_id'],
            'document_type'   => $data['document_type'] ?? null,
            'document_number' => $data['document_number'],
            'first_name'      => $data['first_name'],
            'last_name'       => $data['last_name'] ?? null,
            'phone'           => $data['phone'] ?? null,
            'email'           => $data['email'],
            'hire_date'       => $data['hire_date'] ?? null,
            'status'          => $data['status'] ?? 'active',
        ]);

        if (!empty($data['positions'])) {
            $employee->positions()->sync($data['positions']);
        }

        return $employee->load(['user', 'positions:id,name']);
    }

    public function update(int $id, array $data): mixed
    {
        $employee = $this->query()->findOrFail($id);
        $employee->update($data);

        if (isset($data['positions'])) {
            $employee->positions()->sync($data['positions']);
        }

        return $employee->fresh()->load(['user', 'positions:id,name']);
    }

    public function toggleStatus(int $id): mixed
    {
        $employee = $this->query()->findOrFail($id);
        $employee->update(['status' => $employee->status === 'active' ? 'inactive' : 'active']);
        return $employee->fresh();
    }

    public function performance(int $id): mixed
    {
        $employee = $this->query()->with('user')->findOrFail($id);

        $ordersCount = Order::where('user_id', $employee->user_id)->count();
        $totalSales  = Invoice::whereHas('order', fn($q) => $q->where('user_id', $employee->user_id))
            ->where('status', 'paid')
            ->sum('total');

        $commissions = \App\Models\EmployeeCommission::where('employee_id', $id)
            ->selectRaw('status, count(*) as count, sum(amount) as total')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return [
            'employee'           => $employee,
            'orders_attended'    => $ordersCount,
            'total_sales'        => (float) $totalSales,
            'commissions_pending' => (float) ($commissions['pending']->total ?? 0),
            'commissions_paid'   => (float) ($commissions['paid']->total ?? 0),
        ];
    }
}
