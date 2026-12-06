<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'descricao' => ['required'],
            'margem_lucro' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'A descrição é obrigatória',
            'margem_lucro.required' => 'A margem de lucro é obrigatória',
            'margem_lucro.numeric' => 'A margem de lucro deve ser um número',
            'margem_lucro.min' => 'A margem de lucro não pode ser negativa',
        ];
    }
}
