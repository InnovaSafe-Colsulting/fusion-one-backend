<?php

namespace App\Http\Requests\Discounts;

use App\Enums\DiscountType;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rules\Enum;

class StoreDiscountRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'branch_id'                    => 'nullable|integer|exists:branches,id',
            'name'                         => 'required|string|max:100',
            'description'                  => 'nullable|string',
            'type'                         => ['required', new Enum(DiscountType::class)],
            'value_discount'               => 'nullable|numeric|min:0',
            'slug'                         => 'required|string|max:100|unique:discounts,slug',
            'max_amount'                   => 'nullable|numeric|min:0',
            'min_order_total'              => 'nullable|numeric|min:0',
            'valid_from'                   => 'nullable|date',
            'valid_until'                  => 'nullable|date|after_or_equal:valid_from',
            'status'                       => 'boolean',
            'products'                     => 'nullable|array',
            'products.*.product_id'        => 'required|integer|exists:products,id',
            'products.*.original_price'    => 'required|numeric|min:0',
            'products.*.discounted_price'  => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'              => 'El nombre es obligatorio.',
            'type.required'              => 'El tipo de descuento es obligatorio.',
            'slug.required'              => 'El slug es obligatorio.',
            'slug.unique'                => 'El slug ya está en uso.',
            'valid_until.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',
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
