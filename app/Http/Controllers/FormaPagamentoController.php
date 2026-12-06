<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormaPagamentoRequest;
use App\Models\Compra;
use App\Models\Forma_pagamento;
use App\Models\Forma_pagamento_item;
use App\Models\Venda;
use Illuminate\Http\Request;

class FormaPagamentoController extends Controller
{
    function listar()
    {
        $formas = Forma_pagamento::orderBy('descricao')->paginate(10);
        return view('listagem_forma_pagamento', compact('formas'));
    }

    function novo()
    {
        $forma = new Forma_pagamento();
        $forma->id = 0;
        $forma->descricao = '';
        $forma->numero_parcelas = 1;
        return view('formulario_forma_pagamento', compact('forma'));
    }

    function salvar(FormaPagamentoRequest $request)
    {
        if ($request->id == 0) {
            $forma = new Forma_pagamento();
        } else {
            $forma = Forma_pagamento::find($request->id);
        }

        $forma->descricao = $request->descricao;
        $forma->numero_parcelas = $request->numero_parcelas;
        $forma->save();

        if ($request->id == 0) {
            return redirect('forma_pagamento/itens/'.$forma->id);
        }

        return redirect('forma_pagamento/listar');
    }

    function editar($id)
    {
        $forma = Forma_pagamento::find($id);
        return view('formulario_forma_pagamento', compact('forma'));
    }

    function excluir($id)
    {
        if (Compra::where('forma_pagamento_id', $id)->count() > 0 || Venda::where('forma_pagamento_id', $id)->count() > 0) {
            return redirect('forma_pagamento/listar')->with('erro', 'Forma de pagamento já foi usada.');
        }

        Forma_pagamento_item::where('forma_pagamento_id', $id)->delete();
        $forma = Forma_pagamento::find($id);
        $forma->delete();
        return redirect('forma_pagamento/listar');
    }

    function itens($id)
    {
        $forma = Forma_pagamento::find($id);

        $item = new Forma_pagamento_item();
        $item->id = 0;
        $item->forma_pagamento_id = $forma->id;
        $item->porcentagem = 0;
        $item->dia = 0;

        return view('formulario_forma_pagamento_item', compact('forma', 'item'));
    }

    function salvarItem(Request $request)
    {
        $request->validate([
            'porcentagem' => ['required', 'numeric', 'min:0'],
            'dia' => ['required', 'integer', 'min:0'],
        ], [
            'porcentagem.required' => 'A porcentagem é obrigatória',
            'porcentagem.numeric' => 'A porcentagem deve ser um número',
            'dia.required' => 'O dia é obrigatório',
            'dia.integer' => 'O dia deve ser um número inteiro',
        ]);

        if ($request->id == 0) {
            $item = new Forma_pagamento_item();
        } else {
            $item = Forma_pagamento_item::find($request->id);
        }

        $item->forma_pagamento_id = $request->forma_pagamento_id;
        $item->porcentagem = $request->porcentagem;
        $item->dia = $request->dia;
        $item->save();

        return redirect('forma_pagamento/itens/'.$item->forma_pagamento_id);
    }

    function editarItem($id)
    {
        $item = Forma_pagamento_item::find($id);
        $forma = Forma_pagamento::find($item->forma_pagamento_id);
        return view('formulario_forma_pagamento_item', compact('forma', 'item'));
    }

    function excluirItem($id)
    {
        $item = Forma_pagamento_item::find($id);
        $forma_id = $item->forma_pagamento_id;
        $item->delete();
        return redirect('forma_pagamento/itens/'.$forma_id);
    }
}
