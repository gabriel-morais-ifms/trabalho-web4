<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FormaPagamentoRequest extends FormRequest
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
            'numero_parcelas' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'A descrição é obrigatória',
            'numero_parcelas.required' => 'O número de parcelas é obrigatório',
            'numero_parcelas.integer' => 'O número de parcelas deve ser um número inteiro',
            'numero_parcelas.min' => 'Informe ao menos 1 parcela',
        ];
    }
}
