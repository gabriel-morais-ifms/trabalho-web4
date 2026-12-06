<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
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
            'valor_compra' => ['required', 'numeric', 'min:0'],
            'quantidade_estoque' => ['required', 'integer', 'min:0'],
            'categoria_id' => ['required', 'exists:categoria,id'],
            'arquivo' => ['nullable', 'file'],
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'A descrição é obrigatória',
            'valor_compra.required' => 'O valor de compra é obrigatório',
            'valor_compra.numeric' => 'O valor de compra deve ser um número',
            'quantidade_estoque.required' => 'A quantidade em estoque é obrigatória',
            'quantidade_estoque.integer' => 'A quantidade em estoque deve ser um número inteiro',
            'categoria_id.required' => 'A categoria é obrigatória',
            'categoria_id.exists' => 'Categoria inválida',
            'arquivo.file' => 'Arquivo inválido',
        ];
    }
}
