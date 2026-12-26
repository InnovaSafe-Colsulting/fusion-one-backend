<?php

namespace App\Http\Requests\POS;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PatchOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $allowed = [
            'user_id', 'customer_id', 'table_id', 'type', 'status',
            'subtotal', 'discount', 'tax', 'tip', 'total',
            'notes', 'opened_at', 'closed_at',
        ];

        return [
            'field' => 'required|string|in:' . implode(',', $allowed),
            'value' => 'present',
        ];
    }

    public function messages(): array
    {
        return [
            'field.required' => 'El campo es obligatorio.',
            'field.in'       => 'El campo no es editable.',
            'value.present'  => 'El valor es obligatorio.',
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
