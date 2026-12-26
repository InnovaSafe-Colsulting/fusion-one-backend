<?php

namespace App\Repositories\Eloquent\POS;

use App\Enums\OrderStatus;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\POS\RestaurantTableRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RestaurantTableRepository extends BaseRepository implements RestaurantTableRepositoryInterface
{
    protected function model(): string
    {
        return RestaurantTable::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function all(array $filters = []): mixed
    {
        $query = $this->query();

        if (!empty($filters['area'])) {
            $query->where('area', $filters['area']);
        }

        return $query->orderBy('name')->get();
    }

    public function allActive(): mixed
    {
        return $this->query()
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'capacity', 'status', 'area']);
    }

    public function tableStatus(int $id): mixed
    {
        $table = $this->query()->findOrFail($id);

        $order = Order::where('table_id', $id)
            ->whereIn('status', [OrderStatus::OPEN->value, OrderStatus::IN_PROGRESS->value])
            ->with('items')
            ->first();

        if (!$order && $table->status === 'occupied') {
            $table->update(['status' => 'available']);
            $table->refresh();
        }

        if ($table->status === 'reserved') {
            $reservation = Reservation::where('table_id', $id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->first();

            if (!$reservation) {
                $table->update(['status' => 'available']);
                $table->refresh();
            }
        }

        if (!$order) {
            return [
                'table'           => $table,
                'occupied'        => false,
                'guests'          => null,
                'occupied_since'  => null,
                'elapsed_minutes' => null,
                'waiter'          => null,
                'total'           => 0,
                'order_id'        => null,
            ];
        }

        $waiter  = DB::table('users')->where('id', $order->user_id)->value('first_name');
        $elapsed = $order->opened_at ? Carbon::parse($order->opened_at)->diffInMinutes(now()) : null;

        return [
            'table'           => $table,
            'occupied'        => true,
            'guests'          => $table->capacity,
            'occupied_since'  => $order->opened_at,
            'elapsed_minutes' => $elapsed,
            'waiter'          => $waiter,
            'total'           => $order->total,
            'order_id'        => $order->id,
        ];
    }

    // Retorna array con table_status, order y reservation — para el controller
    public function activeOrder(int $tableId): array
    {
        $table = $this->query()->findOrFail($tableId);

        $order = $this->findActiveOrder($tableId);

        if (!$order && $table->status === 'occupied') {
            $table->update(['status' => 'available']);
            $table->refresh();
        }

        $reservation = null;
        if ($table->status === 'reserved') {
            $reservation = Reservation::where('table_id', $tableId)
                ->whereIn('status', ['pending', 'confirmed'])
                ->first();

            if (!$reservation) {
                $table->update(['status' => 'available']);
                $table->refresh();
            }
        }

        return [
            'table_status' => $table->fresh()->status,
            'order'        => $order,
            'reservation'  => $reservation,
        ];
    }

    // Retorna modelo Eloquent Order o null — uso interno
    private function findActiveOrder(int $tableId): ?Order
    {
        return Order::where('table_id', $tableId)
            ->whereIn('status', [OrderStatus::OPEN->value, OrderStatus::IN_PROGRESS->value])
            ->with('items.product:id,name,price')
            ->first();
    }

    public function openOrder(int $tableId, array $data): mixed
    {
        $table = $this->query()->findOrFail($tableId);

        $order = Order::create([
            'tenant_id'    => $table->tenant_id,
            'branch_id'    => $table->branch_id,
            'user_id'      => $data['user_id'],
            'table_id'     => $tableId,
            'order_number' => $this->nextOrderNumber($table->tenant_id, $table->branch_id),
            'type'         => 'table',
            'status'       => OrderStatus::OPEN->value,
            'subtotal'     => 0,
            'discount'     => 0,
            'tax'          => 0,
            'tip'          => 0,
            'total'        => 0,
            'opened_at'    => now(),
        ]);

        $table->update(['status' => 'occupied']);

        return $order;
    }

    public function transferOrder(int $tableId, int $targetTableId): mixed
    {
        $order = $this->findActiveOrder($tableId);

        if (!$order) {
            abort(422, 'La mesa no tiene una orden activa.');
        }

        $targetTable = $this->query()->findOrFail($targetTableId);

        $order->update(['table_id' => $targetTableId]);

        RestaurantTable::where('id', $tableId)->update(['status' => 'available']);
        $targetTable->update(['status' => 'occupied']);

        return $order->fresh();
    }

    public function mergeOrders(int $tableId, int $sourceTableId): mixed
    {
        $targetOrder = $this->findActiveOrder($tableId);
        $sourceOrder = $this->findActiveOrder($sourceTableId);

        if (!$targetOrder || !$sourceOrder) {
            abort(422, 'Ambas mesas deben tener órdenes activas.');
        }

        OrderItem::where('order_id', $sourceOrder->id)->update(['order_id' => $targetOrder->id]);

        $targetOrder->update([
            'total'    => $targetOrder->total + $sourceOrder->total,
            'subtotal' => $targetOrder->subtotal + $sourceOrder->subtotal,
            'tax'      => $targetOrder->tax + $sourceOrder->tax,
        ]);

        $sourceOrder->update(['status' => OrderStatus::CLOSED->value, 'closed_at' => now()]);
        RestaurantTable::where('id', $sourceTableId)->update(['status' => 'available']);

        return $targetOrder->fresh()->load('items');
    }

    public function closeOrder(int $tableId): mixed
    {
        $order = $this->findActiveOrder($tableId);

        if (!$order) {
            abort(422, 'La mesa no tiene una orden activa.');
        }

        $order->update(['status' => OrderStatus::CLOSED->value, 'closed_at' => now()]);

        $invoice = Invoice::create([
            'tenant_id'      => $order->tenant_id,
            'branch_id'      => $order->branch_id,
            'order_id'       => $order->id,
            'customer_id'    => $order->customer_id,
            'invoice_number' => $this->nextInvoiceNumber($order->tenant_id),
            'subtotal'       => $order->subtotal,
            'discount'       => $order->discount,
            'tax'            => $order->tax,
            'tip'            => $order->tip,
            'total'          => $order->total,
            'status'         => 'pending',
            'issued_at'      => now(),
        ]);

        RestaurantTable::where('id', $tableId)->update(['status' => 'available']);

        return $invoice;
    }

    private function nextOrderNumber(int $tenantId, int $branchId): int
    {
        return (Order::where('tenant_id', $tenantId)->where('branch_id', $branchId)->max('order_number') ?? 0) + 1;
    }

    private function nextInvoiceNumber(int $tenantId): int
    {
        return (Invoice::where('tenant_id', $tenantId)->max('invoice_number') ?? 0) + 1;
    }
}
