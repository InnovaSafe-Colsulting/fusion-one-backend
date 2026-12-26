<?php

namespace App\Repositories\Eloquent\POS;

use App\Models\Invoice;
use App\Models\Payment;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\POS\PaymentRepositoryInterface;

class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    protected function model(): string
    {
        return Payment::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function create(array $data): mixed
    {
        $tenantId = $this->tenantContext->hasTenant() ? $this->tenantContext->getTenantId() : null;

        $invoice  = Invoice::findOrFail($data['invoice_id']);
        $status   = $data['status'] ?? 'completed';
        $paidAt   = $data['paid_at'] ?? now();
        $payments = [];

        foreach ($data['lines'] as $line) {
            $payments[] = Payment::create([
                'tenant_id'         => $tenantId,
                'branch_id'         => $data['branch_id'],
                'order_id'          => $invoice->order_id,
                'payment_method_id' => $line['payment_method_id'],
                'amount'            => $line['amount'],
                'reference'         => $line['reference'] ?? null,
                'status'            => $status,
                'paid_at'           => $paidAt,
            ]);
        }

        if ($status === 'completed') {
            $invoice->update(['status' => 'paid']);
        }

        return $payments;
    }

    public function allWithFilters(array $filters): mixed
    {
        $q = $this->query()->with(['paymentMethod:id,name,code,type']);

        if (!empty($filters['branch_id'])) {
            $q->where('branch_id', $filters['branch_id']);
        }

        if (!empty($filters['order_id'])) {
            $q->where('order_id', $filters['order_id']);
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->orderByDesc('paid_at')->get();
    }
}
