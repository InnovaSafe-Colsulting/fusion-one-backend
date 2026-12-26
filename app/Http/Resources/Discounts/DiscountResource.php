<?php

namespace App\Http\Resources\Discounts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DiscountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'tenant_id'       => $this->tenant_id,
            'branch_id'       => $this->branch_id,
            'name'            => $this->name,
            'description'     => $this->description,
            'type'            => $this->type?->value,
            'type_label'      => $this->type?->label(),
            'value_discount'  => $this->value_discount,
            'slug'            => $this->slug,
            'max_amount'      => $this->max_amount,
            'min_order_total' => $this->min_order_total,
            'valid_from'      => $this->valid_from?->format('Y-m-d'),
            'valid_until'     => $this->valid_until?->format('Y-m-d'),
            'status'          => $this->status,
            'products'        => $this->whenLoaded('products', fn() => $this->products->map(fn($p) => [
                'product_id'       => $p->product_id,
                'name'             => $p->product?->name,
                'original_price'   => $p->original_price,
                'discounted_price' => $p->discounted_price,
            ])),
            'created_at'      => $this->created_at?->toISOString(),
            'updated_at'      => $this->updated_at?->toISOString(),
        ];
    }
}
