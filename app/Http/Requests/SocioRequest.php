<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SocioRequest extends FormRequest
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
        $regla = $this->isMethod('POST') ? 'required' : 'sometimes|required';
        return [
            'clave' => [$regla, 'max:20', Rule::unique('socios', 'clave')->ignore($this->route('socio'))],
            'nombre' => $regla.'|min:3|max:150',
            'telefono' => $regla.'|min:3|max:150'
        ];
    }
}
