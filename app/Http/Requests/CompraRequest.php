<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CompraRequest extends FormRequest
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
            'documento' => ['required'],
            'fornecedor_id' => ['required', 'exists:fornecedor,id'],
            'data' => ['required', 'date'],
            'forma_pagamento_id' => ['required', 'exists:forma_pagamento,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'documento.required' => 'O documento é obrigatório',
            'fornecedor_id.required' => 'O fornecedor é obrigatório',
            'fornecedor_id.exists' => 'Fornecedor inválido',
            'data.required' => 'A data é obrigatória',
            'data.date' => 'Data inválida',
            'forma_pagamento_id.required' => 'A forma de pagamento é obrigatória',
            'forma_pagamento_id.exists' => 'Forma de pagamento inválida',
        ];
    }
}
