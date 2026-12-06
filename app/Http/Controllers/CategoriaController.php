<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;
use App\Models\Produto;

class CategoriaController extends Controller
{
    function listar()
    {
        $categorias = Categoria::orderBy('descricao')->paginate(10);
        return view('listagem_categoria', compact('categorias'));
    }

    function novo()
    {
        $categoria = new Categoria();
        $categoria->id = 0;
        $categoria->descricao = '';
        $categoria->margem_lucro = 0;
        return view('formulario_categoria', compact('categoria'));
    }

    function salvar(CategoriaRequest $request)
    {
        if ($request->id == 0) {
            $categoria = new Categoria();
        } else {
            $categoria = Categoria::find($request->id);
        }

        $categoria->descricao = $request->descricao;
        $categoria->margem_lucro = $request->margem_lucro;
        $categoria->save();

        $produtos = Produto::where('categoria_id', $categoria->id)->get();
        foreach ($produtos as $produto) {
            $produto->valor_venda = round($produto->valor_compra * (1 + $categoria->margem_lucro / 100), 2);
            $produto->save();
        }

        return redirect('categoria/listar');
    }

    function editar($id)
    {
        $categoria = Categoria::find($id);
        return view('formulario_categoria', compact('categoria'));
    }

    function excluir($id)
    {
        if (Produto::where('categoria_id', $id)->count() > 0) {
            return redirect('categoria/listar')->with('erro', 'Categoria possui produtos.');
        }

        $categoria = Categoria::find($id);
        $categoria->delete();
        return redirect('categoria/listar');
    }
}
