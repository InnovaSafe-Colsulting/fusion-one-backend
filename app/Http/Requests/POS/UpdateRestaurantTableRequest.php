<?php

namespace App\Http\Requests\POS;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateRestaurantTableRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'      => 'sometimes|string|max:50',
            'capacity'  => 'sometimes|integer|min:1',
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
            'name.max'      => 'El nombre no puede superar 50 caracteres.',
            'capacity.min'  => 'La capacidad debe ser al menos 1.',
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
