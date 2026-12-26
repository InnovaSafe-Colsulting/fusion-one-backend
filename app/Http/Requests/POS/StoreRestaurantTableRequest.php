<?php

namespace App\Http\Requests\POS;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreRestaurantTableRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'branch_id' => 'required|integer|exists:branches,id',
            'name'      => 'required|string|max:50',
            'capacity'  => 'required|integer|min:1',
            'status'    => 'sometimes|string|max:30',
            'area'      => 'nullable|string|max:50',
            'position_x'=> 'nullable|numeric',
            'position_y'=> 'nullable|numeric',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'La sucursal es obligatoria.',
            'branch_id.exists'   => 'La sucursal no existe.',
            'name.required'      => 'El nombre de la mesa es obligatorio.',
            'name.max'           => 'El nombre no puede superar 50 caracteres.',
            'capacity.required'  => 'La capacidad es obligatoria.',
            'capacity.min'       => 'La capacidad debe ser al menos 1.',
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
