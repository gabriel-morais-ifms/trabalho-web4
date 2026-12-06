<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use App\Models\Venda;

class ClienteController extends Controller
{
    function listar()
    {
        $clientes = Cliente::orderBy('nome')->paginate(10);
        return view('listagem_cliente', compact('clientes'));
    }

    function novo()
    {
        $cliente = new Cliente();
        $cliente->id = 0;
        $cliente->nome = '';
        $cliente->documento = '';
        $cliente->email = '';
        $cliente->endereco = '';
        $cliente->telefone = '';
        return view('formulario_cliente', compact('cliente'));
    }

    function salvar(ClienteRequest $request)
    {
        if ($request->id == 0) {
            $cliente = new Cliente();
        } else {
            $cliente = Cliente::find($request->id);
        }

        $cliente->nome = $request->nome;
        $cliente->documento = $request->documento;
        $cliente->email = $request->email;
        $cliente->endereco = $request->endereco;
        $cliente->telefone = $request->telefone;
        $cliente->save();

        return redirect('cliente/listar');
    }

    function editar($id)
    {
        $cliente = Cliente::find($id);
        return view('formulario_cliente', compact('cliente'));
    }

    function excluir($id)
    {
        if (Venda::where('cliente_id', $id)->count() > 0) {
            return redirect('cliente/listar')->with('erro', 'Cliente possui vendas.');
        }

        $cliente = Cliente::find($id);
        $cliente->delete();
        return redirect('cliente/listar');
    }
}
