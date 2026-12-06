<?php

namespace App\Http\Controllers;

use App\Models\Conta_pagar;

class ContaPagarController extends Controller
{
    function listar()
    {
        $contas = Conta_pagar::orderBy('data_vencimento')->with('fornecedor', 'compra')->paginate(10);
        return view('listagem_conta_pagar', compact('contas'));
    }

    function baixar($id)
    {
        $conta = Conta_pagar::find($id);
        if ($conta->situacao != 'Pago') {
            $conta->situacao = 'Pago';
            $conta->data_pagamento = date('Y-m-d');
            $conta->save();
        }
        return redirect('conta_pagar/listar');
    }
}
