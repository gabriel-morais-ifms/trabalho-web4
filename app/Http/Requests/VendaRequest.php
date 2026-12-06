<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VendaRequest extends FormRequest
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
            'cliente_id' => ['required', 'exists:cliente,id'],
            'data' => ['required', 'date'],
            'forma_pagamento_id' => ['required', 'exists:forma_pagamento,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'documento.required' => 'O documento é obrigatório',
            'cliente_id.required' => 'O cliente é obrigatório',
            'cliente_id.exists' => 'Cliente inválido',
            'data.required' => 'A data é obrigatória',
            'data.date' => 'Data inválida',
            'forma_pagamento_id.required' => 'A forma de pagamento é obrigatória',
            'forma_pagamento_id.exists' => 'Forma de pagamento inválida',
        ];
    }
}
