<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompraRequest;
use App\Models\Compra;
use App\Models\Compra_item;
use App\Models\Conta_pagar;
use App\Models\Forma_pagamento;
use App\Models\Fornecedor;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    function listar()
    {
        $compras = Compra::orderBy('data', 'desc')->orderBy('id', 'desc')->with('fornecedor', 'forma_pagamento')->withCount('contas_pagar')->paginate(10);
        return view('listagem_compra', compact('compras'));
    }

    function novo()
    {
        $compra = new Compra();
        $compra->id = 0;
        $compra->documento = '';
        $compra->fornecedor_id = 0;
        $compra->data = date('Y-m-d');
        $compra->forma_pagamento_id = 0;
        $compra->valor = 0;

        $fornecedores = Fornecedor::orderBy('nome')->get();
        $formas = Forma_pagamento::orderBy('descricao')->get();

        return view('formulario_compra', compact('compra', 'fornecedores', 'formas'));
    }

    function salvar(CompraRequest $request)
    {
        if ($request->id == 0) {
            $compra = new Compra();
            $compra->valor = 0;
        } else {
            $compra = Compra::find($request->id);
        }

        $compra->documento = $request->documento;
        $compra->fornecedor_id = $request->fornecedor_id;
        $compra->data = $request->data;
        $compra->forma_pagamento_id = $request->forma_pagamento_id;
        $compra->save();

        if ($request->id == 0) {
            return redirect('compra/itens/'.$compra->id);
        }

        return redirect('compra/listar');
    }

    function editar($id)
    {
        $compra = Compra::find($id);
        $fornecedores = Fornecedor::orderBy('nome')->get();
        $formas = Forma_pagamento::orderBy('descricao')->get();
        return view('formulario_compra', compact('compra', 'fornecedores', 'formas'));
    }

    function excluir($id)
    {
        $compra = Compra::find($id);

        if ($compra->contas_pagar()->count() > 0) {
            return redirect('compra/listar')->with('erro', 'Compra já gerou contas a pagar.');
        }

        $quantidades = [];
        foreach ($compra->compra_itens as $item) {
            if (! isset($quantidades[$item->produto_id])) {
                $quantidades[$item->produto_id] = 0;
            }
            $quantidades[$item->produto_id] += $item->quantidade;
        }
        foreach ($quantidades as $produto_id => $quantidade) {
            $produto = Produto::find($produto_id);
            if ($produto->quantidade_estoque < $quantidade) {
                return redirect('compra/listar')->with('erro', 'Estoque insuficiente para estornar a compra.');
            }
        }

        foreach ($compra->compra_itens as $item) {
            $produto = $item->produto;
            $produto->quantidade_estoque = $produto->quantidade_estoque - $item->quantidade;
            $produto->save();
            $item->delete();
        }

        $compra->delete();
        return redirect('compra/listar');
    }

    function itens($id)
    {
        $compra = Compra::with('fornecedor', 'forma_pagamento', 'compra_itens.produto')->find($id);
        $produtos = Produto::orderBy('descricao')->get();

        $item = new Compra_item();
        $item->id = 0;
        $item->compra_id = $compra->id;
        $item->produto_id = 0;
        $item->quantidade = 1;
        $item->valor_unitario = 0;

        return view('formulario_compra_item', compact('compra', 'produtos', 'item'));
    }

    function salvarItem(Request $request)
    {
        $request->validate([
            'produto_id' => ['required', 'exists:produto,id'],
            'quantidade' => ['required', 'integer', 'min:1'],
            'valor_unitario' => ['required', 'numeric', 'min:0'],
        ], [
            'produto_id.required' => 'O produto é obrigatório',
            'produto_id.exists' => 'Produto inválido',
            'quantidade.required' => 'A quantidade é obrigatória',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro',
            'quantidade.min' => 'A quantidade deve ser maior que zero',
            'valor_unitario.required' => 'O valor unitário é obrigatório',
            'valor_unitario.numeric' => 'O valor unitário deve ser um número',
        ]);

        $compra = Compra::find($request->compra_id);
        if ($compra->contas_pagar()->count() > 0) {
            return redirect('compra/itens/'.$compra->id)->with('erro', 'Compra já finalizada.');
        }

        if ($request->id == 0) {
            $item = new Compra_item();
        } else {
            $item = Compra_item::find($request->id);
            $produto_anterior = Produto::find($item->produto_id);
            if ($produto_anterior->quantidade_estoque < $item->quantidade) {
                return back()->withErrors(['quantidade' => 'Estoque insuficiente para alterar este item.'])->withInput();
            }
            $produto_anterior->quantidade_estoque = $produto_anterior->quantidade_estoque - $item->quantidade;
            $produto_anterior->save();
        }

        $produto = Produto::find($request->produto_id);
        $item->compra_id = $compra->id;
        $item->produto_id = $produto->id;
        $item->quantidade = $request->quantidade;
        $item->valor_unitario = $request->valor_unitario;
        $item->valor_total = round($item->quantidade * $item->valor_unitario, 2);
        $item->save();

        $produto->quantidade_estoque = $produto->quantidade_estoque + $item->quantidade;
        $produto->valor_compra = $item->valor_unitario;
        $produto->valor_venda = round($produto->valor_compra * (1 + $produto->categoria->margem_lucro / 100), 2);
        $produto->save();

        $compra->valor = DB::table('compra_item')->where('compra_id', $compra->id)->sum('valor_total');
        $compra->save();

        return redirect('compra/itens/'.$compra->id);
    }

    function editarItem($id)
    {
        $item = Compra_item::find($id);
        $compra = Compra::with('fornecedor', 'forma_pagamento', 'compra_itens.produto')->find($item->compra_id);
        $produtos = Produto::orderBy('descricao')->get();
        return view('formulario_compra_item', compact('compra', 'produtos', 'item'));
    }

    function excluirItem($id)
    {
        $item = Compra_item::find($id);
        $compra = Compra::find($item->compra_id);

        if ($compra->contas_pagar()->count() > 0) {
            return redirect('compra/itens/'.$compra->id)->with('erro', 'Compra já finalizada.');
        }

        $produto = $item->produto;
        if ($produto->quantidade_estoque < $item->quantidade) {
            return redirect('compra/itens/'.$compra->id)->with('erro', 'Estoque insuficiente para estornar este item.');
        }

        $produto->quantidade_estoque = $produto->quantidade_estoque - $item->quantidade;
        $produto->save();
        $item->delete();

        $compra->valor = DB::table('compra_item')->where('compra_id', $compra->id)->sum('valor_total');
        $compra->save();

        return redirect('compra/itens/'.$compra->id);
    }

    function finalizar($id)
    {
        $compra = Compra::with('forma_pagamento.forma_pagamento_itens')->find($id);

        if ($compra->contas_pagar()->count() > 0) {
            return redirect('compra/listar');
        }

        if ($compra->compra_itens()->count() == 0) {
            return redirect('compra/itens/'.$compra->id)->with('erro', 'Inclua ao menos um item antes de finalizar.');
        }

        $parcelas = $compra->forma_pagamento->forma_pagamento_itens;
        if ($parcelas->count() == 0) {
            return redirect('compra/itens/'.$compra->id)->with('erro', 'A forma de pagamento não possui itens.');
        }

        foreach ($parcelas as $parcela) {
            $conta = new Conta_pagar();
            $conta->documento = $compra->documento;
            $conta->fornecedor_id = $compra->fornecedor_id;
            $conta->compra_id = $compra->id;
            $conta->data_vencimento = $compra->data->copy()->addDays($parcela->dia);
            $conta->valor = round($compra->valor * $parcela->porcentagem / 100, 2);
            $conta->data_pagamento = null;
            $conta->situacao = 'Aberto';
            $conta->save();
        }

        return redirect('conta_pagar/listar');
    }
}
