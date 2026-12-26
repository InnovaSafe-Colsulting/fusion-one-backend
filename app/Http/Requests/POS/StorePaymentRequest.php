<?php

namespace App\Http\Requests\POS;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'branch_id'                      => 'required|integer|exists:branches,id',
            'invoice_id'                     => 'required|integer|exists:invoices,id',
            'status'                         => 'sometimes|string|in:pending,completed,failed,refunded',
            'paid_at'                        => 'nullable|date',
            'lines'                          => 'required|array|min:1',
            'lines.*.payment_method_id'      => 'required|integer|exists:payment_methods,id',
            'lines.*.amount'                 => 'required|numeric|min:0.01',
            'lines.*.reference'              => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required'                 => 'La sucursal es obligatoria.',
            'branch_id.exists'                   => 'La sucursal no existe.',
            'invoice_id.required'                => 'La factura es obligatoria.',
            'invoice_id.exists'                  => 'La factura no existe.',
            'lines.required'                     => 'Debe incluir al menos un método de pago.',
            'lines.*.payment_method_id.required' => 'El método de pago es obligatorio.',
            'lines.*.payment_method_id.exists'   => 'El método de pago no existe.',
            'lines.*.amount.required'            => 'El monto es obligatorio.',
            'lines.*.amount.min'                 => 'El monto debe ser mayor a 0.',
            'status.in'                          => 'El estado debe ser pending, completed, failed o refunded.',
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
