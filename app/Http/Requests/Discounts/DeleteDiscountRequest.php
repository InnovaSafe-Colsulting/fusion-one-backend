<?php

namespace App\Http\Requests\Discounts;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DeleteDiscountRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:discounts,id',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['id' => $this->route('discount')]);
    }

    public function messages(): array
    {
        return [
            'id.exists' => 'El descuento no existe.',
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
