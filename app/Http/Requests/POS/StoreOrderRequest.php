<?php

namespace App\Http\Requests\POS;

use App\Enums\OrderStatus;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'branch_id'   => 'required|integer|exists:branches,id',
            'user_id'     => 'required|integer|exists:users,id',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'table_id'    => 'nullable|integer|exists:restaurant_tables,id',
            'type'        => 'required|string|in:table,takeaway,delivery',
            'status'      => 'sometimes|string|in:' . implode(',', array_column(OrderStatus::cases(), 'value')),
            'subtotal'    => 'sometimes|numeric|min:0',
            'discount'    => 'sometimes|numeric|min:0',
            'tax'         => 'sometimes|numeric|min:0',
            'tip'         => 'sometimes|numeric|min:0',
            'total'       => 'sometimes|numeric|min:0',
            'notes'       => 'nullable|string|max:500',
            'opened_at'   => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'La sucursal es obligatoria.',
            'branch_id.exists'   => 'La sucursal no existe.',
            'user_id.required'   => 'El usuario es obligatorio.',
            'user_id.exists'     => 'El usuario no existe.',
            'table_id.exists'    => 'La mesa no existe.',
            'type.required'      => 'El tipo de orden es obligatorio.',
            'type.in'            => 'El tipo debe ser table, takeaway o delivery.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Error de validación.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
