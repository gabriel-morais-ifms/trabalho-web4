<?php

namespace App\Http\Controllers;

use App\Models\Conta_receber;
use Illuminate\Http\Request;

class ContaReceberController extends Controller
{
    function listar()
    {
        $contas = Conta_receber::orderBy('data_vencimento')->with('cliente', 'venda')->paginate(10);
        return view('listagem_conta_receber', compact('contas'));
    }

    function baixar($id)
    {
        $conta = Conta_receber::find($id);
        if ($conta->data_pagamento == null) {
            $conta->data_pagamento = date('Y-m-d');
            $conta->save();
        }
        return redirect('conta_receber/listar');
    }

    function relatorio(Request $request)
    {
        $inicio = $request->inicio ?? date('Y-m-01');
        $fim = $request->fim ?? date('Y-m-d');

        $contas = Conta_receber::whereHas('venda', function ($query) use ($inicio, $fim) {
            $query->whereBetween('data', [$inicio, $fim]);
        })->with('cliente', 'venda')->orderBy('data_vencimento')->get();

        $hoje = date('Y-m-d');
        $vencidos = 0;
        $a_vencer = 0;
        $pagos = 0;

        foreach ($contas as $conta) {
            if ($conta->data_pagamento != null) {
                $pagos += $conta->valor;
            } elseif ($conta->data_vencimento->format('Y-m-d') < $hoje) {
                $vencidos += $conta->valor;
            } else {
                $a_vencer += $conta->valor;
            }
        }

        $lista = Conta_receber::whereHas('venda', function ($query) use ($inicio, $fim) {
            $query->whereBetween('data', [$inicio, $fim]);
        })->with('cliente', 'venda')->orderBy('data_vencimento')->paginate(10)->withQueryString();

        return view('relatorio_conta_receber', compact('inicio', 'fim', 'vencidos', 'a_vencer', 'pagos', 'lista'));
    }
}
