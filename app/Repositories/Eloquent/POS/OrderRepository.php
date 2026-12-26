<?php

namespace App\Repositories\Eloquent\POS;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\RestaurantTable;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\POS\OrderRepositoryInterface;
use Illuminate\Support\Facades\Log;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    protected function model(): string
    {
        return Order::class;
    }

    protected function usesTenant(): bool
    {
        return true;
    }

    public function all(array $filters = []): mixed
    {
        $query = $this->query();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['table_id'])) {
            $query->where('table_id', $filters['table_id']);
        }

        if (!empty($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        return $query->with('items.product:id,name,price')->orderBy('created_at', 'desc')->get();
    }

    public function findById(int $id): mixed
    {
        return $this->query()->with('items.product:id,name,price')->findOrFail($id);
    }

    public function patch(int $id, string $field, mixed $value): mixed
    {
        $order = $this->query()->findOrFail($id);
        $order->update([$field => $value]);

        if ($field === 'status' && $value === OrderStatus::CLOSED->value && $order->table_id) {
            RestaurantTable::where('id', $order->table_id)->update(['status' => 'available']);
        }

        return $order->fresh()->load('items.product:id,name,price');
    }

    public function addItem(int $orderId, array $data): mixed
    {
        \Illuminate\Support\Facades\Log::info('addItem called', ['orderId' => $orderId, 'data' => $data]);

        $order = Order::where('id', $orderId)
            ->whereIn('status', [OrderStatus::OPEN->value, OrderStatus::IN_PROGRESS->value])
            ->firstOrFail();

            Log::info("order");
            Log::info($order);

        $product = Product::findOrFail($data['product_id']);

            Log::info("product");
            Log::info($product);

        $quantity  = (float) $data['quantity'];
        $unitPrice = (float) $product->price;
        $subtotal  = round($quantity * $unitPrice, 2);

                    Log::info("quantity");
            Log::info($quantity);
                        Log::info("unitPrice");
            Log::info($unitPrice);
                        Log::info("subtotal");
            Log::info($subtotal);

        $item = OrderItem::create([
            'order_id'           => $order->id,
            'product_id'         => $product->id,
            'product_variant_id' => $data['product_variant_id'] ?? null,
            'quantity'           => $quantity,
            'unit_price'         => $unitPrice,
            'discount'           => 0,
            'tax'                => 0,
            'subtotal'           => $subtotal,
            'notes'              => $data['notes'] ?? null,
            'status'             => 'pending',
        ]);

        $order->increment('subtotal', $subtotal);
        $order->increment('total', $subtotal);

        return $item->load('product:id,name,price');
    }
}
