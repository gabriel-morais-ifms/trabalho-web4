<?php

namespace App\Http\Controllers;

use App\Http\Requests\VendaRequest;
use App\Mail\VendaCliente;
use App\Models\Cliente;
use App\Models\Conta_receber;
use App\Models\Forma_pagamento;
use App\Models\Produto;
use App\Models\Venda;
use App\Models\Venda_item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class VendaController extends Controller
{
    function listar()
    {
        $vendas = Venda::orderBy('data', 'desc')->orderBy('id', 'desc')->with('cliente', 'forma_pagamento')->withCount('contas_receber')->paginate(10);
        return view('listagem_venda', compact('vendas'));
    }

    function novo()
    {
        $venda = new Venda();
        $venda->id = 0;
        $venda->documento = '';
        $venda->cliente_id = 0;
        $venda->data = date('Y-m-d');
        $venda->forma_pagamento_id = 0;
        $venda->valor = 0;

        $clientes = Cliente::orderBy('nome')->get();
        $formas = Forma_pagamento::orderBy('descricao')->get();

        return view('formulario_venda', compact('venda', 'clientes', 'formas'));
    }

    function salvar(VendaRequest $request)
    {
        if ($request->id == 0) {
            $venda = new Venda();
            $venda->valor = 0;
        } else {
            $venda = Venda::find($request->id);
        }

        $venda->documento = $request->documento;
        $venda->cliente_id = $request->cliente_id;
        $venda->data = $request->data;
        $venda->forma_pagamento_id = $request->forma_pagamento_id;
        $venda->save();

        if ($request->id == 0) {
            return redirect('venda/itens/'.$venda->id);
        }

        return redirect('venda/listar');
    }

    function editar($id)
    {
        $venda = Venda::find($id);
        $clientes = Cliente::orderBy('nome')->get();
        $formas = Forma_pagamento::orderBy('descricao')->get();
        return view('formulario_venda', compact('venda', 'clientes', 'formas'));
    }

    function excluir($id)
    {
        $venda = Venda::find($id);

        if ($venda->contas_receber()->count() > 0) {
            return redirect('venda/listar')->with('erro', 'Venda já gerou contas a receber.');
        }

        foreach ($venda->venda_itens as $item) {
            $produto = $item->produto;
            $produto->quantidade_estoque = $produto->quantidade_estoque + $item->quantidade;
            $produto->save();
            $item->delete();
        }

        $venda->delete();
        return redirect('venda/listar');
    }

    function itens($id)
    {
        $venda = Venda::with('cliente', 'forma_pagamento', 'venda_itens.produto')->find($id);
        $produtos = Produto::orderBy('descricao')->get();

        $item = new Venda_item();
        $item->id = 0;
        $item->venda_id = $venda->id;
        $item->produto_id = 0;
        $item->quantidade = 1;
        $item->valor_unitario = 0;

        return view('formulario_venda_item', compact('venda', 'produtos', 'item'));
    }

    function salvarItem(Request $request)
    {
        $request->validate([
            'produto_id' => ['required', 'exists:produto,id'],
            'quantidade' => ['required', 'integer', 'min:1'],
        ], [
            'produto_id.required' => 'O produto é obrigatório',
            'produto_id.exists' => 'Produto inválido',
            'quantidade.required' => 'A quantidade é obrigatória',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro',
            'quantidade.min' => 'A quantidade deve ser maior que zero',
        ]);

        $venda = Venda::find($request->venda_id);
        if ($venda->contas_receber()->count() > 0) {
            return redirect('venda/itens/'.$venda->id)->with('erro', 'Venda já finalizada.');
        }

        $produto = Produto::find($request->produto_id);
        $disponivel = $produto->quantidade_estoque;

        if ($request->id == 0) {
            $item = new Venda_item();
        } else {
            $item = Venda_item::find($request->id);
            $produto_anterior = Produto::find($item->produto_id);
            $produto_anterior->quantidade_estoque = $produto_anterior->quantidade_estoque + $item->quantidade;
            $produto_anterior->save();
            if ($produto_anterior->id == $produto->id) {
                $disponivel = $produto_anterior->quantidade_estoque;
            }
        }

        if ($request->quantidade > $disponivel) {
            if ($request->id != 0) {
                $produto_anterior = Produto::find($item->produto_id);
                $produto_anterior->quantidade_estoque = $produto_anterior->quantidade_estoque - $item->quantidade;
                $produto_anterior->save();
            }
            return back()->withErrors(['quantidade' => 'Estoque insuficiente.'])->withInput();
        }

        $item->venda_id = $venda->id;
        $item->produto_id = $produto->id;
        $item->quantidade = $request->quantidade;
        $item->valor_unitario = $produto->valor_venda;
        $item->valor_total = round($item->quantidade * $item->valor_unitario, 2);
        $item->save();

        $produto->refresh();
        $produto->quantidade_estoque = $produto->quantidade_estoque - $item->quantidade;
        $produto->save();

        $venda->valor = DB::table('venda_item')->where('venda_id', $venda->id)->sum('valor_total');
        $venda->save();

        return redirect('venda/itens/'.$venda->id);
    }

    function editarItem($id)
    {
        $item = Venda_item::find($id);
        $venda = Venda::with('cliente', 'forma_pagamento', 'venda_itens.produto')->find($item->venda_id);
        $produtos = Produto::orderBy('descricao')->get();
        return view('formulario_venda_item', compact('venda', 'produtos', 'item'));
    }

    function excluirItem($id)
    {
        $item = Venda_item::find($id);
        $venda = Venda::find($item->venda_id);

        if ($venda->contas_receber()->count() > 0) {
            return redirect('venda/itens/'.$venda->id)->with('erro', 'Venda já finalizada.');
        }

        $produto = $item->produto;
        $produto->quantidade_estoque = $produto->quantidade_estoque + $item->quantidade;
        $produto->save();
        $item->delete();

        $venda->valor = DB::table('venda_item')->where('venda_id', $venda->id)->sum('valor_total');
        $venda->save();

        return redirect('venda/itens/'.$venda->id);
    }

    function finalizar($id)
    {
        $venda = Venda::with('cliente', 'forma_pagamento.forma_pagamento_itens', 'venda_itens.produto')->find($id);

        if ($venda->contas_receber()->count() > 0) {
            return redirect('venda/listar');
        }

        if ($venda->venda_itens()->count() == 0) {
            return redirect('venda/itens/'.$venda->id)->with('erro', 'Inclua ao menos um item antes de finalizar.');
        }

        $parcelas = $venda->forma_pagamento->forma_pagamento_itens;
        if ($parcelas->count() == 0) {
            return redirect('venda/itens/'.$venda->id)->with('erro', 'A forma de pagamento não possui itens.');
        }

        foreach ($parcelas as $parcela) {
            $conta = new Conta_receber();
            $conta->documento = $venda->documento;
            $conta->cliente_id = $venda->cliente_id;
            $conta->venda_id = $venda->id;
            $conta->data_vencimento = $venda->data->copy()->addDays($parcela->dia);
            $conta->valor = round($venda->valor * $parcela->porcentagem / 100, 2);
            $conta->data_pagamento = null;
            $conta->save();
        }

        Mail::to($venda->cliente->email)->send(new VendaCliente($venda));

        return redirect('conta_receber/listar');
    }
}
