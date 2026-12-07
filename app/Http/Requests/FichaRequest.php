<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FichaRequest extends FormRequest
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
        $regla = $crear ? 'required' : 'sometimes|required';
        return [
            'socio_id' => [
                $regla,
                'integer',
                'exists:socios,id',
                Rule::unique('fichas', 'socio_id')->ignore($this->route('ficha'))
            ],
            'peso' => $regla.'|max:20',
            'estatura' => $regla.'|max:20',
            'observaciones' => 'nullable|string|max:150'
        ];
    }
}
