<?php

namespace App\Observers;

use App\Enums\AlertType;
use App\Enums\OrderStatus;
use App\Models\Alert;
use App\Models\Order;
use Carbon\Carbon;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            $this->checkPendingInvoiceAlert($order);
        }

        if ($order->isDirty('opened_at') || $order->isDirty('status')) {
            $this->checkUnattendedTableAlert($order);
        }
    }

    public function created(Order $order): void
    {
        $this->checkUnattendedTableAlert($order);
    }

    private function checkPendingInvoiceAlert(Order $order): void
    {
        if ($order->status !== OrderStatus::CLOSED->value) {
            return;
        }

        $exists = Alert::where('tenant_id', $order->tenant_id)
            ->where('branch_id', $order->branch_id)
            ->where('type', AlertType::PENDING_INVOICE->value)
            ->whereNull('resolved_at')
            ->where('message', 'like', "%orden #{$order->order_number}%")
            ->exists();

        if ($exists) {
            return;
        }

        Alert::create([
            'tenant_id'   => $order->tenant_id,
            'branch_id'   => $order->branch_id,
            'type'        => AlertType::PENDING_INVOICE->value,
            'message'     => "Pago pendiente para la orden #{$order->order_number} (mesa #{$order->table_id}).",
            'severity'    => AlertType::PENDING_INVOICE->severity(),
            'resolved_at' => null,
        ]);
    }

    private function checkUnattendedTableAlert(Order $order): void
    {
        if (!$order->table_id || !in_array($order->status, [OrderStatus::OPEN->value, OrderStatus::IN_PROGRESS->value])) {
            return;
        }

        if (!$order->opened_at) {
            return;
        }

        $elapsed = Carbon::parse($order->opened_at)->diffInMinutes(now());

        if ($elapsed < 60) {
            return;
        }

        $exists = Alert::where('tenant_id', $order->tenant_id)
            ->where('branch_id', $order->branch_id)
            ->where('type', AlertType::UNATTENDED_TABLE->value)
            ->whereNull('resolved_at')
            ->where('message', 'like', "%mesa #{$order->table_id}%")
            ->exists();

        if ($exists) {
            return;
        }

        Alert::create([
            'tenant_id'   => $order->tenant_id,
            'branch_id'   => $order->branch_id,
            'type'        => AlertType::UNATTENDED_TABLE->value,
            'message'     => "La mesa #{$order->table_id} lleva {$elapsed} minutos ocupada sin cerrar.",
            'severity'    => AlertType::UNATTENDED_TABLE->severity(),
            'resolved_at' => null,
        ]);
    }
}
