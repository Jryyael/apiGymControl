<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApartadoRequest extends FormRequest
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
        $crear = $this->isMethod('POST');
        $reglas = [
            'socio_id' => ($crear ? 'required' : 'sometimes|required').'|integer|exists:socios,id',
            'fecha_apartado' => 'required|date_format:Y-m-d',
            'fecha_entrega_esperada' => 'required|date_format:Y-m-d|after_or_equal:fecha_apartado'
        ];
        if ($crear) {
            $reglas['articulos'] = 'required|array|min:1';
            $reglas['articulos.*'] = ['integer', 'distinct', Rule::exists('articulos', 'id')->where('estado', 'disponible')];
        }
        return $reglas;
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'articulos.*.exists' => 'El artículo seleccionado no existe o no está disponible.'
        ];
    }
}
