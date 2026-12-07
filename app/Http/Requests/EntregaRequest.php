<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EntregaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'articulos' => 'sometimes|array|min:1',
            'articulos.*' => [
                'integer',
                'distinct',
                Rule::exists('detalle_apartados', 'articulo_id')
                    ->where('apartado_id', $this->route('apartado')->id)
                    ->whereNull('fecha_entrega_real')
            ],
            'observaciones' => 'nullable|string|max:255'
        ];
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'articulos.*.exists' => 'El artículo no pertenece a este apartado o ya fue entregado.'
        ];
    }
}
